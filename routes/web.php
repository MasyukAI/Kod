<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;

Route::get('/policies/terms', function () {
    return view('policies/terms');
});

Route::get('/policies/privacy', function () {
    return view('policies/privacy');
});

Route::get('cart', function () {
    return view('policies/privacy');
})->name('cart');

Route::middleware([ThrottleRequests::class.':60,1'])->group(function () {
    Route::get('@{inputKod}', Hub::class)->where('inputKod', '[a-zA-Z0-9~._@\/-]+');
    Route::get('{inputKod?}', Kod::class)->where('inputKod', '[a-zA-Z0-9~._%\/-]+');
});

Route::fallback(function () {
    return redirect('/');
});
