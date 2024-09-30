<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Models\ActionType as Type;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HtmlString;

class OpenSecureURL implements ActionTypeInterface
{
    protected static ?bool $urlFormat = null;

    protected static bool $urlValidity = false;

    public static function getDataFillForm($data): array
    {
        return $data->toArray();
    }

    public static function getFields(): array
    {
        return [
            TextInput::make('value')
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, $state) {
                    $set('value', self::processUrl($state));
                })
                ->label('URL')
                ->hintAction(Action::make('validateURL')
                    ->label('Validate URL')
                    ->color(function () {
                        return self::$urlFormat ? 'success' : 'grey';
                    })
                    ->icon('heroicon-m-clipboard')
                    ->action(function (Get $get, Set $set, $state) {
                        if ($state === null) {
                            self::$urlValidity = false;

                            return;
                        }
                        $protocol = Type::find($get('action_type_id'))?->protocol;

                        $url = $state;

                        try {
                            $response = Http::get($url);

                            if ($response->successful()) {
                                self::$urlValidity = true;
                                ActionsRelationManager::$valid = true;
                            } else {
                                self::$urlValidity = false;
                            }
                        } catch (\Exception $e) {
                            self::$urlValidity = false;
                        }
                    }))
                ->columnSpanFull()
                ->suffixIcon(fn () => self::$urlValidity === true
                    ? 'heroicon-o-link'
                    : (self::$urlValidity === false ? 'bx-unlink' : null),
                    isInline: true
                )
                ->suffixIconColor(fn () => self::$urlValidity ? 'success' : 'danger')
                ->live(debounce: 500)
                ->required()
                ->prefix(fn (Get $get) => Type::find($get('action_type_id'))->protocol, isInline: true)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            Placeholder::make('test_link')
                ->label('Test Link')
                ->columnStart(1)
                ->visible(fn (Get $get) => $get('value') !== null)
                ->content(function (Get $get, Set $set): HtmlString {
                    $protocol = $get('action_type') === 'Open URL' ? 'http://' : 'https://';
                    $link = $protocol.$get('value');

                    return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                }),
        ];
    }

    protected static function processUrl($url): ?string
    {
        $url = rtrim($url, '/');

        $urlWithoutProtocol = preg_replace('(^https?://)', '', $url);

        $validator = Validator::make(
            ['url' => 'http://'.$urlWithoutProtocol],
            ['url' => 'url']
        );

        if ($validator->fails()) {
            self::$urlFormat = false;
        } else {
            self::$urlFormat = true;
        }

        return $urlWithoutProtocol;
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Open Secure URL' || $actionType === 'Open URL';
    }

    public static function setMutateDataForm($data): array
    {
        return $data;
    }
}
