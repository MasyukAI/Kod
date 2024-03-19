<?php

use App\Models\Code;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main', ['code' => '']);
});

Route::get('/@{code?}', function ($code = "") {
    return $code;
});

Route::get('/{code?}', function ($code = '') {

    if($code === '') {
        return view('main', ['code' => strtoupper($code)]);
    }

    $foundCode = Code::where('code', strtoupper($code))->first();

    if (!$foundCode) {
        return view('main', ['code' => strtoupper($code)]);
    }

    return redirect($foundCode->url);
});
