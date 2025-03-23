<?php

declare(strict_types=1);

namespace App\Http\Drivers;

use Exception;
use Illuminate\Support\Fluent;
use Ip2location\IP2LocationLaravel\Facade\IP2LocationLaravel;
use Stevebauman\Location\Drivers\Driver;
use Stevebauman\Location\Position;
use Stevebauman\Location\Request;

final class Ip2Location extends Driver
{
    /**
     * @throws Exception
     */
    protected function process(Request $request): Fluent
    {
        $response = IP2LocationLaravel::get($request->getIp());

        return new Fluent($response);
    }

    protected function hydrate(Position $position, Fluent $location): Position
    {
        // Use ->get('key', 'fallback') to retrieve each field; cast as string (or float)
        // so that typed properties in $position are properly initialized.
        $position->ip = (string) $location->get('ipNumber', '');
        $position->countryName = (string) $location->get('countryName', '');
        $position->countryCode = (string) $location->get('countryCode', '');
        $position->regionName = (string) $location->get('regionName', '');
        $position->cityName = (string) $location->get('cityName', '');
        $position->zipCode = (string) $location->get('zipCode', '');
        $position->postalCode = (string) $location->get('zipCode', '');
        $position->latitude = (string) $location->get('latitude', '');
        $position->longitude = (string) $location->get('longitude', '');
        $position->timezone = (string) $location->get('timeZone', '');

        return $position;
    }
}
