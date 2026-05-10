<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('finalizes the staged cutover while keeping audits auditable ids text-compatible', function (): void {
    $schema = 'ulid_uuid_cutover_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id char(26) NOT NULL, name text, CONSTRAINT companies_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id))');
        DB::statement('CREATE TABLE actions (id char(26) PRIMARY KEY, message jsonb)');
        DB::statement('CREATE TABLE presets (id bigserial PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');
        DB::statement('CREATE INDEX audits_user_idx ON audits (user_id, user_type)');
        DB::statement('CREATE INDEX audits_auditable_idx ON audits (auditable_type, auditable_id)');
        DB::statement('CREATE TABLE deleted_models (id bigserial PRIMARY KEY, key varchar(40), model varchar(255), values json, created_at timestamptz, updated_at timestamptz)');
        DB::statement('ALTER TABLE deleted_models ADD CONSTRAINT deleted_models_model_key_unique UNIQUE (model, key)');
        DB::statement('CREATE TABLE personal_access_tokens (id char(26) PRIMARY KEY, tokenable_type varchar(255) NOT NULL, tokenable_id bigint NOT NULL, name varchar(255) NOT NULL, token varchar(64) NOT NULL, abilities text, last_used_at timestamptz, expires_at timestamptz, created_at timestamptz, updated_at timestamptz)');
        DB::statement('CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON personal_access_tokens (tokenable_type, tokenable_id)');

        $identityShadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $identityShadowMigration->up();

        $referenceShadowMigration = include database_path('migrations/2026_05_10_132630_add_ulid_uuid_reference_shadow_columns.php');
        $referenceShadowMigration->up();

        $polymorphicShadowMigration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $polymorphicShadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);
        DB::table('companies')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company'],
        ]);
        DB::table('actions')->insert([
            [
                'id' => '01CRZ3NDEKTSV4RRFFQ69G5FAY',
                'message' => json_encode([
                    'action_id' => '01CRZ3NDEKTSV4RRFFQ69G5FAY',
                    'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                ], JSON_THROW_ON_ERROR),
            ],
        ]);
        DB::table('audits')->insert([
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'created',
                'auditable_type' => 'user',
                'auditable_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW',
                'old_values' => '{}',
                'new_values' => '{}',
                'url' => 'https://example.test',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Pest',
                'tags' => 'audit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'updated',
                'auditable_type' => App\Models\Preset::class,
                'auditable_id' => '1',
                'old_values' => '{}',
                'new_values' => '{}',
                'url' => 'https://example.test',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Pest',
                'tags' => 'audit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'deleted',
                'auditable_type' => 'action',
                'auditable_id' => '01DRZ3NDEKTSV4RRFFQ69G5FAZ',
                'old_values' => '{}',
                'new_values' => '{}',
                'url' => 'https://example.test',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Pest',
                'tags' => 'audit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        DB::table('deleted_models')->insert([
            'key' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'model' => 'user',
            'values' => json_encode(['user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV'], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id', 'companies.id', 'actions.id'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id', 'companies.id', 'actions.id'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.user', 'audits.auditable'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $exitCode = Artisan::call('ids:run-cutover', ['--skip-storage' => true]);
        $output = Artisan::output();

        $userMapping = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');
        $companyMapping = DB::table('ulid_to_uuid')->where('table_column', 'companies.id')->pluck('uuid', 'ulid');
        $actionMapping = DB::table('ulid_to_uuid')->where('table_column', 'actions.id')->pluck('uuid', 'ulid');

        $users = DB::table('users')->orderBy('name')->get();
        $company = DB::table('companies')->first();
        $audits = DB::table('audits')->orderBy('id')->get();
        $deletedModel = DB::table('deleted_models')->first();
        $action = DB::table('actions')->first();

        $auditsAuditableInfo = DB::selectOne("\n            SELECT data_type, character_maximum_length\n            FROM information_schema.columns\n            WHERE table_schema = current_schema()\n              AND table_name = 'audits'\n              AND column_name = 'auditable_id'\n            LIMIT 1\n        ");
        $companiesUserInfo = DB::selectOne("\n            SELECT data_type\n            FROM information_schema.columns\n            WHERE table_schema = current_schema()\n              AND table_name = 'companies'\n              AND column_name = 'user_id'\n            LIMIT 1\n        ");
        $usersIdInfo = DB::selectOne("\n            SELECT data_type\n            FROM information_schema.columns\n            WHERE table_schema = current_schema()\n              AND table_name = 'users'\n              AND column_name = 'id'\n            LIMIT 1\n        ");
        $personalAccessTokenMorphInfo = DB::selectOne("\n            SELECT data_type\n            FROM information_schema.columns\n            WHERE table_schema = current_schema()\n              AND table_name = 'personal_access_tokens'\n              AND column_name = 'tokenable_id'\n            LIMIT 1\n        ");
        $companyUserForeignKey = DB::selectOne("\n            SELECT pg_get_constraintdef(con.oid) AS definition\n            FROM pg_constraint con\n            JOIN pg_class rel ON rel.oid = con.conrelid\n            JOIN pg_namespace nsp ON nsp.oid = rel.relnamespace\n            WHERE nsp.nspname = current_schema()\n              AND rel.relname = 'companies'\n              AND con.conname = 'companies_user_id_foreign'\n            LIMIT 1\n        ");

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('ULID → UUID cutover complete.')
            ->and($usersIdInfo->data_type)->toBe('uuid')
            ->and($companiesUserInfo->data_type)->toBe('uuid')
            ->and($personalAccessTokenMorphInfo->data_type)->toBe('uuid')
            ->and($auditsAuditableInfo->data_type)->toBe('character varying')
            ->and((int) $auditsAuditableInfo->character_maximum_length)->toBe(255)
            ->and($companyUserForeignKey->definition)->toContain('FOREIGN KEY (user_id) REFERENCES users(id)')
            ->and((string) $users[0]->id)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $users[1]->id)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAW'])
            ->and((string) $company->id)->toBe((string) $companyMapping['01BRZ3NDEKTSV4RRFFQ69G5FAX'])
            ->and((string) $company->user_id)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $audits[0]->user_id)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $audits[0]->auditable_id)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAW'])
            ->and((string) $audits[1]->auditable_id)->toBe('1')
            ->and((string) $audits[2]->auditable_id)->toBe('01DRZ3NDEKTSV4RRFFQ69G5FAZ')
            ->and((string) $deletedModel->key)->toBe((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $deletedModel->values)->toContain((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $action->id)->toBe((string) $actionMapping['01CRZ3NDEKTSV4RRFFQ69G5FAY'])
            ->and((string) $action->message)->toContain((string) $actionMapping['01CRZ3NDEKTSV4RRFFQ69G5FAY'])
            ->and((string) $action->message)->toContain((string) $userMapping['01ARZ3NDEKTSV4RRFFQ69G5FAV']);

        expect(Schema::hasColumn('users', 'id_uuid'))->toBeFalse()
            ->and(Schema::hasColumn('companies', 'user_id_uuid'))->toBeFalse()
            ->and(Schema::hasColumn('audits', 'user_id_uuid'))->toBeFalse()
            ->and(Schema::hasColumn('audits', 'auditable_id_uuid'))->toBeFalse();
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('refuses to run the final cutover while unsupported warning targets remain', function (): void {
    $schema = 'ulid_uuid_cutover_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id char(26), name text)');

        $identityShadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $identityShadowMigration->up();

        $referenceShadowMigration = include database_path('migrations/2026_05_10_132630_add_ulid_uuid_reference_shadow_columns.php');
        $referenceShadowMigration->up();

        DB::table('companies')->insert([
            'id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX',
            'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'name' => 'Legacy Company',
        ]);

        $exitCode = Artisan::call('ids:run-cutover', ['--skip-storage' => true]);
        $output = Artisan::output();

        expect($exitCode)->toBe(1)
            ->and($output)->toContain('companies.user_id')
            ->and($output)->toContain('Cutover requires a clean readiness report apart from the supported [audits.auditable] warning.');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
