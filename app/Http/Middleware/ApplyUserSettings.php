<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Closure;
use Carbon\Carbon;
use Stevebauman\Location\Facades\Location;

class ApplyUserSettings
{
    public function handle(Request $request, Closure $next)
    {
        if ($user = Auth::user()) {
            if ($settings = $user->settings) {
                if ($settings->locale) {
                    app()->setLocale($settings->locale);
                }
            }
        }
        return $next($request);
    }
}