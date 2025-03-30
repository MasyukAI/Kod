<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class SetPermissionTeamId
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('Middleware Set Permission Id');

        if (! empty(auth()->user())) {
            setPermissionsTeamId(config('filament-shield.default_company_id') ?? Company::first()?->id);
        }

        return $next($request);
    }
}
