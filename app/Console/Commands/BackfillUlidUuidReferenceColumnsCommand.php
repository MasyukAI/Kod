<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

final class BackfillUlidUuidReferenceColumnsCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const string PROGRESS_TABLE = 'ulid_uuid_backfill_progress';

    private const string PROGRESS_STEP = 'backfill-references';

    protected $signature = 'ids:backfill-references
        {--table-column=* : Specific legacy reference columns to backfill, for example actions.kod_id}
        {--chunk=1000 : Number of unique legacy reference values to backfill per batch}';

    protected $description = 'Backfill UUID shadow reference columns from the persistent ulid_to_uuid map.';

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

            $this->info("Reference backfill complete. Updated {$backfilledRows} shadow UUID value(s).");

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
            return array_keys(UlidUuidMigrationPlan::directReferenceTableColumns());
        }

        $invalidTableColumns = $requestedTableColumns
            ->reject(static fn (string $tableColumn): bool => UlidUuidMigrationPlan::isSupportedDirectReferenceTableColumn($tableColumn))
            ->values()
            ->all();

        throw_if(
            $invalidTableColumns !== [],
            RuntimeException::class,
            'Unsupported direct reference column(s): '.implode(', ', $invalidTableColumns).'.',
        );

        return $requestedTableColumns->all();
    }

    private function backfillTableColumn(string $tableColumn, int $chunkSize): int
    {
        ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
        $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);
        $sourceTableColumn = UlidUuidMigrationPlan::sourceTableColumnForDirectReference($tableColumn);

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
            "Missing [{$table}.{$shadowColumn}] shadow column. Run the direct-reference shadow-column migration first.",
        );

        $progressKey = UlidUuidMigrationPlan::progressKey(self::PROGRESS_STEP, $tableColumn);
        $progress = $this->progress($progressKey);
        $lastKey = is_object($progress) ? $progress->last_key : null;
        $rowsProcessed = (int) (is_object($progress) ? $progress->rows_processed : 0);
        $startedAt = is_object($progress) ? $progress->started_at : now();
        $backfilledRows = 0;

        $this->upsertProgress($progressKey, $table, $column, $sourceTableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'running',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => null,
        ]);

        try {
            while (true) {
                $legacyReferenceValues = $this->pendingLegacyReferenceValues($table, $column, $shadowColumn, $chunkSize);

                if ($legacyReferenceValues === []) {
                    break;
                }

                $mappedUuids = $this->mappedUuids($sourceTableColumn, $legacyReferenceValues);
                $missingReferenceValues = array_values(array_diff($legacyReferenceValues, array_keys($mappedUuids)));

                throw_if(
                    $missingReferenceValues !== [],
                    RuntimeException::class,
                    'Missing ULID → UUID mapping(s) for ['.$tableColumn.'] via ['.$sourceTableColumn.']: '.implode(', ', array_slice($missingReferenceValues, 0, 5)).'.',
                );

                $updatedRows = DB::transaction(function () use ($column, $legacyReferenceValues, $shadowColumn, $sourceTableColumn, $table): int {
                    return DB::affectingStatement(
                        'UPDATE '.$this->quoteIdentifier($table).' AS target
                        SET '.$this->quoteIdentifier($shadowColumn).' = map.uuid
                        FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                        WHERE map.table_column = ?
                          AND map.ulid = target.'.$this->quoteIdentifier($column).'::text
                          AND target.'.$this->quoteIdentifier($shadowColumn).' IS NULL
                          AND target.'.$this->quoteIdentifier($column).' IN ('.$this->placeholders($legacyReferenceValues).')',
                        [$sourceTableColumn, ...$legacyReferenceValues],
                    );
                });

                $lastKey = $legacyReferenceValues[array_key_last($legacyReferenceValues)];
                $rowsProcessed += $updatedRows;
                $backfilledRows += $updatedRows;

                $this->upsertProgress($progressKey, $table, $column, $sourceTableColumn, [
                    'last_key' => $lastKey,
                    'rows_processed' => $rowsProcessed,
                    'status' => 'running',
                    'error' => null,
                    'started_at' => $startedAt,
                    'finished_at' => null,
                ]);

                $this->line('Backfilled '.$updatedRows." shadow UUID value(s) for [{$tableColumn}] through [{$lastKey}].");
            }
        } catch (Throwable $exception) {
            $this->upsertProgress($progressKey, $table, $column, $sourceTableColumn, [
                'last_key' => $lastKey,
                'rows_processed' => $rowsProcessed,
                'status' => 'failed',
                'error' => $exception->getMessage(),
                'started_at' => $startedAt,
                'finished_at' => now(),
            ]);

            throw new RuntimeException("Failed to backfill reference shadow UUIDs for [{$tableColumn}]: {$exception->getMessage()}", previous: $exception);
        }

        $this->upsertProgress($progressKey, $table, $column, $sourceTableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'completed',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => now(),
        ]);

        $this->info("Completed reference backfill for [{$tableColumn}] with {$backfilledRows} updated row(s).");

        return $backfilledRows;
    }

    /**
     * @return list<string>
     */
    private function pendingLegacyReferenceValues(string $table, string $column, string $shadowColumn, int $chunkSize): array
    {
        return DB::table($table.' as source')
            ->select('source.'.$column)
            ->distinct()
            ->whereNotNull('source.'.$column)
            ->whereNull('source.'.$shadowColumn)
            ->orderBy('source.'.$column)
            ->limit($chunkSize)
            ->pluck('source.'.$column)
            ->map(static fn (mixed $legacyReferenceValue): string => (string) $legacyReferenceValue)
            ->all();
    }

    /**
     * @param  list<string>  $legacyReferenceValues
     * @return array<string, string>
     */
    private function mappedUuids(string $sourceTableColumn, array $legacyReferenceValues): array
    {
        if ($legacyReferenceValues === []) {
            return [];
        }

        return DB::table(self::MAP_TABLE)
            ->select(['ulid', 'uuid'])
            ->where('table_column', $sourceTableColumn)
            ->whereIn('ulid', $legacyReferenceValues)
            ->get()
            ->mapWithKeys(static fn (object $mapping): array => [(string) $mapping->ulid => (string) $mapping->uuid])
            ->all();
    }

    private function upsertProgress(string $progressKey, string $table, string $column, string $sourceTableColumn, array $attributes): void
    {
        DB::table(self::PROGRESS_TABLE)->updateOrInsert(
            ['key' => $progressKey],
            [
                'step' => self::PROGRESS_STEP,
                'target_table' => $table,
                'target_column' => $column,
                'source_table_column' => $sourceTableColumn,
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
