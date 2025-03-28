<?php

declare(strict_types=1);

namespace App\Filament\App\Resources;

use App\Enums\Icon;
use App\Filament\App\Resources\KodResource\Pages\Actions;
use App\Filament\App\Resources\KodResource\Pages\Analytics;
use App\Filament\App\Resources\KodResource\Pages\Edit;
use App\Filament\App\Resources\KodResource\Pages\Hub;
use App\Filament\App\Resources\KodResource\Pages\Insights;
use App\Filament\App\Resources\KodResource\Pages\ListKods;
use App\Filament\App\Resources\KodResource\Pages\Overview;
use App\Filament\App\Resources\KodResource\Pages\Qr;
use App\Filament\App\Resources\KodResource\Pages\Share;
use App\Filament\App\Resources\KodResource\Pages\Subs;
use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Models\Company;
use App\Models\Kod;
use App\Models\ReservedKod;
use App\Notifications\Kods\KodCreatedNotification;
use App\Rules\CreateKod;
use App\Services\ActionTypeParser;
use App\Tables\Columns\ToggleSizeable;
use Exception;
use Filament\Actions\StaticAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\HeaderActionsPosition;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Guava\FilamentKnowledgeBase\Contracts\HasKnowledgeBase;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Override;

final class KodResource extends Resource implements HasKnowledgeBase
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationLabel = 'Kods';

    protected static ?int $navigationSort = 0;

    public static function getDocumentation(): array
    {
        return [];
    }

    #[Override]
    public static function getNavigationIcon(): string
    {
        return Icon::KOD->value;
    }

    //    protected static ?string $tenantOwnershipRelationshipName = 'user';

    // protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    /**
     * @throws Exception
     */
    #[Override]
    public static function table(Table $table): Table
    {
        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();

        return $table
            ->emptyStateIcon('untitledui-code-snippet')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-untitledui-code-snippet class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->emptyStateHeading('')
            ->emptyStateActions([
                CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet class="w-5 h-5" /></span>'))),
            ])
            ->recordClasses('mykods')
            ->recordUrl(null)
            ->recordAction('viewAction')
            ->modifyQueryUsing(function (Builder $query): void {
                $query->whereNull('parent_id')
                    ->with('preset')
                    ->leftJoin('actions', function (JoinClause $join): void {
                        $join->on('actions.kod_id', '=', 'kods.id')
                            ->where('actions.is_active', true)
                            ->leftJoin('action_types', function (JoinClause $join): void {
                                $join->on('actions.action_type_id', '=', 'action_types.id');
                            });
                    })
                    ->leftJoin('presets', function (JoinClause $join): void {
                        $join->on('presets.id', '=', 'kods.preset_id');
                    })
                    ->select(
                        'kods.*',
                        'action_types.action as action_type',
                        'action_types.key as action_key',
                        'action_types.protocol as action_protocol',
                        'actions.value as value',
                        'actions.is_active as action_active',
                    );
            })
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Split::make([
                                TextColumn::make('kod')
                                    ->tooltip('Click to copy this <>')
                                    ->grow(false)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
//                                    ->sortable()
                                    ->copyableState(fn ($record): string => '< '.self::fullKod($record).' >')
                                    ->copyable()
//                                    ->searchable()
                                    ->copyMessage('<> copied')
                                    ->formatStateUsing(fn ($record): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-style inline-flex items-center text-2xl">
                                                <x-gmdi-chevron-left-r class="w-8 h-8" />
                                                <span class="align-middle">{{ $kod }}</span>
                                                <x-gmdi-chevron-right-r class="w-8 h-8" />
                                            </span>', ['kod' => self::fullKod($record)]
                                        ))
                                    ),
                                IconColumn::make('is_premium')
                                    ->extraAttributes(['class' => 'mb-2'])
                                    ->icon(fn ($record): ?string => $record->is_premium ? 'fluentui-premium-12' : null)
                                    ->size(IconColumn\IconColumnSize::Medium)
                                    ->color('primary'),
                            ]),
                            TextColumn::make('name')
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                            TextColumn::make('link')
                                ->tooltip('Click to copy this <> link')
                                ->grow(false)
                                ->extraAttributes(['class' => 'kod-link-wrapper'])
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage('<> link copied')
                                ->lineClamp(1)
                                ->copyableState(fn ($state): string => 'https://'.$state)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('action_type')
//                                ->sortable()
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-type-style">'.$state.'</span>')),
                            TextColumn::make('value')
                                ->url(function ($record, $state): ?string {
                                    if ($record?->action_type) {
                                        $classWithNamespace = new ActionTypeParser($record->action_type)();

                                        return $classWithNamespace::url($state, $record->preset);
                                    }

                                    return null;
                                })
                                ->formatStateUsing(function ($state, $record): HtmlString {
                                    $classWithNamespace = new ActionTypeParser($record->action_type)();
                                    $data = $classWithNamespace::display($state, $record);

                                    return new HtmlString('<span class="kod-value-style">'.$data.'</span>');
                                })
                                ->openUrlInNewTab()
                                ->lineClamp(1)
                                ->html(),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ToggleSizeable::make('is_active')
                                    ->tooltip(fn ($record): string => $record->action_active === 0 ? 'Activate an action to enable <>' : '')
                                    ->grow(false)
                                    ->label('Active Status')
                                    ->afterStateUpdated(function ($record): void {
                                        self::forgetCache($record);
                                    })
                                    ->disabled(fn ($record): bool => ! $record?->action_active),
                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->headerActions([
                CreateAction::make()
                    ->mountUsing(function ($livewire): void {
                        $livewire->kodAvailability = null;
                    })
                    ->fillForm(fn (): array => [
                        'affix' => 'suffix',
                    ])
                    ->modalSubmitAction(function (StaticAction $action, $livewire): void {
                        $countryKod = auth()->user()->kods()
                            ->where('is_test', false)
                            ->where('is_premium', false)
                            ->whereNotNull('country')
                            ->exists();

                        $regularKod = auth()->user()->kods()
                            ->where('is_test', false)
                            ->where('is_premium', false)
                            ->whereNull('country')
                            ->exists();

                        $disabled = $regularKod && ! $livewire->countryChecked;

                        $action->disabled(fn (): bool => $disabled);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')));
                    })
                    ->icon('heroicon-m-plus')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')))
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')))
                    ->extraModalWindowAttributes([
                        'class' => 'kods-create',
                    ])
                    ->createAnother(false)
                    ->successRedirectUrl(fn ($record): string => match ($record->owner_type) {
                        'user' => route('filament.app.resources.kods.actions', ['record' => $record->id]),
                        'company' => route('filament.company.resources.kods.actions', ['record' => $record->id, 'tenant' => $tenant->id]),
                        default => route('filament.dashboard'), // Optional fallback route
                    })
                    ->successNotification(fn ($record) => new KodCreatedNotification($record)())
                    ->mutateFormDataUsing(function (array $data) use ($tenant): array {
                        if (Filament::getCurrentPanel()->getId() === 'app') {
                            $data['user_id'] = auth()->id();
                        } elseif (Filament::getCurrentPanel()->getId() === 'company') {
                            $data['company_id'] = $tenant->id;
                        }

                        $data['kod'] = $data['affix'] === 'suffix' ? $data['kod'].'kod' : 'kod'.$data['kod'];

                        if (array_key_exists('country', $data)) {
                            $data['country'] = $data['country'] ? mb_strtolower((string) auth()->user()?->country?->iso2) : null;
                        }

                        $data['expires_at'] = now()->addMonths(3);

                        unset($data['affix']);

                        return $data;
                    }),
            ])
            ->headerActionsPosition(HeaderActionsPosition::Adaptive)
            ->actions(self::actions())
            ->paginated(fn (): array|false => auth()->id() === 1 ? [6, 14, 30] : false);
    }

    /**
     * @throws Exception
     */
    public static function actions(): array
    {
        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();
        $currentPanelId = Filament::getCurrentPanel()->getId();

        return [
            Action::make('security')
                ->fillForm(fn ($record): array => [
                    'is_secure' => $record->is_secure,
                ])
                ->action(function (array $data, $record): void {
                    $record->is_secure = $data['is_secure'];
                    $record->passcode = $data['passcode'] ?? $record->passcode;
                    $record->password = $data['password'] ?? $record->password;
                    $record->save();
                })
                ->color(fn ($record): string => $record->is_secure
                    ? 'primary'
                    : 'gray')
                ->label('')
                ->extraModalWindowAttributes([
                    'class' => 'action-security',
                ])
                ->iconSize(IconSize::Small)
                ->form([
                    Radio::make('is_secure')
                        ->columnSpan(1)
                        ->label('Type')
                        ->inline()
                        ->options([
                            0 => 'None',
                            'passcode' => 'Passcode',
                            'password' => 'Password',
                        ])
                        ->default(0)
                        ->live(),
                    TextInput::make('passcode')
                        ->extraFieldWrapperAttributes(['class' => 'passcode-field'])
                        ->columnSpan(1)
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
                        ->columnSpan(1)
                        ->required(fn (?Kod $record): bool => $record?->is_secure !== 'password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get): bool => $get('is_secure') === 'password'),
                ])
                ->after(function ($record): void {
                    self::forgetCache($record);
                })
                ->icon(fn ($record): string => $record->is_secure ? 'heroicon-c-lock-closed' : 'heroicon-c-lock-open'),
            ActionGroup::make([
                Action::make('actions')
                    ->icon('bi-arrow-return-left')
                    ->color('primary')
                    ->label('Actions')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.actions',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('subs')
                    ->color('primary')
                    ->icon('untitledui-code-snippet-02')
                    ->label('Subs')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.subs',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('hub')
                    ->color('primary')
                    ->icon('heroicon-c-at-symbol')
                    ->label('Hub')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.hub',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('edit')
                    ->icon('far-edit')
                    ->color('primary')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.edit',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('qr')
                    ->icon('solar-qr-code-outline')
                    ->color('primary')
                    ->label('QR')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.qr',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('share')
                    ->color('primary')
                    ->icon('phosphor-share-network-bold')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.share',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('insights')
                    ->icon('carbon-ibm-aiops-insights')
                    ->color('primary')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.insights',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('analytics')
                    ->icon('majestic-analytics-plus-line')
                    ->color('primary')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.analytics',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('overview')
                    ->icon('bi-eye')
                    ->color('primary')
                    ->url(fn ($record) => route(
                        'filament.'.$currentPanelId.'.resources.kods.overview',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),
            ])
                ->dropdownPlacement('bottom-end')
                ->label('')
                ->icon('heroicon-m-ellipsis-horizontal')
                ->size(ActionSize::ExtraLarge)
                ->color('kod'),
        ];
    }

    #[Override]
    public static function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->extraAttributes([
                'x-data' => '{
                    kodPreview: "kod",
                    tempPreview: "",
                    hubPreview: "@kod",
                    country: "country",
                    sanitizeKod($event)
                    {
                        $wire.data[\'kod\'] = $event.target.value.replace(/[^A-Za-z0-9~._-]/g, "");
                        let previousCheckAvailability = $wire.checkAvailability;
                        $wire.checkAvailability = $wire.data[\'kod\'].length < 5 ? false : true;
                        if (previousCheckAvailability !== $wire.checkAvailability || $wire.kodAvailability !== null)
                        {
                            $wire.kodAvailability = null;
                            $wire.$refresh();
                        }
                    },
                }',
                'x-init' => '$wire.data[\'kod\'] = "", $wire.data[\'affix\'] = "suffix", $wire.data[\'country\'] = false',
                'x-effect' => '
                               country = $wire.data[\'country\'] ? window.filamentData.user.country_code + "/" : "",
                               tempPreview = $wire.data[\'affix\'] === "prefix" ? "kod" + $wire.data[\'kod\'] : $wire.data[\'kod\'] + "kod",
                               kodPreview = country + tempPreview,
                               hubPreview = "@" + kodPreview',
            ])
            ->schema([
                TextInput::make('kod')
                    ->extraAlpineAttributes([
                        '@input' => 'sanitizeKod($event)',
                        ':class' => '$wire.data[\'affix\'] == "suffix" && "text-right"',
                    ], true)
                    ->inputMode('text')
                    ->autocapitalize(false)
                    ->hintAction(\Filament\Forms\Components\Actions\Action::make('Check Availability')
                        ->hidden(fn ($livewire): bool => ! $livewire->checkAvailability)
                        ->label('Check Availability')
//                        ->color(fn ($livewire) => dd($livewire))
                        ->icon('tabler-checkup-list')
                        ->action(function (Get $get, $livewire, string $state): void {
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
                Placeholder::make('localKod')
                    ->label('Kod Preview')
                    ->columnSpan(2)
                    ->visibleOn('create')
                    ->content(fn (): HtmlString => new HtmlString(
                        Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="kodPreview"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="kodPreview"></span></span>')
                    )),
                Placeholder::make('localHub')
                    ->label('Hub Preview')
                    ->columnSpan(2)
                    ->visibleOn('create')
                    ->content(fn (): HtmlString => new HtmlString(
                        Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="hubPreview"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="hubPreview"></span></span>')
                    )),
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

    public static function forgetCache($record): void
    {
        $key = 'q_'.$record->country.'$'.$record->kod.'$null';
        $hub = 'h_'.$record->country.'$'.$record->kod;

        Cache::forget($key);
        Cache::forget($hub);

        if (auth()->check()) {
            Cache::forget($key.'$'.auth()->id());
            Cache::forget($hub.'$'.auth()->id());
        }
    }

    public static function fullKod($record): string
    {
        return $record->country ? $record->country.'/'.$record->kod : $record->kod;
    }

    #[Override]
    public static function getRecordTitle($record): string|null|Htmlable
    {
        return $record->kod;
    }

    #[Override]
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Actions::class,
            Subs::class,
            Hub::class,
            Edit::class,
            Qr::class,
            Share::class,
            Insights::class,
            Analytics::class,
            //            Overview::class,
            //            HubZoneSettings::class,
        ]);
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'edit' => Edit::route('/{record}/edit'),
            'hub' => Hub::route('/{record}/hub'),
            //            'hub-zones' => HubZoneSettings::route('/{record}/hub-zones'),
            'overview' => Overview::route('/{record}/overview'),
            'actions' => Actions::route('/{record}/actions'),
            'analytics' => Analytics::route('/{record}/analytics'),
            'insights' => Insights::route('/{record}/insights'),
            'subs' => Subs::route('/{record}/subs'),
            'qr' => Qr::route('/{record}/qr'),
            'share' => Share::route('/{record}/share'),
        ];
    }

    #[Override]
    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }
}
