<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('adds reference shadow UUID columns only for legacy ULID reference columns', function (): void {
    $schema = 'ulid_uuid_reference_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        DB::statement('CREATE TABLE actions (id uuid PRIMARY KEY, kod_id char(26))');
        DB::statement('CREATE TABLE companies (id uuid PRIMARY KEY, user_id uuid)');

        $migration = include database_path('migrations/2026_05_10_132630_add_ulid_uuid_reference_shadow_columns.php');
        $migration->up();

        $columns = DB::select(
            "SELECT table_name, column_name
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name IN ('actions', 'companies')
              AND column_name IN ('kod_id_uuid', 'user_id_uuid')
            ORDER BY table_name, column_name"
        );

        expect($columns)->toHaveCount(1)
            ->and($columns[0]->table_name)->toBe('actions')
            ->and($columns[0]->column_name)->toBe('kod_id_uuid');
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('backfills reference shadow UUID columns from the persistent map and supports shared source mappings', function (): void {
    $schema = 'ulid_uuid_reference_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id char(26), name text)');
        DB::statement('CREATE TABLE connected_accounts (id char(26) PRIMARY KEY, user_id char(26), provider text)');

        $referenceShadowMigration = include database_path('migrations/2026_05_10_132630_add_ulid_uuid_reference_shadow_columns.php');
        $referenceShadowMigration->up();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);
        DB::table('companies')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company A'],
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAY', 'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy Company B'],
        ]);
        DB::table('connected_accounts')->insert([
            'id' => '01CRZ3NDEKTSV4RRFFQ69G5FAZ',
            'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW',
            'provider' => 'github',
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id', 'connected_accounts.user_id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $companies = DB::table('companies')->orderBy('id')->get();
        $connectedAccount = DB::table('connected_accounts')->first();
        $userMappings = DB::table('ulid_to_uuid')->where('table_column', 'users.id')->pluck('uuid', 'ulid');
        $progressRows = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-references')
            ->orderBy('target_table')
            ->orderBy('target_column')
            ->get();

        expect($companies)->toHaveCount(2)
            ->and((string) $companies[0]->user_id_uuid)->toBe((string) $userMappings[$companies[0]->user_id])
            ->and((string) $companies[1]->user_id_uuid)->toBe((string) $userMappings[$companies[1]->user_id])
            ->and((string) $connectedAccount->user_id_uuid)->toBe((string) $userMappings[$connectedAccount->user_id]);

        expect($progressRows)->toHaveCount(2)
            ->and($progressRows->pluck('source_table_column')->all())->toBe(['users.id', 'users.id'])
            ->and($progressRows->pluck('status')->all())->toBe(['completed', 'completed'])
            ->and($progressRows->pluck('rows_processed')->all())->toBe([2, 1]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('fails the reference backfill when required map rows are missing', function (): void {
    $schema = 'ulid_uuid_reference_test_'.Str::lower(Str::random(8));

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

        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-references')
            ->where('target_table', 'companies')
            ->where('target_column', 'user_id')
            ->first();

        $shadowValues = DB::table('companies')->orderBy('id')->pluck('user_id_uuid');

        expect($progress?->status)->toBe('failed')
            ->and((string) $progress?->error)->toContain('Missing ULID → UUID mapping(s)')
            ->and($shadowValues->filter()->all())->toBe([]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('reprocesses newly inserted rows that reference already-processed source ULIDs', function (): void {
    $schema = 'ulid_uuid_reference_test_'.Str::lower(Str::random(8));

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
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        DB::table('companies')->insert([
            'id' => '01BRZ3NDEKTSV4RRFFQ69G5FAY',
            'user_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
            'name' => 'Legacy Company B',
        ]);

        $this->artisan('ids:backfill-references', [
            '--table-column' => ['companies.user_id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $companies = DB::table('companies')->orderBy('id')->get();
        $userMapping = DB::table('ulid_to_uuid')
            ->where('table_column', 'users.id')
            ->where('ulid', '01ARZ3NDEKTSV4RRFFQ69G5FAV')
            ->value('uuid');

        expect($companies)->toHaveCount(2)
            ->and((string) $companies[0]->user_id_uuid)->toBe((string) $userMapping)
            ->and((string) $companies[1]->user_id_uuid)->toBe((string) $userMapping);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('deduplicates shared-source progress rows before restoring the old uniqueness constraint', function (): void {
    $schema = 'ulid_uuid_reference_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $foundationMigration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $foundationMigration->up();

        $progressMigration = include database_path('migrations/2026_05_10_132628_drop_ulid_uuid_backfill_progress_source_uniqueness.php');
        $progressMigration->up();

        DB::table('ulid_uuid_backfill_progress')->insert([
            [
                'key' => 'backfill-references:companies.user_id',
                'step' => 'backfill-references',
                'target_table' => 'companies',
                'target_column' => 'user_id',
                'source_table_column' => 'users.id',
                'last_key' => '01BRZ3NDEKTSV4RRFFQ69G5FAX',
                'rows_processed' => 2,
                'status' => 'completed',
                'error' => null,
                'started_at' => now()->subMinute(),
                'finished_at' => now()->subMinute(),
                'created_at' => now()->subMinute(),
                'updated_at' => now()->subMinute(),
            ],
            [
                'key' => 'backfill-references:connected_accounts.user_id',
                'step' => 'backfill-references',
                'target_table' => 'connected_accounts',
                'target_column' => 'user_id',
                'source_table_column' => 'users.id',
                'last_key' => '01CRZ3NDEKTSV4RRFFQ69G5FAZ',
                'rows_processed' => 3,
                'status' => 'completed',
                'error' => null,
                'started_at' => now(),
                'finished_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $progressMigration->down();

        $remainingRows = DB::table('ulid_uuid_backfill_progress')
            ->where('step', 'backfill-references')
            ->where('source_table_column', 'users.id')
            ->get();

        $uniqueConstraintColumns = DB::select(
            "SELECT kcu.column_name
            FROM information_schema.table_constraints AS tc
            JOIN information_schema.key_column_usage AS kcu
              ON tc.constraint_name = kcu.constraint_name
             AND tc.table_schema = kcu.table_schema
            WHERE tc.table_schema = current_schema()
              AND tc.table_name = 'ulid_uuid_backfill_progress'
              AND tc.constraint_type = 'UNIQUE'
            ORDER BY kcu.ordinal_position"
        );

        expect($remainingRows)->toHaveCount(1)
            ->and($remainingRows[0]->target_table)->toBe('connected_accounts')
            ->and(array_map(static fn (object $column): string => $column->column_name, $uniqueConstraintColumns))
            ->toBe(['step', 'source_table_column']);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
