<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use App\Models\Code;
use Illuminate\Support\Facades\Route;

Route::get('/@{code}', Mention::class);

Route::get('/{code?}', Kod::class);

//Route::get('/{code}', Kod::class);

//Route::get('/{code?}', function ($code = '') {
//
//    if($code === '') {
//        return view('main', ['code' => strtoupper($code)]);
//    }
//
//    $foundCode = Code::where('code', strtoupper($code))->first();
//
//    if (!$foundCode) {
//        return view('main', ['code' => strtoupper($code)]);
//    }
//
//    return redirect($foundCode->data);
//});
