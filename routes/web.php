<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Stevebauman\Location\Facades\Location;

Route::get('/session', function () {

    dd(session()->all());
    // ...
});

Route::get('/socialite', function () {
    $user = Socialite::driver('google')->stateless()->user();

    dd($user);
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

Route::get('@{inputKod}', Hub::class)->where('inputKod', '.*');

Route::get('{inputKod?}', Kod::class)->where('inputKod', '.*');

Route::fallback(function () {
    return redirect('/');
});
