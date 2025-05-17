<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Rules\ValidateUrl;
use App\Rules\ValidateUrlWithDomain;
use App\Services\UrlParser;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use ReflectionClass;

final class OpenSecureURL implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['secure_url'] = $record['value'];

        return $record->toArray();
    }

    public static function getPresetFields(): array
    {
        return [
            TextInput::make('secure_url')
                ->required()
                ->helperText('Please ensure correct capitalization')
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                    if (! empty($state)) {
                        $set('secure_url', preg_replace('(^https?://)', '', $state));
                        $prefix = $get('prefix');
                        $suffix = $get('suffix');
                        $domain = $get('domain');
                        if (! $domain) {
                            $set('secure_url', self::extractUsername($state, $prefix, $suffix));
                        }
                    }
                })
                ->maxLength(2000)
                ->rules(fn (Get $get): array => $get('domain') ? [
                    new ValidateUrlWithDomain($get('domain')),
                    new ValidateUrl('https://'),
                ] : [])
                ->live(debounce: 500)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')))
                ->label('URL')
                ->prefix(fn (Get $get): string => $get('protocol').$get('prefix'), isInline: true)
                ->suffix(fn (Get $get): mixed => $get('suffix'), isInline: true),
            Placeholder::make('test_link')
                ->label('Test Link')
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')))
                ->content(function (Get $get): HtmlString {
                    $link = $get('protocol').$get('prefix').$get('secure_url').$get('suffix');

                    return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                }),
        ];
    }

    public static function extractUsername($value, $prefix, $suffix): string
    {
        $value = mb_rtrim((string) $value, '/');

        if ($prefix) {
            $value = preg_replace('/^(?:https?:\/\/)?[^\/]+\/@?\/?/', '', $value);
        }

        if ($suffix) {
            $parsedUrl = parse_url((string) $value);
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
        return [
            TextInput::make('secure_url')
                ->extraInputAttributes(['name' => 'mountedTableActionsData.0.secure_url'])
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->autocapitalize(false)
                ->afterStateUpdated(function (Set $set, Get $get, $state) use ($ownerRecord): void {
                    if (! empty($state)) {
                        $set('secure_url', preg_replace('(^https?://)', '', $state));
                        if ($ownerRecord->preset_id) {
                            $domain = $ownerRecord->preset->domain;
                            if (! $domain) {
                                $set('secure_url', self::extractUsername($state, $ownerRecord->preset->prefix, $ownerRecord->preset->suffix));
                            }
                        }
                    }
                })
                ->maxLength(2000)
                ->label('URL')
                ->rules(fn (Get $get): array => [
                    $ownerRecord->preset?->domain
                        ? new ValidateUrlWithDomain($ownerRecord->preset->domain)
                        : new ValidateUrl('https://', record: $ownerRecord),
                    new ValidateUrl('https://', record: $ownerRecord),
                ])
                ->columnSpanFull()
                ->live(debounce: 500)
                ->required()
                ->prefix(function () use ($ownerRecord): string {
                    if ($ownerRecord->preset_id) {
                        return $ownerRecord->preset->prefix ? 'https://'.$ownerRecord->preset->prefix : 'https://';
                    }

                    return 'https://';
                }, true)
                ->suffix(function () use ($ownerRecord) {
                    if ($ownerRecord->preset_id) {
                        return $ownerRecord->preset->suffix ?: '';
                    }

                    return '';
                }, true)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
            Placeholder::make('test_secure_url')
                ->label('Test Link')
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')))
                ->content(function (Get $get) use ($ownerRecord): HtmlString {
                    if ($ownerRecord->preset_id) {
                        $link = $ownerRecord->preset->prefix
                            ? 'https://'.$ownerRecord->preset->prefix.$get('secure_url')
                            : 'https://'.$get('secure_url').$ownerRecord->preset->suffix;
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
            ($kod->preset->prefix ? $kod->preset->prefix.$kod->action->value : $kod->action->value.$kod->preset->suffix) :
            $kod->action->value;
        $hostName = UrlParser::urlToHost('https://'.$fullUrl);
        
        // Check for preset's image first
        if ($kod->preset_id && $kod->preset->sub) {
            $imagePath = 'ui/presets/' . strtolower($kod->preset->sub) . '.svg';
            if (Storage::exists($imagePath)) {
                return Blade::render('<span class="inline-flex items-center">Go to '.$hostName. ' <img src="'.Storage::url($imagePath).'" alt="'.$hostName.'" class="ml-1 h-4 w-4" /></span>');
            }
        }
        
        // If not preset or preset image doesn't exist, try to use hostname-based image
        $domainName = self::extractWebName('https://'.$hostName);
        if ($domainName) {
            $domainImagePath = 'ui/presets/' . strtolower($domainName) . '.svg';
            if (Storage::exists($domainImagePath)) {
                return Blade::render('<span class="inline-flex items-center">Go to '.$hostName. ' <img src="'.Storage::url($domainImagePath).'" alt="'.$hostName.'" class="ml-1 h-4 w-4" /></span>');
            }
        }
        
        // Fallback to just text if no image is available
        return 'Go to '.$hostName;
    }

    public static function display($value, $ownerRecord): string
    {
        if ($ownerRecord->preset_id) {
            return $ownerRecord->preset->prefix ? $ownerRecord->preset->prefix.$value : $value.$ownerRecord->preset->suffix;
        }

        return $value;
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        if ($ownerRecord->preset_id) {
            $link = $ownerRecord->preset->prefix ? $ownerRecord->preset->prefix.$value : $value.$ownerRecord->preset->suffix;

            return '<a target="_blank" href="https://'.$link.'">'.$link.'</a>';
        }

        return '<a target="_blank" href="https://'.$value.'">'.$value.'</a>';
    }

    public static function logo($kod): string
    {
        $value = $kod->action->value ?? $kod->action->value;

        $host = mb_strtolower((string) self::extractWebName('https://'.$value));

        $imagePath = 'images/presets/'.$host.'.svg';

        if (Storage::exists($imagePath)) {
            return $host;
        }

        return mb_strtolower(new ReflectionClass(self::class)->getShortName());
    }

    public static function url($value, $preset): string
    {
        if ($preset) {
            return 'https://'.($preset->prefix ? $preset->prefix.$value : $value.$preset->suffix);
        }

        return 'https://'.$value;
    }

    public static function goToUrl($kod): string
    {
        if ($kod->preset_id) {
            return 'https://'.($kod->preset->prefix ? $kod->preset->prefix.$kod->action->value : $kod->action->value.$kod->preset->suffix);
        }

        return 'https://'.$kod->action->value;
    }
}
