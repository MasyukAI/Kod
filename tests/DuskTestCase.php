<?php

declare(strict_types=1);

namespace Tests;

use App\Models\ActionType;
use App\Models\User;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Laravel\Dusk\Browser;
use Laravel\Dusk\TestCase as BaseTestCase;
use Override;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    protected static int $userCount = 0;
    public $user;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::first();
        Cache::flush();
        Session::flush();
        Auth::logout();

        $this->truncateTables([
            'kod_logs',
            'kod_log_sessions',
            'actions',
            'hubs',
            'kods'
        ]);
    }

    /**
     * Get a unique email for test users.
     */
    protected function getUniqueEmail(): string
    {
        static::$userCount++;
        return 'test'.static::$userCount.'@example.com';
    }

    /**
     * Wait longer for elements to be visible.
     */
    protected function defaultWaitTime(): int
    {
        return 30;
    }

    /**
     * Wait for loading states to finish.
     */
    protected function waitForLoadingToFinish(Browser $browser): void
    {
        $browser->waitUntilMissingText('Loading...')
                ->waitUntilMissing('.fi-loading-indicator')
                ->pause(500); // Small pause to ensure animations complete
    }

    /**
     * Wait for table to load.
     */
    protected function waitForTableToLoad(Browser $browser): void
    {
        $browser->waitFor('.fi-ta-table')
                ->waitUntilMissing('.fi-ta-loading-indicator')
                ->pause(500);
    }

    /**
     * Wait for modal to open.
     */
    protected function waitForModalToOpen(Browser $browser): void
    {
        $browser->waitFor('.fi-modal')
                ->waitUntilMissing('.fi-modal-loading-indicator')
                ->pause(500);
    }

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    final public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Truncate the given tables.
     */
    protected function truncateTables(array $tables): void
    {
        foreach ($tables as $table) {
            // Disable triggers (including foreign key constraints) for this table
            DB::statement('ALTER TABLE ' . $table . ' DISABLE TRIGGER ALL');
            DB::table($table)->truncate();

            // Re-enable triggers
            DB::statement('ALTER TABLE ' . $table . ' ENABLE TRIGGER ALL');
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    #[Override]
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',            
            '--disable-search-engine-choice-screen',
        ])->unless($this->hasHeadlessDisabled(), fn (Collection $items) => $items->merge([
            '--binary=/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
            '--disable-gpu',
            '--headless=new',
        ]))->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL', 'http://localhost:9515'),
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
