<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Joelwmale\Cart\Facades\CartFacade;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(App\Http\Middleware\ApplyUserSettings::class);
        if (env('APP_ENV') === 'production') {
            $middleware->replace(
                Illuminate\Http\Middleware\TrustProxies::class,
                Monicahq\Cloudflare\Http\Middleware\TrustProxies::class
            );
        }

        //        $middleware->web(append: [
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyHtml::class,
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyCss::class,
        //            //                    \Fahlisaputra\Minify\Middleware\MinifyJavascript::class,
        //        ]);
        $middleware->alias([
            'apply.settings' => App\Http\Middleware\ApplyUserSettings::class,
            'Cart' => CartFacade::class,
            'auth' => Filament\Http\Middleware\Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
