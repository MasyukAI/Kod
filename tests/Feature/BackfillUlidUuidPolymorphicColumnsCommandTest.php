<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('adds polymorphic shadow UUID columns only for historical ULID-backed polymorphic ids', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');
        DB::statement('CREATE TABLE media (id char(26) PRIMARY KEY, model_type varchar(255), model_id char(26), file_name text)');
        DB::statement('CREATE TABLE model_has_roles (role_id char(26), model_type varchar(255), model_id char(26), team_id char(26), PRIMARY KEY (role_id, model_id, model_type))');
        DB::statement('CREATE TABLE model_has_permissions (permission_id char(26), model_type varchar(255), model_id char(26), team_id char(26), PRIMARY KEY (permission_id, model_id, model_type))');
        DB::statement('CREATE TABLE earn_commissions (id char(26) PRIMARY KEY, user_id char(26), referral_id char(26), payment_id char(26), source_type varchar(255), source_id char(26))');
        DB::statement('CREATE TABLE personal_access_tokens (id char(26) PRIMARY KEY, tokenable_type varchar(255), tokenable_id bigint)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        $columns = DB::select(
            "SELECT table_name, column_name
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND (
                    (table_name = 'audits' AND column_name IN ('user_id_uuid', 'auditable_id_uuid'))
                 OR (table_name = 'media' AND column_name = 'model_id_uuid')
                 OR (table_name = 'model_has_roles' AND column_name = 'model_id_uuid')
                 OR (table_name = 'model_has_permissions' AND column_name = 'model_id_uuid')
                 OR (table_name = 'earn_commissions' AND column_name = 'source_id_uuid')
                 OR (table_name = 'personal_access_tokens' AND column_name = 'tokenable_id_uuid')
              )
            ORDER BY table_name, column_name"
        );

        expect(array_map(static fn (object $column): string => $column->table_name.'.'.$column->column_name, $columns))
            ->toBe([
                'audits.auditable_id_uuid',
                'audits.user_id_uuid',
                'earn_commissions.source_id_uuid',
                'media.model_id_uuid',
                'model_has_permissions.model_id_uuid',
                'model_has_roles.model_id_uuid',
            ]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('backfills audits.user and audits.auditable from the persistent map and resolves aliases or fqcn morph types', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE kods (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);
        DB::table('kods')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy Kod A'],
        ]);

        DB::table('ulid_to_uuid')->insert([
            ['table_column' => 'users.id', 'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
            ['table_column' => 'users.id', 'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
            ['table_column' => 'kods.id', 'ulid' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('audits')->insert([
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'created',
                'auditable_type' => 'kod',
                'auditable_id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX',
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
                'user_type' => App\Models\User::class,
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW',
                'event' => 'updated',
                'auditable_type' => App\Models\User::class,
                'auditable_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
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

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.user', 'audits.auditable'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');
        $kodMappings = DB::table('ulid_to_uuid')->where('table_column', 'kods.id')->pluck('uuid', 'ulid');
        $audits = DB::table('audits')->orderBy('id')->get();
        $progressRows = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-polymorphic')
            ->orderBy('target_column')
            ->get();

        expect($audits)->toHaveCount(2)
            ->and((string) $audits[0]->user_id_uuid)->toBe((string) $userMappings['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $audits[0]->auditable_id_uuid)->toBe((string) $kodMappings['01BRZ3NDEKTSV4RRFFQ69G5FAX'])
            ->and((string) $audits[1]->user_id_uuid)->toBe((string) $userMappings['01ARZ3NDEKTSV4RRFFQ69G5FAW'])
            ->and((string) $audits[1]->auditable_id_uuid)->toBe((string) $userMappings['01ARZ3NDEKTSV4RRFFQ69G5FAV']);

        expect($progressRows)->toHaveCount(2)
            ->and($progressRows->pluck('status')->all())->toBe(['completed', 'completed']);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('backfills a non-audits morph target generically', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE kods (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE media (id char(26) PRIMARY KEY, model_type varchar(255), model_id char(26), file_name text)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);
        DB::table('kods')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy Kod A'],
        ]);

        DB::table('ulid_to_uuid')->insert([
            ['table_column' => 'users.id', 'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
            ['table_column' => 'kods.id', 'ulid' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('media')->insert([
            ['id' => '01CRZ3NDEKTSV4RRFFQ69G5FAY', 'model_type' => 'user', 'model_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'file_name' => 'avatar.png'],
            ['id' => '01CRZ3NDEKTSV4RRFFQ69G5FAZ', 'model_type' => App\Models\Kod::class, 'model_id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'file_name' => 'kod.png'],
        ]);

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['media.model'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $media = DB::table('media')->orderBy('id')->get();
        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');
        $kodMappings = DB::table('ulid_to_uuid')->where('table_column', 'kods.id')->pluck('uuid', 'ulid');

        expect($media)->toHaveCount(2)
            ->and((string) $media[0]->model_id_uuid)->toBe((string) $userMappings['01ARZ3NDEKTSV4RRFFQ69G5FAV'])
            ->and((string) $media[1]->model_id_uuid)->toBe((string) $kodMappings['01BRZ3NDEKTSV4RRFFQ69G5FAX']);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('fails the polymorphic backfill when a live ulid-backed morph target is missing from the map', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('users')->insert([
            'id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'name' => 'Legacy User A',
        ]);

        DB::table('audits')->insert([
            'user_type' => 'user',
            'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'event' => 'created',
            'auditable_type' => 'user',
            'auditable_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'old_values' => '{}',
            'new_values' => '{}',
            'url' => 'https://example.test',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Pest',
            'tags' => 'audit',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.auditable'],
            '--chunk' => 10,
        ])->assertFailed();

        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-polymorphic')
            ->where('target_table', 'audits')
            ->where('target_column', 'auditable_id')
            ->first();

        expect($progress?->status)->toBe('failed')
            ->and((string) $progress?->error)->toContain('Missing ULID → UUID mapping(s)');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('skips non-ulid audited targets like presets while backfilling ulid-backed auditable rows', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE presets (id bigserial PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);

        $userUuid = Str::uuid7()->toString();

        DB::table('ulid_to_uuid')->insert([
            'table_column' => 'users.id',
            'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'uuid' => $userUuid,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audits')->insert([
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'created',
                'auditable_type' => 'user',
                'auditable_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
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
        ]);

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.auditable'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $audits = DB::table('audits')->orderBy('id')->get();
        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-polymorphic')
            ->where('target_table', 'audits')
            ->where('target_column', 'auditable_id')
            ->first();

        expect($audits)->toHaveCount(2)
            ->and((string) $audits[0]->auditable_id_uuid)->toBe($userUuid)
            ->and($audits[1]->auditable_id_uuid)->toBeNull()
            ->and($progress?->status)->toBe('completed')
            ->and((int) ($progress?->rows_processed ?? 0))->toBe(1);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('skips orphaned ulid-backed auditable rows that no longer have a map entry', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE actions (id char(26) PRIMARY KEY, label text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('actions')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'label' => 'Legacy Action A'],
        ]);

        $actionUuid = Str::uuid7()->toString();

        DB::table('ulid_to_uuid')->insert([
            'table_column' => 'actions.id',
            'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'uuid' => $actionUuid,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audits')->insert([
            [
                'user_type' => 'user',
                'user_id' => '01URZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'created',
                'auditable_type' => 'action',
                'auditable_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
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
                'user_id' => '01URZ3NDEKTSV4RRFFQ69G5FAW',
                'event' => 'updated',
                'auditable_type' => 'action',
                'auditable_id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX',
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

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.auditable'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $audits = DB::table('audits')->orderBy('id')->get();
        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-polymorphic')
            ->where('target_table', 'audits')
            ->where('target_column', 'auditable_id')
            ->first();

        expect($audits)->toHaveCount(2)
            ->and((string) $audits[0]->auditable_id_uuid)->toBe($actionUuid)
            ->and($audits[1]->auditable_id_uuid)->toBeNull()
            ->and($progress?->status)->toBe('completed')
            ->and((int) ($progress?->rows_processed ?? 0))->toBe(1);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('reprocesses newly inserted rows whose polymorphic ids sort before an already-processed batch', function (): void {
    $schema = 'ulid_uuid_polymorphic_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE media (id char(26) PRIMARY KEY, model_type varchar(255), model_id char(26), file_name text)');

        $migration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $migration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy User B'],
        ]);

        DB::table('ulid_to_uuid')->insert([
            ['table_column' => 'users.id', 'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
            ['table_column' => 'users.id', 'ulid' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'uuid' => Str::uuid7()->toString(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('media')->insert([
            'id' => '01CRZ3NDEKTSV4RRFFQ69G5FAY',
            'model_type' => 'user',
            'model_id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX',
            'file_name' => 'later-sorting.png',
        ]);

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['media.model'],
            '--chunk' => 1,
        ])->assertSuccessful();

        DB::table('media')->insert([
            'id' => '01CRZ3NDEKTSV4RRFFQ69G5FAZ',
            'model_type' => 'user',
            'model_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'file_name' => 'earlier-sorting.png',
        ]);

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['media.model'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $media = DB::table('media')->orderBy('id')->get();
        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');

        expect($media)->toHaveCount(2)
            ->and((string) $media[0]->model_id_uuid)->toBe((string) $userMappings['01BRZ3NDEKTSV4RRFFQ69G5FAX'])
            ->and((string) $media[1]->model_id_uuid)->toBe((string) $userMappings['01ARZ3NDEKTSV4RRFFQ69G5FAV']);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
