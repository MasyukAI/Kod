<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use Illuminate\Support\Facades\Route;

//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

Route::get('/color', function () {

    $kod = App\Models\Kod::withoutGlobalScopes(['user'])
        ->where('parent_id', config('services.qr.color_id'))
        ->with('qr')
        ->get();

    $result = $kod->mapWithKeys(function ($item) {
        return [$item->qr->id => $item->kod];
    });

    return $result;
});

Route::get('@{inputKod}', Mention::class);

Route::get('{inputKod?}/{inputSub?}', Kod::class);

Route::fallback(function () {
    return redirect('/');
});
