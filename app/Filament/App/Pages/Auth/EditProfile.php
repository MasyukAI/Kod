<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Auth;

use App\Models\Country;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;
use Override;
use Stevebauman\Location\Facades\Location;

final class EditProfile extends BaseEditProfile
{
    #[Override]
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                Select::make('country')
                    ->disabled(fn ($record): bool => $record->country !== null)
                    ->helperText(function ($record): ?string {
                        if ($record->country === null) {
                            return 'Please ensure your country selection is correct, as it can only be updated once.';
                        }

                        return null;
                    })
                    ->options(Country::all()->pluck('name', 'name'))
                    ->live()
                    ->required()
                    ->afterStateUpdated(function (Set $set, $state): void {
                        $country = Country::where('name', $state)->value('iso2');
                        $set('country_code', mb_strtolower($country));
                    }),
                Hidden::make('country_code'),
            ]);
    }

    #[Override]
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (empty($data['country_code'])) {
            $data['country'] = Location::get()->countryName;
            $data['country_code'] = mb_strtolower((string) Location::get()->countryCode);
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return '/';
    }
}
