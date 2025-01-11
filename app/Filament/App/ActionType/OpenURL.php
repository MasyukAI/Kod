<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Rules\ValidateUrl;
use App\Services\UrlParser;
use Exception;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use ReflectionClass;

final class OpenURL implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static ?bool $urlFormat = null;

    protected static ?bool $urlValidity = null;

    protected static $ownerRecord;

    public static function getDataFillForm($record): array
    {
        self::$urlValidity = true;
        $record['non_secure_url'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        self::$ownerRecord = $ownerRecord;

        return [
            TextInput::make('non_secure_url')
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, $state) {
                    if (! empty($state)) {
                        $set('non_secure_url', self::processUrl($state));
                    }
                })
                ->maxLength(2000)
                ->label('URL')
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->rules(fn () => new ValidateUrl('http://', record: self::$ownerRecord))
                ->hintAction(Action::make('validateURL')
                    ->hidden(fn () => self::$urlValidity)
                    ->label('Validate URL')
                    ->color(function () {
                        return self::$urlFormat ? 'success' : 'grey';
                    })
                    ->icon('heroicon-m-clipboard')
                    ->action(function ($state, $livewire) {
                        if ($state === null) {
                            self::$urlValidity = false;

                            return;
                        }

                        $parsedUrl = parse_url('http://'.$state);

                        $hostAndPath = $parsedUrl['host'].(isset($parsedUrl['path']) ? $parsedUrl['path'] : '');

                        $self = config('filament.domain').'/'.self::$ownerRecord->fullKod;

                        if ($hostAndPath === $self) {
                            self::$urlValidity = false;

                            return;
                        }

                        if (self::$ownerRecord->preset_id) {
                            $url = self::$ownerRecord->preset->prefix ? 'http://'.self::$ownerRecord->preset->prefix.$state : 'http://'.$state.self::$ownerRecord->preset->suffix;
                        } else {
                            $url = 'http://'.$state;
                        }

                        try {
                            $response = Http::withHeaders([
                                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                                'Referer' => 'https://www.google.com/',
                            ])->get($url);

                            if ($response->successful()) {
                                self::$urlValidity = true;
                                self::setValidAction();
                            }
                        } catch (Exception $e) {
                            self::$urlValidity = false;
                            $response = null;
                        }

                        $livewire->resetErrorBag('mountedTableActionsData.0.non_secure_url');

                        $livewire->validateOnly('mountedTableActionsData.0.non_secure_url', [
                            'mountedTableActionsData.0.non_secure_url' => new ValidateUrl('http://', $response, self::$ownerRecord),
                        ]);
                    }))
                ->columnSpanFull()
                ->suffixIcon(fn () => self::$urlValidity === true
                    ? 'heroicon-o-link'
                    : (self::$urlValidity === false ? 'bx-unlink' : null),
                    isInline: true
                )
                ->suffixIconColor(fn () => self::$urlValidity ? 'success' : 'danger')
                ->live(debounce: 250)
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
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->content(function (Get $get): HtmlString {
                    $link = 'http://'.$get('non_secure_url');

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

        $host = strtolower(self::extractWebName('https://'.$value));

        $imagePath = 'images/presets/'.$host.'.svg';

        if (Storage::exists($imagePath)) {
            return $host;
        } else {
            return strtolower((new ReflectionClass(__CLASS__))->getShortName());
        }
    }

    public static function url($value, $preset): string
    {
        if ($preset) {
            return 'http://'.($preset->prefix ? $preset->prefix.$value : $value.$preset->suffix);
        } else {
            return 'http://'.$value;
        }
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['non_secure_url'];
        unset($data['non_secure_url']);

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
        $url = rtrim($url, '/'); // Remove trailing slashes

        // If no protocol is present, prepend "http://" for validation purposes
        $urlWithProtocol = preg_match('(^https?://)', $url) ? $url : 'http://'.$url;

        // Validate the URL
        if (! filter_var($urlWithProtocol, FILTER_VALIDATE_URL)) {
            self::$urlFormat = false;

            return $url;
        }

        self::$urlFormat = true;

        // Return the URL without the protocol
        return preg_replace('(^https?://)', '', $urlWithProtocol);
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
