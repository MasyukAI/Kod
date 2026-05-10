<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class MapUlidsToUuidsCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const string PROGRESS_TABLE = 'ulid_uuid_backfill_progress';

    private const string PROGRESS_STEP = 'map';

    protected $signature = 'ids:map-ulids-to-uuids
        {--table-column=* : Specific source identity columns to map, for example users.id}
        {--chunk=1000 : Number of legacy ULIDs to map per batch}';

    protected $description = 'Populate the persistent ulid_to_uuid map for legacy ULID-backed identity columns.';

    public function handle(): int
    {
        try {
            $this->guardInfrastructure();

            $chunkSize = max(1, (int) $this->option('chunk'));
            $tableColumns = $this->resolveTableColumns();
            $newMappings = 0;

            foreach ($tableColumns as $tableColumn) {
                $newMappings += $this->mapTableColumn($tableColumn, $chunkSize);
            }

            $this->info("Mapping complete. Added {$newMappings} new ULID → UUID mapping(s).");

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

    private function mapTableColumn(string $tableColumn, int $chunkSize): int
    {
        ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);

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

        $progressKey = UlidUuidMigrationPlan::progressKey(self::PROGRESS_STEP, $tableColumn);
        $progress = $this->progress($progressKey);
        $lastKey = is_object($progress) ? $progress->last_key : null;
        $rowsProcessed = (int) (is_object($progress) ? $progress->rows_processed : 0);
        $startedAt = is_object($progress) ? $progress->started_at : now();
        $newMappings = 0;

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
                $legacyUlids = $this->legacyUlidsToMap($table, $column, $tableColumn, $lastKey, $chunkSize);

                if ($legacyUlids === []) {
                    break;
                }

                $timestamp = now();
                $records = array_map(static fn (string $legacyUlid): array => [
                    'table_column' => $tableColumn,
                    'ulid' => $legacyUlid,
                    'uuid' => (string) Str::uuid7(),
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ], $legacyUlids);

                DB::transaction(function () use ($records): void {
                    DB::table(self::MAP_TABLE)->insertOrIgnore($records);
                });

                $lastKey = $legacyUlids[array_key_last($legacyUlids)];
                $rowsProcessed += count($legacyUlids);
                $newMappings += count($legacyUlids);

                $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
                    'last_key' => $lastKey,
                    'rows_processed' => $rowsProcessed,
                    'status' => 'running',
                    'error' => null,
                    'started_at' => $startedAt,
                    'finished_at' => null,
                ]);

                $this->line('Mapped '.count($legacyUlids)." row(s) for [{$tableColumn}] through [{$lastKey}].");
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

            throw new RuntimeException("Failed to map legacy IDs for [{$tableColumn}]: {$exception->getMessage()}", previous: $exception);
        }

        $this->upsertProgress($progressKey, $table, $column, $tableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'completed',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => now(),
        ]);

        $this->info("Completed [{$tableColumn}] with {$newMappings} new mapping(s).");

        return $newMappings;
    }

    /**
     * @return list<string>
     */
    private function legacyUlidsToMap(string $table, string $column, string $tableColumn, ?string $lastKey, int $chunkSize): array
    {
        return DB::table($table.' as source')
            ->select('source.'.$column)
            ->whereNotNull('source.'.$column)
            ->when($lastKey !== null, function ($query) use ($column, $lastKey): void {
                $query->where('source.'.$column, '>', $lastKey);
            })
            ->whereNotExists(function ($query) use ($column, $tableColumn): void {
                $query->selectRaw('1')
                    ->from(self::MAP_TABLE.' as map')
                    ->where('map.table_column', $tableColumn)
                    ->whereColumn('map.ulid', 'source.'.$column);
            })
            ->orderBy('source.'.$column)
            ->limit($chunkSize)
            ->pluck('source.'.$column)
            ->map(static fn (mixed $legacyUlid): string => (string) $legacyUlid)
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
}
