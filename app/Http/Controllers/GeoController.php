<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;
use Stevebauman\Location\Facades\Location;

class GeoController extends Controller
{
    public function index(Request $request)
    {
        $ip = $request->ip(); //; Static IP: $ip = '162.159.24.227';
        $currentUserInfo = Location::get($ip);

        return $ip;
    }

    public function lookup()
    {
        //Try query the geolocation information of 8.8.8.8 IP address
        $records = IP2LocationLaravel::get('175.137.153.97', 'bin');

        echo 'IP Number             : '.$records['ipNumber'].'<br>';
        echo 'IP Version            : '.$records['ipVersion'].'<br>';
        echo 'IP Address            : '.$records['ipAddress'].'<br>';
        echo 'Country Code          : '.$records['countryCode'].'<br>';
        echo 'Country Name          : '.$records['countryName'].'<br>';
        echo 'Region Name           : '.$records['regionName'].'<br>';
        echo 'City Name             : '.$records['cityName'].'<br>';
        echo 'Latitude              : '.$records['latitude'].'<br>';
        echo 'Longitude             : '.$records['longitude'].'<br>';
        echo 'Time Zone             : '.$records['timeZone'].'<br>';
        echo 'ZIP Code              : '.$records['zipCode'].'<br>';
    }
}
