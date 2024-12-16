<?php

declare(strict_types=1);

namespace App\Services;

final class ActionTypeParser
{
    public function __construct(protected string $actionType) {}

    public function __invoke(): string
    {
        return 'App\\Filament\\App\\ActionType\\'.str_replace(' ', '', $this->actionType);
    }
}
