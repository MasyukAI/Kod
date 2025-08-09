<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use Filament\Schemas\Components\Utilities\Get;
use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use libphonenumber\PhoneNumberType as libPhoneNumberType;
use Stevebauman\Location\Facades\Location;
use Throwable;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

final class ConnectwithiMessage implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $dataToFill = json_decode((string) $record['value'], true);

        if (Str::contains($dataToFill['imessage_address'], '@')) {
            $record['imessage_type'] = 'email';
            $record['imessage_email'] = $dataToFill['imessage_address'];
        } else {
            $record['imessage_type'] = 'phone';
            $record['imessage_phone'] = $dataToFill['imessage_address'];
        }

        $record['imessage_message'] = $dataToFill['imessage_message'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            Radio::make('imessage_type')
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
            PhoneInput::make('imessage_phone')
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
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')) && $get('imessage_type') === 'phone'),
            TextInput::make('imessage_email')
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
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')) && $get('imessage_type') === 'email'),
            Textarea::make('imessage_message')
                ->maxLength(2000)
                ->label('Message')
                ->columnStart(1)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Connect with iMessage';
    }

    /**
     * @throws Throwable
     */
    public static function setMutateDataForm($data): array
    {
        $address = null; // Initialize the variable explicitly

        if (array_key_exists('imessage_email', $data)) {
            $address = $data['imessage_email'];
        } elseif (array_key_exists('imessage_phone', $data)) {
            $address = $data['imessage_phone'];
        }

        throw_if($address === null, new InvalidArgumentException('Either imessage_email or imessage_phone must be provided.'));

        $dataToStore = [
            'imessage_address' => $address,
            'imessage_message' => $data['imessage_message'],
        ];

        $data['value'] = json_encode($dataToStore);

        unset($data['imessage_email'], $data['imessage_phone'], $data['imessage_message'], $data['imessage_type']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $imagePath = 'ui/presets/imessage.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Connect with iMessage <img src="'.Storage::url($imagePath).'" alt="iMessage" class="ml-2 h-4 w-4" /></span>') : 'Connect with iMessage';
    }

    public static function goToUrl($kod): string
    {
        // Decode the JSON value
        $wa = json_decode((string) $kod->action->value, true);

        // Ensure $wa is an array and contains the required keys
        if (is_array($wa) && isset($wa['imessage_address'])) {
            // Check if 'imessage_message' exists and is not null
            $text = isset($wa['imessage_message']) ? '?&body='.urlencode((string) $wa['imessage_message']) : '';

            // Construct the link
            $link = $wa['imessage_address'].$text;

            // Return the constructed iMessage URL
            return 'imessage:'.$link;
        }

        // Fallback if $wa is null or does not contain required keys
        return 'imessage:';
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        return self::display($value, $ownerRecord);
    }

    public static function display($value, $ownerRecord): string
    {
        $wa = json_decode((string) $value, true);

        return $wa['imessage_address'].($wa['imessage_message'] ? ' : '.$wa['imessage_message'] : '');
    }
}
