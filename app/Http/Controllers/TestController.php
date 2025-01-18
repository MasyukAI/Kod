<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;

final class TestController extends Controller
{
    // Create a lookup function for display
    public function lookup(): void
    {
        //        dd(request()->server());
        $records = IP2LocationLaravel::get('2001:d08:e9:d81e:a4ef:8b70:2b9:be19', 'bin');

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
