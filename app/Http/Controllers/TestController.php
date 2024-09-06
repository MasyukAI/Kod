<?php

namespace App\Http\Controllers;

use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;

class TestController extends Controller
{
    //Create a lookup function for display
    public function lookup()
    {
        dd(request());
        $records = IP2LocationLaravel::get(request()->ip(), 'bin');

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
