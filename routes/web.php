<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use DutchCodingCompany\FilamentSocialite\Models\SocialiteUser;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use Stevebauman\Location\Facades\Location;

Route::get('/policies/terms', function () {
    return view('policies/terms');
});

Route::get('/policies/privacy', function () {
    return view('policies/privacy');
});

Route::get('cart', function () {
    return view('policies/privacy');
})->name('cart');

Route::get('/socialite', function () {
    $token = '2wTybxZr9iVHkK4thsNwbA6wYpyddYXGRn4ByI8U';
    $user = new SocialiteUser;

    dd($user->user());
});

Route::get('/geo', 'App\Http\Controllers\GeoController@index');

Route::get('ip', 'App\Http\Controllers\TestController@lookup');

Route::get('location', function () {
    if ($position = Location::get()) {
        // Successfully retrieved position.
        return $position;
    } else {
        echo 'fail';
    }
});

Route::get('dumpRequest', function () {
    return dd(request());
});

Route::get('requestServer', function () {
    return request()->server();
});

Route::get('locations', function () {
    dd(request()->getClientIps());
});

//Route::get('{inputKod?}', Kod::class)->where('inputKod', '.*');

Route::middleware([ThrottleRequests::class.':60,1'])->group(function () {
    Route::get('@{inputKod}', Hub::class)->where('inputKod', '.*');
    Route::get('{inputKod?}', Kod::class)->where('inputKod', '.*');
    // Other routes...
});

Route::fallback(function () {
    return redirect('/');
});
