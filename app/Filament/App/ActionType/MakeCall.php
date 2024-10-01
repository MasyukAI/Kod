<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Validator;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class MakeCall implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($data): array
    {
        $data['phone'] = $data['value'];

        return $data->toArray();
    }

    public static function getFields(): array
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

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Make Call';
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['phone'];
        unset($data['phone']);

        return $data;
    }

    public static function setHint($value): string
    {
        return 'Make Call';
    }
}
