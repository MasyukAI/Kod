<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Radio;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use libphonenumber\PhoneNumberType as libPhoneNumberType;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

final class MakeCall implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        if (Str::startsWith($record['value'], '+')) {
            $record['phone_type'] = 'call_phone';
            $record['call_phone'] = $record['value'];
        } else {
            $record['phone_type'] = 'call_custom';
            $record['call_custom'] = $record['value'];
        }

        return $record->toArray();
    }

    public static function getPresetFields(): array
    {
        return [
            PhoneInput::make('call_custom')
                ->label('Toll-Free')
                ->required()
                ->placeholderNumberType('TOLL_FREE')
                ->columnStart(1)
                ->live(debounce: 500)
                ->showFlags(true)
                ->ipLookup(function () {
                    return rescue(fn () => Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);
                })
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->validationAttribute('toll free')
                ->validateFor('AUTO', [libPhoneNumberType::TOLL_FREE], false)
                ->afterStateUpdated(function ($state, callable $set) {
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:AUTO,toll_free'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->countryStatePath('call_phone_country')
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Make Call';
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            Radio::make('phone_type')
                ->required()
                ->hiddenLabel()
                ->inline()
                ->live()
                ->columnStart(1)
                ->options([
                    'call_phone' => 'Standard',
                    'call_custom' => 'Toll-Free',
                ])
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')) && (
                    $get('sub') !== 'tollfree' && $ownerRecord?->preset?->sub !== 'tollfree'
                )
                ),
            PhoneInput::make('call_phone')
                ->label('Phone Number')
                ->columnStart(1)
                ->required()
                ->live(debounce: 500)
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->validationAttribute('phone')
                ->ipLookup(function () {
                    return rescue(fn () => Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);
                })
                ->validateFor('AUTO', [libPhoneNumberType::MOBILE, libPhoneNumberType::FIXED_LINE], false)
                ->afterStateUpdated(function ($state, callable $set) {
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:AUTO,!toll_free'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')) &&
                    (
                        $get('sub') !== 'tollfree' &&
                        $ownerRecord?->preset?->sub !== 'tollfree'
                    ) &&
                    $get('phone_type') === 'call_phone'
                ),
            PhoneInput::make('call_custom')
                ->label('Toll-Free')
                ->required()
                ->placeholderNumberType('TOLL_FREE')
                ->columnStart(1)
                ->live(debounce: 500)
                ->showFlags(true)
                ->ipLookup(function () {
                    return rescue(fn () => Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);
                })
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->validationAttribute('toll free')
                ->validateFor('AUTO', [libPhoneNumberType::TOLL_FREE], false)
                ->afterStateUpdated(function ($state, callable $set) {
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:toll_free'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->countryStatePath('call_phone_country')
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')) &&
                    ($get('phone_type') === 'call_custom' || $get('sub') === 'tollfree')
                ),
        ];
    }

    public static function goToUrl($kod): string
    {
        return 'tel://'.$kod->value;
    }

    public static function setMutateDataForm($data): array
    {
        if (array_key_exists('call_phone', $data)) {
            $data['value'] = $data['call_phone'];
            unset($data['call_phone']);
        } elseif (array_key_exists('call_custom', $data)) {
            $data['value'] = $data['call_custom'];
            unset($data['call_custom']);
            unset($data['call_phone_country']);
        }

        unset($data['phone_type']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Make Call';
    }
}
