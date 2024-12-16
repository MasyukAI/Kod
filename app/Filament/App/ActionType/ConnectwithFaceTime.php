<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Stevebauman\Location\Facades\Location;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class ConnectwithFaceTime implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        if (Str::contains($record['value'], '@')) {
            $record['facetime_type'] = 'email';
            $record['facetime_email'] = $record['value'];
        } else {
            $record['facetime_type'] = 'phone';
            $record['facetime_phone'] = $record['value'];
        }

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            Radio::make('facetime_type')
                ->hiddenLabel()
                ->inline()
                ->live()
                ->columnStart(1)
                ->options([
                    'phone' => 'Phone',
                    'email' => 'Email',
                ])
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            PhoneInput::make('facetime_phone')
                ->label('Phone Number')
                ->columnStart(1)
                ->validationMessages([
                    'phone' => 'The :attribute number is not valid.',
                ])
                ->required()
                ->ipLookup(function () {
                    return rescue(fn () => Location::get()->countryCode, app()->getLocale(), report: false);
                })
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
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')) && $get('facetime_type') === 'phone'),
            TextInput::make('facetime_email')
                ->label('Email')
                ->email()
                ->columnStart(1)
                ->required()
                ->afterStateUpdated(function ($state, callable $set) {
                    $validator = Validator::make(
                        ['email' => $state],
                        ['email' => 'email']
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->live()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')) && $get('facetime_type') === 'email'),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Connect with FaceTime';
    }

    public static function goToUrl($kod): string
    {
        return 'facetime:'.$kod->value;
    }

    public static function setMutateDataForm($data): array
    {
        if (array_key_exists('facetime_email', $data)) {
            $data['value'] = $data['facetime_email'];
            unset($data['facetime_email']);
        } elseif (array_key_exists('facetime_phone', $data)) {
            $data['value'] = $data['facetime_phone'];
            unset($data['facetime_phone']);
        }

        unset($data['facetime_type']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Connect with FaceTime';
    }
}
