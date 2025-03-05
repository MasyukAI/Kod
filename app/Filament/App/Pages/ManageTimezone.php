<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use App\Settings\GeneralSettings;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

final class ManageTimezone extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $settings = GeneralSettings::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('timezone')
                    ->options(array_combine(timezone_identifiers_list(), timezone_identifiers_list()))
                    ->default(config('app.timezone')),
            ]);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function getView(): string
        {
            return 'filament.app.pages.manage-timezone';
        }
}
