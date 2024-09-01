<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

class GeoController extends Controller
{
    public function index(Request $request)
    {
        $ip = $request->ip(); //; Static IP: $ip = '162.159.24.227';

        return $ip;
        $currentUserInfo = Location::get($ip);

        return $currentUserInfo;
    }
}
