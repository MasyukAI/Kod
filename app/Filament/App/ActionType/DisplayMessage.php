<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Get;
use FilamentTiptapEditor\TiptapEditor;

/**
 * @method static RichEditor tooltip(string $text)
 */
final class DisplayMessage implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['message'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        return [
            TiptapEditor::make('message')
               ->directory("kods/{$ownerRecord->id}/actions")
                    ->placeholder('Write something...')
                    ->nodePlaceholders([
                        'paragraph' => 'Start writing your message...',
                        'heading' => 'Insert a heading...',
                    ])
                    ->extraInputAttributes(['style' => 'min-height: 12rem;'])
                ->label('Message')
                ->columnSpanFull()

//                ->live(debounce: 250)
//                ->afterStateUpdated(function ($state): void {
//                    // Ensure $state is always a string
//                    dd($state);
//                    $state = (string) $state;
//
//                    if (mb_strlen($state) > 0 && mb_strlen($state) <= 3000) {
//                        self::setValidAction();
//                    } else {
//                        self::setValidAction(false);
//                    }
//                })
                ->required()
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
        /** @phpstan-ignore method.notFound */
            //            RichEditor::make('message')
            //                ->tooltip('Characters includes underlying HTML tags')
            //                ->hint(fn ($state, $component): string => ($state !== null ? $component->getMaxLength() - mb_strlen((string) $state) : $component->getMaxLength()).' characters remaining'
            //                )
            //                ->maxLength(3000)
            //                ->label('Message')
            //                ->columnSpanFull()
            //                ->live(debounce: 250)
            //                ->afterStateUpdated(function ($state): void {
            //                    // Ensure $state is always a string
            //                    $state = (string) $state;
            //
            //                    if (mb_strlen($state) > 0 && mb_strlen($state) <= 3000) {
            //                        self::setValidAction();
            //                    } else {
            //                        self::setValidAction(false);
            //                    }
            //                })
            //                ->disableToolbarButtons(['attachFiles', 'codeBlock'])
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
        $data['value'] = $data['message'];
        unset($data['message']);

        return $data;
    }

    public static function setHint($kod): string
    {
        return 'Display Message';
    }
}
