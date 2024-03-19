<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can load the main page', function () {
    $response = $this->get('/');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('enter kod');
});

it('can load the main page with code', function () {
    $response = $this->get('/qE4@rF');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('qE4@rF');
});
