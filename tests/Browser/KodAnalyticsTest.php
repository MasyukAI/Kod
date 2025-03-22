<?php

declare(strict_types=1);
//
// use App\Models\User;
// use App\Models\Kod;
// use App\Models\KodLog;
// use Laravel\Dusk\Browser;
//
// beforeEach(function () {
//    $this->kod = Kod::factory()->create([
//        'user_id' => $this->user->id,
//        'kod' => 'analyticstest',
//        'name' => 'Analytics Test Kod',
//        'is_active' => true
//    ]);
//
//    // Create test logs with different methods and dates
//    KodLog::factory()->count(3)->create([
//        'kod_id' => $this->kod->id,
//        'method' => 'link',
//        'accessed_at' => now()
//    ]);
//
//    KodLog::factory()->count(2)->create([
//        'kod_id' => $this->kod->id,
//        'method' => 'qr',
//        'accessed_at' => now()->subDay()
//    ]);
//
//    KodLog::factory()->create([
//        'kod_id' => $this->kod->id,
//        'method' => 'search',
//        'accessed_at' => now()->subDays(2)
//    ]);
// });
//
// test('it shows analytics dashboard', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('analyticstest')
//               // Navigate to Analytics
//               ->click("[data-id='{$this->kod->id}'] [data-actions-trigger]") // Open action menu
//               ->waitForText('Analytics')
//               ->clickLink('Analytics')
//               ->assertPathIs("/app/kods/{$this->kod->id}/analytics")
//               // Verify analytics components
//               ->assertPresent('.fi-analytics-dashboard')
//               ->assertSee('Total Accesses')
//               ->assertSee('Access Methods')
//               ->assertSee('Timeline');
//    });
// });
//
// test('it displays access methods distribution', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/analytics")
//               // Check method distribution
//               ->assertSee('Access Methods')
//               ->assertPresent('.fi-method-distribution')
//               ->assertSee('Link (3)')
//               ->assertSee('QR (2)')
//               ->assertSee('Search (1)');
//    });
// });
//
// test('it shows access timeline', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/analytics")
//               // Check timeline elements
//               ->assertSee('Timeline')
//               ->assertPresent('.fi-access-timeline')
//               // Verify date ranges
//               ->assertSee(now()->format('Y-m-d'))
//               ->assertSee(now()->subDay()->format('Y-m-d'))
//               ->assertSee(now()->subDays(2)->format('Y-m-d'));
//    });
// });
//
// test('it can filter analytics by date', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/analytics")
//               // Use date filter
//               ->click('[data-filter="date"]')
//               ->waitFor('.fi-date-picker')
//               // Select last 7 days
//               ->click('[data-range="last-7-days"]')
//               ->waitFor('.fi-loading-indicator')
//               ->waitUntilMissing('.fi-loading-indicator')
//               // Verify filtered data
//               ->assertSee('Last 7 days')
//               ->assertSee('Total: 6');
//    });
// });
//
// test('it shows insights page', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/insights")
//               // Verify insights components
//               ->assertPresent('.fi-insights-dashboard')
//               ->assertSee('Performance Metrics')
//               ->assertSee('Usage Patterns')
//               ->assertSee('Trends');
//    });
// });
//
// test('it displays performance metrics', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/insights")
//               // Check metrics
//               ->assertSee('Total Accesses: 6')
//               ->assertSee('Unique Visitors')
//               ->assertSee('Average Daily Access')
//               // Verify metric cards
//               ->assertPresent('.fi-metric-card');
//    });
// });
//
// test('it shows usage patterns', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/insights")
//               // Check patterns section
//               ->assertSee('Usage Patterns')
//               ->assertPresent('.fi-patterns-chart')
//               // Verify pattern details
//               ->assertSee('Most Active Times')
//               ->assertSee('Popular Access Methods');
//    });
// });
//
// test('it can export analytics data', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit("/app/kods/{$this->kod->id}/analytics")
//               // Click export button
//               ->click('[data-button-action="export"]')
//               ->waitForText('Export Analytics')
//               // Select export options
//               ->select('format', 'csv')
//               ->check('[name="include_details"]')
//               ->click('[type="submit"]')
//               // Verify export started
//               ->waitForText('Export started')
//               ->assertSee('Your download will begin shortly');
//    });
// });
