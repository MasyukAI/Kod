<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Get;

class DisplayMessage implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($data): array
    {
        $data['message'] = $data['value'];

        return $data->toArray();
    }

    public static function getFields(): array
    {
        return [
            RichEditor::make('message')
                ->tooltip('Characters includes underlying HTML tags')
                ->hint(fn ($state, $component) => $component->getMaxLength() - strlen($state).' characters remaining')
                ->maxLength(3000)
                ->label('Message')
                ->columnSpanFull()
                ->live(debounce: 500)
                ->afterStateUpdated(function ($state) {
                    if (strlen($state) > 0 && strlen($state) <= 3000) {
                        self::setValidAction();
                    } else {
                        self::setValidAction(false);
                    }
                })
                ->disableToolbarButtons(['attachFiles'])
                ->required()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
        ];
    }

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Display Message';
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['message'];
        unset($data['message']);

        return $data;
    }

    public static function setHint($value): string
    {
        return 'Display Message';
    }
}
