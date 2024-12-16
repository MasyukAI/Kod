<?php

declare(strict_types=1);

namespace App\Filament\App\Traits;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use ReflectionClass;

trait ActionTypeTrait
{
    public static function display($value, $ownerRecord): string
    {
        return $value;
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        return $value;
    }

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }

    public static function url()
    {
        return null;
    }

    public static function logo($kod): string
    {
        return strtolower((new ReflectionClass(__CLASS__))->getShortName());
    }
}
