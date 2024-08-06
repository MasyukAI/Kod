<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use Illuminate\Support\Facades\Route;

//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

Route::get('@{inputKod}', Mention::class);

Route::get('{inputKod?}/{inputSub?}', Kod::class);

Route::fallback(function () {
    return redirect('/');
});
