<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use Filament\Forms\Components\RichEditor;

class DisplayMessage implements ActionTypeInterface
{
    public static function getDataFillForm($data): array
    {
        return $data->toArray();
    }

    public static function getFields(): array
    {
        return [
            RichEditor::make('value_message')
                ->label('Message')
                ->columnSpanFull()
                ->live(debounce: 500)
                ->afterStateUpdated(fn ($state) => $state != null ? ActionsRelationManager::$valid = true : ActionsRelationManager::$valid = false)
                ->disableToolbarButtons(['attachFiles'])
                ->required()
                ->visible(fn () => self::visibleTo()),
        ];
    }

    public static function visibleTo(): bool
    {
        return ActionsRelationManager::$actionType === 'Display Message';
    }

    public static function setMutateDataForm($data): array
    {
        return $data;
    }
}
