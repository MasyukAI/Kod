<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Schemas;

use App\Models\Kod;
use App\Models\ReservedKod;
use App\Rules\CreateKod;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

final class KodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->extraAttributes([
                'x-data' => '{
    kodPreview: \'kod\',
    tempPreview: \'\',
    hubPreview: \'@kod\',
    country: \'country\',
    sanitizeKod($event) {
        $wire.data[\'kod\'] = $event.target.value.replace(/[^A-Za-z0-9~._-]/g, \'\');
        let previousCheckAvailability = $wire.checkAvailability;
        $wire.checkAvailability = $wire.data[\'kod\'].length < 5 ? false : true;
        if (previousCheckAvailability !== $wire.checkAvailability || $wire.kodAvailability !== null) {
            $wire.kodAvailability = null;
            $wire.$refresh();
        }
    }
}',
                'x-init' => '$wire.data[\'kod\'] = \'\', $wire.data[\'affix\'] = \'suffix\', $wire.data[\'country\'] = false',
                'x-effect' => 'country = $wire.data[\'country\'] ? window.filamentData.user.country_code + \'/\' : \'\', tempPreview = $wire.data[\'affix\'] === \'prefix\' ? \'kod\' + $wire.data[\'kod\'] : $wire.data[\'kod\'] + \'kod\', kodPreview = country + tempPreview, hubPreview = \'@\' + kodPreview'
            ])
            ->components([
                TextInput::make('kod')
                    ->extraAlpineAttributes([
                        '@input' => 'sanitizeKod($event)',
                        ':class' => '$wire.data[\'affix\'] == \'suffix\' && \'text-right\'',
                    ], true)
                    ->inputMode('text')
                    ->autocapitalize(false)
                    ->hintAction(Action::make('Check Availability')
                        ->hidden(fn ($livewire): bool => ! $livewire->checkAvailability)
                        ->label('Check Availability')
//                        ->color(fn ($livewire) => dd($livewire))
                        ->icon('tabler-checkup-list')
                        ->action(function (Get $get, $livewire, ?string $state): void {
                            $state = $state ?? '';
                            if (mb_strlen($state) < 5 || mb_strlen($state) > 30) {
                                $livewire->kodAvailability = false;

                                $livewire->resetErrorBag('data.kod');

                                $livewire->validateOnly('data.kod', [
                                    'data.kod' => new CreateKod($get('country'), $get('affix')),
                                ]);

                                return;
                            }

                            $kod = ($get('affix') === 'suffix') ? $state.'kod' : 'kod'.$state;
                            $country = $get('country') ? mb_strtolower((string) auth()->user()?->country?->iso2) : null;

                            $exists = Kod::withoutGlobalScopes(['owner'])
                                ->where('kod', $kod)
                                ->whereNull('parent_id')
                                ->where('country', $country)
                                ->exists();

                            if ($country) {
                                $reserved = ReservedKod::where('kod', $state)
                                    ->whereNull('country')
                                    ->exists() || ReservedKod::where('kod', $state)->where('country', $country)->exists();
                            } else {
                                $reserved = ReservedKod::where('kod', $state)
                                    ->whereNull('country')
                                    ->exists();
                            }

                            $livewire->kodAvailability = ! $exists && ! $reserved;

                            $livewire->checkAvailability = false;

                            $livewire->resetErrorBag('data.kod');

                            $livewire->validateOnly('data.kod', [
                                'data.kod' => new CreateKod($get('country'), $get('affix'), $exists, $reserved),
                            ]);
                        })
                    )
                    ->helperText('5-30 Characters (A-Z a-z 0-9 _-.~)')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet class="w-5 h-5" /><span class="ml-1 align-middle">Kod</span></span>')))
                    ->rules(fn (Get $get): CreateKod => new CreateKod($get('country'), $get('affix')))
                    ->autofocus()
                    ->required()
                    ->maxLength(30)
                    ->minLength(5)
                    ->prefix(function (Get $get): string {
                        $country = $get('country') ? mb_strtolower((string) auth()->user()?->country?->iso2) : null;
                        $affix = $get('affix');

                        if ($affix === 'prefix') {
                            return $country ? $country.' / kod' : 'kod';
                        }

                        return $country ? $country.' / ' : '';
                    }, isInline: true)
                    ->suffix(fn (Get $get): string => $get('affix') === 'suffix' ? 'kod' : '', isInline: true)
                    ->suffixIcon(fn ($livewire): ?string => $livewire->kodAvailability === true
                        ? 'mdi-code-tags-check'
                        : ($livewire->kodAvailability === false ? 'gmdi-code-off' : null),
                        isInline: true
                    )
                    ->suffixIconColor(fn ($livewire): string => $livewire->kodAvailability ? 'success' : 'danger')
                    ->columnSpan(2)
                    ->hiddenOn('view')
                    ->visibleOn('create'),
                Checkbox::make('country')
                    ->disabled(fn (): bool => ! auth()->user()?->country?->iso2)
                    ->live()
                    ->label(function (): string|HtmlString {
                        ds(auth()->user()?->country?->iso2);
                        $country = auth()->user()?->country?->iso2;

                        if ($country) {
                            return 'Country Prefix ( '.mb_strtolower($country).' )';
                        }

                        return new HtmlString('<span>Country Prefix</span> <a href="/profile">(Update your profile to enable)</a>');
                    })
                    ->afterStateUpdated(function (Get $get, $livewire): void {
                        $livewire->kodAvailability = null;
                        if (mb_strlen((string) $get('kod')) > 5) {
                            $livewire->checkAvailability = true;
                        }
                        $livewire->countryChecked = (bool) $get('country');
                    })
                    ->columnSpan(2)
                    ->hidden(fn () => auth()->user()->kods()
                        ->where('is_test', false)
                        ->where('is_premium', false)
                        ->whereNotNull('country')
                        ->exists())
                    ->visibleOn('create'),
                Radio::make('affix')
                    ->label('Affix (kod)')
                    ->inlineLabel()
                    ->inline()
                    ->options([
                        'prefix' => 'Prefix',
                        'suffix' => 'Suffix',
                    ])
                    ->live()
                    ->afterStateUpdated(function (Get $get, $livewire): void {
                        $livewire->kodAvailability = null;
                        if (mb_strlen((string) $get('kod')) > 5) {
                            $livewire->checkAvailability = true;
                        }
                    })
                    ->required()
                    ->columnSpan(2)
                    ->visibleOn('create'),
                Text::make(fn (): HtmlString => new HtmlString(
                    Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="kodPreview"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="kodPreview"></span></span>')
                ))->columnSpan(2)->visibleOn('create'),
                //                    ->visibleOn('create')
                //                Placeholder::make('localKod')
                //                    ->label('Kod Preview')
                //                    ->columnSpan(2)
                //                    ->visibleOn('create')
                //                    ->content(fn (): HtmlString => new HtmlString(
                //                        Blade::render('
                //                                            <span class="kod-value-style inline-flex items-center text-lg">
                //                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                //                                                <span class="align-middle"></span><span x-text="kodPreview"></span>
                //                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                //                                            </span><br />
                //                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="kodPreview"></span></span>')
                //                    )),
                Text::make(fn (): HtmlString => new HtmlString(
                    Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="hubPreview"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="hubPreview"></span></span>')
                ))->columnSpan(2)->visibleOn('create'),
                //                Placeholder::make('localHub')
                //                    ->label('Hub Preview')
                //                    ->columnSpan(2)
                //                    ->visibleOn('create')
                //                    ->content(fn (): HtmlString => new HtmlString(
                //                        Blade::render('
                //                                            <span class="kod-value-style inline-flex items-center text-lg">
                //                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                //                                                <span class="align-middle"></span><span x-text="hubPreview"></span>
                //                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                //                                            </span><br />
                //                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="hubPreview"></span></span>')
                //                    )),
                TextInput::make('name')
                    ->autocapitalize('words')
                    ->label('Name')
                    ->maxLength(255)
                    ->required()
                    ->hiddenOn('view')
                    ->columnSpan(fn ($operation): int => $operation === 'create' ? 2 : 1),
                RichEditor::make('desc')
                    ->hiddenOn(['create', 'view'])
                    ->label('Description')
                    ->columnSpan(2)
                    ->columnStart(1),
                Fieldset::make('Security')
                    ->extraAttributes(['class' => 'kod-security'])
                    ->hiddenOn(['create', 'view'])
                    ->columnSpan(1)
                    ->schema([
                        Select::make('is_secure')
                            ->columnSpan(2)
                            ->label('Type')
                            ->options([
                                0 => 'None',
                                'passcode' => 'Passcode',
                                'password' => 'Password',
                            ])
                            ->hiddenOn('view')
                            ->default(0)
                            ->live(),
                        TextInput::make('passcode')
                            ->extraFieldWrapperAttributes(['class' => 'passcode-field'])
                            ->columnSpan(2)
                            ->required(fn (?Kod $record): bool => $record?->is_secure !== 'passcode')
                            ->password()
                            ->placeholder(fn (?Kod $record): string => $record?->is_secure !== 'passcode' ? '' : 'Leave empty to keep current passcode')
                            ->revealable()
                            ->rules('numeric|digits:6')
                            ->mask('999999')
                            ->hint('Enter a 6-digit number')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get): bool => $get('is_secure') === 'passcode'),
                        TextInput::make('password')
                            ->extraFieldWrapperAttributes(['class' => 'password-field'])
                            ->placeholder(fn (?Kod $record): string => $record?->is_secure !== 'password' ? '' : 'Leave empty to keep current password')
                            ->columnSpan(2)
                            ->required(fn (?Kod $record): bool => $record?->is_secure !== 'password')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get): bool => $get('is_secure') === 'password'),
                    ]),
            ]);
    }
}
