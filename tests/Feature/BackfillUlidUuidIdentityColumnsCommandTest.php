<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('adds identity shadow UUID columns only for legacy ULID identity columns', function (): void {
    $schema = 'ulid_uuid_shadow_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id uuid PRIMARY KEY, name text)');

        $migration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $migration->up();

        $columns = DB::select(
            "SELECT table_name, column_name
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name IN ('users', 'companies')
              AND column_name IN ('id_uuid')
            ORDER BY table_name, column_name"
        );

        expect($columns)->toHaveCount(1)
            ->and($columns[0]->table_name)->toBe('users')
            ->and($columns[0]->column_name)->toBe('id_uuid');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('backfills identity shadow UUID columns from the persistent map', function (): void {
    $schema = 'ulid_uuid_backfill_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, name text)');

        $shadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $shadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);
        DB::table('companies')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy Company'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id', 'companies.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id', 'companies.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $users = DB::table('users')->orderBy('id')->get();
        $company = DB::table('companies')->first();
        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');
        $companyMappings = DB::table('ulid_to_uuid')->where('table_column', 'companies.id')->pluck('uuid', 'ulid');
        $progressRows = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-identities')
            ->orderBy('source_table_column')
            ->get();

        expect($users)->toHaveCount(2)
            ->and((string) $users[0]->id_uuid)->toBe((string) $userMappings[$users[0]->id])
            ->and((string) $users[1]->id_uuid)->toBe((string) $userMappings[$users[1]->id])
            ->and((string) $company->id_uuid)->toBe((string) $companyMappings[$company->id]);

        foreach ($users as $user) {
            expect(Str::isUuid((string) $user->id_uuid, version: 7))->toBeTrue();
        }

        expect(Str::isUuid((string) $company->id_uuid, version: 7))->toBeTrue()
            ->and($progressRows)->toHaveCount(2)
            ->and($progressRows->pluck('status')->all())->toBe(['completed', 'completed'])
            ->and($progressRows->pluck('rows_processed')->all())->toBe([1, 2]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('fails the backfill when required map rows are missing', function (): void {
    $schema = 'ulid_uuid_backfill_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');

        $shadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $shadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);

        DB::table('ulid_to_uuid')->insert([
            'table_column' => 'users.id',
            'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'uuid' => (string) Str::uuid7(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id'],
            '--chunk' => 10,
        ])->assertFailed();

        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-identities')
            ->where('source_table_column', 'users.id')
            ->first();

        $shadowValues = DB::table('users')->orderBy('id')->pluck('id_uuid');

        expect($progress?->status)->toBe('failed')
            ->and((string) $progress?->error)->toContain('Missing ULID → UUID mapping(s)')
            ->and($shadowValues->filter()->all())->toBe([]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('backfills newly inserted lower-sorting legacy IDs on rerun', function (): void {
    $schema = 'ulid_uuid_backfill_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');

        $shadowMigration = include database_path('migrations/2026_05_10_130916_add_ulid_uuid_identity_shadow_columns.php');
        $shadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy User B'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);

        DB::table('ulid_to_uuid')->insert([
            'table_column' => 'users.id',
            'ulid' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'uuid' => (string) Str::uuid7(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('ids:backfill-identities', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $users = DB::table('users')->orderBy('id')->get();
        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');

        expect($users)->toHaveCount(2)
            ->and((string) $users[0]->id_uuid)->toBe((string) $userMappings[$users[0]->id])
            ->and((string) $users[1]->id_uuid)->toBe((string) $userMappings[$users[1]->id]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
