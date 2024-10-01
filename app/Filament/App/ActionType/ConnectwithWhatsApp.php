<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Validator;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class ConnectwithWhatsApp implements ActionTypeInterface
{
    public static function getDataFillForm($data): array
    {
        $dataToFill = json_decode($data['value'], true);

        $data['whatsapp_phone'] = $dataToFill['whatsapp_phone'];
        $data['whatsapp_message'] = $dataToFill['whatsapp_message'];

        return $data->toArray();
    }

    public static function getFields(): array
    {
        return [
            PhoneInput::make('whatsapp_phone')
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
            Textarea::make('whatsapp_message')
                ->label('Message')
                ->columnStart(1)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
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

    public static function setHint($value): string
    {
        return 'Connect with WhatsApp';
    }

    public static function display($value): string
    {
        $display = json_decode($value, true);

        return $display['whatsapp_phone'].($display['whatsapp_message'] ? ' : '.$display['whatsapp_message'] : '');
    }
}
