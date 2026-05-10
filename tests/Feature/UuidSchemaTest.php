<?php

declare(strict_types=1);

use App\Actions\Earn\CreateReferral;
use App\Actions\FilamentCompanies\AddCompanyEmployee;
use App\Models\Company;
use App\Models\Employeeship;
use App\Models\Kod;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

it('uses uuid database columns for application identifiers', function (): void {
    $applicationTables = [
        'actions',
        'audits',
        'companies',
        'company_invitations',
        'company_user',
        'connected_accounts',
        'earn_commissions',
        'earn_payments',
        'earn_referrals',
        'earners',
        'hub_zones',
        'hubs',
        'kod_log_sessions',
        'kod_logs',
        'kod_logs_old',
        'kods',
        'media',
        'model_has_permissions',
        'model_has_roles',
        'ocr_logs',
        'pending_user_emails',
        'permissions',
        'personal_access_tokens',
        'qrs',
        'reserved_kods',
        'role_has_permissions',
        'roles',
        'user_payment_methods',
        'user_settings',
        'users',
    ];

    $placeholders = implode(', ', array_fill(0, count($applicationTables), '?'));
    $legacyColumns = DB::select(
        "
        SELECT table_name, column_name
        FROM information_schema.columns
        WHERE table_schema = current_schema()
          AND table_name IN ({$placeholders})
          AND data_type IN ('character', 'character varying')
          AND character_maximum_length = 26
        ORDER BY table_name, column_name
        ",
        $applicationTables
    );

    expect($legacyColumns)->toBeEmpty();
});

it('creates sanctum tokens with uuid identifiers', function (): void {
    $user = User::factory()->create();

    $token = $user->createToken('integration-test');
    $accessToken = $token->accessToken;

    expect(Str::isUuid($accessToken->id, version: 7))->toBeTrue()
        ->and($accessToken->tokenable_id)->toBe($user->id)
        ->and(Str::isUuid((string) $accessToken->tokenable_id, version: 7))->toBeTrue();
});

it('creates company employee pivot records with uuid identifiers', function (): void {
    $owner = User::factory()->create();
    $employee = User::factory()->create();
    $company = Company::factory()->forUser($owner)->create();

    app(AddCompanyEmployee::class)->add($owner, $company, $employee->email, 'admin');

    $employeeship = Employeeship::query()
        ->where('company_id', $company->id)
        ->where('user_id', $employee->id)
        ->firstOrFail();

    expect(Str::isUuid((string) $employeeship->id, version: 7))->toBeTrue()
        ->and($employeeship->getIncrementing())->toBeFalse()
        ->and($employeeship->getKeyType())->toBe('string');
});

it('creates earn referrals with uuid identifiers via the referral action', function (): void {
    $user = User::factory()->create();
    $firstKod = Kod::factory()->create(['user_id' => $user->id]);
    $lastKod = Kod::factory()->create(['user_id' => $user->id]);
    $cookiePayload = json_encode([
        'first_kod_id' => $firstKod->id,
        'first_kod_at' => now()->toISOString(),
        'last_kod_id' => $lastKod->id,
        'last_kod_at' => now()->addMinute()->toISOString(),
    ], JSON_THROW_ON_ERROR);

    Cookie::flushQueuedCookies();
    request()->cookies->set('kde', $cookiePayload);

    $referral = new CreateReferral()->handle($user);

    expect($referral)->not->toBeNull()
        ->and(Str::isUuid((string) $referral->id, version: 7))->toBeTrue()
        ->and($referral->referred_user_id)->toBe($user->id)
        ->and($referral->first_kod_id)->toBe($firstKod->id)
        ->and($referral->last_kod_id)->toBe($lastKod->id)
        ->and(Cookie::hasQueued('kde'))->toBeTrue()
        ->and(DB::table('earn_referrals')->where('id', $referral->id)->exists())->toBeTrue();
});

it('migrates existing character identifiers to uuid references', function (): void {
    $schema = 'uuid_migration_test_'.Str::lower(Str::random(8));
    $oldUserId = '01ARZ3NDEKTSV4RRFFQ69G5FAV';
    $oldCompanyId = '01BRZ3NDEKTSV4RRFFQ69G5FAX';
    $oldKodId = '01CRZ3NDEKTSV4RRFFQ69G5FAY';
    $oldActionId = '01DRZ3NDEKTSV4RRFFQ69G5FAZ';
    $oldMediaId = '01ERZ3NDEKTSV4RRFFQ69G5FA1';

    DB::statement("CREATE SCHEMA {$schema}");
    DB::statement("SET search_path TO {$schema}");

    try {
        DB::statement('CREATE TABLE users (id char(26) PRIMARY KEY, current_company_id char(26), current_connected_account_id char(26), name text)');
        DB::statement('CREATE TABLE companies (id char(26) PRIMARY KEY, user_id varchar(26), name text)');
        DB::statement('CREATE TABLE kods (id char(26) PRIMARY KEY, parent_id char(26), user_id char(26), company_id char(26), name text)');
        DB::statement('CREATE TABLE actions (id char(26) PRIMARY KEY, kod_id char(26), message jsonb)');
        DB::statement('CREATE INDEX actions_kod_id_index ON actions (kod_id)');
        DB::statement('CREATE TABLE media (id char(26) PRIMARY KEY, model_type varchar(255), model_id char(26) NOT NULL, collection_name varchar(255), disk varchar(255), manipulations json, custom_properties json, generated_conversions json, responsive_images json)');
        DB::statement('CREATE TABLE audits (user_type varchar(255), user_id char(26), auditable_type varchar(255), auditable_id char(26), old_values json, new_values json)');
        DB::statement('CREATE TABLE personal_access_tokens (id char(26) PRIMARY KEY, tokenable_type varchar(255), tokenable_id bigint NOT NULL)');

        DB::table('users')->insert([
            'id' => $oldUserId,
            'current_company_id' => $oldCompanyId,
            'name' => 'Legacy User',
        ]);
        DB::table('companies')->insert([
            'id' => $oldCompanyId,
            'user_id' => $oldUserId,
            'name' => 'Legacy Company',
        ]);
        DB::table('kods')->insert([
            'id' => $oldKodId,
            'user_id' => $oldUserId,
            'company_id' => $oldCompanyId,
            'name' => 'Legacy Kod',
        ]);
        DB::table('actions')->insert([
            'id' => $oldActionId,
            'kod_id' => $oldKodId,
            'message' => json_encode(['asset' => "actions/{$oldActionId}/image.png", 'kod_id' => $oldKodId]),
        ]);
        DB::table('media')->insert([
            'id' => $oldMediaId,
            'model_type' => 'kod',
            'model_id' => $oldKodId,
            'collection_name' => 'qr-logos',
            'disk' => 'public',
            'manipulations' => '[]',
            'custom_properties' => json_encode(['owner' => $oldKodId]),
            'generated_conversions' => '[]',
            'responsive_images' => '[]',
        ]);
        DB::table('audits')->insert([
            'user_type' => 'user',
            'user_id' => $oldUserId,
            'auditable_type' => 'action',
            'auditable_id' => $oldActionId,
            'old_values' => json_encode(['id' => $oldActionId]),
            'new_values' => json_encode(['kod_id' => $oldKodId]),
        ]);

        $migration = include database_path('migrations/2026_05_10_010626_convert_ulids_to_uuids.php');

        $migration->up();

        $user = DB::table('users')->first();
        $company = DB::table('companies')->first();
        $kod = DB::table('kods')->first();
        $action = DB::table('actions')->first();
        $media = DB::table('media')->first();
        $audit = DB::table('audits')->first();
        $legacyColumns = DB::select("
            SELECT table_name, column_name
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND data_type IN ('character', 'character varying')
              AND character_maximum_length = 26
        ");

        expect($legacyColumns)->toBeEmpty()
            ->and(Str::isUuid((string) $user->id, version: 7))->toBeTrue()
            ->and($company->user_id)->toBe($user->id)
            ->and($kod->user_id)->toBe($user->id)
            ->and($kod->company_id)->toBe($company->id)
            ->and($action->kod_id)->toBe($kod->id)
            ->and((string) $action->message)->not->toContain($oldActionId)
            ->and((string) $action->message)->not->toContain($oldKodId)
            ->and($media->model_id)->toBe($kod->id)
            ->and((string) $media->custom_properties)->not->toContain($oldKodId)
            ->and($audit->user_id)->toBe($user->id)
            ->and($audit->auditable_id)->toBe($action->id)
            ->and((string) $audit->old_values)->not->toContain($oldActionId)
            ->and((string) $audit->new_values)->not->toContain($oldKodId);
    } finally {
        DB::statement('SET search_path TO public');
        DB::statement("DROP SCHEMA IF EXISTS {$schema} CASCADE");
    }
});
