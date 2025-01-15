<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Rules\ValidateUrl;
use App\Services\UrlParser;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use ReflectionClass;

final class OpenURL implements ActionTypeInterface
{
    use ActionTypeTrait;

    public static function getDataFillForm($record): array
    {
        $record['non_secure_url'] = $record['value'];

        return $record->toArray();
    }

    public static function getFields($ownerRecord): array
    {
        return [
            TextInput::make('non_secure_url')
                ->autocapitalize(false)
                ->maxLength(2000)
                ->label('URL')
                ->extraAlpineAttributes(['@input' => 'event.target.value = event.target.value.replace(/\s+/g, "")'])
                ->afterStateUpdated(function (Set $set, $state) {
                    if (! empty($state)) {
                        $set('non_secure_url', preg_replace('(^https?://)', '', $state));
                    }
                })
                ->rules(fn () => new ValidateUrl('http://', record: $ownerRecord))
                ->columnSpanFull()
                ->live(debounce: 250)
                ->required()
                ->prefix(function () {
                    return 'http://';
                }, true)
                ->suffix(function () use ($ownerRecord) {
                    if ($ownerRecord->preset_id) {
                        return $ownerRecord->preset->suffix ? $ownerRecord->preset->suffix : '';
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
}
