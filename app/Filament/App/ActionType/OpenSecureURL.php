<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Rules\ValidateUrl;
use App\Rules\ValidateUrlWithDomain;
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

final class OpenSecureURL implements ActionTypeInterface
{
    use ActionTypeTrait;

    protected static ?bool $urlFormat = null;

    protected static ?bool $urlValidity = null;

    protected static $ownerRecord;

    public static function getDataFillForm($record): array
    {
        self::$urlValidity = true;
        $record['secure_url'] = $record['value'];

        return $record->toArray();
    }

    public static function getPresetFields()
    {
        return [
            TextInput::make('secure_url')
                ->required()
                ->helperText('Please ensure correct capitalization')
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->afterStateUpdated(function ($state, Get $get, Set $set) {
                    $prefix = $get('prefix');
                    $suffix = $get('suffix');
                    $domain = $get('domain');

                    if (! empty($state)) {
                        if ($domain) {
                            $set('secure_url', self::processUrl($state));
                        } else {
                            $set('secure_url', self::extractUsername($state, $prefix, $suffix));
                        }
                    }
                })
                ->maxLength(2000)
                ->rules(fn (Get $get) => $get('domain') ? [
                    new ValidateUrlWithDomain($get('domain')),
                    new ValidateUrl('https://'),
                ] : [])
                ->live(debounce: 500)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->label('URL')
                ->prefix(fn (Get $get) => $get('protocol').$get('prefix'), isInline: true)
                ->suffix(fn (Get $get) => $get('suffix'), isInline: true),
            Placeholder::make('test_link')
                ->label('Test Link')
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->content(function (Get $get): HtmlString {
                    $link = $get('protocol').$get('prefix').$get('secure_url').$get('suffix');

                    return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                }),
        ];
    }

    public static function extractUsername($value, $prefix, $suffix): string
    {
        $value = rtrim((string) $value, '/');

        if ($prefix) {
            $value = preg_replace('/^(?:https?:\/\/)?[^\/]+\/@?\/?/', '', $value);
        }

        if ($suffix) {
            $parsedUrl = parse_url($value);
            $host = $parsedUrl['host'] ?? '';

            $hostParts = explode('.', $host);

            if (count($hostParts) > 2) {

                $value = $hostParts[0];
            }
        }

        return $value;
    }

    public static function visibleTo($actionType): bool
    {
        return $actionType === 'Open Secure URL';
    }

    public static function getFields($ownerRecord): array
    {
        self::$ownerRecord = $ownerRecord;

        return [
            TextInput::make('secure_url')
                ->extraInputAttributes(['name' => 'mountedTableActionsData.0.secure_url'])
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, Get $get, $state) use ($ownerRecord) {
                    if (! empty($state)) {
                        if ($ownerRecord->preset_id) {
                            $domain = $ownerRecord->preset->domain;
                            $set('secure_url', $domain ? self::processUrl($state) : self::extractUsername($state, $ownerRecord->preset->prefix, $ownerRecord->preset->suffix));
                        } else {
                            $set('secure_url', self::processUrl($state));
                        }
                    }
                })
                ->maxLength(2000)
                ->label('URL')
                ->rules(fn (Get $get) => [
                    $ownerRecord->preset?->domain
                        ? new ValidateUrlWithDomain($ownerRecord->preset->domain)
                        : new ValidateUrl('https://', record: self::$ownerRecord),
                    new ValidateUrl('https://', record: self::$ownerRecord),
                ])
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

                        $parsedUrl = parse_url('https://'.$state);

                        $hostAndPath = $parsedUrl['host'].($parsedUrl['path'] ?? '');

                        $self = config('filament.domain').'/'.self::$ownerRecord->fullKod;

                        if ($hostAndPath === $self) {
                            self::$urlValidity = false;

                            return;
                        }

                        if (self::$ownerRecord->preset_id) {
                            $url = self::$ownerRecord->preset->prefix ? 'https://'.self::$ownerRecord->preset->prefix.$state : 'https://'.$state.self::$ownerRecord->preset->suffix;
                        } else {
                            $url = 'https://'.$state;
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

                        $livewire->resetErrorBag('mountedTableActionsData.0.secure_url');

                        $livewire->validateOnly('mountedTableActionsData.0.secure_url', [
                            'mountedTableActionsData.0.secure_url' => new ValidateUrl('https://', $response, self::$ownerRecord),
                        ]);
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
                    if (self::$ownerRecord->preset_id) {
                        return self::$ownerRecord->preset->prefix ? 'https://'.self::$ownerRecord->preset->prefix : 'https://';
                    }

                    return 'https://';
                }, true)
                ->suffix(function () {
                    if (self::$ownerRecord->preset_id) {
                        return self::$ownerRecord->preset->suffix ? self::$ownerRecord->preset->suffix : '';
                    }

                    return '';
                }, true)
                ->visible(fn (Get $get) => self::visibleTo($get('action_type'))),
            Placeholder::make('test_secure_url')
                ->label('Test Link')
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get) => self::visibleTo($get('action_type')))
                ->content(function (Get $get): HtmlString {
                    if (self::$ownerRecord->preset_id) {
                        $link = self::$ownerRecord->preset->prefix
                            ? 'https://'.self::$ownerRecord->preset->prefix.$get('secure_url')
                            : 'https://'.$get('secure_url').self::$ownerRecord->preset->suffix;
                    } else {
                        $link = 'https://'.$get('secure_url');
                    }

                    return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                }),
        ];
    }

    public static function setMutateDataForm($data): array
    {
        $data['value'] = $data['secure_url'];
        unset($data['secure_url']);

        return $data;
    }

    public static function setHint($kod): string
    {
        $fullUrl = $kod->preset_id ?
            ($kod->prefix ? $kod->prefix.$kod->value : $kod->value.$kod->suffix) :
            $kod->value;
        $hostName = UrlParser::urlToHost('https://'.$fullUrl);

        return 'Go to '.$hostName;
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

            return '<a target="_blank" href="https://'.$link.'">'.$link.'</a>';
        } else {
            return '<a target="_blank" href="https://'.$value.'">'.$value.'</a>';
        }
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
            return 'https://'.($preset->prefix ? $preset->prefix.$value : $value.$preset->suffix);
        } else {
            return 'https://'.$value;
        }
    }

    public static function goToUrl($kod): string
    {
        if ($kod->preset_id) {
            return 'https://'.($kod->prefix ? $kod->prefix.$kod->value : $kod->value.$kod->suffix);
        } else {
            return 'https://'.$kod->value;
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
