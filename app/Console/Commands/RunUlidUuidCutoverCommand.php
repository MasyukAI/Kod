<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationPlan;
use App\Support\UlidUuidMigrationReadiness;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

final class RunUlidUuidCutoverCommand extends Command
{
    private const string MAP_TABLE = 'ulid_to_uuid';

    private const array SAFE_WARNING_TARGETS = [
        'backfill-polymorphic:audits.auditable',
    ];

    private const array ACTION_ASSET_DISKS = [
        'cloud',
        'public',
    ];

    private const array TEXT_COLUMNS_TO_REWRITE = [
        ['actions', 'message', 'jsonb'],
        ['audits', 'new_values', 'json'],
        ['audits', 'old_values', 'json'],
        ['cache', 'value', 'text'],
        ['cart_storage', 'cart_data', 'text'],
        ['deleted_models', 'values', 'json'],
        ['failed_jobs', 'payload', 'text'],
        ['hub_zones', 'footer', 'jsonb'],
        ['hub_zones', 'header', 'jsonb'],
        ['hub_zones', 'layout_options', 'jsonb'],
        ['hub_zones', 'styles', 'jsonb'],
        ['job_batches', 'options', 'text'],
        ['jobs', 'payload', 'text'],
        ['kod_logs', 'message', 'jsonb'],
        ['kod_logs_old', 'message', 'jsonb'],
        ['media', 'custom_properties', 'json'],
        ['media', 'generated_conversions', 'json'],
        ['media', 'manipulations', 'json'],
        ['media', 'responsive_images', 'json'],
        ['settings', 'payload', 'json'],
    ];

    protected $signature = 'ids:run-cutover
        {--skip-storage : Skip moving action and media storage directories during the cutover}';

    protected $description = 'Execute the final staged ULID-to-UUID cutover.';

    public function handle(): int
    {
        $constraints = [];
        $indexes = [];
        $constraintsDropped = false;
        $indexesDropped = false;

        try {
            $report = app(UlidUuidMigrationReadiness::class)->analyze();
            $rows = $report['rows'];

            if ($rows === []) {
                $this->info('No applicable staged ULID → UUID cutover work was found for the current schema.');

                return self::SUCCESS;
            }

            $blockingRows = array_values(array_filter($rows, static fn (array $row): bool => $row['Status'] === 'blocking'));
            $disallowedWarningRows = array_values(array_filter(
                $rows,
                fn (array $row): bool => $row['Status'] === 'warning' && ! $this->isSafeWarningRow($row),
            ));

            if ($blockingRows !== [] || $disallowedWarningRows !== []) {
                $this->table(
                    ['Step', 'Target', 'Status', 'Pending', 'Orphans', 'Ignored', 'Notes'],
                    array_map(
                        static fn (array $row): array => [
                            'Step' => $row['Step'],
                            'Target' => $row['Target'],
                            'Status' => $row['Status'],
                            'Pending' => $row['Pending'],
                            'Orphans' => $row['Orphans'],
                            'Ignored' => $row['Ignored'],
                            'Notes' => $row['Notes'],
                        ],
                        [...$blockingRows, ...$disallowedWarningRows],
                    ),
                );

                $this->error('Cutover requires a clean readiness report apart from the supported [audits.auditable] warning.');

                return self::FAILURE;
            }

            if ($report['warnings'] > 0) {
                $this->warn('Proceeding with the supported [audits.auditable] warning.');
            }

            $affectedTables = $this->affectedTables();
            $constraints = $this->constraintsForTables($affectedTables);
            $indexes = $this->indexesForTables($affectedTables);

            $this->dropIndexes($indexes);
            $indexesDropped = true;

            $this->dropConstraints($constraints);
            $constraintsDropped = true;

            $rewrittenPayloadColumns = $this->rewriteKnownTextColumns();
            $rewrittenDeletedModelKeys = $this->rewriteDeletedModelKeys();
            $movedActionDirectories = 0;
            $movedMediaDirectories = 0;

            if (! (bool) $this->option('skip-storage')) {
                $movedActionDirectories = $this->moveActionAssetDirectories();
                $movedMediaDirectories = $this->moveMediaDirectories();
            }

            $swappedColumns = 0;

            foreach (UlidUuidMigrationPlan::identityTableColumns() as $tableColumn) {
                $swappedColumns += $this->swapIdentityColumn($tableColumn);
            }

            foreach (array_keys(UlidUuidMigrationPlan::directReferenceTableColumns()) as $tableColumn) {
                $swappedColumns += $this->swapReferenceColumn($tableColumn);
            }

            foreach (array_keys(UlidUuidMigrationPlan::polymorphicTableColumns()) as $tableColumn) {
                $swappedColumns += $tableColumn === 'audits.auditable'
                    ? $this->finalizeAuditsAuditableColumn()
                    : $this->swapPolymorphicColumn($tableColumn);
            }

            $swappedColumns += $this->convertPersonalAccessTokenMorph();

            $this->restoreConstraints($constraints);
            $constraintsDropped = false;

            $this->restoreIndexes($indexes);
            $indexesDropped = false;

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $this->info(
                'ULID → UUID cutover complete. '
                ."Swapped {$swappedColumns} column(s), "
                ."rewrote {$rewrittenPayloadColumns} payload column(s), "
                ."rewrote {$rewrittenDeletedModelKeys} deleted model key(s), "
                ."moved {$movedActionDirectories} action directory move(s), and "
                ."{$movedMediaDirectories} media directory move(s)."
            );

            return self::SUCCESS;
        } catch (Throwable $throwable) {
            $restoreErrors = [];

            if ($constraintsDropped) {
                try {
                    $this->restoreConstraints($constraints);
                } catch (Throwable $restoreThrowable) {
                    $restoreErrors[] = 'constraints: '.$restoreThrowable->getMessage();
                }
            }

            if ($indexesDropped) {
                try {
                    $this->restoreIndexes($indexes);
                } catch (Throwable $restoreThrowable) {
                    $restoreErrors[] = 'indexes: '.$restoreThrowable->getMessage();
                }
            }

            $message = $throwable->getMessage();

            if ($restoreErrors !== []) {
                $message .= ' Automatic restore encountered errors: '.implode(' | ', $restoreErrors);
            }

            $this->error($message);

            return self::FAILURE;
        }
    }

    private function isSafeWarningRow(array $row): bool
    {
        return in_array($this->rowKey($row), self::SAFE_WARNING_TARGETS, true);
    }

    private function rowKey(array $row): string
    {
        return $row['Step'].':'.$row['Target'];
    }

    /**
     * @return list<string>
     */
    private function affectedTables(): array
    {
        $tables = collect(UlidUuidMigrationPlan::identityTableColumns())
            ->merge(array_keys(UlidUuidMigrationPlan::directReferenceTableColumns()))
            ->merge(array_keys(UlidUuidMigrationPlan::polymorphicTableColumns()))
            ->map(static fn (string $tableColumn): string => UlidUuidMigrationPlan::parseTableColumn($tableColumn)['table'])
            ->unique()
            ->sort()
            ->values()
            ->all();

        return $tables;
    }

    private function swapIdentityColumn(string $tableColumn): int
    {
        ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);

        return $this->swapUuidShadowColumn($table, $column, UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn));
    }

    private function swapReferenceColumn(string $tableColumn): int
    {
        ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);

        return $this->swapUuidShadowColumn($table, $column, UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn));
    }

    private function swapPolymorphicColumn(string $tableColumn): int
    {
        ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
        $idColumn = UlidUuidMigrationPlan::polymorphicIdColumnForTableColumn($tableColumn);
        $shadowColumn = UlidUuidMigrationPlan::polymorphicShadowColumnForTableColumn($tableColumn);

        return $this->swapUuidShadowColumn($table, $idColumn, $shadowColumn);
    }

    private function swapUuidShadowColumn(string $table, string $column, string $shadowColumn): int
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return 0;
        }

        $columnInfo = $this->columnInfo($table, $column);

        if ($columnInfo === null) {
            return 0;
        }

        if ($this->isUuidColumn($columnInfo)) {
            return 0;
        }

        throw_unless(
            $this->isLegacyUlidColumn($columnInfo),
            RuntimeException::class,
            "Unexpected type for [{$table}.{$column}] during cutover.",
        );

        throw_unless(
            Schema::hasColumn($table, $shadowColumn),
            RuntimeException::class,
            "Missing shadow column [{$table}.{$shadowColumn}] during cutover.",
        );

        $shadowInfo = $this->columnInfo($table, $shadowColumn);

        throw_unless(
            $shadowInfo !== null && $this->isUuidColumn($shadowInfo),
            RuntimeException::class,
            "Shadow column [{$table}.{$shadowColumn}] must be a UUID column.",
        );

        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' DROP COLUMN '.$this->quoteIdentifier($column));
        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' RENAME COLUMN '.$this->quoteIdentifier($shadowColumn).' TO '.$this->quoteIdentifier($column));

        if ($columnInfo->is_nullable === 'NO') {
            DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' ALTER COLUMN '.$this->quoteIdentifier($column).' SET NOT NULL');
        }

        return 1;
    }

    private function finalizeAuditsAuditableColumn(): int
    {
        if (! Schema::hasTable('audits') || ! Schema::hasColumn('audits', 'auditable_id')) {
            return 0;
        }

        $columnInfo = $this->columnInfo('audits', 'auditable_id');

        if ($columnInfo === null) {
            return 0;
        }

        $shadowExists = Schema::hasColumn('audits', 'auditable_id_uuid');

        if ($this->isTextCompatibleColumn($columnInfo) && ! $shadowExists) {
            return 0;
        }

        throw_unless($shadowExists, RuntimeException::class, 'Missing [audits.auditable_id_uuid] shadow column during cutover.');

        $shadowInfo = $this->columnInfo('audits', 'auditable_id_uuid');

        throw_unless(
            $shadowInfo !== null && $this->isUuidColumn($shadowInfo),
            RuntimeException::class,
            'The [audits.auditable_id_uuid] shadow column must be a UUID column.',
        );

        if ($this->isLegacyUlidColumn($columnInfo) || $this->isUuidColumn($columnInfo)) {
            DB::statement('ALTER TABLE audits ALTER COLUMN auditable_id TYPE character varying(255) USING auditable_id::character varying(255)');
        } elseif (! $this->isTextCompatibleColumn($columnInfo)) {
            throw new RuntimeException('Unexpected type for [audits.auditable_id] during cutover.');
        }

        DB::statement('UPDATE audits SET auditable_id = auditable_id_uuid::text WHERE auditable_id_uuid IS NOT NULL');
        DB::statement('ALTER TABLE audits DROP COLUMN auditable_id_uuid');

        return 1;
    }

    private function convertPersonalAccessTokenMorph(): int
    {
        if (! Schema::hasTable('personal_access_tokens') || ! Schema::hasColumn('personal_access_tokens', 'tokenable_id')) {
            return 0;
        }

        $columnInfo = $this->columnInfo('personal_access_tokens', 'tokenable_id');

        if ($columnInfo === null || $this->isUuidColumn($columnInfo)) {
            return 0;
        }

        $rowCount = (int) DB::table('personal_access_tokens')->count();

        throw_if(
            $rowCount > 0,
            RuntimeException::class,
            'personal_access_tokens.tokenable_id is not UUID-backed, and existing token rows prevent a safe automatic cutover.',
        );

        DB::statement('ALTER TABLE personal_access_tokens DROP COLUMN tokenable_id');
        DB::statement('ALTER TABLE personal_access_tokens ADD COLUMN tokenable_id uuid NOT NULL');

        return 1;
    }

    private function rewriteKnownTextColumns(): int
    {
        $this->createTextRewriteFunction();

        $rewrittenColumns = 0;

        foreach (self::TEXT_COLUMNS_TO_REWRITE as [$table, $column, $cast]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            $columnSql = $this->quoteIdentifier($column);
            $sourceExpression = in_array($cast, ['json', 'jsonb'], true) ? $columnSql.'::text' : $columnSql;
            $rewrittenExpression = 'pg_temp.rewrite_ulid_references('.$sourceExpression.')';

            if (in_array($cast, ['json', 'jsonb'], true)) {
                $rewrittenExpression .= '::'.$cast;
            }

            DB::statement(
                'UPDATE '.$this->quoteIdentifier($table).'
                SET '.$columnSql.' = '.$rewrittenExpression.'
                WHERE '.$columnSql.' IS NOT NULL
                  AND '.$sourceExpression.' ~ ?',
                ['[0-9A-Za-z]{26}'],
            );

            $rewrittenColumns++;
        }

        return $rewrittenColumns;
    }

    private function createTextRewriteFunction(): void
    {
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION pg_temp.rewrite_ulid_references(input text)
            RETURNS text
            LANGUAGE plpgsql
            AS $function$
            DECLARE
                matched_token text;
                replacement text;
                rewritten text := input;
            BEGIN
                IF input IS NULL THEN
                    RETURN NULL;
                END IF;

                FOR matched_token IN
                    SELECT DISTINCT match[1]
                    FROM regexp_matches(input, '([0-9A-Za-z]{26})', 'g') AS match
                LOOP
                    SELECT map.uuid::text
                    INTO replacement
                    FROM ulid_to_uuid AS map
                    WHERE map.ulid = matched_token
                    ORDER BY map.table_column
                    LIMIT 1;

                    IF replacement IS NOT NULL THEN
                        rewritten := replace(rewritten, matched_token, replacement);
                    END IF;
                END LOOP;

                RETURN rewritten;
            END;
            $function$;
            SQL);
    }

    private function rewriteDeletedModelKeys(): int
    {
        if (! Schema::hasTable('deleted_models')
            || ! Schema::hasColumn('deleted_models', 'model')
            || ! Schema::hasColumn('deleted_models', 'key')) {
            return 0;
        }

        $updatedRows = 0;
        $storedModels = DB::table('deleted_models')
            ->whereNotNull('model')
            ->distinct()
            ->pluck('model')
            ->map(static fn (mixed $model): string => (string) $model)
            ->all();

        foreach ($storedModels as $storedModel) {
            $sourceTableColumn = $this->resolveMorphSourceTableColumn('audits.auditable', $storedModel);

            if ($sourceTableColumn === null) {
                continue;
            }

            $updatedRows += DB::affectingStatement(
                'UPDATE deleted_models AS deleted
                SET key = map.uuid::text
                FROM '.self::MAP_TABLE.' AS map
                WHERE map.table_column = ?
                  AND deleted.model = ?
                  AND deleted.key::text = map.ulid',
                [$sourceTableColumn, $storedModel],
            );
        }

        return $updatedRows;
    }

    private function moveActionAssetDirectories(): int
    {
        if (! Schema::hasTable(self::MAP_TABLE)) {
            return 0;
        }

        $moves = 0;

        DB::table(self::MAP_TABLE)
            ->where('table_column', 'actions.id')
            ->orderBy('ulid')
            ->each(function (object $row) use (&$moves): void {
                foreach (self::ACTION_ASSET_DISKS as $diskName) {
                    if ($this->moveDiskDirectory($diskName, 'actions/'.$row->ulid, 'actions/'.$row->uuid)) {
                        $moves++;
                    }
                }
            });

        return $moves;
    }

    private function moveMediaDirectories(): int
    {
        if (! Schema::hasTable('media')) {
            return 0;
        }

        $moves = 0;

        DB::table('media')
            ->select(['id', 'disk', 'collection_name', 'model_type', 'model_id'])
            ->orderBy('id')
            ->each(function (object $media) use (&$moves): void {
                $newMediaId = $this->mappedUuid('media.id', (string) $media->id);

                if ($newMediaId === null) {
                    return;
                }

                $paths = $this->mediaPaths($media, $newMediaId);

                if ($paths === null) {
                    return;
                }

                [$oldPath, $newPath] = $paths;

                if ($this->moveDiskDirectory((string) $media->disk, $oldPath, $newPath)) {
                    $moves++;
                }
            });

        return $moves;
    }

    /**
     * @return array{0: string, 1: string}|null
     */
    private function mediaPaths(object $media, string $newMediaId): ?array
    {
        $collectionName = (string) $media->collection_name;
        $oldModelId = (string) $media->model_id;
        $sourceTableColumn = $this->resolveMorphSourceTableColumn('media.model', (string) $media->model_type);
        $targetTable = $sourceTableColumn === null ? null : UlidUuidMigrationPlan::parseTableColumn($sourceTableColumn)['table'];

        if ($collectionName === 'qr-logos') {
            return null;
        }

        if (in_array($collectionName, ['hub-logos-light', 'hub-logos-dark'], true) && $targetTable === 'kods') {
            $newModelId = $this->mappedUuid('kods.id', $oldModelId);

            return $newModelId === null ? null : ["kods/{$oldModelId}/hub-logos", "kods/{$newModelId}/hub-logos"];
        }

        if (in_array($collectionName, ['kod-qr-logos', 'hub-qr-logos'], true) && $targetTable === 'qrs') {
            $newModelId = $this->mappedUuid('qrs.id', $oldModelId);

            return $newModelId === null ? null : ["kods/{$oldModelId}/{$collectionName}", "kods/{$newModelId}/{$collectionName}"];
        }

        return [$this->prefixedMediaPath((string) $media->id), $this->prefixedMediaPath($newMediaId)];
    }

    private function moveDiskDirectory(string $diskName, string $oldDirectory, string $newDirectory): bool
    {
        if ($oldDirectory === $newDirectory || config("filesystems.disks.{$diskName}") === null) {
            return false;
        }

        $disk = Storage::disk($diskName);

        try {
            $files = $disk->allFiles($oldDirectory);
        } catch (Throwable $throwable) {
            throw new RuntimeException("Failed to inspect {$diskName}:{$oldDirectory}.", previous: $throwable);
        }

        if ($files === []) {
            return false;
        }

        foreach ($files as $file) {
            $newFile = preg_replace(
                '#^'.preg_quote(mb_rtrim($oldDirectory, '/'), '#').'/?#',
                mb_rtrim($newDirectory, '/').'/',
                $file,
                1,
            );

            throw_unless(is_string($newFile), RuntimeException::class, "Failed to derive the destination path for {$diskName}:{$file}.");
            throw_unless($disk->copy($file, $newFile), RuntimeException::class, "Failed to copy {$diskName}:{$file} to {$newFile}.");
        }

        $disk->delete($files);
        $disk->deleteDirectory($oldDirectory);

        return true;
    }

    private function mappedUuid(string $tableColumn, string $ulid): ?string
    {
        $uuid = DB::table(self::MAP_TABLE)
            ->where('table_column', $tableColumn)
            ->where('ulid', $ulid)
            ->value('uuid');

        return $uuid === null ? null : (string) $uuid;
    }

    private function prefixedMediaPath(string $mediaId): string
    {
        $prefix = mb_trim((string) config('media-library.prefix', ''), '/');

        return $prefix !== '' ? $prefix.'/'.$mediaId : $mediaId;
    }

    private function isTextCompatibleColumn(object $columnInfo): bool
    {
        return ($columnInfo->data_type === 'text')
            || (in_array($columnInfo->data_type, ['character', 'character varying'], true)
                && (int) ($columnInfo->character_maximum_length ?? 0) !== 26);
    }

    private function columnInfo(string $table, string $column): ?object
    {
        $columns = DB::select(
            'SELECT data_type, character_maximum_length, is_nullable
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = ?
              AND column_name = ?
            LIMIT 1',
            [$table, $column],
        );

        return $columns[0] ?? null;
    }

    private function isUuidColumn(object $columnInfo): bool
    {
        return $columnInfo->data_type === 'uuid';
    }

    private function isLegacyUlidColumn(object $columnInfo): bool
    {
        return in_array($columnInfo->data_type, ['character', 'character varying'], true)
            && (int) ($columnInfo->character_maximum_length ?? 0) === 26;
    }

    private function resolveMorphSourceTableColumn(string $tableColumn, string $morphType): ?string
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

        if ($modelClass === null) {
            return null;
        }

        /** @var Model $model */
        $model = new $modelClass();
        $modelTable = $model->getTable();
        $modelKeyName = $model->getKeyName();

        if (! Schema::hasTable($modelTable) || ! Schema::hasColumn($modelTable, $modelKeyName)) {
            return null;
        }

        $columnInfo = $this->columnInfo($modelTable, $modelKeyName);

        if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
            return null;
        }

        $dynamicSourceTableColumn = $modelTable.'.'.$modelKeyName;

        return UlidUuidMigrationPlan::isSupportedIdentityTableColumn($dynamicSourceTableColumn)
            ? $dynamicSourceTableColumn
            : null;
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

    /**
     * @param  list<string>  $tables
     * @return list<object>
     */
    private function constraintsForTables(array $tables): array
    {
        if ($tables === []) {
            return [];
        }

        $placeholders = $this->placeholders($tables);

        return DB::select(
            'SELECT
                rel.relname AS table_name,
                con.conname AS name,
                con.contype AS type,
                pg_get_constraintdef(con.oid) AS definition
            FROM pg_constraint con
            JOIN pg_class rel ON rel.oid = con.conrelid
            JOIN pg_namespace nsp ON nsp.oid = rel.relnamespace
            WHERE nsp.nspname = current_schema()
              AND rel.relname IN ('.$placeholders.')
            ORDER BY rel.relname, con.conname',
            $tables,
        );
    }

    /**
     * @param  list<string>  $tables
     * @return list<object>
     */
    private function indexesForTables(array $tables): array
    {
        if ($tables === []) {
            return [];
        }

        $placeholders = $this->placeholders($tables);

        return DB::select(
            'SELECT
                tbl.relname AS table_name,
                idx.relname AS index_name,
                pg_get_indexdef(idx.oid) AS definition
            FROM pg_index index_info
            JOIN pg_class idx ON idx.oid = index_info.indexrelid
            JOIN pg_class tbl ON tbl.oid = index_info.indrelid
            JOIN pg_namespace nsp ON nsp.oid = tbl.relnamespace
            WHERE nsp.nspname = current_schema()
              AND tbl.relname IN ('.$placeholders.')
              AND index_info.indisprimary = false
              AND NOT EXISTS (
                  SELECT 1
                  FROM pg_constraint con
                  WHERE con.conindid = index_info.indexrelid
              )
            ORDER BY tbl.relname, idx.relname',
            $tables,
        );
    }

    /**
     * @param  list<object>  $constraints
     */
    private function dropConstraints(array $constraints): void
    {
        collect($constraints)
            ->sortBy(fn (object $constraint): int => $constraint->type === 'f' ? 0 : 1)
            ->each(function (object $constraint): void {
                DB::statement(
                    'ALTER TABLE '.$this->quoteIdentifier($constraint->table_name)
                    .' DROP CONSTRAINT IF EXISTS '.$this->quoteIdentifier($constraint->name)
                );
            });
    }

    /**
     * @param  list<object>  $constraints
     */
    private function restoreConstraints(array $constraints): void
    {
        collect($constraints)
            ->sortBy(fn (object $constraint): int => $constraint->type === 'f' ? 1 : 0)
            ->each(function (object $constraint): void {
                DB::statement(
                    'ALTER TABLE '.$this->quoteIdentifier($constraint->table_name)
                    .' ADD CONSTRAINT '.$this->quoteIdentifier($constraint->name)
                    .' '.$constraint->definition
                );
            });
    }

    /**
     * @param  list<object>  $indexes
     */
    private function dropIndexes(array $indexes): void
    {
        foreach ($indexes as $index) {
            DB::statement('DROP INDEX IF EXISTS '.$this->quoteIdentifier($index->index_name));
        }
    }

    /**
     * @param  list<object>  $indexes
     */
    private function restoreIndexes(array $indexes): void
    {
        foreach ($indexes as $index) {
            DB::statement($index->definition);
        }
    }

    private function placeholders(array $values): string
    {
        return implode(', ', array_fill(0, count($values), '?'));
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }
}
