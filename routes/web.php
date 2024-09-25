<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Support\Facades\Route;
use Stevebauman\Location\Facades\Location;

Route::get('/defer', function () {

    defer(fn () => 1 + 1);

    // ...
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
