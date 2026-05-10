<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('shows completed progress for the staged map, identity, and reference backfills', function (): void {
    $schema = 'ulid_uuid_progress_test_'.Str::lower(Str::random(8));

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

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);
        DB::table('companies')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company A'],
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAY', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy Company B'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id', 'companies.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $exitCode = Artisan::call('ids:progress');
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('map')
            ->and($output)->toContain('backfill-identities')
            ->and($output)->toContain('backfill-references')
            ->and($output)->toContain('users.id')
            ->and($output)->toContain('companies.user_id')
            ->and($output)->toContain('completed');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('shows failed progress when a staged reference backfill failed', function (): void {
    $schema = 'ulid_uuid_progress_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id char(26), name text)');

        $referenceShadowMigration = include database_path('migrations/2026_05_10_132630_add_ulid_uuid_reference_shadow_columns.php');
        $referenceShadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);
        DB::table('companies')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company A'],
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAY', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy Company B'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id'],
            '--chunk' => 10,
        ])->assertFailed();

        $exitCode = Artisan::call('ids:progress', ['--step' => ['backfill-references']]);
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('companies.user_id')
            ->and($output)->toContain('failed');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('shows empty status for zero-row staged targets', function (): void {
    $schema = 'ulid_uuid_progress_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');

        $identityShadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $identityShadowMigration->up();

        $exitCode = Artisan::call('ids:progress', ['--step' => ['map', 'backfill-identities']]);
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('users.id')
            ->and($output)->toContain('empty');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
