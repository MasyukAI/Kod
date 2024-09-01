<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Support\Facades\Route;
use Stevebauman\Location\Facades\Location;

//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});
Route::get('/cert', function () {
    openssl_get_cert_locations();
});

Route::get('ip', 'App\Http\Controllers\TestController@lookup');

Route::get('location', function () {
    if ($position = Location::get()) {
        // Successfully retrieved position.
        echo $position->countryName;
    } else {
        echo 'fail';
    }
});

Route::get('locations', function () {
    dd(request()->getClientIps());
});

Route::get('@{inputKod}', Hub::class);

Route::get('{inputKod?}/{inputSub?}', Kod::class);

Route::fallback(function () {
    return redirect('/');
});
