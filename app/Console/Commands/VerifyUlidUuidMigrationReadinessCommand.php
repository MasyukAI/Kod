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

final class VerifyUlidUuidMigrationReadinessCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const array ALLOWED_STEPS = [
        'map',
        'backfill-identities',
        'backfill-references',
        'backfill-polymorphic',
    ];

    protected $signature = 'ids:verify-readiness
        {--step=* : Limit the readiness check to map, backfill-identities, backfill-references, and/or backfill-polymorphic}';

    protected $description = 'Verify staged ULID-to-UUID readiness and report remaining blockers or warnings.';

    public function handle(): int
    {
        try {
            $this->guardInfrastructure();

            $rows = [];

            foreach ($this->resolveSteps() as $step) {
                $rows = [...$rows, ...$this->rowsForStep($step)];
            }

            if ($rows === []) {
                $this->info('No applicable staged ULID → UUID readiness rows were found for the current schema.');

                return self::SUCCESS;
            }

            $this->table([
                'Step',
                'Target',
                'Status',
                'Pending',
                'Orphans',
                'Ignored',
                'Total',
                'Notes',
            ], $rows);

            $blockingRows = count(array_filter($rows, static fn (array $row): bool => $row['Status'] === 'blocking'));
            $warningRows = count(array_filter($rows, static fn (array $row): bool => $row['Status'] === 'warning'));

            if ($blockingRows > 0) {
                $this->error("Readiness check found {$blockingRows} blocking target(s).");

                return self::FAILURE;
            }

            if ($warningRows > 0) {
                $this->warn("Readiness check passed with {$warningRows} warning target(s).");

                return self::SUCCESS;
            }

            $this->info('Readiness check passed. No blocking staged work remains.');

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function guardInfrastructure(): void
    {
        throw_unless(Schema::hasTable(self::MAP_TABLE), RuntimeException::class, 'Missing [ulid_to_uuid] table. Run the migration foundation first.');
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
     * @return list<array<string, int|string>>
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
     * @return list<array<string, int|string>>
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
            $pending = $this->countMissingMaps($table, $column, $tableColumn);

            $rows[] = $this->buildRow(
                'map',
                $tableColumn,
                $this->resolveRowStatus($pending, 0, 0, 0, $total),
                $pending,
                0,
                0,
                $total,
                $pending > 0 ? 'Missing ULID→UUID map rows.' : '',
            );
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string>>
     */
    private function identityRows(): array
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

            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);
            $total = $this->countWhereNotNull($table, $column);

            if (! Schema::hasColumn($table, $shadowColumn)) {
                $rows[] = $this->buildRow(
                    'backfill-identities',
                    $tableColumn,
                    $this->resolveRowStatus($total, 0, 0, 0, $total),
                    $total,
                    0,
                    0,
                    $total,
                    'Missing shadow column.',
                );

                continue;
            }

            $pending = $this->countWhereNotNullAndNull($table, $column, $shadowColumn);

            $rows[] = $this->buildRow(
                'backfill-identities',
                $tableColumn,
                $this->resolveRowStatus($pending, 0, 0, 0, $total),
                $pending,
                0,
                0,
                $total,
                $pending > 0 ? 'Shadow UUID values still pending.' : '',
            );
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string>>
     */
    private function referenceRows(): array
    {
        $rows = [];

        foreach (UlidUuidMigrationPlan::directReferenceTableColumns() as $tableColumn => $sourceTableColumn) {
            ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);

            if (! Schema::hasTable($table)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $column);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);
            $total = $this->countWhereNotNull($table, $column);

            if (! Schema::hasColumn($table, $shadowColumn)) {
                $rows[] = $this->buildRow(
                    'backfill-references',
                    $tableColumn,
                    $this->resolveRowStatus($total, 0, 0, 0, $total),
                    $total,
                    0,
                    0,
                    $total,
                    'Missing shadow column.',
                );

                continue;
            }

            ['table' => $sourceTable, 'column' => $sourceColumn] = UlidUuidMigrationPlan::parseTableColumn($sourceTableColumn);

            if (! Schema::hasTable($sourceTable) || ! Schema::hasColumn($sourceTable, $sourceColumn)) {
                $rows[] = $this->buildRow(
                    'backfill-references',
                    $tableColumn,
                    'blocking',
                    0,
                    $this->countWhereNotNullAndNull($table, $column, $shadowColumn),
                    0,
                    $total,
                    'Referenced source column is missing in the current schema.',
                );

                continue;
            }

            $pending = $this->countReferencePending($table, $column, $shadowColumn, $sourceTable, $sourceColumn);
            $orphans = $this->countReferenceOrphans($table, $column, $shadowColumn, $sourceTable, $sourceColumn);
            $notes = [];

            if ($pending > 0) {
                $notes[] = 'Shadow UUID values still pending.';
            }

            if ($orphans > 0) {
                $notes[] = 'Orphan reference rows present.';
            }

            $rows[] = $this->buildRow(
                'backfill-references',
                $tableColumn,
                $this->resolveRowStatus($pending, $orphans, 0, 0, $total),
                $pending,
                $orphans,
                0,
                $total,
                implode(' ', $notes),
            );
        }

        return $rows;
    }

    /**
     * @return list<array<string, int|string>>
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
                || ! Schema::hasColumn($table, $idColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $idColumn);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $total = $this->countWhereTypeAndIdNotNull($table, $typeColumn, $idColumn);

            if (! Schema::hasColumn($table, $shadowColumn)) {
                $rows[] = $this->buildRow(
                    'backfill-polymorphic',
                    $tableColumn,
                    $this->resolveRowStatus($total, 0, 0, 0, $total),
                    $total,
                    0,
                    0,
                    $total,
                    'Missing shadow column.',
                );

                continue;
            }

            $storedMorphTypes = DB::table($table)
                ->whereNotNull($typeColumn)
                ->whereNotNull($idColumn)
                ->distinct()
                ->orderBy($typeColumn)
                ->pluck($typeColumn)
                ->map(static fn (mixed $morphType): string => (string) $morphType)
                ->all();

            $pending = 0;
            $orphans = 0;
            $ignored = 0;
            $unknown = 0;
            $ignoredTypes = [];
            $unknownTypes = [];

            foreach ($storedMorphTypes as $storedMorphType) {
                $resolution = $this->resolveMorphType($tableColumn, $storedMorphType);
                $unresolvedCount = $this->countMorphRowsByType($table, $typeColumn, $idColumn, $shadowColumn, $storedMorphType);

                if ($resolution['kind'] === 'ignored') {
                    $ignored += $unresolvedCount;

                    if ($unresolvedCount > 0) {
                        $ignoredTypes[] = $storedMorphType;
                    }

                    continue;
                }

                if ($resolution['kind'] === 'unknown') {
                    $unknown += $unresolvedCount;

                    if ($unresolvedCount > 0) {
                        $unknownTypes[] = $storedMorphType;
                    }

                    continue;
                }

                ['table' => $sourceTable, 'column' => $sourceColumn] = UlidUuidMigrationPlan::parseTableColumn($resolution['source_table_column']);

                if (! Schema::hasTable($sourceTable) || ! Schema::hasColumn($sourceTable, $sourceColumn)) {
                    $unknown += $unresolvedCount;

                    if ($unresolvedCount > 0) {
                        $unknownTypes[] = $storedMorphType;
                    }

                    continue;
                }

                $pending += $this->countMorphPending(
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $storedMorphType,
                    $sourceTable,
                    $sourceColumn,
                );
                $orphans += $this->countMorphOrphans(
                    $table,
                    $typeColumn,
                    $idColumn,
                    $shadowColumn,
                    $storedMorphType,
                    $sourceTable,
                    $sourceColumn,
                );
            }

            $notes = [];

            if ($pending > 0) {
                $notes[] = 'Shadow UUID values still pending.';
            }

            if ($orphans > 0) {
                $notes[] = 'Orphan ULID-backed rows present.';
            }

            if ($ignoredTypes !== []) {
                $notes[] = 'Ignored non-ULID morph types: '.$this->summarizeValues($ignoredTypes).'.';
            }

            if ($unknownTypes !== []) {
                $notes[] = 'Unsupported morph types: '.$this->summarizeValues($unknownTypes).'.';
            }

            $rows[] = $this->buildRow(
                'backfill-polymorphic',
                $tableColumn,
                $this->resolveRowStatus($pending, $orphans, $ignored, $unknown, $total),
                $pending,
                $orphans,
                $ignored,
                $total,
                implode(' ', $notes),
            );
        }

        return $rows;
    }

    /**
     * @return array<string, int|string>
     */
    private function buildRow(string $step, string $target, string $status, int $pending, int $orphans, int $ignored, int $total, string $notes): array
    {
        return [
            'Step' => $step,
            'Target' => $target,
            'Status' => $status,
            'Pending' => $pending,
            'Orphans' => $orphans,
            'Ignored' => $ignored,
            'Total' => $total,
            'Notes' => $notes,
        ];
    }

    private function resolveRowStatus(int $pending, int $orphans, int $ignored, int $unknown, int $total): string
    {
        if ($total === 0) {
            return 'empty';
        }

        if ($pending > 0 || $unknown > 0) {
            return 'blocking';
        }

        if ($orphans > 0 || $ignored > 0) {
            return 'warning';
        }

        return 'completed';
    }

    private function countWhereNotNull(string $table, string $column): int
    {
        return (int) DB::table($table)
            ->whereNotNull($column)
            ->count();
    }

    private function countWhereTypeAndIdNotNull(string $table, string $typeColumn, string $idColumn): int
    {
        return (int) DB::table($table)
            ->whereNotNull($typeColumn)
            ->whereNotNull($idColumn)
            ->count();
    }

    private function countWhereNotNullAndNull(string $table, string $column, string $shadowColumn): int
    {
        return (int) DB::table($table)
            ->whereNotNull($column)
            ->whereNull($shadowColumn)
            ->count();
    }

    private function countMissingMaps(string $table, string $column, string $tableColumn): int
    {
        return (int) DB::table($table.' as source')
            ->whereNotNull('source.'.$column)
            ->whereNotExists(function ($query) use ($column, $tableColumn): void {
                $query->selectRaw('1')
                    ->from(self::MAP_TABLE.' as map')
                    ->where('map.table_column', $tableColumn)
                    ->whereRaw('map.ulid = source.'.$this->quoteIdentifier($column).'::text');
            })
            ->count();
    }

    private function countReferencePending(string $table, string $column, string $shadowColumn, string $sourceTable, string $sourceColumn): int
    {
        return (int) DB::table($table.' as target')
            ->whereNotNull('target.'.$column)
            ->whereNull('target.'.$shadowColumn)
            ->whereExists(function ($query) use ($column, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw('source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($column).'::text');
            })
            ->count();
    }

    private function countReferenceOrphans(string $table, string $column, string $shadowColumn, string $sourceTable, string $sourceColumn): int
    {
        return (int) DB::table($table.' as target')
            ->whereNotNull('target.'.$column)
            ->whereNull('target.'.$shadowColumn)
            ->whereNotExists(function ($query) use ($column, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw('source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($column).'::text');
            })
            ->count();
    }

    private function countMorphRowsByType(string $table, string $typeColumn, string $idColumn, string $shadowColumn, string $morphType): int
    {
        return (int) DB::table($table)
            ->where($typeColumn, $morphType)
            ->whereNotNull($typeColumn)
            ->whereNotNull($idColumn)
            ->whereNull($shadowColumn)
            ->count();
    }

    private function countMorphPending(string $table, string $typeColumn, string $idColumn, string $shadowColumn, string $morphType, string $sourceTable, string $sourceColumn): int
    {
        return (int) DB::table($table.' as target')
            ->where('target.'.$typeColumn, $morphType)
            ->whereNotNull('target.'.$typeColumn)
            ->whereNotNull('target.'.$idColumn)
            ->whereNull('target.'.$shadowColumn)
            ->whereExists(function ($query) use ($idColumn, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw('source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($idColumn).'::text');
            })
            ->count();
    }

    private function countMorphOrphans(string $table, string $typeColumn, string $idColumn, string $shadowColumn, string $morphType, string $sourceTable, string $sourceColumn): int
    {
        return (int) DB::table($table.' as target')
            ->where('target.'.$typeColumn, $morphType)
            ->whereNotNull('target.'.$typeColumn)
            ->whereNotNull('target.'.$idColumn)
            ->whereNull('target.'.$shadowColumn)
            ->whereNotExists(function ($query) use ($idColumn, $sourceColumn, $sourceTable): void {
                $query->selectRaw('1')
                    ->from($sourceTable.' as source_model')
                    ->whereRaw('source_model.'.$this->quoteIdentifier($sourceColumn).'::text = target.'.$this->quoteIdentifier($idColumn).'::text');
            })
            ->count();
    }

    /**
     * @return array{kind: string, source_table_column?: string}
     */
    private function resolveMorphType(string $tableColumn, string $morphType): array
    {
        $sourceTableColumns = UlidUuidMigrationPlan::sourceTablesForPolymorphic($tableColumn);
        $normalizedMorphType = mb_strtolower(mb_trim($morphType));

        if (array_key_exists($normalizedMorphType, $sourceTableColumns)) {
            return [
                'kind' => 'source',
                'source_table_column' => $sourceTableColumns[$normalizedMorphType],
            ];
        }

        $alias = array_search($morphType, Relation::morphMap(), true);

        if (is_string($alias)) {
            $normalizedAlias = mb_strtolower($alias);

            if (array_key_exists($normalizedAlias, $sourceTableColumns)) {
                return [
                    'kind' => 'source',
                    'source_table_column' => $sourceTableColumns[$normalizedAlias],
                ];
            }
        }

        if (str_contains($morphType, '\\')) {
            $derivedAlias = Str::snake(class_basename($morphType));

            if (array_key_exists($derivedAlias, $sourceTableColumns)) {
                return [
                    'kind' => 'source',
                    'source_table_column' => $sourceTableColumns[$derivedAlias],
                ];
            }
        }

        $modelClass = $this->modelClassForMorphType($morphType, $normalizedMorphType);

        if ($modelClass === null) {
            return ['kind' => 'unknown'];
        }

        /** @var Model $model */
        $model = new $modelClass();
        $modelTable = $model->getTable();
        $modelKeyName = $model->getKeyName();

        if (! Schema::hasTable($modelTable) || ! Schema::hasColumn($modelTable, $modelKeyName)) {
            return ['kind' => 'unknown'];
        }

        $columnInfo = $this->columnInfo($modelTable, $modelKeyName);

        if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
            return ['kind' => 'ignored'];
        }

        $dynamicSourceTableColumn = $modelTable.'.'.$modelKeyName;

        if (UlidUuidMigrationPlan::isSupportedIdentityTableColumn($dynamicSourceTableColumn)) {
            return [
                'kind' => 'source',
                'source_table_column' => $dynamicSourceTableColumn,
            ];
        }

        return ['kind' => 'unknown'];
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

    /**
     * @param  list<string>  $values
     */
    private function summarizeValues(array $values, int $limit = 3): string
    {
        $uniqueValues = array_values(array_unique($values));
        $visibleValues = array_slice($uniqueValues, 0, $limit);

        if (count($uniqueValues) <= $limit) {
            return implode(', ', $visibleValues);
        }

        return implode(', ', $visibleValues).', …';
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }
}
