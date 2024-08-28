<?php

use App\Livewire\Hub;
use App\Livewire\Kod;
use Illuminate\Support\Facades\Route;

//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});
Route::get('test', 'App\Http\Controllers\TestController@lookup');

Route::get('location', function () {
    $stateName = \App\Models\SocialMedia::all()->pluck('name', 'id')->toArray();

    return $stateName;

});

Route::get('@{inputKod}', Hub::class);

Route::get('{inputKod?}/{inputSub?}', Kod::class);

Route::fallback(function () {
    return redirect('/');
});
