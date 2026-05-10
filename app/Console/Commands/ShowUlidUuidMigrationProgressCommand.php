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

final class ShowUlidUuidMigrationProgressCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const string PROGRESS_TABLE = 'ulid_uuid_backfill_progress';

    private const array ALLOWED_STEPS = [
        'map',
        'backfill-identities',
        'backfill-references',
        'backfill-polymorphic',
    ];

    protected $signature = 'ids:progress
        {--step=* : Limit the progress report to map, backfill-identities, backfill-references, and/or backfill-polymorphic}';

    protected $description = 'Show live ULID-to-UUID migration progress before continuing to the next staged step.';

    public function handle(): int
    {
        try {
            $this->guardInfrastructure();

            $rows = [];

            foreach ($this->resolveSteps() as $step) {
                $rows = [...$rows, ...$this->rowsForStep($step)];
            }

            if ($rows === []) {
                $this->info('No applicable staged ULID → UUID progress rows were found for the current schema.');

                return self::SUCCESS;
            }

            $this->table([
                'Step',
                'Target',
                'Source',
                'Status',
                'Completed',
                'Pending',
                'Total',
                'Last Key',
            ], $rows);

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
    private function resolveSteps(): array
    {
        $requestedSteps = collect($this->option('step'))
            ->map(static fn (mixed $step): string => mb_trim((string) $step))
            ->filter()
            ->unique()
            ->values();

        if ($requestedSteps->isEmpty()) {
            return self::ALLOWED_STEPS;
        }

        $invalidSteps = $requestedSteps
            ->reject(static fn (string $step): bool => in_array($step, self::ALLOWED_STEPS, true))
            ->values()
            ->all();

        throw_if(
            $invalidSteps !== [],
            RuntimeException::class,
            'Unsupported step option(s): '.implode(', ', $invalidSteps).'.',
        );

        return $requestedSteps->all();
    }

    /**
     * @return list<array<string, int|string|null>>
     */
    private function rowsForStep(string $step): array
    {
        return match ($step) {
            'map' => $this->mapRows(),
            'backfill-identities' => $this->identityRows(),
            'backfill-references' => $this->referenceRows(),
            'backfill-polymorphic' => $this->polymorphicRows(),
            default => [],
        };
    }

    /**
     * @return list<array<string, int|string|null>>
     */
    private function mapRows(): array
    {
        $rows = [];

        foreach (UlidUuidMigrationPlan::identityTableColumns() as $tableColumn) {
            ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);

            if (! Schema::hasTable($table)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $column);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $total = $this->countWhereNotNull($table, $column);
            $completed = (int) DB::table(self::MAP_TABLE)->where('table_column', $tableColumn)->count();
            $pending = max(0, $total - $completed);
            $progress = $this->progress('map', $tableColumn);

            $rows[] = [
                'Step' => 'map',
                'Target' => $tableColumn,
                'Source' => $tableColumn,
                'Status' => $this->resolveStatus($progress, $pending, $total),
                'Completed' => $completed,
                'Pending' => $pending,
                'Total' => $total,
                'Last Key' => is_object($progress) ? $progress->last_key : null,
            ];
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string|null>>
     */
    private function identityRows(): array
    {
        $rows = [];

        foreach (UlidUuidMigrationPlan::identityTableColumns() as $tableColumn) {
            ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $column);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $total = $this->countWhereNotNull($table, $column);
            $completed = $this->countShadowCompleted($table, $column, $shadowColumn);
            $pending = max(0, $total - $completed);
            $progress = $this->progress('backfill-identities', $tableColumn);

            $rows[] = [
                'Step' => 'backfill-identities',
                'Target' => $tableColumn,
                'Source' => $tableColumn,
                'Status' => $this->resolveStatus($progress, $pending, $total),
                'Completed' => $completed,
                'Pending' => $pending,
                'Total' => $total,
                'Last Key' => is_object($progress) ? $progress->last_key : null,
            ];
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string|null>>
     */
    private function referenceRows(): array
    {
        $rows = [];

        foreach (UlidUuidMigrationPlan::directReferenceTableColumns() as $tableColumn => $sourceTableColumn) {
            ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $column);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $total = $this->countWhereNotNull($table, $column);
            $completed = $this->countShadowCompleted($table, $column, $shadowColumn);
            $pending = max(0, $total - $completed);
            $progress = $this->progress('backfill-references', $tableColumn);

            $rows[] = [
                'Step' => 'backfill-references',
                'Target' => $tableColumn,
                'Source' => $sourceTableColumn,
                'Status' => $this->resolveStatus($progress, $pending, $total),
                'Completed' => $completed,
                'Pending' => $pending,
                'Total' => $total,
                'Last Key' => is_object($progress) ? $progress->last_key : null,
            ];
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string|null>>
     */
    private function polymorphicRows(): array
    {
        $rows = [];

        foreach (UlidUuidMigrationPlan::polymorphicTableColumns() as $tableColumn => $_sourceTableColumns) {
            ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $typeColumn = UlidUuidMigrationPlan::polymorphicTypeColumnForTableColumn($tableColumn);
            $idColumn = UlidUuidMigrationPlan::polymorphicIdColumnForTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::polymorphicShadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table)
                || ! Schema::hasColumn($table, $typeColumn)
                || ! Schema::hasColumn($table, $idColumn)
                || ! Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $idColumn);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $migratableTypeSources = $this->migratableTypeSources($tableColumn, $table, $typeColumn, $idColumn);

            $total = $this->countPolymorphicRows($table, $typeColumn, $idColumn, $migratableTypeSources);
            $completed = $this->countPolymorphicRows($table, $typeColumn, $idColumn, $migratableTypeSources, $shadowColumn);
            $pending = max(0, $total - $completed);
            $progress = $this->progress('backfill-polymorphic', $tableColumn);

            $rows[] = [
                'Step' => 'backfill-polymorphic',
                'Target' => $tableColumn,
                'Source' => 'polymorphic',
                'Status' => $this->resolveStatus($progress, $pending, $total),
                'Completed' => $completed,
                'Pending' => $pending,
                'Total' => $total,
                'Last Key' => is_object($progress) ? $progress->last_key : null,
            ];
        }

        return $rows;
    }

    /**
     * @return array<string, string>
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

    /**
     * @param  array<string, string>  $migratableTypeSources
     */
    private function countPolymorphicRows(string $table, string $typeColumn, string $idColumn, array $migratableTypeSources, ?string $shadowColumn = null): int
    {
        if ($migratableTypeSources === []) {
            return 0;
        }

        $count = 0;

        foreach ($migratableTypeSources as $morphType => $sourceTableColumn) {
            ['table' => $sourceTable, 'column' => $sourceColumn] = UlidUuidMigrationPlan::parseTableColumn($sourceTableColumn);

            if (! Schema::hasTable($sourceTable) || ! Schema::hasColumn($sourceTable, $sourceColumn)) {
                continue;
            }

            $query = DB::table($table.' as source')
                ->where('source.'.$typeColumn, $morphType)
                ->whereNotNull('source.'.$typeColumn)
                ->whereNotNull('source.'.$idColumn)
                ->whereExists(function ($query) use ($idColumn, $sourceTableColumn): void {
                    ['table' => $sourceTable, 'column' => $sourceColumn] = UlidUuidMigrationPlan::parseTableColumn($sourceTableColumn);

                    $query->selectRaw('1')
                        ->from($sourceTable.' as source_model')
                        ->whereRaw(
                            'source_model.'.$this->quoteIdentifier($sourceColumn).'::text = source.'.$this->quoteIdentifier($idColumn).'::text',
                        );
                });

            if ($shadowColumn !== null) {
                $query->whereNotNull('source.'.$shadowColumn);
            }

            $count += (int) $query->count();
        }

        return $count;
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

    private function quoteIdentifier(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }

    private function progress(string $step, string $tableColumn): ?object
    {
        return DB::table(self::PROGRESS_TABLE)
            ->where('key', UlidUuidMigrationPlan::progressKey($step, $tableColumn))
            ->first();
    }

    private function resolveStatus(?object $progress, int $pending, int $total): string
    {
        if (is_object($progress) && $progress->status === 'failed') {
            return 'failed';
        }

        if ($total === 0) {
            return 'empty';
        }

        if ($pending === 0) {
            return 'completed';
        }

        if (is_object($progress) && $progress->status === 'running') {
            return 'running';
        }

        if (is_object($progress) && (int) $progress->rows_processed > 0) {
            return 'partial';
        }

        return 'pending';
    }

    private function countWhereNotNull(string $table, string $column): int
    {
        return (int) DB::table($table)
            ->whereNotNull($column)
            ->count();
    }

    private function countShadowCompleted(string $table, string $column, string $shadowColumn): int
    {
        return (int) DB::table($table)
            ->whereNotNull($column)
            ->whereNotNull($shadowColumn)
            ->count();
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
