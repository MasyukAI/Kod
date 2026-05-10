<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('creates persistent ULID to UUID mappings for selected legacy identity columns', function (): void {
    $schema = 'ulid_uuid_map_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $migration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $migration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, name text)');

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

        $mappings = DB::table('ulid_to_uuid')
            ->orderBy('table_column')
            ->orderBy('ulid')
            ->get();

        $progressRows = DB::table('ulid_uuid_backfill_progress')
            ->orderBy('source_table_column')
            ->get();

        expect($mappings)->toHaveCount(3)
            ->and($mappings->pluck('table_column')->all())->toBe(['companies.id', 'users.id', 'users.id']);

        foreach ($mappings as $mapping) {
            expect(Str::isUuid((string) $mapping->uuid, version: 7))->toBeTrue();
        }

        expect($progressRows)->toHaveCount(2)
            ->and($progressRows->pluck('status')->all())->toBe(['completed', 'completed'])
            ->and($progressRows->pluck('rows_processed')->all())->toBe([1, 2]);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('is idempotent and preserves existing UUID mappings on rerun', function (): void {
    $schema = 'ulid_uuid_map_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $migration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $migration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAW', 'name' => 'Legacy User B'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $originalMappings = DB::table('ulid_to_uuid')
            ->orderBy('ulid')
            ->get()
            ->mapWithKeys(static fn (object $mapping): array => [$mapping->ulid => $mapping->uuid]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $rerunMappings = DB::table('ulid_to_uuid')
            ->orderBy('ulid')
            ->get()
            ->mapWithKeys(static fn (object $mapping): array => [$mapping->ulid => $mapping->uuid]);

        $progress = DB::table('ulid_uuid_backfill_progress')
            ->where('source_table_column', 'users.id')
            ->first();

        expect($rerunMappings)->toHaveCount(2)
            ->and($rerunMappings->all())->toBe($originalMappings->all())
            ->and($progress?->status)->toBe('completed')
            ->and($progress?->rows_processed)->toBe(2);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});

it('maps newly inserted lower-sorting legacy ULIDs on rerun', function (): void {
    $schema = 'ulid_uuid_map_test_'.Str::lower(Str::random(8));

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        $migration = include database_path('migrations/2026_05_10_122526_create_ulid_uuid_migration_tables.php');
        $migration->up();

        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, name text)');
        DB::table('users')->insert([
            ['id' => '01BRZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Legacy User B'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        DB::table('users')->insert([
            ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Legacy User A'],
        ]);

        $this->artisan('ids:map-ulids-to-uuids', [
            '--table-column' => ['users.id'],
            '--chunk' => 1,
        ])->assertSuccessful();

        $mappings = DB::table('ulid_to_uuid')
            ->where('table_column', 'users.id')
            ->orderBy('ulid')
            ->pluck('uuid', 'ulid');

        expect($mappings)->toHaveCount(2)
            ->and($mappings->has('01ARZ3NDEKTSV4RRFFQ69G5FAV'))->toBeTrue()
            ->and($mappings->has('01BRZ3NDEKTSV4RRFFQ69G5FAX'))->toBeTrue();
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
