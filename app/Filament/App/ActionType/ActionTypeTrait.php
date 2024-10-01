<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;

trait ActionTypeTrait
{
    public static function display($value): string
    {
        return $value;
    }

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }
}
