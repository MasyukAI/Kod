<?php

namespace App\Filament\App\ActionType;

interface ActionTypeInterface
{
    public static function getFields(): array;

    public static function getDataFillForm($data): array;

    public static function setMutateDataForm($data): array;

    public static function visibleTo($actionType): ?bool;
}
