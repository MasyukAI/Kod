<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use Illuminate\Support\Facades\Route;

//Route::get('shot', function()
//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

Route::get('qr', function () {
    $gen = new \SimpleSoftwareIO\QrCode\Generator();

    return $gen->format('svg')->generate('hello');
    //$gen->email('foo@bar.com')->generate();
});

Route::get('@{inputCode}', Mention::class);

Route::get('{inputCode?}', Kod::class)->where('inputCode', '.*');
