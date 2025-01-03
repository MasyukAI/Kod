<?php

declare(strict_types=1);

namespace App\Services;

use App\Filament\App\Contracts\ActionTypeInterface;
use InvalidArgumentException;
use LogicException;

final class ActionTypeParser
{
    public function __construct(protected string $actionType) {}

    public function __invoke(): ActionTypeInterface
    {
        $className = 'App\\Filament\\App\\ActionType\\'.str_replace(' ', '', $this->actionType);

        if (! class_exists($className)) {
            throw new InvalidArgumentException("Class $className does not exist.");
        }

        $instance = new $className;

        if (! $instance instanceof ActionTypeInterface) {
            throw new LogicException("Class $className must implement ActionTypeInterface.");
        }

        return $instance;
    }
}
