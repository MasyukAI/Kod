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
