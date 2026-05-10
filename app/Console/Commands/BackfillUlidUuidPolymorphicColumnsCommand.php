<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class BackfillUlidUuidPolymorphicColumnsCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const string PROGRESS_TABLE = 'ulid_uuid_backfill_progress';

    private const string PROGRESS_STEP = 'backfill-polymorphic';

    protected $signature = 'ids:backfill-polymorphic-uuids
        {--table-column=* : Specific historical polymorphic columns to backfill, for example audits.auditable}
        {--chunk=1000 : Number of distinct polymorphic type/id pairs to backfill per batch}';

    protected $description = 'Backfill UUID shadow polymorphic columns from the persistent ulid_to_uuid map.';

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

            $this->info("Polymorphic backfill complete. Updated {$backfilledRows} shadow UUID value(s).");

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
            return array_keys(UlidUuidMigrationPlan::polymorphicTableColumns());
        }

        $invalidTableColumns = $requestedTableColumns
            ->reject(static fn (string $tableColumn): bool => UlidUuidMigrationPlan::isSupportedPolymorphicTableColumn($tableColumn))
            ->values()
            ->all();

        throw_if(
            $invalidTableColumns !== [],
            RuntimeException::class,
            'Unsupported polymorphic column(s): '.implode(', ', $invalidTableColumns).'.',
        );

        return $requestedTableColumns->all();
    }

    private function backfillTableColumn(string $tableColumn, int $chunkSize): int
    {
        ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
        $typeColumn = UlidUuidMigrationPlan::polymorphicTypeColumnForTableColumn($tableColumn);
        $idColumn = UlidUuidMigrationPlan::polymorphicIdColumnForTableColumn($tableColumn);
        $shadowColumn = UlidUuidMigrationPlan::polymorphicShadowColumnForTableColumn($tableColumn);

        if (! Schema::hasTable($table)) {
            $this->warn("Skipping [{$tableColumn}] because table [{$table}] does not exist in the current schema.");

            return 0;
        }

        if (! Schema::hasColumn($table, $typeColumn) || ! Schema::hasColumn($table, $idColumn)) {
            $this->warn("Skipping [{$tableColumn}] because one or more polymorphic columns [{$typeColumn}, {$idColumn}] do not exist.");

            return 0;
        }

        $columnInfo = $this->columnInfo($table, $idColumn);

        if ($columnInfo === null) {
            $this->warn("Skipping [{$tableColumn}] because column [{$idColumn}] does not exist.");

            return 0;
        }

        if (! $this->isLegacyUlidColumn($columnInfo)) {
            $this->warn("Skipping [{$tableColumn}] because it is not a legacy ULID-backed char(26)/varchar(26) column.");

            return 0;
        }

        throw_unless(
            Schema::hasColumn($table, $shadowColumn),
            RuntimeException::class,
            "Missing [{$table}.{$shadowColumn}] shadow column. Run the polymorphic shadow-column migration first.",
        );

        $migratableTypeSources = $this->migratableTypeSources($tableColumn, $table, $typeColumn, $idColumn);
        $progressKey = UlidUuidMigrationPlan::progressKey(self::PROGRESS_STEP, $tableColumn);
        $progress = $this->progress($progressKey);
        $lastKey = is_object($progress) ? $progress->last_key : null;
        $rowsProcessed = (int) (is_object($progress) ? $progress->rows_processed : 0);
        $startedAt = is_object($progress) ? $progress->started_at : now();
        $backfilledRows = 0;

        $this->upsertProgress($progressKey, $table, $idColumn, $tableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'running',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => null,
        ]);

        try {
            while (true) {
                $pendingBatch = $this->pendingMorphBatch(
                    $tableColumn,
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $migratableTypeSources,
                    $chunkSize,
                );

                throw_if(
                    $pendingBatch['missingMappings'] !== [],
                    RuntimeException::class,
                    'Missing ULID → UUID mapping(s) for ['.$tableColumn.']: '.implode(', ', array_slice($pendingBatch['missingMappings'], 0, 5)).'.',
                );

                if ($pendingBatch['pairs'] === []) {
                    break;
                }

                $updatedRows = DB::transaction(fn (): int => $this->updateResolvedPairs(
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $pendingBatch['pairs'],
                ));

                $lastPair = $pendingBatch['pairs'][array_key_last($pendingBatch['pairs'])];
                $lastKey = $lastPair['type'].'|'.$lastPair['ulid'];
                $rowsProcessed += $updatedRows;
                $backfilledRows += $updatedRows;

                $this->upsertProgress($progressKey, $table, $idColumn, $tableColumn, [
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
            $this->upsertProgress($progressKey, $table, $idColumn, $tableColumn, [
                'last_key' => $lastKey,
                'rows_processed' => $rowsProcessed,
                'status' => 'failed',
                'error' => $exception->getMessage(),
                'started_at' => $startedAt,
                'finished_at' => now(),
            ]);

            throw new RuntimeException("Failed to backfill polymorphic shadow UUIDs for [{$tableColumn}]: {$exception->getMessage()}", previous: $exception);
        }

        $this->upsertProgress($progressKey, $table, $idColumn, $tableColumn, [
            'last_key' => $lastKey,
            'rows_processed' => $rowsProcessed,
            'status' => 'completed',
            'error' => null,
            'started_at' => $startedAt,
            'finished_at' => now(),
        ]);

        $this->info("Completed polymorphic backfill for [{$tableColumn}] with {$backfilledRows} updated row(s).");

        return $backfilledRows;
    }

    /**
     * @param  array<string, string>  $migratableTypeSources
     * @return array{pairs: list<array{type: string, ulid: string, uuid: string}>, missingMappings: list<string>}
     */
    private function pendingMorphBatch(
        string $tableColumn,
        string $table,
        string $typeColumn,
        string $idColumn,
        string $shadowColumn,
        array $migratableTypeSources,
        int $chunkSize,
    ): array {
        if ($migratableTypeSources === []) {
            return [
                'pairs' => [],
                'missingMappings' => [],
            ];
        }

        $pairs = [];
        $missingMappings = [];

        foreach ($migratableTypeSources as $morphType => $sourceTableColumn) {
            ['table' => $sourceTable, 'column' => $sourceColumn] = $this->validatedSourceTableColumn(
                $tableColumn,
                $morphType,
                $sourceTableColumn,
            );

            $missingMappings = [
                ...$missingMappings,
                ...$this->missingMappingsForMorphType(
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $morphType,
                    $sourceTable,
                    $sourceColumn,
                    $sourceTableColumn,
                ),
            ];

            $pairs = [
                ...$pairs,
                ...$this->processablePairsForMorphType(
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $morphType,
                    $sourceTable,
                    $sourceColumn,
                    $sourceTableColumn,
                    $chunkSize,
                ),
            ];
        }

        usort(
            $pairs,
            static fn (array $left, array $right): int => [$left['type'], $left['ulid']] <=> [$right['type'], $right['ulid']],
        );

        return [
            'pairs' => array_slice($pairs, 0, $chunkSize),
            'missingMappings' => array_values(array_unique($missingMappings)),
        ];
    }

    /**
     * @return array{table: string, column: string}
     */
    private function validatedSourceTableColumn(string $tableColumn, string $morphType, string $sourceTableColumn): array
    {
        ['table' => $sourceTable, 'column' => $sourceColumn] = UlidUuidMigrationPlan::parseTableColumn($sourceTableColumn);

        throw_unless(
            Schema::hasTable($sourceTable) && Schema::hasColumn($sourceTable, $sourceColumn),
            RuntimeException::class,
            "Unsupported morph type [{$morphType}] for [{$tableColumn}] because [{$sourceTable}.{$sourceColumn}] does not exist in the current schema.",
        );

        return [
            'table' => $sourceTable,
            'column' => $sourceColumn,
        ];
    }

    /**
     * @return list<string>
     */
    private function missingMappingsForMorphType(
        string $table,
        string $typeColumn,
        string $idColumn,
        string $shadowColumn,
        string $morphType,
        string $sourceTable,
        string $sourceColumn,
        string $sourceTableColumn,
    ): array {
        return DB::table($table.' as target')
            ->select('target.'.$idColumn)
            ->distinct()
            ->where('target.'.$typeColumn, $morphType)
            ->whereNotNull('target.'.$typeColumn)
            ->whereNotNull('target.'.$idColumn)
            ->whereNull('target.'.$shadowColumn)
            ->whereExists(function ($query) use ($idColumn, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw(
                        'source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($idColumn).'::text',
                    );
            })
            ->whereNotExists(function ($query) use ($idColumn, $sourceTableColumn): void {
                $query->selectRaw('1')
                    ->from(self::MAP_TABLE.' as map')
                    ->where('map.table_column', $sourceTableColumn)
                    ->whereRaw('map.ulid = target.'.$this->quoteIdentifier($idColumn).'::text');
            })
            ->orderBy('target.'.$idColumn)
            ->limit(5)
            ->pluck('target.'.$idColumn)
            ->map(static fn (mixed $legacyUlid): string => (string) $legacyUlid.' via ['.$sourceTableColumn.']')
            ->all();
    }

    /**
     * @return list<array{type: string, ulid: string, uuid: string}>
     */
    private function processablePairsForMorphType(
        string $table,
        string $typeColumn,
        string $idColumn,
        string $shadowColumn,
        string $morphType,
        string $sourceTable,
        string $sourceColumn,
        string $sourceTableColumn,
        int $chunkSize,
    ): array {
        return DB::table($table.' as target')
            ->select([
                'target.'.$typeColumn.' as morph_type',
                'target.'.$idColumn.' as legacy_ulid',
                'map.uuid as mapped_uuid',
            ])
            ->distinct()
            ->join(self::MAP_TABLE.' as map', function ($join) use ($idColumn, $sourceTableColumn): void {
                $join->where('map.table_column', '=', $sourceTableColumn)
                    ->whereRaw('map.ulid = target.'.$this->quoteIdentifier($idColumn).'::text');
            })
            ->where('target.'.$typeColumn, $morphType)
            ->whereNotNull('target.'.$typeColumn)
            ->whereNotNull('target.'.$idColumn)
            ->whereNull('target.'.$shadowColumn)
            ->whereExists(function ($query) use ($idColumn, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw(
                        'source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($idColumn).'::text',
                    );
            })
            ->orderBy('target.'.$idColumn)
            ->limit($chunkSize)
            ->get()
            ->map(static fn (object $row): array => [
                'type' => (string) $row->morph_type,
                'ulid' => (string) $row->legacy_ulid,
                'uuid' => (string) $row->mapped_uuid,
            ])
            ->all();
    }

    /**
     * @param  list<array{type: string, ulid: string, uuid: string}>  $resolvedPairs
     */
    private function updateResolvedPairs(string $table, string $typeColumn, string $idColumn, string $shadowColumn, array $resolvedPairs): int
    {
        if ($resolvedPairs === []) {
            return 0;
        }

        $bindings = [];

        foreach ($resolvedPairs as $resolvedPair) {
            $bindings[] = $resolvedPair['type'];
            $bindings[] = $resolvedPair['ulid'];
            $bindings[] = $resolvedPair['uuid'];
        }

        return DB::affectingStatement(
            'UPDATE '.$this->quoteIdentifier($table).' AS target
            SET '.$this->quoteIdentifier($shadowColumn).' = resolved.uuid_value::uuid
            FROM (VALUES '.$this->valueRowsPlaceholders(count($resolvedPairs), 3).') AS resolved(type_value, legacy_ulid, uuid_value)
            WHERE target.'.$this->quoteIdentifier($typeColumn).' = resolved.type_value
              AND target.'.$this->quoteIdentifier($idColumn).'::text = resolved.legacy_ulid
              AND target.'.$this->quoteIdentifier($shadowColumn).' IS NULL',
            $bindings,
        );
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

    /**
     * @return array<string, string> [stored_morph_type => source_table_column]
     */
    private function migratableTypeSources(string $tableColumn, string $table, string $typeColumn, string $idColumn): array
    {
        $storedMorphTypes = DB::table($table)
            ->whereNotNull($typeColumn)
            ->whereNotNull($idColumn)
            ->distinct()
            ->orderBy($typeColumn)
            ->pluck($typeColumn)
            ->map(static fn (mixed $morphType): string => (string) $morphType)
            ->all();

        $migratableTypeSources = [];

        foreach ($storedMorphTypes as $storedMorphType) {
            $sourceTableColumn = $this->resolveSourceTableColumnForMorphType($tableColumn, $storedMorphType);

            if ($sourceTableColumn !== null) {
                $migratableTypeSources[$storedMorphType] = $sourceTableColumn;
            }
        }

        return $migratableTypeSources;
    }

    private function resolveSourceTableColumnForMorphType(string $tableColumn, string $morphType): ?string
    {
        $sourceTableColumns = UlidUuidMigrationPlan::sourceTablesForPolymorphic($tableColumn);
        $normalizedMorphType = mb_strtolower(mb_trim($morphType));

        if (array_key_exists($normalizedMorphType, $sourceTableColumns)) {
            return $sourceTableColumns[$normalizedMorphType];
        }

        $alias = array_search($morphType, Relation::morphMap(), true);

        if (is_string($alias)) {
            $normalizedAlias = mb_strtolower($alias);

            if (array_key_exists($normalizedAlias, $sourceTableColumns)) {
                return $sourceTableColumns[$normalizedAlias];
            }
        }

        if (str_contains($morphType, '\\')) {
            $derivedAlias = Str::snake(class_basename($morphType));

            if (array_key_exists($derivedAlias, $sourceTableColumns)) {
                return $sourceTableColumns[$derivedAlias];
            }
        }

        $modelClass = $this->modelClassForMorphType($morphType, $normalizedMorphType);

        throw_if(
            $modelClass === null,
            RuntimeException::class,
            "Unsupported morph type [{$morphType}] for [{$tableColumn}].",
        );

        /** @var Model $model */
        $model = new $modelClass();
        $modelTable = $model->getTable();
        $modelKeyName = $model->getKeyName();

        throw_unless(
            Schema::hasTable($modelTable) && Schema::hasColumn($modelTable, $modelKeyName),
            RuntimeException::class,
            "Unsupported morph type [{$morphType}] for [{$tableColumn}] because [{$modelTable}.{$modelKeyName}] does not exist in the current schema.",
        );

        $columnInfo = $this->columnInfo($modelTable, $modelKeyName);

        if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
            return null;
        }

        $dynamicSourceTableColumn = $modelTable.'.'.$modelKeyName;

        if (UlidUuidMigrationPlan::isSupportedIdentityTableColumn($dynamicSourceTableColumn)) {
            return $dynamicSourceTableColumn;
        }

        throw new RuntimeException(
            "Unsupported morph type [{$morphType}] for [{$tableColumn}] because the legacy ULID key [{$dynamicSourceTableColumn}] is not mapped in the staged ULID→UUID plan.",
        );
    }

    private function modelClassForMorphType(string $morphType, string $normalizedMorphType): ?string
    {
        if (class_exists($morphType) && is_subclass_of($morphType, Model::class)) {
            return $morphType;
        }

        $morphedModel = Relation::getMorphedModel($morphType)
            ?? Relation::getMorphedModel($normalizedMorphType);

        if (is_string($morphedModel) && is_subclass_of($morphedModel, Model::class)) {
            return $morphedModel;
        }

        return null;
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

    private function valueRowsPlaceholders(int $rowCount, int $columnCount): string
    {
        return implode(', ', array_fill(0, $rowCount, '('.implode(', ', array_fill(0, $columnCount, '?')).')'));
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }
}
