<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Override;

abstract class TestCase extends BaseTestCase
{
    use DatabaseTransactions;

    // public $user;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        // $this->user = User::first();

        // Cache::flush();
        // Session::flush();
        // Auth::logout();

        // Ensure the database is migrated and seeded
        if (! Schema::hasTable('users')) {
            Artisan::call('migrate:fresh');
            Artisan::call('db:seed');
        }
    }
}
