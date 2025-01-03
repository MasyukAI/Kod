<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;

Route::domain('about.'.config('filament.domain'))->group(function () {
    Route::get('/', function () {
        return view('about.about');
    })->name('about');

    Route::get('/howkodworks', function () {
        return view('about.howkodworks');
    })->name('howkodworks');

    Route::prefix('policies')->group(function () {
        Route::get('/terms', function () {
            return view('about.policies.terms');
        })->name('terms');

        Route::get('/privacy', function () {
            return view('about.policies.privacy');
        })->name('privacy');
    });
});

Route::get('cart', function () {
    //    return view('policies/privacy');
})->name('cart');

Route::middleware([ThrottleRequests::class.':60,1'])->group(function () {
    Route::get('@{inputKod}', Hub::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+')->name('hub');
    Route::get('{inputKod?}', Kod::class)->where('inputKod', '[a-zA-Z0-9~._%\/-]+')->name('home');
});

Route::fallback(function () {
    return redirect('/');
});
