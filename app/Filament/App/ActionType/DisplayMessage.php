<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use FilamentTiptapEditor\Enums\TiptapOutput;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;

final class DisplayMessage implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        return [
            //            TiptapEditor::make('message')
            //                ->directory("kods/$ownerRecord->id/actions")
            //                ->output(TiptapOutput::Json)
            //                ->extraInputAttributes(['style' => 'min-height: 12rem;'])
            //                ->label('Message')
            //                ->columnSpanFull()
            //                ->required()
            //                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Display Message';
    }

    public static function goToUrl($kod): string
    {
        return $kod->url;
    }

    public static function setMutateDataForm($data): array
    {
        $data['message'] = json_encode($data['message']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $imagePath = 'ui/presets/message.svg';

        return Storage::exists($imagePath) ?
            Blade::render('<span class="inline-flex items-center">Display Message <img src="'.Storage::url($imagePath).'" alt="Message" class="ml-2 h-4 w-4" /></span>') : 'Display Message';
    }
}
