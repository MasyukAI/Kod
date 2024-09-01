<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JsFilamentData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        FilamentAsset::registerScriptData([
            'user' => [
                'country' => auth()->user()?->country,
                'country_code' => auth()->user()?->country_code,
            ],
        ]);

        return $next($request);
    }
}
