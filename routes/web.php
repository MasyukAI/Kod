<?php

use App\Livewire\Kod;
use App\Livewire\Mention;
use Illuminate\Support\Facades\Route;

//use App\Livewire\SubKod;

//Route::get('shot', function()

//{
//    Browsershot::url('https://malaysiakini.com')->fullPage()->save(public_path('mkini.png'));
//});

//Route::get('qr', function () {
//    $gen = new \SimpleSoftwareIO\QrCode\Generator();
//
//    return $gen->format('svg')->generate('hello');
//    //$gen->email('foo@bar.com')->generate();
//});
//
//Route::get('@{inputKod}', Mention::class);
// This is the main route to handle codes
//Route::get('{inputKod}/{inputSubKod}', function ($inputKod, $inputSubKod) {
//    $combined = $inputKod.'/'.$inputSubKod;
//
//    return app()->call(Kod::class, ['inputKod' => $combined], 'mount');
//});
//Route::get('{inputKod}/{inputSubKod}', SubKod::class);

Route::domain('account.kod.my')->group(function () {
    Route::get('/imagick', function () {
        $module = 'imagick'; // Change this to the module you want to check

        if (extension_loaded($module)) {
            echo "$module is loaded!";
        } else {
            echo "$module is not loaded.";
        }
    });

    Route::get('/example', function () {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
        $module = 'imagick'; // Change this to the module you want to check

        if (extension_loaded($module)) {
            echo "$module is loaded!";
        } else {
            echo "$module is not loaded.";
        }
    });
});

Route::get('imagick', function () {
    $module = 'imagick'; // Change this to the module you want to check

    if (extension_loaded($module)) {
        echo "$module is loadedd!";
    } else {
        echo "$module is not loaded.";
    }
});

Route::get('infophp', fn () => phpinfo());

Route::get('@{inputKod}', Mention::class);

Route::get('{inputKod?}/{inputSub?}', Kod::class);

Route::fallback(function () {
    return redirect('/');
});
