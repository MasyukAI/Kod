<?php

declare(strict_types=1);

namespace App\Filament\App\ActionType;

use App\Filament\App\Contracts\ActionTypeInterface;
use App\Filament\App\Traits\ActionTypeTrait;
use App\Rules\ValidateUrl;
use App\Services\UrlParser;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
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
                ->afterStateUpdated(function (Set $set, $state): void {
                    if (! empty($state)) {
                        $set('non_secure_url', preg_replace('(^https?://)', '', $state));
                    }
                })
                ->rules(fn (): ValidateUrl => new ValidateUrl('http://', record: $ownerRecord))
                ->columnSpanFull()
                ->live(debounce: 250)
                ->required()
                ->prefix(fn (): string => 'http://', true)
                ->suffix(function () use ($ownerRecord) {
                    if ($ownerRecord->preset_id) {
                        return $ownerRecord->preset->suffix ?: '';
                    }

                    return '';
                }, true)
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type'))),
            Placeholder::make('test_url')
                ->label('Test Link')
                ->extraAttributes(['class' => 'break-all'])
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => self::visibleTo($get('action_type')))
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
            return 'http://'.($preset->prefix ? $preset->prefix.$value : $value.$preset->suffix);
        }

        return 'http://'.$value;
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
            ($kod->preset->prefix ? $kod->preset->prefix.$kod->action->value : $kod->action->value.$kod->preset->suffix) :
            $kod->action->value;
        $hostName = UrlParser::urlToHost('http://'.$fullUrl);

        if ($hostName !== '' && $hostName !== '0') {
            $domainImagePath = 'ui/presets/'.mb_strtolower($hostName).'.svg';
            if (Storage::exists($domainImagePath)) {
                return Blade::render('<span class="inline-flex items-center">Go to '.$hostName.' <img src="'.Storage::url($domainImagePath).'" alt="'.$hostName.'" class="ml-2 h-4 w-4" /></span>');
            }
            // Use default url.svg if domain image doesn't exist
            $defaultImagePath = 'ui/presets/url.svg';
            if (Storage::exists($defaultImagePath)) {
                return Blade::render('<span class="inline-flex items-center">Go to '.$hostName.' <img src="'.Storage::url($defaultImagePath).'" alt="'.$hostName.'" class="ml-2 h-4 w-4" /></span>');
            }
        }

        // Fallback to just text if no image is available
        return 'Go to '.$hostName;
    }

    public static function goToUrl($kod): string
    {
        if ($kod->preset_id) {
            return 'http://'.($kod->preset->prefix ? $kod->preset->prefix.$kod->action->value : $kod->action->value.$kod->preset->suffix);
        }

        return 'http://'.$kod->action->value;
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

            return '<a target="_blank" href="http://'.$link.'">'.$link.'</a>';
        }

        return '<a target="_blank" href="http://'.$value.'">'.$value.'</a>';
    }
}
