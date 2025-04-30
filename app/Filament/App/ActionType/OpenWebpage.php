<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;

final class OpenWebpage implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        return [];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Open Webpage';
    }

    public static function goToUrl($kod): string
    {
        return 'https://google.com';
    }

    public static function setMutateDataForm($data): array
    {
        // We don't need to store any value for this action type
        // as it will redirect to the Web.php page
        $data['value'] = '';

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'This action will open the webpage editor.';
    }

    public static function display($value, $ownerRecord): string
    {
        return 'Webpage Editor';
    }

    public static function displaySetup($value, $ownerRecord): string|array
    {
        return 'Webpage Editor';
    }

    public static function url($value, $preset): string
    {
        // For OpenWebpage, we don't use the value directly
        // Instead, we'll return a placeholder that will be replaced with the actual URL
        return 'webpage://';
    }
}