<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;

class ComposeEmail implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['email'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            TextInput::make('email')
                ->required()
                ->email()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Compose Email';
    }

    public static function goToUrl($kod): string
    {
        return 'mailto:'.$kod->value;
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['email'];
        unset($data['email']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Compose Email';
    }
}
