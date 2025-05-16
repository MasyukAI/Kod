<?php

declare(strict_types=1);

namespace App\Filament\App\Contracts;

interface ActionTypeInterface
{
    public static function getFields($ownerRecord): array;

    public static function getDataFillForm($record): array;

    public static function setMutateDataForm($data): array;

    public static function visibleTo($actionType): ?bool;

    public static function setValidAction($bool = true): void;

    public static function setHint($kod): string;

    public static function logo($kod): string;

    public static function goToUrl($kod): string;

    public static function display($value, $ownerRecord): string;

    public static function displaySetup($value, $ownerRecord): string|array|null;

    public static function url($value, $preset): string;
}
