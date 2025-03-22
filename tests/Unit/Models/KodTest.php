<?php

declare(strict_types=1);

use App\Models\Action;
use App\Models\Company;
use App\Models\Kod;
use App\Models\KodLog;
use App\Models\Preset;
use App\Models\Qr;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

describe('Relationship Tests', function (): void {
    it('belongs to a user', function (): void {
        $user = User::factory()->create();

        $kod = Kod::factory()->create([
            'user_id' => $user->id,
        ]);

        expect($kod->user)->toBeInstanceOf(User::class);
    });

    it('belongs to a company', function (): void {
        $company = Company::factory()->create();

        $kod = Kod::factory()->company()->create([
            'company_id' => $company->id,
        ]);

        expect($kod->company)->toBeInstanceOf(Company::class);
    });

    it('has one active action with seeded type', function (): void {
        $user = User::factory()->create();
        $kod = Kod::factory()->create([
            'user_id' => $user->id,
        ]);

        $activeAction = Action::factory()->create([
            'action_type_id' => 2, // Using seeded HTTPS action type
            'kod_id' => $kod->id,
            'is_active' => true,
        ]);

        Action::factory()->create([
            'action_type_id' => 2,
            'kod_id' => $kod->id,
            'is_active' => false,
        ]);

        $kod->refresh();
        $kod->load('action.type');

        expect($kod->action)->not->toBeNull()
            ->and($kod->action->id)->toBe($activeAction->id)
            ->and($kod->action->type->key)->toBe('url')
            ->and($kod->action->type->protocol)->toBe('https://')
            ->and($kod->action->type->action)->toBe('Open Secure URL');
    });

    it('has many actions', function (): void {
        $kod = Kod::factory()->create();

        Action::factory()->count(3)->create([
            'action_type_id' => 2, // Using seeded HTTPS action type
            'kod_id' => $kod->id,
        ]);

        $kod->refresh();
        $kod->load('actions.type');

        expect($kod->actions)->toHaveCount(3);

        $kod->actions->each(function ($action): void {
            expect($action)->toBeInstanceOf(Action::class)
                ->and($action->type->key)->toBe('url')
                ->and($action->type->protocol)->toBe('https://')
                ->and($action->type->action)->toBe('Open Secure URL');
        });
    });

    it('belongs to a preset using seeded data', function (): void {
        $kod = Kod::factory()->preset()->create([
            'preset_id' => 13, // Using seeded Facebook preset
        ]);

        $kod->load('preset');

        expect($kod->preset)->toBeInstanceOf(Preset::class)
            ->and($kod->preset->id)->toBe(13)
            ->and($kod->preset->name)->toBe('Facebook')
            ->and($kod->preset->sub)->toBe('facebook')
            ->and($kod->preset->prefix)->toBe('www.facebook.com/');
    });

    it('has many access logs', function (): void {
        $kod = Kod::factory()->create();
        KodLog::factory()->count(3)->create(['kod_id' => $kod->id]);

        expect($kod->accessLogs)->toHaveCount(3)
            ->each->toBeInstanceOf(KodLog::class);
    });
});

describe('QR Code Tests', function (): void {
    it('has one regular qr', function (): void {
        $user = User::factory()->create();
        $kod = Kod::factory()->create([
            'user_id' => $user->id,
        ]);

        Qr::factory()->create([
            'kod_id' => $kod->id,
            'is_hub' => false,
        ]);

        $kod->refresh();

        expect($kod->qr)->toBeInstanceOf(Qr::class)
            ->and($kod->qr->is_hub)->toBeFalse();
    });

    it('has one hub qr', function (): void {
        $user = User::factory()->create();
        $kod = Kod::factory()->create([
            'user_id' => $user->id,
        ]);

        Qr::factory()->create([
            'kod_id' => $kod->id,
            'is_hub' => true,
        ]);

        $kod->refresh();

        expect($kod->qrHub)->toBeInstanceOf(Qr::class)
            ->and($kod->qrHub->is_hub)->toBeTrue();
    });
});

describe('Sub Kod Tests', function (): void {
    it('has many subs', function (): void {
        $parentKod = Kod::factory()->create();

        $subKod = Kod::factory()->create([
            'parent_id' => $parentKod->id,
        ]);

        $parentKod->refresh();

        expect($parentKod->subs->pluck('id')->toArray())->toContain($subKod->id);
    });

    it('only returns active subs', function (): void {
        $parentKod = Kod::factory()->create();

        $activeSubKod = Kod::factory()->create([
            'parent_id' => $parentKod->id,
            'is_active' => true,
        ]);

        $inactiveSubKod = Kod::factory()->inactive()->create([
            'parent_id' => $parentKod->id,
        ]);

        $parentKod->refresh();

        expect($parentKod->activeSubs->pluck('id')->toArray())
            ->toContain($activeSubKod->id)
            ->not->toContain($inactiveSubKod->id);
    });

    it('has many to many hub relationship', function (): void {
        $kod = Kod::factory()->create();
        $subKod = Kod::factory()->create();

        $kod->hub()->attach($subKod, ['sort' => 1]);

        expect($kod->hub)->toHaveCount(1)
            ->and($kod->hub->first())->toBeInstanceOf(Kod::class)
            ->and($kod->hub->first()->pivot->sort)->toBe(1);
    });
});

describe('URL Generation Tests', function (): void {
    it('generates url with country', function (): void {
        $kod = Kod::factory()->create([
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->url)->toBe(config('app.url').'/us/testkod');
    });

    it('generates url without country', function (): void {
        $kod = Kod::factory()->create([
            'country' => null,
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->url)->toBe(config('app.url').'/testkod');
    });

    it('generates hub url with @ symbol', function (): void {
        $kod = Kod::factory()->create([
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->hubUrl)->toBe(config('app.url').'/@us/testkod');
    });

    it('generates link with domain', function (): void {
        $kod = Kod::factory()->sub('testkod/subsection')->create([
            'country' => 'us',
            'kod' => 'subsection',
        ]);

        expect($kod->link)->toBe(config('filament.domain').'/us/testkod/subsection');
    });
});

describe('Full Kod Generation Tests', function (): void {
    it('generates full kod with country', function (): void {
        $kod = Kod::factory()->create([
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->fullKod)->toBe('us/testkod');
    });

    it('generates full kod with country and sub', function (): void {
        $kod = Kod::factory()->sub('testkod/subsection')->create([
            'country' => 'us',
            'kod' => 'subsection',
        ]);

        expect($kod->fullKod)->toBe('us/testkod/subsection');
    });

    it('generates full kod without country', function (): void {
        $kod = Kod::factory()->create([
            'country' => null,
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->fullKod)->toBe('testkod');
    });

    it('generates full kod with spaces', function (): void {
        $kod = Kod::factory()->create([
            'country' => 'us',
            'kod' => 'testkod',
        ]);

        expect($kod->fullKodWithSpaces)->toBe('us / testkod');
    });
});

describe('Statistics Tests', function (): void {
    it('counts total accesses correctly', function (): void {
        $kod = Kod::factory()->create();
        KodLog::factory()->count(3)->create(['kod_id' => $kod->id]);

        expect($kod->totalAccesses())->toBe(3);
    });

    it('tracks accesses over time', function (): void {
        $kod = Kod::factory()->create();
        $today = now();

        KodLog::factory()->create([
            'kod_id' => $kod->id,
            'accessed_at' => $today,
        ]);
        KodLog::factory()->create([
            'kod_id' => $kod->id,
            'accessed_at' => $today,
        ]);
        KodLog::factory()->create([
            'kod_id' => $kod->id,
            'accessed_at' => $today->subDay(),
        ]);

        $stats = $kod->accessesOverTime();

        expect($stats->where('date', $today->format('Y-m-d'))->first()->count)->toBe(2)
            ->and($stats->where('date', $today->subDay()->format('Y-m-d'))->first()->count)->toBe(1);
    });

    it('calculates access methods distribution', function (): void {
        $kod = Kod::factory()->create();

        KodLog::factory()->count(2)->create([
            'kod_id' => $kod->id,
            'method' => 'link',
        ]);
        KodLog::factory()->create([
            'kod_id' => $kod->id,
            'method' => 'qr',
        ]);

        $distribution = $kod->accessMethodsDistribution();

        expect($distribution->where('method', 'link')->first()->count)->toBe(2)
            ->and($distribution->where('method', 'qr')->first()->count)->toBe(1);
    });
});

describe('Ownership Tests', function (): void {
    it('detects correct owner type', function (): void {
        $user = User::factory()->create();
        $userKod = Kod::factory()->create([
            'user_id' => $user->id,
            'company_id' => null,
        ]);

        $company = Company::factory()->create();
        $companyKod = Kod::factory()->company()->create([
            'company_id' => $company->id,
        ]);

        expect($userKod->owner_type)->toBe('user')
            ->and($companyKod->owner_type)->toBe('company');
    });

    it('checks if kod is owned', function (): void {
        $user = User::factory()->create();
        $kod = Kod::factory()->create([
            'user_id' => $user->id,
        ]);

        auth()->login($user);
        expect($kod->owned())->toBeTrue();

        $otherKod = Kod::factory()->create([
            'user_id' => User::factory()->create()->id,
        ]);

        expect($otherKod->owned())->toBeFalse();
    });
});

describe('Validation Tests', function (): void {
    it('requires either user or company', function (): void {
        Kod::factory()->create([
            'user_id' => null,
            'company_id' => null,
        ]);
    })->throws(Exception::class);
});
