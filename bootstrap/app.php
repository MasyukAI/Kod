<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Wearepixel\Cart\Facades\CartFacade;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //        $middleware->replace(
        //            \Illuminate\Http\Middleware\TrustProxies::class,
        //            \Monicahq\Cloudflare\Http\Middleware\TrustProxies::class
        //        );
        //        $middleware->web(append: [
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyHtml::class,
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyCss::class,
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyJavascript::class,
        //        ]);
        $middleware->alias(['Cart' => CartFacade::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
