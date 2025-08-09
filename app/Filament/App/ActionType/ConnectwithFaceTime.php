<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use Filament\Schemas\Components\Utilities\Get;
use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use libphonenumber\PhoneNumberType as libPhoneNumberType;
use Stevebauman\Location\Facades\Location;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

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
                ->required()
                ->hiddenLabel()
                ->inline()
                ->live()
                ->columnStart(1)
                ->options([
                    'phone' => 'Phone',
                    'email' => 'Email',
                ])
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
            PhoneInput::make('facetime_phone')
                ->label('Phone Number')
                ->columnStart(1)
                ->required()
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->ipLookup(fn () => rescue(fn () => Location::get()->countryCode, app()->getLocale(), report: false))
                ->live(debounce: 500)
                ->validationAttribute('phone')
                ->validateFor('AUTO', [libPhoneNumberType::MOBILE, libPhoneNumberType::FIXED_LINE])
                ->afterStateUpdated(function ($state): void {
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:AUTO,mobile' | 'phone:AUTO,fixed_line'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')) && $get('facetime_type') === 'phone'),
            TextInput::make('facetime_email')
                ->label('Email')
                ->email()
                ->maxLength(255)
                ->columnStart(1)
                ->required()
                ->rules(['email:rfc,dns'])
                ->afterStateUpdated(function ($state): void {
                    $validator = Validator::make(
                        ['email' => $state],
                        ['email' => 'email:rfc,dns']
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->live(debounce: 250)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')) && $get('facetime_type') === 'email'),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Connect with FaceTime';
    }

    public static function goToUrl($kod): string
    {
        return 'facetime:'.$kod->action->value;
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
        $imagePath = 'ui/presets/facetime.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Connect with FaceTime <img src="'.Storage::url($imagePath).'" alt="FaceTime" class="ml-2 h-4 w-4" /></span>') : 'Connect with FaceTime';
    }
}
