<?php

declare(strict_types=1);

namespace App\Http\Drivers;

use Illuminate\Support\Fluent;
use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;
use Stevebauman\Location\Drivers\Driver;
use Stevebauman\Location\Position;
use Stevebauman\Location\Request;

final class Ip2Location extends Driver
{
    protected function process(Request $request): Fluent
    {
        $response = IP2LocationLaravel::get($request->getIp(), 'bin');

        return new Fluent($response);
    }

    protected function hydrate(Position $position, Fluent $location): Position
    {
        $position->ipNumber = $location->ipNumber;
        $position->ipVersion = $location->ipVersion;
        $position->countryName = $location->countryName;
        $position->countryCode = $location->countryCode;
        $position->regionName = $location->regionName;
        $position->cityName = $location->cityName;
        $position->zipCode = $location->zipCode;
        $position->postalCode = $location->zipCode;
        $position->latitude = (string) $location->latitude;
        $position->longitude = (string) $location->longitude;
        $position->timezone = $location->timeZone;

        return $position;
    }
}
