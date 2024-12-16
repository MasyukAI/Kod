<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

final class GeoController extends Controller
{
    public function index(Request $request)
    {
        $currentUserInfo['ip'] = Location::get($request->ip());
        $currentUserInfo['clientIp'] = Location::get($request->getClientIp());

        return $currentUserInfo;
    }
}
