<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Services\UrlParser;
use Exception;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HtmlString;
use ReflectionClass;

final class OpenURL implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static ?bool $urlFormat = null;

    protected static bool $urlValidity = false;

    protected static $ownerRecord;

    public static function getDataFillForm($record): array
    {
        self::$urlValidity = true;
        $record['url'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        self::$ownerRecord = $ownerRecord;

        return [
            TextInput::make('url')
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, $state) {
                    $set('url', self::processUrl($state));
                })
                ->label('URL')
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->hintAction(Action::make('validateURL')
                    ->label('Validate URL')
                    ->color(function () {
                        return self::$urlFormat ? 'success' : 'grey';
                    })
                    ->icon('heroicon-m-clipboard')
                    ->action(function ($state) {
                        if ($state === null) {
                            self::$urlValidity = false;

                            return;
                        }

                        $self = config('filament.domain').'/'.self::$ownerRecord->fullKod;

                        if ($state === $self) {
                            self::$urlValidity = false;

                            return;
                        }

                        if (self::$ownerRecord->preset_id) {
                            $url = self::$ownerRecord->preset->prefix ? self::$ownerRecord->preset->prefix.$state : $state.self::$ownerRecord->preset->suffix;
                        } else {
                            $url = $state;
                        }

                        try {
                            $response = Http::get($url);

                            if ($response->successful()) {
                                self::$urlValidity = true;
                                self::setValidAction();
                            } else {
                                self::$urlValidity = false;
                            }
                        } catch (Exception $e) {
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
                ->prefix(function () {
                    return 'http://';
                }, true)
                ->suffix(function () {
                    if (self::$ownerRecord->preset_id) {
                        return self::$ownerRecord->preset->suffix ? self::$ownerRecord->preset->suffix : '';
                    }

                    return '';
                }, true)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            Placeholder::make('test_url')
                ->label('Test Link')
                ->columnStart(1)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->content(function (Get $get): HtmlString {
                    $link = 'http://'.$get('url');

                    return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                }),
        ];
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Open URL';
    }

    public static function logo($kod): string
    {
        $value = $kod->value ?? $kod->action->value;

        $host = self::extractWebName('http://'.$value);

        $imagePath = 'storage/images/presets/'.strtolower($host).'.svg';

        if (file_exists(public_path($imagePath))) {
            return $host;
        } else {
            return strtolower((new ReflectionClass(__CLASS__))->getShortName());
        }
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['url'];
        unset($data['url']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $fullUrl = $kod->preset_id ?
            ($kod->prefix ? $kod->prefix.$kod->value : $kod->value.$kod->suffix) :
            $kod->value;
        $hostName = UrlParser::urlToHost('http://'.$fullUrl);

        return 'Go to '.$hostName;
    }

    public static function url($value, $preset): string
    {
        if ($preset) {
            return 'http://'.($preset->prefix ? $preset->prefix.$value : $value.$preset->suffix);
        } else {
            return 'http://'.$value;
        }
    }

    public static function goToUrl($kod): string
    {
        if ($kod->preset_id) {
            return 'http://'.($kod->prefix ? $kod->prefix.$kod->value : $kod->value.$kod->suffix);
        } else {
            return 'http://'.$kod->value;
        }
    }

    public static function display($value, $ownerRecord): string
    {
        if ($ownerRecord->preset_id) {
            return $ownerRecord->preset->prefix ? $ownerRecord->preset->prefix.$value : $value.$ownerRecord->preset->suffix;
        } else {
            return $value;
        }
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        if ($ownerRecord->preset_id) {
            $link = $ownerRecord->preset->prefix ? $ownerRecord->preset->prefix.$value : $value.$ownerRecord->preset->suffix;

            return '<a target="_blank" href="http://'.$link.'">'.$link.'</a>';
        } else {
            return '<a target="_blank" href="http://'.$value.'">'.$value.'</a>';
        }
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

    protected static function extractWebName($url)
    {
        // Parse the URL to get the components
        $parsedUrl = parse_url($url);

        // Check if a scheme (protocol) is present
        if (isset($parsedUrl['scheme'])) {
            $scheme = $parsedUrl['scheme'];

            // Handle http and https protocols
            if ($scheme === 'http' || $scheme === 'https') {
                $host = $parsedUrl['host']; // Extract the host part (e.g., www.maxxima.my)

                // Remove "www." if present and extract the domain
                $hostParts = explode('.', preg_replace('/^www\./', '', $host));

                return $hostParts[0]; // Return the main domain name (e.g., maxxima)
            } else {
                // For other protocols, return the part before the ":" symbol
                return $scheme;
            }
        }

        return null; // Return null if no scheme is present
    }
}
