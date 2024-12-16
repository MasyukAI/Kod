<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Stevebauman\Location\Facades\Location;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

final class ConnectwithWhatsApp implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static bool $phoneValidity = true;

    public static function getDataFillForm($record): array
    {
        $dataToFill = json_decode($record['value'], true);

        $record['whatsapp_phone'] = $dataToFill['whatsapp_phone'];
        $record['whatsapp_message'] = $dataToFill['whatsapp_message'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            PhoneInput::make('whatsapp_phone')
                ->label('Phone Number')
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->columnStart(1)
                ->ipLookup(function () {
                    return rescue(fn () => Location::get()->countryCode, app()->getLocale(), report: false);
                })
                ->rules(['phone:AUTO'])
                ->validationMessages([
                    'phone' => 'The :attribute number is not valid.',
                ])
                ->live()
                ->afterStateUpdated(function ($state, Get $get) {
                    self::validatePhone($state);

                    if ($state === null && $get('whatsapp_message') !== '') {
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            Textarea::make('whatsapp_message')
                ->afterStateUpdated(function ($state, Get $get) {
                    if ($get('whatsapp_phone') !== '') {
                        self::validatePhone($get('whatsapp_phone'));
                    } elseif (! empty($state)) {
                        self::setValidAction();
                    }
                })
                ->live()
                ->label('Message')
                ->columnStart(1)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function validatePhone($phone): void
    {
        $validator = Validator::make(
            ['phone' => $phone],
            ['phone' => 'phone:AUTO'] // AUTO detects country from the phone number
        );

        if ($validator->fails()) {
            self::$phoneValidity = false;
            self::setValidAction(false);
        } else {
            self::$phoneValidity = true;
            self::setValidAction();
        }
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Connect with WhatsApp';
    }

    public static function setMutateDataForm($data): array
    {
        $dataToStore = [
            'whatsapp_phone' => $data['whatsapp_phone'],
            'whatsapp_message' => $data['whatsapp_message'],
        ];

        $data['value'] = json_encode($dataToStore);

        unset($data['whatsapp_phone']);
        unset($data['whatsapp_message']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Connect with WhatsApp';
    }

    public static function url($value, $ownerRecord): string
    {
        $wa = json_decode($value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode($wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        return 'https://'.$link;
    }

    public static function goToUrl($kod): string
    {
        $wa = json_decode($kod->value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode($wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        return 'https://'.$link;
    }

    public static function display($value, $ownerRecord): string
    {
        $wa = json_decode($value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode($wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        $display = Str::ltrim($wa['whatsapp_phone'], '+').($wa['whatsapp_message'] ? ' : '.$wa['whatsapp_message'] : '');

        return $display;
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        $wa = json_decode($value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode($wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        $display = Str::ltrim($wa['whatsapp_phone'], '+').($wa['whatsapp_message'] ? ' : '.$wa['whatsapp_message'] : '');

        return '<a target="_blank" href="https://'.$link.'">'.$display.'</a>';
    }
}
