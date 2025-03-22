<?php

declare(strict_types=1);

use Illuminate\Support\Fluent;
use Mockery;
use Stevebauman\Location\Facades\Location;

function mockGoogleVisionService(): void
{
    $mock = Mockery::mock('overload:App\Services\GoogleVisionService');
    $mock->shouldReceive('someMethod')
        ->andReturn('mocked response');
}

function mockLocationService(): void
{
    $mockLocation = new Fluent([
        'ip' => '127.0.0.1',
        'countryName' => 'United States',
        'countryCode' => 'US',
        'regionName' => 'California',
        'cityName' => 'San Francisco',
        'zipCode' => '94105',
        'latitude' => '37.7749',
        'longitude' => '-122.4194',
        'timeZone' => 'America/Los_Angeles',
    ]);
    Location::partialMock()->shouldReceive('get')->andReturn($mockLocation);
}
