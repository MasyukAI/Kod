<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Action;
use App\Models\ActionType;
use App\Models\Company;
use App\Models\Kod;
use App\Models\KodLog;
use App\Models\Preset;
use App\Models\Qr;
use App\Models\User;

beforeEach(function () {
    // Create the user
    $this->user = User::factory()->create();

    // Create ActionTypes in the correct order to match seeder IDs
    ActionType::factory()->create([
        'id' => 1,
        'key' => 'url',
        'protocol' => 'http://',
        'action' => 'Open URL',
        'sort' => 2,
    ]);

    ActionType::factory()->create([
        'id' => 2,
        'key' => 'url',
        'protocol' => 'https://',
        'action' => 'Open Secure URL',
        'sort' => 1,
    ]);
});

describe('Relationship Tests', function () {
    it('belongs to a user', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        expect($kod->user)->toBeInstanceOf(User::class);
    });

    it('belongs to a company', function () {
        $company = Company::factory()->create();

        $kod = Kod::factory()->company()->create([
            'company_id' => $company->id,
        ]);

        expect($kod->company)->toBeInstanceOf(Company::class);
    });

    it('has one regular qr', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Qr::factory()->create([
            'kod_id' => $kod->id,
            'is_hub' => false,
        ]);

        $kod->refresh();

        expect($kod->qr)->toBeInstanceOf(Qr::class);
        expect($kod->qr->is_hub)->toBeFalse();
    });

    it('has one hub qr', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Qr::factory()->create([
            'kod_id' => $kod->id,
            'is_hub' => true,
        ]);

        $kod->refresh();

        expect($kod->qrHub)->toBeInstanceOf(Qr::class);
        expect($kod->qrHub->is_hub)->toBeTrue();
    });
});

describe('Sub Kod Tests', function () {
    it('has many subs', function () {
        $parentKod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $subKod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'parent_id' => $parentKod->id,
        ]);

        $parentKod->refresh();

        expect($parentKod->subs->pluck('id')->toArray())->toContain($subKod->id);
    });

    it('only returns active subs', function () {
        $parentKod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $activeSubKod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'parent_id' => $parentKod->id,
            'is_active' => true,
        ]);

        $inactiveSubKod = Kod::factory()->inactive()->create([
            'user_id' => $this->user->id,
            'parent_id' => $parentKod->id,
        ]);

        $parentKod->refresh();

        expect($parentKod->activeSubs->pluck('id')->toArray())
            ->toContain($activeSubKod->id)
            ->not->toContain($inactiveSubKod->id);
    });

    it('covers full kod with country and sub', function () {
        $kod = Kod::factory()->sub('testkod/subsection')->create([
            'user_id' => $this->user->id,
            'country' => 'us',
            'kod' => 'mainkod',
        ]);

        expect($kod->fullKod)->toBe('us/testkod/subsection');
    });
});

describe('Action Tests', function () {
    it('has one active action', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $activeAction = Action::factory()->create([
            'action_type_id' => 2,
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

        expect($kod->action)->not->toBeNull();
        expect($kod->action->id)->toBe($activeAction->id);
        expect($kod->action->type->key)->toBe('url');
        expect($kod->action->type->protocol)->toBe('https://');
        expect($kod->action->type->action)->toBe('Open Secure URL');
    });
});

describe('Attribute Tests', function () {
    it('generates full kod with country', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->fullKod)->toBe('us/testkod');
    });

    it('generates full kod with country and sub', function () {
        $kod = Kod::factory()->sub('testkod/subsection')->create([
            'user_id' => $this->user->id,
            'country' => 'us',
            'kod' => 'subsection',
        ]);

        expect($kod->fullKod)->toBe('us/testkod/subsection');
    });

    it('generates url with country', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->url)->toBe(config('app.url') . '/us/testkod');
    });

    it('generates hub url with @ symbol', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'country' => 'us',
            'kod' => 'testkod',
            'sub' => null,
        ]);

        expect($kod->hubUrl)->toBe(config('app.url') . '/@us/testkod');
    });

    it('generates full kod with country and sub variation', function () {
        $kod = Kod::factory()->sub('demo/examplekod')->create([
            'user_id' => $this->user->id,
            'country' => 'ca',
            'kod' => 'examplekod',
        ]);

        expect($kod->fullKod)->toBe('ca/demo/examplekod');
    });
});

describe('Owner Tests', function () {
    it('detects correct owner type', function () {
        $userKod = Kod::factory()->create([
            'user_id' => $this->user->id,
            'company_id' => null,
        ]);

        $company = Company::factory()->create();

        $companyKod = Kod::factory()->company()->create([
            'company_id' => $company->id,
        ]);

        expect($userKod->owner_type)->toBe('user')
            ->and($companyKod->owner_type)->toBe('company');
    });
});

describe('Validation Tests', function () {
    it('requires either user or company', function () {
        Kod::factory()->create([
            'user_id' => null,
            'company_id' => null,
        ]);
    })->throws(Exception::class);
});

describe('Statistics Tests', function () {
    it('counts total accesses correctly', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

        KodLog::factory()->count(3)->create(['kod_id' => $kod->id]);

        expect($kod->totalAccesses())->toBe(3);
    });

    it('tracks accesses over time', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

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

    it('calculates access methods distribution', function () {
        $kod = Kod::factory()->create([
            'user_id' => $this->user->id,
        ]);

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

    describe('Additional Coverage Tests', function () {
        it('generates full kod with spaces', function () {
            $kod = Kod::factory()->create([
                'country' => 'us',
                'kod' => 'testkod',
            ]);

            expect($kod->fullKodWithSpaces)->toBe('us / testkod');
        });
        
        it('generates link with domain', function () {
            $kod = Kod::factory()->sub('testkod/subsection')->create([
                'country' => 'us',
                'kod' => 'subsection',
            ]);

            expect($kod->link)->toBe(config('filament.domain') . '/us/testkod/subsection');
        });
        
        it('has many actions', function () {
            $kod = Kod::factory()->create();

            Action::factory()->count(3)->create([
                'action_type_id' => 2,
                'kod_id' => $kod->id,
            ]);

            $kod->refresh();
            $kod->load('actions.type');

            expect($kod->actions)->toHaveCount(3);

            $kod->actions->each(function ($action) {
                expect($action)->toBeInstanceOf(Action::class);
                expect($action->type->key)->toBe('url');
                expect($action->type->protocol)->toBe('https://');
                expect($action->type->action)->toBe('Open Secure URL');
            });
        });
        
        it('has many kods', function () {
            $parentKod = Kod::factory()->create();

            Kod::factory()->count(3)->create([
                'parent_id' => $parentKod->id,
            ]);

            expect($parentKod->kods)->toHaveCount(3)
                ->each->toBeInstanceOf(Kod::class);
        });
        
        it('has media relationship', function () {
            $kod = Kod::factory()->create();

            expect($kod->getLastMedia())->toBeNull();
        });
        
        it('belongs to a preset', function () {
            $preset = Preset::factory()->create([
                'action_type_id' => 2,
                'name' => 'Facebook',
                'sub' => 'facebook',
                'prefix' => 'www.facebook.com/',
            ]);
            
            $kod = Kod::factory()->preset()->create([
                'preset_id' => $preset->id,
            ]);

            $kod->load('preset');
            
            expect($kod->preset)->toBeInstanceOf(Preset::class);
            expect($kod->preset->id)->toBe($preset->id);
            expect($kod->preset->name)->toBe('Facebook');
            expect($kod->preset->sub)->toBe('facebook');
            expect($kod->preset->prefix)->toBe('www.facebook.com/');
        });
        
        it('checks if kod is owned', function () {
            $kod = Kod::factory()->create([
                'user_id' => $this->user->id,
            ]);

            auth()->login($this->user);
            expect($kod->owned())->toBeTrue();

            $otherKod = Kod::factory()->create([
                'user_id' => User::factory()->create()->id,
            ]);

            expect($otherKod->owned())->toBeFalse();
        });
        
        it('has many to many hub relationship', function () {
            $kod = Kod::factory()->create();

            $subKod = Kod::factory()->create();

            $kod->hub()->attach($subKod, ['sort' => 1]);

            expect($kod->hub)->toHaveCount(1)
                ->and($kod->hub->first())->toBeInstanceOf(Kod::class)
                ->and($kod->hub->first()->pivot->sort)->toBe(1);
        });
    });
});