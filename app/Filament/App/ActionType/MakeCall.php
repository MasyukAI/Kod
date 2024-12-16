<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Validator;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class MakeCall implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['phone'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        return [
            PhoneInput::make('phone')
                ->label('Phone Number')
                ->columnStart(1)
                ->validationMessages([
                    'phone' => 'The :attribute number is not valid.',
                ])
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, callable $set) {
                    // Perform phone number validation when state is updated
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:AUTO'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Make Call';
    }

    public static function goToUrl($kod): string
    {
        return 'tel://'.$kod->value;
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['phone'];
        unset($data['phone']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Make Call';
    }
}
