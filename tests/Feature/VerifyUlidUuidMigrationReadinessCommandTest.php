<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('passes readiness when the staged map, identity, reference, and polymorphic work is complete', function (): void {
    $schema = 'ulid_uuid_verify_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id char(26), name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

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
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company A'],
        ]);
        DB::table('audits')->insert([
            'user_type' => 'user',
            'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW',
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

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id', 'companies.id'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id', 'companies.id'],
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

        $exitCode = Artisan::call('ids:verify-readiness');
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('completed')
            ->and($output)->toContain('Readiness check passed. No blocking staged work remains.');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('fails readiness when live staged work is still pending', function (): void {
    $schema = 'ulid_uuid_verify_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);

        $exitCode = Artisan::call('ids:verify-readiness', ['--step' => ['map']]);
        $output = Artisan::output();

        expect($exitCode)->toBe(1)
            ->and($output)->toContain('users.id')
            ->and($output)->toContain('blocking')
            ->and($output)->toContain('Readiness check found 1 blocking target(s).');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('reports warnings for orphaned and ignored polymorphic rows without failing the staged readiness check', function (): void {
    $schema = 'ulid_uuid_verify_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE actions (id char(26) PRIMARY KEY, label text)');
        DB::statement('CREATE TABLE presets (id bigserial PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE audits (id bigserial PRIMARY KEY, user_type varchar(255), user_id char(26), event varchar(255), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json, url text, ip_address inet, user_agent text, tags text, created_at timestamptz, updated_at timestamptz)');

        $polymorphicShadowMigration = include database_path('migrations/2026_05_10_143414_add_ulid_uuid_polymorphic_shadow_columns.php');
        $polymorphicShadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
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
            [
                'user_type' => 'user',
                'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
                'event' => 'deleted',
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

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-polymorphic-uuids', [
            '--table-column' => ['audits.user', 'audits.auditable'],
            '--chunk' => 10,
        ])->assertSuccessful();

        $exitCode = Artisan::call('ids:verify-readiness', ['--step' => ['backfill-polymorphic']]);
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('audits.auditable')
            ->and($output)->toContain('warning')
            ->and($output)->toContain('Orphan ULID-backed rows present.')
            ->and($output)->toContain('Ignored non-ULID morph types: App\\Models\\Preset.')
            ->and($output)->toContain('Readiness check passed with 1 warning target(s).');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
