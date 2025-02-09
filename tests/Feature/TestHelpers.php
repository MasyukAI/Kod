<?php

use Mockery;

function mockGoogleVisionService()
{
    $mock = Mockery::mock('overload:App\Services\GoogleVisionService');
    $mock->shouldReceive('someMethod')
        ->andReturn('mocked response');
}