<?php

namespace App\Filament\App\ActionType;

interface ActionTypeInterface
{
    public static function getFields($ownerRecord): array;

    public static function getDataFillForm($record): array;

    public static function setMutateDataForm($data): array;

    public static function visibleTo($actionType): ?bool;

    public static function setValidAction($bool = true): void;

    public static function setHint($value): string;
}
