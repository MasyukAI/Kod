<?php

declare(strict_types=1);

use App\Models\Action;
use App\Models\ActionType as ActionTypeModel;
use App\Models\Kod as KodModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $this->csrfToken = 'test-csrf-token';
});

it('removes the legacy local upload api route', function (): void {
    expect(app('router')->getRoutes()->getByName('api.upload-local'))->toBeNull();
});

it('removes the legacy builder presign route', function (): void {
    expect(app('router')->getRoutes()->getByName('web.builder.presign'))->toBeNull();
});

it('removes the dangerous named debug routes', function (string $routeName): void {
    expect(app('router')->getRoutes()->getByName($routeName))->toBeNull();
})->with([
    'clear',
    'debug.cookie',
    'debug.cache.get',
    'debug.cache.set',
    'debug.cache.forget',
]);

it('removes the tesseract diagnostic route', function (): void {
    $routeUris = collect(app('router')->getRoutes()->getRoutes())
        ->map(static fn ($route): string => $route->uri());

    expect($routeUris)->not->toContain('test-tesseract');
});

it('hides builder access for actions owned by another user', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    [$kod, $action] = createBuilderActionFor($owner, 'owner-web-kod');

    $signedUrl = URL::signedRoute('web.builder.show', [
        'kod' => $kod->id,
        'action' => $action->id,
    ]);

    $this->actingAs($intruder)
        ->get($signedUrl)
        ->assertNotFound();
});

it('returns not found when the builder action does not belong to the requested kod', function (): void {
    $owner = User::factory()->create();
    [, $action] = createBuilderActionFor($owner, 'first-web-kod');
    [$otherKod] = createBuilderActionFor($owner, 'second-web-kod');

    $signedUrl = URL::signedRoute('web.builder.show', [
        'kod' => $otherKod->id,
        'action' => $action->id,
    ]);

    $this->actingAs($owner)
        ->get($signedUrl)
        ->assertNotFound();
});

it('prevents users from updating builder project data they do not own', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    [$kod, $action] = createBuilderActionFor($owner, 'forbidden-update-web-kod');

    $originalMessage = $action->message;

    $this->actingAs($intruder)
        ->withSession(['_token' => $this->csrfToken])
        ->withHeader('X-CSRF-TOKEN', $this->csrfToken)
        ->putJson(route('web.builder.update', ['kod' => $kod, 'action' => $action]), [
            'projectData' => [
                'pages' => [],
            ],
        ])
        ->assertNotFound();

    expect(json_decode($action->fresh()->message, true, 512, JSON_THROW_ON_ERROR))
        ->toEqual(json_decode($originalMessage, true, 512, JSON_THROW_ON_ERROR));
});

it('prevents users from uploading builder assets to actions they do not own', function (): void {
    Storage::fake('public');
    Storage::fake('cloud');

    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    [, $action] = createBuilderActionFor($owner, 'forbidden-upload-web-kod');

    $this->actingAs($intruder)
        ->withSession(['_token' => $this->csrfToken])
        ->withHeader('Accept', 'application/json')
        ->withHeader('X-CSRF-TOKEN', $this->csrfToken)
        ->post(route('web.builder.upload', ['action' => $action]), [
            'file' => UploadedFile::fake()->image('asset.png'),
        ])
        ->assertForbidden();

    $storedFiles = [
        ...Storage::disk('public')->allFiles('actions/'.$action->id),
        ...Storage::disk('cloud')->allFiles('actions/'.$action->id),
    ];

    expect($storedFiles)->toBeEmpty();
});

it('stores builder uploads with generated image-only filenames', function (): void {
    Storage::fake('public');
    Storage::fake('cloud');

    $owner = User::factory()->create();
    [, $action] = createBuilderActionFor($owner, 'upload-web-kod');

    $response = $this->actingAs($owner)
        ->withSession(['_token' => $this->csrfToken])
        ->withHeader('Accept', 'application/json')
        ->withHeader('X-CSRF-TOKEN', $this->csrfToken)
        ->post(route('web.builder.upload', ['action' => $action]), [
            'file' => UploadedFile::fake()->image('shell.php.png'),
        ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true);

    $directory = 'actions/'.$action->id.'/'.now()->format('Y-m');
    $storedFiles = [
        ...Storage::disk('public')->allFiles($directory),
        ...Storage::disk('cloud')->allFiles($directory),
    ];
    $filename = pathinfo($storedFiles[0], PATHINFO_FILENAME);

    expect($storedFiles)
        ->toHaveCount(1)
        ->and($storedFiles[0])->toStartWith($directory.'/')
        ->and($storedFiles[0])->toEndWith('.png')
        ->and($storedFiles[0])->not->toContain('shell.php')
        ->and(Str::isUuid($filename, version: 7))->toBeTrue();
});

it('rejects non-image builder uploads', function (): void {
    Storage::fake('public');
    Storage::fake('cloud');

    $owner = User::factory()->create();
    [, $action] = createBuilderActionFor($owner, 'reject-upload-web-kod');

    $response = $this->actingAs($owner)
        ->withSession(['_token' => $this->csrfToken])
        ->withHeader('Accept', 'application/json')
        ->withHeader('X-CSRF-TOKEN', $this->csrfToken)
        ->post(route('web.builder.upload', ['action' => $action]), [
            'file' => UploadedFile::fake()->create('payload.php', 2, 'text/x-php'),
        ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors('file');

    $storedFiles = [
        ...Storage::disk('public')->allFiles('actions/'.$action->id),
        ...Storage::disk('cloud')->allFiles('actions/'.$action->id),
    ];

    expect($storedFiles)->toBeEmpty();
});

it('sanitizes unsafe builder project data before saving', function (): void {
    $owner = User::factory()->create();
    [$kod, $action] = createBuilderActionFor($owner, 'sanitize-web-kod');

    $unsafeProjectData = [
        'pages' => [
            [
                'frames' => [
                    [
                        'component' => '<section onclick="alert(1)"><script>alert(1)</script><a href="javascript:alert(1)">Click me</a><iframe src="https://evil.example"></iframe></section>',
                        'styles' => '.hero { background-image: url(javascript:alert(1)); } @import url("https://evil.example/styles.css");',
                    ],
                ],
            ],
        ],
    ];

    $this->actingAs($owner)
        ->withSession(['_token' => $this->csrfToken])
        ->withHeader('X-CSRF-TOKEN', $this->csrfToken)
        ->putJson(route('web.builder.update', ['kod' => $kod, 'action' => $action]), [
            'projectData' => $unsafeProjectData,
        ])
        ->assertOk()
        ->assertJsonPath('status', 'ok');

    $storedMessage = $action->fresh()->message;
    $serializedMessage = is_string($storedMessage)
        ? $storedMessage
        : json_encode($storedMessage, JSON_THROW_ON_ERROR);

    expect($serializedMessage)
        ->not->toContain('<script')
        ->and($serializedMessage)->not->toContain('onclick=')
        ->and($serializedMessage)->not->toContain('javascript:')
        ->and($serializedMessage)->not->toContain('<iframe')
        ->and($serializedMessage)->not->toContain('@import');
});

/**
 * @return array{0: KodModel, 1: Action}
 */
function createBuilderActionFor(User $owner, string $kodValue): array
{
    $webpageActionType = ActionTypeModel::query()->firstOrCreate(
        ['action' => 'Open Webpage'],
        ['key' => 'url', 'protocol' => 'webpage://', 'sort' => 10],
    );

    $kod = KodModel::factory()->create([
        'user_id' => $owner->id,
        'kod' => $kodValue,
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'Landing Page',
        'action_type_id' => $webpageActionType->id,
        'is_active' => true,
        'message' => json_encode([
            'pages' => [
                [
                    'frames' => [
                        [
                            'component' => '<section><h1>Safe page</h1></section>',
                            'styles' => '.hero { color: #081c15; }',
                        ],
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR),
    ]);

    return [$kod, $action];
}
