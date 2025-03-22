<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class ApplyUserSettings
{
    public function handle(Request $request, Closure $next)
    {
        if (($user = Auth::user()) && $settings = $user->settings) {
            if ($settings->locale) {
                app()->setLocale($settings->locale);
            }
        }

        return $next($request);
    }
}
