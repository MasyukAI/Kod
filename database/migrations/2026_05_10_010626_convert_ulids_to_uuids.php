<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const string MAP_TABLE = 'ulid_uuid_map';

    private const int MAP_CHUNK_SIZE = 10000;

    private const string ULID_PATTERN = '[0-9A-Za-z]{26}';

    private const string ULID_CAPTURE_PATTERN = '([0-9A-Za-z]{26})';

    private const array IDENTITY_COLUMNS = [
        'actions' => 'id',
        'companies' => 'id',
        'company_invitations' => 'id',
        'company_user' => 'id',
        'connected_accounts' => 'id',
        'earn_commissions' => 'id',
        'earn_payments' => 'id',
        'earn_referrals' => 'id',
        'earners' => 'id',
        'hubs' => 'id',
        'kod_log_sessions' => 'id',
        'kod_logs' => 'id',
        'kod_logs_old' => 'id',
        'kods' => 'id',
        'media' => 'id',
        'ocr_logs' => 'id',
        'permissions' => 'id',
        'personal_access_tokens' => 'id',
        'qrs' => 'id',
        'roles' => 'id',
        'user_payment_methods' => 'id',
        'users' => 'id',
    ];

    private const array DIRECT_REFERENCE_COLUMNS = [
        ['actions', 'kod_id', 'kods'],
        ['companies', 'user_id', 'users'],
        ['company_invitations', 'company_id', 'companies'],
        ['company_user', 'company_id', 'companies'],
        ['company_user', 'user_id', 'users'],
        ['connected_accounts', 'user_id', 'users'],
        ['earn_commissions', 'payment_id', 'earn_payments'],
        ['earn_commissions', 'referral_id', 'earn_referrals'],
        ['earn_commissions', 'user_id', 'users'],
        ['earn_payments', 'payment_method_id', 'user_payment_methods'],
        ['earn_payments', 'user_id', 'users'],
        ['earn_referrals', 'first_kod_id', 'kods'],
        ['earn_referrals', 'last_kod_id', 'kods'],
        ['earn_referrals', 'referred_user_id', 'users'],
        ['earners', 'kod_id', 'kods'],
        ['hub_zones', 'kod_id', 'kods'],
        ['hubs', 'kod_id', 'kods'],
        ['hubs', 'sub_id', 'kods'],
        ['kod_log_sessions', 'user_id', 'users'],
        ['kod_logs', 'action_id', 'actions'],
        ['kod_logs', 'first_kod_id', 'kods'],
        ['kod_logs', 'kod_id', 'kods'],
        ['kod_logs', 'last_kod_id', 'kods'],
        ['kod_logs', 'session_id', 'kod_log_sessions'],
        ['kod_logs_old', 'first_kod_id', 'kods'],
        ['kod_logs_old', 'kod_id', 'kods'],
        ['kod_logs_old', 'last_kod_id', 'kods'],
        ['kod_logs_old', 'session_id', 'kod_log_sessions'],
        ['kods', 'company_id', 'companies'],
        ['kods', 'parent_id', 'kods'],
        ['kods', 'user_id', 'users'],
        ['model_has_permissions', 'permission_id', 'permissions'],
        ['model_has_permissions', 'team_id', 'companies'],
        ['model_has_roles', 'role_id', 'roles'],
        ['model_has_roles', 'team_id', 'companies'],
        ['ocr_logs', 'user_id', 'users'],
        ['pending_user_emails', 'user_id', 'users'],
        ['qrs', 'kod_id', 'kods'],
        ['qrs', 'qr_id', 'qrs'],
        ['reserved_kods', 'company_id', 'companies'],
        ['reserved_kods', 'user_id', 'users'],
        ['role_has_permissions', 'permission_id', 'permissions'],
        ['role_has_permissions', 'role_id', 'roles'],
        ['roles', 'team_id', 'companies'],
        ['user_payment_methods', 'user_id', 'users'],
        ['user_settings', 'user_id', 'users'],
        ['users', 'current_company_id', 'companies'],
        ['users', 'current_connected_account_id', 'connected_accounts'],
    ];

    private const array MORPH_COLUMNS = [
        ['audits', 'auditable_type', 'auditable_id'],
        ['audits', 'user_type', 'user_id'],
        ['earn_commissions', 'source_type', 'source_id'],
        ['media', 'model_type', 'model_id'],
        ['model_has_permissions', 'model_type', 'model_id'],
        ['model_has_roles', 'model_type', 'model_id'],
    ];

    private const array MORPH_TARGETS = [
        'actions' => ['action', App\Models\Action::class],
        'companies' => ['company', App\Models\Company::class],
        'company_invitations' => ['company_invitation', App\Models\CompanyInvitation::class],
        'company_user' => ['company_user', 'employeeship', App\Models\CompanyUser::class, App\Models\Employeeship::class],
        'connected_accounts' => ['connected_account', App\Models\ConnectedAccount::class],
        'earn_commissions' => ['earn_commission', App\Models\EarnCommission::class],
        'earn_payments' => ['earn_payment', App\Models\EarnPayment::class],
        'earn_referrals' => ['earn_referral', App\Models\EarnReferral::class],
        'earners' => ['earner', App\Models\Earner::class],
        'hub_zones' => ['hub_zone', App\Models\HubZone::class],
        'hubs' => ['hub', App\Models\Hub::class],
        'kod_log_sessions' => ['kod_log_session', App\Models\KodLogSession::class],
        'kod_logs' => ['kod_log', App\Models\KodLog::class],
        'kods' => ['kod', App\Models\Kod::class],
        'media' => ['media', App\Models\Media::class, Spatie\MediaLibrary\MediaCollections\Models\Media::class],
        'ocr_logs' => ['ocr_log', App\Models\OcrLog::class],
        'permissions' => ['permission', App\Models\Permission::class, Spatie\Permission\Models\Permission::class],
        'qrs' => ['qr', App\Models\Qr::class],
        'roles' => ['role', App\Models\Role::class, Spatie\Permission\Models\Role::class],
        'user_payment_methods' => ['user_payment_method', App\Models\UserPaymentMethod::class],
        'users' => ['user', App\Models\User::class],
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

    public function up(): void
    {
        throw_if(DB::connection()->getDriverName() !== 'pgsql', RuntimeException::class, 'The ULID to UUID migration is PostgreSQL-specific.');

        if (! $this->needsConversion()) {
            return;
        }

        $this->createMappingTable();
        $this->generateIdentityMap();
        $this->nullifyOrphanedDirectReferences();
        $this->pruneOrphanedMorphRows();
        $this->pruneOrphanedDeletedModelKeys();
        $this->validateAllMappings();

        $affectedTables = $this->existingAffectedTables();
        $constraints = $this->constraintsForTables($affectedTables);
        $indexes = $this->indexesForTables($affectedTables);

        $this->dropIndexes($indexes);
        $this->dropConstraints($constraints);

        $this->moveActionAssetDirectories();
        $this->moveMediaDirectories();
        $this->rewriteKnownTextColumns();
        $this->rewriteDeletedModelKeys();

        foreach (self::IDENTITY_COLUMNS as $table => $column) {
            $this->convertDirectColumn($table, $column, $table);
        }

        foreach (self::DIRECT_REFERENCE_COLUMNS as [$table, $column, $sourceTable]) {
            $this->convertDirectColumn($table, $column, $sourceTable);
        }

        foreach (self::MORPH_COLUMNS as [$table, $typeColumn, $idColumn]) {
            $this->convertMorphColumn($table, $typeColumn, $idColumn);
        }

        $this->convertPersonalAccessTokenMorph();

        $this->restoreConstraints($constraints);
        $this->restoreIndexes($indexes);
        $this->assertNoLegacyCharacterColumns();

        cache()->forget(config('permission.cache.key'));
    }

    public function down(): never
    {
        throw new RuntimeException('The ULID to UUID migration is irreversible.');
    }

    private function needsConversion(): bool
    {
        foreach ($this->directColumns() as [$table, $column]) {
            $info = $this->columnInfo($table, $column);

            if ($info !== null && ! $this->isUuidColumn($info)) {
                return true;
            }
        }

        foreach (self::MORPH_COLUMNS as [$table, , $idColumn]) {
            $info = $this->columnInfo($table, $idColumn);

            if ($info !== null && ! $this->isUuidColumn($info)) {
                return true;
            }
        }

        $tokenableInfo = $this->columnInfo('personal_access_tokens', 'tokenable_id');

        return $tokenableInfo !== null && ! $this->isUuidColumn($tokenableInfo);
    }

    private function createMappingTable(): void
    {
        DB::statement('DROP TABLE IF EXISTS '.$this->quoteIdentifier(self::MAP_TABLE));
        DB::statement('
            CREATE TEMPORARY TABLE '.$this->quoteIdentifier(self::MAP_TABLE).' (
                source_table text NOT NULL,
                old_id text NOT NULL,
                new_id uuid NOT NULL,
                PRIMARY KEY (source_table, old_id),
                UNIQUE (source_table, new_id)
            ) ON COMMIT DROP
        ');
        DB::statement('CREATE INDEX '.$this->quoteIdentifier(self::MAP_TABLE.'_old_id_index').' ON '.$this->quoteIdentifier(self::MAP_TABLE).' (old_id)');
    }

    private function generateIdentityMap(): void
    {
        foreach (self::IDENTITY_COLUMNS as $table => $identityColumn) {
            $info = $this->columnInfo($table, $identityColumn);
            if ($info === null) {
                continue;
            }
            if (! $this->isLegacyUlidColumn($info)) {
                continue;
            }

            DB::table($table)
                ->select($identityColumn)
                ->whereNotNull($identityColumn)
                ->orderBy($identityColumn)
                ->chunk(1000, function (Collection $rows) use ($table, $identityColumn): void {
                    $records = [];

                    foreach ($rows as $row) {
                        $records[] = [
                            'source_table' => $table,
                            'old_id' => (string) $row->{$identityColumn},
                            'new_id' => (string) Str::uuid7(),
                        ];
                    }

                    if ($records !== []) {
                        DB::table(self::MAP_TABLE)->insert($records);
                    }
                });
        }
    }

    /**
     * NULL out any FK reference values that point to rows which no longer exist
     * in the source table and therefore have no entry in the identity map.
     * This handles orphaned references (e.g. kod_logs.action_id pointing to a
     * deleted action) that would otherwise cause validation to abort.
     */
    private function nullifyOrphanedDirectReferences(): void
    {
        foreach (self::DIRECT_REFERENCE_COLUMNS as [$table, $column, $sourceTable]) {
            $info = $this->columnInfo($table, $column);

            if ($info === null || $this->isUuidColumn($info)) {
                continue;
            }

            if (! $this->isLegacyUlidColumn($info)) {
                continue;
            }

            // A nullable column can have orphaned FKs; non-nullable columns
            // that are truly orphaned represent data integrity bugs that the
            // caller should fix manually rather than silently discarding.
            if ($info->is_nullable !== 'YES') {
                continue;
            }

            DB::statement('
                UPDATE '.$this->quoteIdentifier($table).' AS target
                SET '.$this->quoteIdentifier($column).' = NULL
                WHERE target.'.$this->quoteIdentifier($column).' IS NOT NULL
                  AND NOT EXISTS (
                      SELECT 1
                      FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                      WHERE map.source_table = ?
                        AND map.old_id = target.'.$this->quoteIdentifier($column).'::text
                  )
            ', [$sourceTable]);
        }
    }

    /**
     * Delete or NULL out morph rows whose type string is not in MORPH_TARGETS.
     * These are orphaned records (referencing removed/renamed models) that
     * cannot be mapped and would cause validation to abort.
     * - If the id column is nullable  → NULL out both type and id columns.
     * - If the id column is NOT NULL  → delete the rows entirely.
     */
    private function pruneOrphanedMorphRows(): void
    {
        $allAliases = $this->allMorphAliases();

        foreach (self::MORPH_COLUMNS as [$table, $typeColumn, $idColumn]) {
            $info = $this->columnInfo($table, $idColumn);

            if ($info === null || $this->isUuidColumn($info)) {
                continue;
            }

            if (! $this->isLegacyUlidColumn($info)) {
                continue;
            }

            $inList = $this->placeholders($allAliases);
            $nullable = $info->is_nullable === 'YES';

            // Phase 1: unknown type string — the class no longer exists at all.
            if ($nullable) {
                DB::statement('
                    UPDATE '.$this->quoteIdentifier($table).'
                    SET '.$this->quoteIdentifier($typeColumn).' = NULL,
                        '.$this->quoteIdentifier($idColumn).' = NULL
                    WHERE '.$this->quoteIdentifier($idColumn).' IS NOT NULL
                      AND (
                          '.$this->quoteIdentifier($typeColumn).' IS NULL
                          OR lower('.$this->quoteIdentifier($typeColumn).') NOT IN ('.$inList.')
                      )
                ', $allAliases);
            } else {
                DB::statement('
                    DELETE FROM '.$this->quoteIdentifier($table).'
                    WHERE '.$this->quoteIdentifier($idColumn).' IS NOT NULL
                      AND (
                          '.$this->quoteIdentifier($typeColumn).' IS NULL
                          OR lower('.$this->quoteIdentifier($typeColumn).') NOT IN ('.$inList.')
                      )
                ', $allAliases);
            }

            // Phase 2: known type, but the referenced row was deleted and is
            // therefore absent from the identity map. Same NULL/delete strategy.
            foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
                $aliases = $this->normalizedAliases($aliases);
                $sourceInList = $this->placeholders($aliases);

                if ($nullable) {
                    DB::statement('
                        UPDATE '.$this->quoteIdentifier($table).' AS target
                        SET '.$this->quoteIdentifier($typeColumn).' = NULL,
                            '.$this->quoteIdentifier($idColumn).' = NULL
                        WHERE target.'.$this->quoteIdentifier($idColumn).' IS NOT NULL
                          AND lower(target.'.$this->quoteIdentifier($typeColumn).') IN ('.$sourceInList.')
                          AND NOT EXISTS (
                              SELECT 1
                              FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                              WHERE map.source_table = ?
                                AND map.old_id = target.'.$this->quoteIdentifier($idColumn).'::text
                          )
                    ', [...$aliases, $sourceTable]);
                } else {
                    DB::statement('
                        DELETE FROM '.$this->quoteIdentifier($table).' AS target
                        WHERE target.'.$this->quoteIdentifier($idColumn).' IS NOT NULL
                          AND lower(target.'.$this->quoteIdentifier($typeColumn).') IN ('.$sourceInList.')
                          AND NOT EXISTS (
                              SELECT 1
                              FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                              WHERE map.source_table = ?
                                AND map.old_id = target.'.$this->quoteIdentifier($idColumn).'::text
                          )
                    ', [...$aliases, $sourceTable]);
                }
            }
        }
    }

    /**
     * Remove deleted_models rows that would fail validation:
     * - rows whose model type is not a known alias (removed class)
     * - rows whose key (ULID) has no entry in the identity map (deleted source row)
     */
    private function pruneOrphanedDeletedModelKeys(): void
    {
        if (! $this->tableExists('deleted_models') || ! $this->columnInfo('deleted_models', 'model') || ! $this->columnInfo('deleted_models', 'key')) {
            return;
        }

        $allAliases = $this->allMorphAliases();

        // Phase 1: unknown model type.
        DB::statement('
            DELETE FROM deleted_models
            WHERE key ~ ?
              AND (
                  model IS NULL
                  OR lower(model) NOT IN ('.$this->placeholders($allAliases).')
              )
        ', ['^[0-9A-Za-z]{26}$', ...$allAliases]);

        // Phase 2: known model type but source row was hard-deleted and is
        // absent from the identity map.
        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            $aliases = $this->normalizedAliases($aliases);

            DB::statement('
                DELETE FROM deleted_models AS deleted
                WHERE deleted.key ~ ?
                  AND lower(deleted.model) IN ('.$this->placeholders($aliases).')
                  AND NOT EXISTS (
                      SELECT 1
                      FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                      WHERE map.source_table = ?
                        AND map.old_id = deleted.key
                  )
            ', ['^[0-9A-Za-z]{26}$', ...$aliases, $sourceTable]);
        }
    }

    private function validateAllMappings(): void
    {
        foreach (self::IDENTITY_COLUMNS as $table => $column) {
            $this->validateDirectColumn($table, $column, $table);
        }

        foreach (self::DIRECT_REFERENCE_COLUMNS as [$table, $column, $sourceTable]) {
            $this->validateDirectColumn($table, $column, $sourceTable);
        }

        foreach (self::MORPH_COLUMNS as [$table, $typeColumn, $idColumn]) {
            $this->validateMorphColumn($table, $typeColumn, $idColumn);
        }

        $this->validatePersonalAccessTokenMorph();
        $this->validateDeletedModelKeys();
    }

    private function validateDirectColumn(string $table, string $column, string $sourceTable): void
    {
        $info = $this->columnInfo($table, $column);

        if ($info === null || $this->isUuidColumn($info)) {
            return;
        }

        throw_unless($this->isLegacyUlidColumn($info), RuntimeException::class, "Unexpected type for {$table}.{$column}; expected char(26) or uuid.");

        $unmappedCount = (int) DB::scalar('
            SELECT COUNT(*)
            FROM '.$this->quoteIdentifier($table).' AS target
            WHERE target.'.$this->quoteIdentifier($column).' IS NOT NULL
              AND NOT EXISTS (
                  SELECT 1
                  FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                  WHERE map.source_table = ?
                    AND map.old_id = target.'.$this->quoteIdentifier($column).'::text
              )
        ', [$sourceTable]);

        throw_if($unmappedCount > 0, RuntimeException::class, "Found {$unmappedCount} unmapped value(s) in {$table}.{$column}.");
    }

    private function validateMorphColumn(string $table, string $typeColumn, string $idColumn): void
    {
        $info = $this->columnInfo($table, $idColumn);

        if ($info === null || $this->isUuidColumn($info)) {
            return;
        }

        throw_unless($this->isLegacyUlidColumn($info), RuntimeException::class, "Unexpected type for {$table}.{$idColumn}; expected char(26) or uuid.");

        throw_unless($this->columnInfo($table, $typeColumn), RuntimeException::class, "Missing morph type column {$table}.{$typeColumn}.");

        $allAliases = $this->allMorphAliases();
        $unknownTypeCount = (int) DB::scalar('
            SELECT COUNT(*)
            FROM '.$this->quoteIdentifier($table).'
            WHERE '.$this->quoteIdentifier($idColumn).' IS NOT NULL
              AND (
                  '.$this->quoteIdentifier($typeColumn).' IS NULL
                  OR lower('.$this->quoteIdentifier($typeColumn).') NOT IN ('.$this->placeholders($allAliases).')
              )
        ', $allAliases);

        throw_if($unknownTypeCount > 0, RuntimeException::class, "Found {$unknownTypeCount} unmapped morph type value(s) in {$table}.{$typeColumn}.");

        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            $aliases = $this->normalizedAliases($aliases);

            $unmappedCount = (int) DB::scalar('
                SELECT COUNT(*)
                FROM '.$this->quoteIdentifier($table).' AS target
                WHERE target.'.$this->quoteIdentifier($idColumn).' IS NOT NULL
                  AND lower(target.'.$this->quoteIdentifier($typeColumn).') IN ('.$this->placeholders($aliases).')
                  AND NOT EXISTS (
                      SELECT 1
                      FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                      WHERE map.source_table = ?
                        AND map.old_id = target.'.$this->quoteIdentifier($idColumn).'::text
                  )
            ', [...$aliases, $sourceTable]);

            throw_if($unmappedCount > 0, RuntimeException::class, "Found {$unmappedCount} unmapped {$sourceTable} morph ID value(s) in {$table}.{$idColumn}.");
        }
    }

    private function validatePersonalAccessTokenMorph(): void
    {
        $info = $this->columnInfo('personal_access_tokens', 'tokenable_id');

        if ($info === null || $this->isUuidColumn($info) || $this->isLegacyUlidColumn($info)) {
            return;
        }

        $tokenCount = (int) DB::table('personal_access_tokens')->count();

        throw_if($tokenCount > 0, RuntimeException::class, 'personal_access_tokens.tokenable_id is not ULID-backed, and existing token rows cannot be safely mapped to UUIDs.');
    }

    private function validateDeletedModelKeys(): void
    {
        if (! $this->tableExists('deleted_models') || ! $this->columnInfo('deleted_models', 'model') || ! $this->columnInfo('deleted_models', 'key')) {
            return;
        }

        $allAliases = $this->allMorphAliases();
        $unknownTypeCount = (int) DB::scalar('
            SELECT COUNT(*)
            FROM deleted_models
            WHERE key ~ ?
              AND (model IS NULL OR lower(model) NOT IN ('.$this->placeholders($allAliases).'))
        ', ['^[0-9A-Za-z]{26}$', ...$allAliases]);

        throw_if($unknownTypeCount > 0, RuntimeException::class, "Found {$unknownTypeCount} deleted_models key(s) with unknown model types.");

        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            $aliases = $this->normalizedAliases($aliases);

            $unmappedCount = (int) DB::scalar('
                SELECT COUNT(*)
                FROM deleted_models AS deleted
                WHERE deleted.key ~ ?
                  AND lower(deleted.model) IN ('.$this->placeholders($aliases).')
                  AND NOT EXISTS (
                      SELECT 1
                      FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                      WHERE map.source_table = ?
                        AND map.old_id = deleted.key
                  )
            ', ['^[0-9A-Za-z]{26}$', ...$aliases, $sourceTable]);

            throw_if($unmappedCount > 0, RuntimeException::class, "Found {$unmappedCount} unmapped deleted_models key(s) for {$sourceTable}.");
        }
    }

    private function convertDirectColumn(string $table, string $column, string $sourceTable): void
    {
        $info = $this->columnInfo($table, $column);

        if ($info === null || $this->isUuidColumn($info)) {
            return;
        }

        $this->validateDirectColumn($table, $column, $sourceTable);

        $temporaryColumn = $this->temporaryColumn($column);

        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' DROP COLUMN IF EXISTS '.$this->quoteIdentifier($temporaryColumn));
        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' ADD COLUMN '.$this->quoteIdentifier($temporaryColumn).' uuid');

        $this->eachMappedOldIdChunk($sourceTable, function (array $oldIds) use ($table, $column, $temporaryColumn, $sourceTable): void {
            DB::statement('
                UPDATE '.$this->quoteIdentifier($table).' AS target
                SET '.$this->quoteIdentifier($temporaryColumn).' = map.new_id
                FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                WHERE target.'.$this->quoteIdentifier($column).' IS NOT NULL
                  AND map.source_table = ?
                  AND map.old_id = target.'.$this->quoteIdentifier($column).'::text
                  AND map.old_id IN ('.$this->placeholders($oldIds).')
            ', [$sourceTable, ...$oldIds]);
        });

        if ($info->is_nullable === 'NO') {
            DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' ALTER COLUMN '.$this->quoteIdentifier($temporaryColumn).' SET NOT NULL');
        }

        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' DROP COLUMN '.$this->quoteIdentifier($column));
        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' RENAME COLUMN '.$this->quoteIdentifier($temporaryColumn).' TO '.$this->quoteIdentifier($column));
    }

    private function convertMorphColumn(string $table, string $typeColumn, string $idColumn): void
    {
        $info = $this->columnInfo($table, $idColumn);

        if ($info === null || $this->isUuidColumn($info)) {
            return;
        }

        $this->validateMorphColumn($table, $typeColumn, $idColumn);

        $temporaryColumn = $this->temporaryColumn($idColumn);

        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' DROP COLUMN IF EXISTS '.$this->quoteIdentifier($temporaryColumn));
        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' ADD COLUMN '.$this->quoteIdentifier($temporaryColumn).' uuid');

        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            $aliases = $this->normalizedAliases($aliases);

            $this->eachMappedOldIdChunk($sourceTable, function (array $oldIds) use ($aliases, $idColumn, $sourceTable, $table, $temporaryColumn, $typeColumn): void {
                DB::statement('
                    UPDATE '.$this->quoteIdentifier($table).' AS target
                    SET '.$this->quoteIdentifier($temporaryColumn).' = map.new_id
                    FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                    WHERE target.'.$this->quoteIdentifier($idColumn).' IS NOT NULL
                      AND map.source_table = ?
                      AND map.old_id = target.'.$this->quoteIdentifier($idColumn).'::text
                      AND lower(target.'.$this->quoteIdentifier($typeColumn).') IN ('.$this->placeholders($aliases).')
                      AND map.old_id IN ('.$this->placeholders($oldIds).')
                ', [$sourceTable, ...$aliases, ...$oldIds]);
            });
        }

        if ($info->is_nullable === 'NO') {
            DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' ALTER COLUMN '.$this->quoteIdentifier($temporaryColumn).' SET NOT NULL');
        }

        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' DROP COLUMN '.$this->quoteIdentifier($idColumn));
        DB::statement('ALTER TABLE '.$this->quoteIdentifier($table).' RENAME COLUMN '.$this->quoteIdentifier($temporaryColumn).' TO '.$this->quoteIdentifier($idColumn));
    }

    private function convertPersonalAccessTokenMorph(): void
    {
        $info = $this->columnInfo('personal_access_tokens', 'tokenable_id');

        if ($info === null || $this->isUuidColumn($info)) {
            return;
        }

        if ($this->isLegacyUlidColumn($info)) {
            $this->convertMorphColumn('personal_access_tokens', 'tokenable_type', 'tokenable_id');

            return;
        }

        $this->validatePersonalAccessTokenMorph();

        DB::statement('ALTER TABLE personal_access_tokens DROP COLUMN tokenable_id');
        DB::statement('ALTER TABLE personal_access_tokens ADD COLUMN tokenable_id uuid NOT NULL');
    }

    private function rewriteDeletedModelKeys(): void
    {
        if (! $this->tableExists('deleted_models') || ! $this->columnInfo('deleted_models', 'model') || ! $this->columnInfo('deleted_models', 'key')) {
            return;
        }

        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            $aliases = $this->normalizedAliases($aliases);

            DB::statement('
                UPDATE deleted_models AS deleted
                SET key = map.new_id::text
                FROM '.$this->quoteIdentifier(self::MAP_TABLE).' AS map
                WHERE map.source_table = ?
                  AND map.old_id = deleted.key
                  AND lower(deleted.model) IN ('.$this->placeholders($aliases).')
            ', [$sourceTable, ...$aliases]);
        }
    }

    private function moveActionAssetDirectories(): void
    {
        if (! $this->tableExists('actions')) {
            return;
        }

        DB::table(self::MAP_TABLE)
            ->where('source_table', 'actions')
            ->orderBy('old_id')
            ->chunk(100, function (Collection $rows): void {
                foreach ($rows as $row) {
                    foreach (['public', 'cloud'] as $diskName) {
                        $this->moveDiskDirectory($diskName, 'actions/'.$row->old_id, 'actions/'.$row->new_id);
                    }
                }
            });
    }

    private function moveMediaDirectories(): void
    {
        if (! $this->tableExists('media')) {
            return;
        }

        DB::table('media')
            ->select(['id', 'model_type', 'model_id', 'collection_name', 'disk'])
            ->orderBy('id')
            ->chunk(100, function (Collection $rows): void {
                foreach ($rows as $row) {
                    $newMediaId = $this->mappedUuid('media', (string) $row->id);

                    if ($newMediaId === null) {
                        continue;
                    }

                    $paths = $this->mediaPaths($row, $newMediaId);

                    if ($paths === null) {
                        continue;
                    }

                    [$oldPath, $newPath] = $paths;

                    $this->moveDiskDirectory((string) $row->disk, $oldPath, $newPath);
                }
            });
    }

    private function mediaPaths(object $media, string $newMediaId): ?array
    {
        $collectionName = (string) $media->collection_name;
        $oldModelId = (string) $media->model_id;
        $targetTable = $this->sourceTableForMorphType((string) $media->model_type);

        if ($collectionName === 'qr-logos') {
            return null;
        }

        if (in_array($collectionName, ['hub-logos-light', 'hub-logos-dark'], true) && $targetTable === 'kods') {
            $newModelId = $this->mappedUuid('kods', $oldModelId);

            return $newModelId === null ? null : ["kods/{$oldModelId}/hub-logos", "kods/{$newModelId}/hub-logos"];
        }

        if (in_array($collectionName, ['kod-qr-logos', 'hub-qr-logos'], true) && $targetTable === 'qrs') {
            $newModelId = $this->mappedUuid('qrs', $oldModelId);

            return $newModelId === null ? null : ["kods/{$oldModelId}/{$collectionName}", "kods/{$newModelId}/{$collectionName}"];
        }

        return [$this->prefixedMediaPath((string) $media->id), $this->prefixedMediaPath($newMediaId)];
    }

    private function moveDiskDirectory(string $diskName, string $oldDirectory, string $newDirectory): void
    {
        if ($oldDirectory === $newDirectory || config("filesystems.disks.{$diskName}") === null) {
            return;
        }

        try {
            $disk = Storage::disk($diskName);
            $files = $disk->allFiles($oldDirectory);
        } catch (Throwable $exception) {
            if (app()->environment('production')) {
                throw new RuntimeException("Failed to inspect {$diskName}:{$oldDirectory}.", $exception->getCode(), previous: $exception);
            }

            return;
        }

        if ($files === []) {
            return;
        }

        foreach ($files as $file) {
            $newFile = $newDirectory.'/'.Str::after($file, $oldDirectory.'/');

            throw_unless($disk->copy($file, $newFile), RuntimeException::class, "Failed to copy {$diskName}:{$file} to {$newFile}.");
        }

        $disk->delete($files);
        $disk->deleteDirectory($oldDirectory);
    }

    private function rewriteKnownTextColumns(): void
    {
        $this->createTextRewriteFunction();

        foreach (self::TEXT_COLUMNS_TO_REWRITE as [$table, $column, $cast]) {
            if (! $this->columnInfo($table, $column)) {
                continue;
            }

            $columnSql = $this->quoteIdentifier($column);
            $sourceExpression = in_array($cast, ['json', 'jsonb'], true) ? $columnSql.'::text' : $columnSql;
            $rewrittenExpression = 'pg_temp.rewrite_ulid_references('.$sourceExpression.')';

            if (in_array($cast, ['json', 'jsonb'], true)) {
                $rewrittenExpression .= '::'.$cast;
            }

            DB::statement('
                UPDATE '.$this->quoteIdentifier($table).'
                SET '.$columnSql.' = '.$rewrittenExpression.'
                WHERE '.$columnSql.' IS NOT NULL
                  AND '.$sourceExpression.' ~ ?
            ', [self::ULID_PATTERN]);
        }
    }

    private function createTextRewriteFunction(): void
    {
        DB::unprepared(sprintf(<<<'SQL'
            CREATE OR REPLACE FUNCTION pg_temp.rewrite_ulid_references(input_text text)
            RETURNS text
            LANGUAGE plpgsql
            AS $function$
            DECLARE
                rewritten text := input_text;
                matched_token text;
                replacement text;
            BEGIN
                IF input_text IS NULL OR input_text !~ '%s' THEN
                    RETURN input_text;
                END IF;

                FOR matched_token IN
                    SELECT DISTINCT matches[1]
                    FROM regexp_matches(input_text, '%s', 'g') AS matches
                LOOP
                    SELECT map.new_id::text
                    INTO replacement
                    FROM %s AS map
                    WHERE map.old_id = matched_token
                    ORDER BY map.source_table
                    LIMIT 1;

                    IF replacement IS NOT NULL THEN
                        rewritten := replace(rewritten, matched_token, replacement);
                    END IF;
                END LOOP;

                RETURN rewritten;
            END;
            $function$;
            SQL,
            self::ULID_PATTERN,
            self::ULID_CAPTURE_PATTERN,
            $this->quoteIdentifier(self::MAP_TABLE),
        ));
    }

    private function constraintsForTables(array $tables): array
    {
        if ($tables === []) {
            return [];
        }

        $placeholders = $this->placeholders($tables);

        return DB::select('
            SELECT
                con.conname AS name,
                con.contype AS type,
                rel.relname AS table_name,
                pg_get_constraintdef(con.oid) AS definition
            FROM pg_constraint con
            JOIN pg_class rel ON rel.oid = con.conrelid
            JOIN pg_namespace nsp ON nsp.oid = rel.relnamespace
            LEFT JOIN pg_class frel ON frel.oid = con.confrelid
            WHERE nsp.nspname = current_schema()
              AND con.contype IN (\'p\', \'u\', \'f\')
              AND (rel.relname IN ('.$placeholders.') OR frel.relname IN ('.$placeholders.'))
            ORDER BY rel.relname, con.conname
        ', [...$tables, ...$tables]);
    }

    private function indexesForTables(array $tables): array
    {
        if ($tables === []) {
            return [];
        }

        return DB::select('
            SELECT
                tbl.relname AS table_name,
                idx.relname AS index_name,
                pg_get_indexdef(idx.oid) AS definition
            FROM pg_index index_info
            JOIN pg_class idx ON idx.oid = index_info.indexrelid
            JOIN pg_class tbl ON tbl.oid = index_info.indrelid
            JOIN pg_namespace nsp ON nsp.oid = tbl.relnamespace
            WHERE nsp.nspname = current_schema()
              AND tbl.relname IN ('.$this->placeholders($tables).')
              AND NOT EXISTS (
                  SELECT 1
                  FROM pg_constraint con
                  WHERE con.conindid = index_info.indexrelid
              )
            ORDER BY tbl.relname, idx.relname
        ', $tables);
    }

    private function dropConstraints(array $constraints): void
    {
        collect($constraints)
            ->sortBy(fn (object $constraint): int => $constraint->type === 'f' ? 0 : 1)
            ->each(function (object $constraint): void {
                DB::statement(
                    'ALTER TABLE '.$this->quoteIdentifier($constraint->table_name).' DROP CONSTRAINT IF EXISTS '.$this->quoteIdentifier($constraint->name)
                );
            });
    }

    private function restoreConstraints(array $constraints): void
    {
        collect($constraints)
            ->sortBy(fn (object $constraint): int => $constraint->type === 'f' ? 1 : 0)
            ->each(function (object $constraint): void {
                DB::statement(
                    'ALTER TABLE '.$this->quoteIdentifier($constraint->table_name).' ADD CONSTRAINT '.$this->quoteIdentifier($constraint->name).' '.$constraint->definition
                );
            });
    }

    private function dropIndexes(array $indexes): void
    {
        foreach ($indexes as $index) {
            DB::statement('DROP INDEX IF EXISTS '.$this->quoteIdentifier($index->index_name));
        }
    }

    private function restoreIndexes(array $indexes): void
    {
        foreach ($indexes as $index) {
            DB::statement($index->definition);
        }
    }

    private function assertNoLegacyCharacterColumns(): void
    {
        $tables = $this->existingAffectedTables();

        if ($tables === []) {
            return;
        }

        $legacyColumns = DB::select('
            SELECT table_name, column_name
              FROM information_schema.columns
              WHERE table_schema = current_schema()
                AND table_name IN ('.$this->placeholders($tables).')
                AND data_type IN (\'character\', \'character varying\')
                AND character_maximum_length = 26
            ORDER BY table_name, column_name
        ', $tables);

        if ($legacyColumns === []) {
            return;
        }

        $columns = collect($legacyColumns)
            ->map(fn (object $column): string => "{$column->table_name}.{$column->column_name}")
            ->implode(', ');

        throw new RuntimeException("Legacy 26-character ID columns remain after UUID migration: {$columns}.");
    }

    private function directColumns(): array
    {
        $identityColumns = collect(self::IDENTITY_COLUMNS)
            ->map(fn (string $column, string $table): array => [$table, $column, $table])
            ->values()
            ->all();

        return array_values(array_unique([...$identityColumns, ...self::DIRECT_REFERENCE_COLUMNS], SORT_REGULAR));
    }

    private function existingAffectedTables(): array
    {
        $tables = collect($this->directColumns())
            ->map(fn (array $column): string => $column[0])
            ->merge(collect(self::MORPH_COLUMNS)->map(fn (array $column): string => $column[0]))
            ->merge(['deleted_models', 'personal_access_tokens'])
            ->unique()
            ->filter(fn (string $table): bool => $this->tableExists($table))
            ->values()
            ->all();

        sort($tables);

        return $tables;
    }

    private function tableExists(string $table): bool
    {
        return (bool) DB::scalar('
            SELECT EXISTS (
                SELECT 1
                FROM information_schema.tables
                WHERE table_schema = current_schema()
                  AND table_name = ?
            )
        ', [$table]);
    }

    private function columnInfo(string $table, string $column): ?object
    {
        $columns = DB::select('
            SELECT data_type, udt_name, character_maximum_length, is_nullable
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = ?
              AND column_name = ?
            LIMIT 1
        ', [$table, $column]);

        return $columns[0] ?? null;
    }

    private function isUuidColumn(object $info): bool
    {
        return $info->data_type === 'uuid' || $info->udt_name === 'uuid';
    }

    private function isLegacyUlidColumn(object $info): bool
    {
        return in_array($info->data_type, ['character', 'character varying'], true)
            && (int) $info->character_maximum_length === 26;
    }

    private function allMorphAliases(): array
    {
        return collect(self::MORPH_TARGETS)
            ->flatMap(fn (array $aliases): array => $this->normalizedAliases($aliases))
            ->unique()
            ->values()
            ->all();
    }

    private function normalizedAliases(array $aliases): array
    {
        return collect($aliases)
            ->map(fn (string $alias): string => mb_strtolower($alias))
            ->unique()
            ->values()
            ->all();
    }

    private function sourceTableForMorphType(string $type): ?string
    {
        $normalizedType = mb_strtolower($type);

        foreach (self::MORPH_TARGETS as $sourceTable => $aliases) {
            if (in_array($normalizedType, $this->normalizedAliases($aliases), true)) {
                return $sourceTable;
            }
        }

        return null;
    }

    private function mappedUuid(string $sourceTable, string $oldId): ?string
    {
        $uuid = DB::table(self::MAP_TABLE)
            ->where('source_table', $sourceTable)
            ->where('old_id', $oldId)
            ->value('new_id');

        return $uuid === null ? null : (string) $uuid;
    }

    private function prefixedMediaPath(string $mediaId): string
    {
        $prefix = (string) config('media-library.prefix', '');

        return $prefix !== '' ? $prefix.'/'.$mediaId : $mediaId;
    }

    private function temporaryColumn(string $column): string
    {
        return $column.'_uuid_tmp';
    }

    private function eachMappedOldIdChunk(string $sourceTable, callable $callback): void
    {
        $lastOldId = null;

        while (true) {
            $query = DB::table(self::MAP_TABLE)
                ->select('old_id')
                ->where('source_table', $sourceTable)
                ->orderBy('old_id')
                ->limit(self::MAP_CHUNK_SIZE);

            if ($lastOldId !== null) {
                $query->where('old_id', '>', $lastOldId);
            }

            $oldIds = $query
                ->pluck('old_id')
                ->map(static fn (mixed $oldId): string => (string) $oldId)
                ->all();

            if ($oldIds === []) {
                return;
            }

            $callback($oldIds);
            $lastOldId = $oldIds[array_key_last($oldIds)];

            if (count($oldIds) < self::MAP_CHUNK_SIZE) {
                return;
            }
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
};
