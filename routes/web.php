<?php

use App\Models\Code;
use Illuminate\Support\Facades\Route;

Route::get('qr', function () {

    $attr = [
        'size' => 300,
        'margin' => 4,
    ];

    $gen = new \SimpleSoftwareIO\QrCode\Generator;

    foreach ($attr as $key => $value) {
        $methodName = $key;
        if (method_exists($gen, $methodName)) {
            $gen = $gen->$methodName($value);
        }
    }

    return $gen->generate('SOMETHING');










    $attr = (new \App\Models\QrCode)->find(1)->getAttributes();

    $bak = collect($attr)->only([
        'size', 'color', 'bg', 'gradient', 'eye', 'eye_color', 'style', 'margin', 'error_correction', 'encoding', 'merge', 'merge_string'
    ])
    ->reject(function ($value) {
        return $value === null;
    });

    $code = "QrCode::";

    foreach ($bak as $key => $value) {
        $code .= "{$key}($value)->";
    }

    $code .= "generate('SOMETHING');";

                    return $code;

    eval($code);
});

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
