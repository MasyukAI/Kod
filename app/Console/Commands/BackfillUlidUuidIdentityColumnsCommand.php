<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

final class BackfillUlidUuidIdentityColumnsCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const string PROGRESS_TABLE = 'ulid_uuid_backfill_progress';

    private const string PROGRESS_STEP = 'backfill-identities';

    protected $signature = 'ids:backfill-identities
        {--table-column=* : Specific source identity columns to backfill, for example users.id}
        {--chunk=1000 : Number of legacy ULIDs to backfill per batch}';

    protected $description = 'Backfill UUID shadow identity columns from the persistent ulid_to_uuid map.';

    public function handle(): int
    {
        try {
            $this->guardInfrastructure();

            $chunkSize = max(1, (int) $this->option('chunk'));
            $tableColumns = $this->resolveTableColumns();
            $backfilledRows = 0;

            foreach ($tableColumns as $tableColumn) {
                $backfilledRows += $this->backfillTableColumn($tableColumn, $chunkSize);
            }

            $this->info("Identity backfill complete. Updated {$backfilledRows} shadow UUID value(s).");

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function guardInfrastructure(): void
    {
        throw_unless(Schema::hasTable(self::MAP_TABLE), RuntimeException::class, 'Missing [ulid_to_uuid] table. Run the migration foundation first.');
        throw_unless(Schema::hasTable(self::PROGRESS_TABLE), RuntimeException::class, 'Missing [ulid_uuid_backfill_progress] table. Run the migration foundation first.');
    }

    /**
     * @return list<string>
     */
    private function resolveTableColumns(): array
    {
        $requestedTableColumns = collect($this->option('table-column'))
            ->map(static fn (mixed $tableColumn): string => mb_trim((string) $tableColumn))
            ->filter()
            ->unique()
            ->values();

        if ($requestedTableColumns->isEmpty()) {
            return UlidUuidMigrationPlan::identityTableColumns();
        }

        $invalidTableColumns = $requestedTableColumns
            ->reject(static fn (string $tableColumn): bool => UlidUuidMigrationPlan::isSupportedIdentityTableColumn($tableColumn))
            ->values()
            ->all();

        throw_if(
            $invalidTableColumns !== [],
            RuntimeException::class,
            'Unsupported identity source column(s): '.implode(', ', $invalidTableColumns).'.',
        );

        return $requestedTableColumns->all();
    }

    private function backfillTableColumn(string $tableColumn, int $chunkSize): int
    {
        ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
        $shadowColumn = UlidUuidMigrationPlan::shadowColumn($column);

        if (! Schema::hasTable($table)) {
            $this->warn("Skipping [{$tableColumn}] because table [{$table}] does not exist in the current schema.");

            return 0;
        }

        $columnInfo = $this->columnInfo($table, $column);

        if ($columnInfo === null) {
            $this->warn("Skipping [{$tableColumn}] because column [{$column}] does not exist.");

            return 0;
        }

        if (! $this->isLegacyUlidColumn($columnInfo)) {
            $this->warn("Skipping [{$tableColumn}] because it is not a legacy ULID-backed char(26)/varchar(26) column.");

            return 0;
        }

        throw_unless(
            Schema::hasColumn($table, $shadowColumn),
            RuntimeException::class,
            "Missing [{$table}.{$shadowColumn}] shadow column. Run the identity shadow-column migration first.",
        );

        $progressKey = UlidUuidMigrationPlan::progressKey(self::PROGRESS_STEP, $tableColumn);
        $progress = $this->progress($progressKey);
        $lastKey = is_object($progress) ? $progress->last_key : null;
        $rowsProcessed = (int) (is_object($progress) ? $progress->rows_processed : 0);
        $startedAt = is_object($progress) ? $progress->started_at : now();
        $backfilledRows = 0;

        $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'running',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => null,
        ]);

        try {
            while (true) {
                $legacyUlids = $this->pendingLegacyUlids($table, $column, $shadowColumn, $lastKey, $chunkSize);

                if ($legacyUlids === []) {
                    break;
                }

                $mappedUuids = $this->mappedUuids($tableColumn, $legacyUlids);
                $missingLegacyUlids = array_values(array_diff($legacyUlids, array_keys($mappedUuids)));

                throw_if(
                    $missingLegacyUlids !== [],
                    RuntimeException::class,
                    'Missing ULID → UUID mapping(s) for ['.$tableColumn.']: '.implode(', ', array_slice($missingLegacyUlids, 0, 5)).'.',
                );

                DB::transaction(function () use ($column, $legacyUlids, $shadowColumn, $table, $tableColumn): void {
                    DB::statement(
                        'UPDATE '.$this->quoteIdentifier($table).' AS target
                        SET '.$this->quoteIdentifier($shadowColumn).' = map.uuid
                        FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                        WHERE map.table_column = ?
                          AND map.ulid = target.'.$this->quoteIdentifier($column).'::text
                          AND target.'.$this->quoteIdentifier($shadowColumn).' IS NULL
                          AND target.'.$this->quoteIdentifier($column).' IN ('.$this->placeholders($legacyUlids).')',
                        [$tableColumn, ...$legacyUlids],
                    );
                });

                $lastKey = $legacyUlids[array_key_last($legacyUlids)];
                $rowsProcessed += count($legacyUlids);
                $backfilledRows += count($legacyUlids);

                $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
                    'last_key' => $lastKey,
                    'rows_processed' => $rowsProcessed,
                    'status' => 'running',
                    'error' => null,
                    'started_at' => $startedAt,
                    'finished_at' => null,
                ]);

                $this->line('Backfilled '.count($legacyUlids)." shadow UUID value(s) for [{$tableColumn}] through [{$lastKey}].");
            }
        } catch (Throwable $exception) {
            $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
                'last_key' => $lastKey,
                'rows_processed' => $rowsProcessed,
                'status' => 'failed',
                'error' => $exception->getMessage(),
                'started_at' => $startedAt,
                'finished_at' => now(),
            ]);

            throw new RuntimeException("Failed to backfill identity shadow UUIDs for [{$tableColumn}]: {$exception->getMessage()}", previous: $exception);
        }

        $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'completed',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => now(),
        ]);

        $this->info("Completed identity backfill for [{$tableColumn}] with {$backfilledRows} updated row(s).");

        return $backfilledRows;
    }

    /**
     * @return list<string>
     */
    private function pendingLegacyUlids(string $table, string $column, string $shadowColumn, ?string $lastKey, int $chunkSize): array
    {
        return DB::table($table.' as source')
            ->select('source.'.$column)
            ->whereNotNull('source.'.$column)
            ->whereNull('source.'.$shadowColumn)
            ->when($lastKey !== null, function ($query) use ($column, $lastKey): void {
                $query->where('source.'.$column, '>', $lastKey);
            })
            ->orderBy('source.'.$column)
            ->limit($chunkSize)
            ->pluck('source.'.$column)
            ->map(static fn (mixed $legacyUlid): string => (string) $legacyUlid)
            ->all();
    }

    /**
     * @param  list<string>  $legacyUlids
     * @return array<string, string>
     */
    private function mappedUuids(string $tableColumn, array $legacyUlids): array
    {
        if ($legacyUlids === []) {
            return [];
        }

        return DB::table(self::MAP_TABLE)
            ->select(['ulid', 'uuid'])
            ->where('table_column', $tableColumn)
            ->whereIn('ulid', $legacyUlids)
            ->get()
            ->mapWithKeys(static fn (object $mapping): array => [(string) $mapping->ulid => (string) $mapping->uuid])
            ->all();
    }

    private function upsertProgress(string $progressKey, string $table, string $column, string $tableColumn, array $attributes): void
    {
        DB::table(self::PROGRESS_TABLE)->updateOrInsert(
            ['key' => $progressKey],
            [
                'step' => self::PROGRESS_STEP,
                'target_table' => $table,
                'target_column' => $column,
                'source_table_column' => $tableColumn,
                'updated_at' => now(),
                ...$attributes,
            ],
        );
    }

    private function progress(string $progressKey): ?object
    {
        return DB::table(self::PROGRESS_TABLE)
            ->where('key', $progressKey)
            ->first();
    }

    private function columnInfo(string $table, string $column): ?object
    {
        $columns = DB::select(
            'SELECT data_type, character_maximum_length
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = ?
              AND column_name = ?
            LIMIT 1',
            [$table, $column],
        );

        return $columns[0] ?? null;
    }

    private function isLegacyUlidColumn(object $columnInfo): bool
    {
        return in_array($columnInfo->data_type, ['character', 'character varying'], true)
            && (int) $columnInfo->character_maximum_length === 26;
    }

    /**
     * @param  list<string>  $values
     */
    private function placeholders(array $values): string
    {
        return implode(', ', array_fill(0, count($values), '?'));
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }
}
