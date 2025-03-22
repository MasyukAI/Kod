<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class JsFilamentData
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        FilamentAsset::registerScriptData([
            'user' => [
                'country' => auth()->user()?->country?->name,
                'country_code' => auth()->user()?->country?->iso2 ? mb_strtolower((string) auth()->user()?->country?->iso2) : null,
            ],
        ]);

        return $next($request);
    }
}
