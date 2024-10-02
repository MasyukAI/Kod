<?php

namespace App\Services;

use Illuminate\Support\Str;

class ActionTypeParser
{
    public function __construct(protected string $actionType) {}

    public function __invoke(): string
    {
        $className = Str::replace(' ', '', $this->actionType);
        $classWithNamespace = "App\\Filament\\App\\ActionType\\$className";

        return $classWithNamespace;
    }
}
