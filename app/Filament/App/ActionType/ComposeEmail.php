<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

final class ComposeEmail implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['email'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord = null): array
    {
        return [
            TextInput::make('email')
                ->required()
                ->maxLength(255)
                ->columnStart(1)
                ->live(debounce: 250)
                ->email()
                ->rules(['email:rfc,dns'])
                ->afterStateUpdated(function ($state): void {
                    $validator = Validator::make(
                        ['email' => $state],
                        ['email' => ['email:rfc,dns']]
                    );

                    if ($validator->fails()) {
                        self::setValidAction(false);
                    } else {
                        self::setValidAction();
                    }
                })
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Compose Email';
    }

    public static function goToUrl($kod): string
    {
        return 'mailto:'.$kod->action->value;
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['email'];
        unset($data['email']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $imagePath = 'ui/presets/email.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Compose Email <img src="'.Storage::url($imagePath).'" alt="Email" class="ml-2 h-4 w-4" /></span>') : 'Compose Email';
    }
}
