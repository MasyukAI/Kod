<?php

namespace App\Filament\App\ActionType;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Services\UrlParser;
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
    use ActionTypeTrait;

    protected static ?bool $urlFormat = null;

    protected static bool $urlValidity = false;

    public static function getDataFillForm($data): array
    {
        self::$urlValidity = true;
        $data['secure_url'] = $data['value'];

        return $data->toArray();
    }

    public static function getFields(): array
    {
        return [
            TextInput::make('secure_url')
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, $state) {
                    $set('secure_url', self::processUrl($state));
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

                        $url = $state;

                        try {
                            $response = Http::get($url);

                            if ($response->successful()) {
                                self::$urlValidity = true;
                                self::setValidAction();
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
                ->prefix('https://', true)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            Placeholder::make('test_secure_url')
                ->label('Test Link')
                ->columnStart(1)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->content(function (Get $get, Set $set): HtmlString {
                    $link = 'https://'.$get('secure_url');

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

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Open Secure URL';
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['secure_url'];
        unset($data['secure_url']);

        return $data;
    }

    public static function setHint($value): string
    {
        $hostName = UrlParser::urlToHost('http://'.$value);

        return 'Go to '.$hostName;
    }
}
