<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use Filament\Schemas\Components\Utilities\Get;
use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use libphonenumber\PhoneNumberType as libPhoneNumberType;
use Stevebauman\Location\Facades\Location;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

final class SendSMS implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static bool $phoneValidity = true;

    public static function getDataFillForm($record): array
    {
        $dataToFill = json_decode((string) $record['value'], true);

        $record['sms_phone'] = $dataToFill['sms_phone'];
        $record['sms_message'] = $dataToFill['sms_message'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            PhoneInput::make('sms_phone')
                ->required()
                ->label('Phone Number')
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->columnStart(1)
                ->ipLookup(fn () => rescue(fn () => Location::get()->countryCode, app()->getLocale(), report: false))
                ->live(debounce: 250)
                ->validationAttribute('phone')
                ->validateFor('AUTO', [libPhoneNumberType::MOBILE, libPhoneNumberType::FIXED_LINE])
                ->afterStateUpdated(function ($state): void {
                    $validator = Validator::make(
                        ['phone' => $state],
                        ['phone' => 'phone:AUTO,mobile' | 'phone:AUTO,fixed_line'] // AUTO detects country from the phone number
                    );

                    if ($validator->fails()) {
                        self::$phoneValidity = false;
                        self::setValidAction(false);
                    } else {
                        self::$phoneValidity = true;
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
            Textarea::make('sms_message')
                ->maxLength(2000)
                ->label('Message')
                ->columnStart(1)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Send SMS';
    }

    public static function setMutateDataForm($data): array
    {
        $dataToStore = [
            'sms_phone' => $data['sms_phone'],
            'sms_message' => $data['sms_message'],
        ];

        $data['value'] = json_encode($dataToStore);

        unset($data['sms_phone']);
        unset($data['sms_message']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $imagePath = 'ui/presets/sms.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Send SMS <img src="'.Storage::url($imagePath).'" alt="SMS" class="ml-2 h-4 w-4" /></span>') : 'Send SMS';
    }

    public static function goToUrl($kod): string
    {
        // Decode the JSON value
        $wa = json_decode((string) $kod->action->value, true);

        // Ensure $wa is an array and contains the required keys
        if (is_array($wa) && isset($wa['sms_phone'])) {
            // Check if 'sms_message' exists and is not null
            $text = isset($wa['sms_message']) ? '?&body='.urlencode((string) $wa['sms_message']) : '';

            // Construct the link
            $link = $wa['sms_phone'].$text;

            // Return the constructed SMS URL
            return 'sms:'.$link;
        }

        // Fallback if $wa is null or does not contain required keys
        return 'sms:';
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        return self::display($value, $ownerRecord);
    }

    public static function display($value, $ownerRecord): string
    {
        $wa = json_decode((string) $value, true);

        return $wa['sms_phone'].($wa['sms_message'] ? ' : '.$wa['sms_message'] : '');
    }
}
