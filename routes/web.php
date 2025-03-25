<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Livewire\Kod;
use App\Models\EarnReferral;
use App\Models\Kod as KodModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;
use Stevebauman\Location\Facades\Location;
use Wallo\FilamentCompanies\Http\Controllers\OAuthController;

Route::get('refer', function (): mixed {
    $user = auth()->user();

    $kod = KodModel::withoutGlobalScope('owner')->find('01jq4h7rscbg210e4we530nfbw');

    $referrals = $user->kods()->with(['firstReferrals', 'lastReferrals'])->get()
        ->flatMap(function ($kod) {
            return $kod->firstReferrals->merge($kod->lastReferrals);
        });

//    $referrals = EarnReferral::whereIn('first_kod_id',
//        $user->kods()->pluck('id')
//    )->get();

    return $referrals;
})->name('refer');

Route::get('flush6195', function (): Illuminate\Http\Response {
    Cache::flush();

    Session::flush();

    $response = new Illuminate\Http\Response('Cache, Session and Cookie cleared');
    $response->withCookie(Cookie::forget('kde'));

    return $response;

})->name('clear');

if (app()->environment('local')) {
    Route::get('/debug/cookie', function (Request $request) {
        $cookieData = Cookie::has('kde')
            ? json_decode(Cookie::get('kde'), true)
            : null;

        if ($cookieData) {
            return response()->json([
                'status' => 'success',
                'cookie' => $cookieData,
                'raw' => Cookie::get('kde'),
            ]);
        }

        return response()->json([
            'status' => 'empty',
            'message' => 'No earn_referral cookie found.',
        ]);
    })->name('debug.cookie');
}

Route::get('/test-tesseract', function (): string|false|null {
    return shell_exec('tesseract --version'); // Should return something like "tesseract 5.x.x"
});

Route::domain('app.'.config('filament.domain'))->group(function (): void {
    Route::get('/oauth/{provider}', [OAuthController::class, 'redirectToProvider'])->name('oauth.redirect');
    Route::get('/oauth/{provider}/callback', [OAuthController::class, 'handleProviderCallback'])->name('oauth.callback');
});

Route::get('cf', function (): array {
    $clientIp = request()->header('CF-Connecting-IP');
    $ip = $clientIp ?: request()->ip();

    // Get IP2Location data
    $ip2LocationData = IP2LocationLaravel::get($ip, 'bin');

    // Get Location data from stevebauman/location package (uses our custom IP2Location driver)
    $locationData = Location::get($ip);

    return [
        'request_ip' => request()->ip(),
        'cf_ip' => $clientIp,
        'used_ip' => $ip,
        'ip2location' => [
            'ip_number' => $ip2LocationData['ipNumber'] ?? null,
            'ip_version' => $ip2LocationData['ipVersion'] ?? null,
            'ip_address' => $ip2LocationData['ipAddress'] ?? null,
            'country_code' => $ip2LocationData['countryCode'] ?? null,
            'country_name' => $ip2LocationData['countryName'] ?? null,
            'region_name' => $ip2LocationData['regionName'] ?? null,
            'city_name' => $ip2LocationData['cityName'] ?? null,
            'latitude' => $ip2LocationData['latitude'] ?? null,
            'longitude' => $ip2LocationData['longitude'] ?? null,
        ],
        'location' => $locationData ? [
            'ip' => $locationData->ip,
            'country_name' => $locationData->countryName,
            'country_code' => $locationData->countryCode,
            'region_name' => $locationData->regionName,
            'city_name' => $locationData->cityName,
            'latitude' => $locationData->latitude,
            'longitude' => $locationData->longitude,
        ] : null,
    ];
})->name('cf');

Route::domain('about.'.config('filament.domain'))->group(function (): void {
    Route::get('/', fn () => view('about.about'))->name('about');

    Route::get('/howkodworks', fn () => view('about.howkodworks'))->name('howkodworks');

    Route::prefix('policies')->group(function (): void {
        Route::get('/terms', fn () => view('about.policies.terms'))->name('terms');

        Route::get('/privacy', fn () => view('about.policies.privacy'))->name('privacy');
    });
});

// QR Code Download Routes
Route::get('/qr/download/{type}/{slug}', fn ($type, $slug) => response()->json(['message' => "QR Code download for {$type} - {$slug}"]))->name('qr.download');

// Analytics Routes
Route::get('/filament/resources/kods/{record}/analytics', fn ($record) => response()->json(['message' => "Analytics for record {$record}"]))->name('filament.resources.kods.analytics');

Route::get('cart', function (): void {
    //    return view('policies/privacy');
})->name('cart');

Route::get('/', Kod::class)->name('home');

// Route::middleware([ThrottleRequests::class.':60,1'])->group(function () {
Route::get('@{inputKod}', Hub::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+')->name('hub');
Route::get('{inputKod}', Kod::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+')->name('kod');
// });
