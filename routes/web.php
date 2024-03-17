<?php

use Illuminate\Support\Facades\Route;

Route::get('/{code?}', function ($code = "") {
    return view('main')->with('code', $code);
});
