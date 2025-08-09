<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use Filament\Schemas\Components\Utilities\Get;
use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use libphonenumber\PhoneNumberType as libPhoneNumberType;
use Stevebauman\Location\Facades\Location;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

final class ConnectwithWhatsApp implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static bool $phoneValidity = true;

    public static function getDataFillForm($record): array
    {
        $dataToFill = json_decode((string) $record['value'], true);

        $record['whatsapp_phone'] = $dataToFill['whatsapp_phone'];
        $record['whatsapp_message'] = $dataToFill['whatsapp_message'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            PhoneInput::make('whatsapp_phone')
                ->required()
                ->label('Phone Number')
                ->focusNumberFormat(PhoneInputNumberType::E164)
                ->displayNumberFormat(PhoneInputNumberType::NATIONAL)
                ->inputNumberFormat(PhoneInputNumberType::E164)
                ->columnStart(1)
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
                        self::$phoneValidity = false;
                        self::setValidAction(false);
                    } else {
                        self::$phoneValidity = true;
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
            Textarea::make('whatsapp_message')
                ->maxLength(2000)
                ->label('Message')
                ->columnStart(1)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        ];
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
        $imagePath = 'ui/presets/whatsapp.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Connect with Whatsapp <img src="'.Storage::url($imagePath).'" alt="WhatsApp" class="ml-2 h-4 w-4" /></span>') : 'Connect with WhatsApp';
    }

    public static function url($value, $preset): string
    {
        $wa = json_decode((string) $value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode((string) $wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        return 'https://'.$link;
    }

    public static function goToUrl($kod): string
    {
        $wa = json_decode((string) $kod->action->value, true);

        // Ensure $wa is an array and contains the necessary keys before accessing them
        if (is_array($wa)) {
            $text = isset($wa['whatsapp_message']) && $wa['whatsapp_message'] ? '?text='.urlencode((string) $wa['whatsapp_message']) : '';

            // Check if 'whatsapp_phone' exists in the array before using it
            if (isset($wa['whatsapp_phone'])) {
                $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;
            } else {
                // Handle the case where 'whatsapp_phone' is missing
                $link = ''; // or assign a default value if necessary
            }
        } else {
            // Handle the case where $wa is null or not an array
            $link = ''; // or handle accordingly
        }

        return 'https://'.$link;
    }

    public static function display($value, $ownerRecord): string
    {
        $wa = json_decode((string) $value, true);

        return $wa['whatsapp_phone'].($wa['whatsapp_message'] ? ' : '.$wa['whatsapp_message'] : '');
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        $wa = json_decode((string) $value, true);

        $text = $wa['whatsapp_message'] ? '?text='.urlencode((string) $wa['whatsapp_message']) : '';

        $link = 'wa.me/'.Str::ltrim($wa['whatsapp_phone'], '+').$text;

        $display = $wa['whatsapp_phone'].($wa['whatsapp_message'] ? ' : '.$wa['whatsapp_message'] : '');

        return '<a target="_blank" href="https://'.$link.'">'.$display.'</a>';
    }
}
