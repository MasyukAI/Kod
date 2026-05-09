<?php

declare(strict_types=1);

namespace App\Services;

use App\Filament\App\Contracts\ActionTypeInterface;
use InvalidArgumentException;
use LogicException;
use Throwable;

final readonly class ActionTypeParser
{
    public function __construct(private string $actionType) {}

    /**
     * @throws Throwable
     */
    public function __invoke(): ActionTypeInterface
    {
        $className = 'App\\Filament\\App\\ActionType\\'.str_replace(' ', '', $this->actionType);

        throw_unless(class_exists($className), InvalidArgumentException::class, "Class $className does not exist.");

        $instance = new $className;

        throw_unless($instance instanceof ActionTypeInterface, LogicException::class, "Class $className must implement ActionTypeInterface.");

        return $instance;
    }
}
