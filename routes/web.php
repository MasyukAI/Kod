<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use App\Models\Code;
use Illuminate\Support\Facades\Route;
use Spatie\Browsershot\Browsershot;

//Route::get('shot', function()
//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

Route::get('@{code}', Mention::class);

Route::get('{codeString?}', Kod::class);
