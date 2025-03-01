<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Support\Facades\Route;
use Wallo\FilamentCompanies\Http\Controllers\OAuthController;

Route::domain('app.'.config('filament.domain'))->group(function (): void {
    Route::get('/oauth/{provider}', [OAuthController::class, 'redirectToProvider'])->name('oauth.redirect');
    Route::get('/oauth/{provider}/callback', [OAuthController::class, 'handleProviderCallback'])->name('oauth.callback');
});

Route::get('cf', function () {
    $clientIp = request()->header('CF-Connecting-IP');

    // Fallback to the default IP if the header isn't present
    $ip = $clientIp ?: request()->ip();

    return [request()->ip(), $clientIp];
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
Route::get('/qr/download/{type}/{slug}', function ($type, $slug) {
    return response()->json(['message' => "QR Code download for {$type} - {$slug}"]);
})->name('qr.download');

// Analytics Routes
Route::get('/filament/resources/kods/{record}/analytics', function ($record) {
    return response()->json(['message' => "Analytics for record {$record}"]);
})->name('filament.resources.kods.analytics');

Route::get('cart', function (): void {
    //    return view('policies/privacy');
})->name('cart');

Route::get('/', Kod::class)->name('home');

// Route::middleware([ThrottleRequests::class.':60,1'])->group(function () {
Route::get('@{inputKod}', Hub::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+')->name('hub');
Route::get('{inputKod}', Kod::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+')->name('kod');
// });
