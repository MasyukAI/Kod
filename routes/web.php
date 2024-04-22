<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use Illuminate\Support\Facades\Route;
use Spatie\Browsershot\Browsershot;

//Route::get('shot', function()
//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

Route::get('qr', function () {
    $gen = new \SimpleSoftwareIO\QrCode\Generator();

    return $gen->format('svg')->generate('hello');
    //$gen->email('foo@bar.com')->generate();
});

Route::get('@{codeString}', Mention::class);

Route::get('{codeString?}', Kod::class)->where('codeString', '.*');
