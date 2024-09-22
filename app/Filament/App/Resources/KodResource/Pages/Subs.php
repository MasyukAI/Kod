<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use App\Models\Preset;
use App\Rules\CreateSub;
use App\Tables\Columns\ToggleSizeable;
use Filament\Actions\StaticAction;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Subs extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'subs';

    protected static ?string $navigationIcon = 'untitledui-code-snippet-02';

    public array $data = [];

    public bool $checkAvailability = false;

    public ?bool $kodAvailability = null;

    public string $primary;

    public string $prefix = '';

    public string $suffix = '';

    public ?string $preset_value = null;

    protected ?Preset $preset = null;

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public static function getNavigationLabel(): string
    {
        return 'Subs';
    }

    public function getTitle(): string|Htmlable
    {
        $kod = $this->getRecord()->parent_id ? $this->getRecord()->sub : $this->getRecord()->kod;

        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$kod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Subs</span></span>'));
    }

    public function table(Table $table): Table
    {
        return $table
            ->emptyStateIcon('untitledui-code-snippet-02')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-untitledui-code-snippet-02 class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->emptyStateHeading('')
            ->emptyStateActions([
                CreateAction::make()
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->icon('heroicon-m-plus'),
            ])
            ->recordClasses('subs')
            ->recordUrl(null)
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftjoin('actions', function (JoinClause $join) {
                    $join->on('actions.kod_id', '=', 'kods.id')
                        ->where('actions.is_active', true)
                        ->leftJoin('action_types', function (JoinClause $join) {
                            $join->on('actions.action_type_id', '=', 'action_types.id');
                        });
                })->select(
                    'kods.*',
                    'actions.id as action_id',
                    'action_types.action as action_type',
                    'action_types.key as action_key',
                    'action_types.protocol as action_protocol',
                    'actions.value as value',
                    'actions.is_active as action_active');
            })
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Split::make([
                                TextColumn::make('sub')
                                    ->tooltip('Click to copy this </>')
                                    ->grow(false)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
//                                    ->sortable()
                                    ->copyableState(fn ($state) => '< '.$state.' >')
                                    ->copyable()
                                    ->copyMessage('</> copied')
                                    ->searchable()
                                    ->formatStateUsing(fn ($state): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-style inline-flex items-center text-2xl">
                                                <x-gmdi-chevron-left-r class="w-8 h-8" />
                                                <span class="align-middle">{{ $state }}</span>
                                                <x-gmdi-chevron-right-r class="w-8 h-8" />
                                            </span>', ['state' => $state]
                                        ))
                                    ),
                                IconColumn::make('is_premium')
                                    ->icon(function ($record) {
                                        return $record->is_premium ? 'heroicon-c-check-badge' : null;
                                    })
                                    ->size(IconColumn\IconColumnSize::Medium)
                                    ->color('primary'),
                            ]),
                            TextColumn::make('name')
                                ->searchable(query: function (Builder $query, string $search) {
                                    $query->where('kods.name', 'LIKE', "%{$search}%");
                                })
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                            TextColumn::make('link')
                                ->tooltip('Click to copy this </> link')
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage('</> link copied')
                                ->lineClamp(1)
                                ->copyableState(fn ($state) => 'https://'.$state)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('action_type')
                                ->label('Action Type')
//                                ->sortable()
                                ->formatStateUsing(function ($state, $record) {
                                    //                                    $icon = $record->is_secure == 0 ? 'vaadin-unlock' : 'vaadin-lock';

                                    return new HtmlString(Blade::render('<span class="inline-flex items-center kod-type-style">'.$state.'</span>'));
                                }),
                            TextColumn::make('value')
                                ->searchable()
                                ->url(function ($record, $state) {
                                    if ($record->action_key == 'url') {
                                        return Str::start($state, $record->action_protocol);
                                    } else {
                                        return null;
                                    }
                                })
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>'))
                                ->openUrlInNewTab()
                                ->lineClamp(1)
                                ->html(),
                            //                            ViewColumn::make('analytic')
                            //                                ->view('tables.columns.analytic'),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ToggleSizeable::make('is_active')
                                    ->grow(false)
                                    ->label('Active Status')
//                                    ->sortable()
                                    ->disabled(fn ($record) => $record->action_active == 0),

                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
            ->filters([
                SelectFilter::make('action_type')
                    ->label('Action Type')
                    ->options(\App\Models\ActionType::all()->pluck('action', 'action'))
                    ->query(function (Builder $query, array $data) {
                        if (! empty($data['value'])) {
                            $query->where('action', $data['value']);
                        }
                    }),
                TernaryFilter::make('kods.is_active')->label('Active'),
                TernaryFilter::make('kods.is_secure')->label('Security')
                    ->query(function (Builder $query, array $data) {
                        if (! ($data['value'] == null)) {
                            $query->when($data['value'] == 1, function ($q) {
                                $q->where('is_secure', '!=', '0');  // True if is_secure is any non-zero string
                            })
                                ->when($data['value'] == 0, function ($q) {
                                    $q->where('is_secure', '0');  // True if is_secure is '0'
                                });
                        }
                    }),
            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->actions([
                ActionGroup::make([
                    Action::make('actions')
                        ->icon('eos-keyboard-return')
                        ->color('whiteish')
                        ->label('Actions')
                        ->url(fn ($record) => route('filament.app.resources.kods.actions', ['record' => $record->id])),
                    Action::make('edit')
                        ->icon('far-edit')
                        ->color('whiteish')
                        ->url(fn ($record) => route('filament.app.resources.kods.edit', ['record' => $record->id])),
                    Action::make('qr')
                        ->icon('solar-qr-code-outline')
                        ->color('whiteish')
                        ->label('QR')
                        ->url(fn ($record) => route('filament.app.resources.kods.qr', ['record' => $record->id])),
                    Action::make('share')
                        ->color('whiteish')
                        ->icon('phosphor-share-network-bold')
                        ->url(fn ($record) => route('filament.app.resources.kods.share', ['record' => $record->id])),
                    Action::make('insights')
                        ->icon('carbon-ibm-aiops-insights')
                        ->color('whiteish')
                        ->url(fn ($record) => route('filament.app.resources.kods.insights', ['record' => $record->id])),
                    Action::make('analytics')
                        ->icon('majestic-analytics-plus-line')
                        ->color('whiteish')
                        ->url(fn ($record) => route('filament.app.resources.kods.analytics', ['record' => $record->id])),
                    Action::make('overview')
                        ->icon('bi-eye')
                        ->color('whiteish')
                        ->url(fn ($record) => route('filament.app.resources.kods.overview', ['record' => $record->id])),
                ])
                    ->dropdownPlacement('bottom-end')
                    ->label('')
                    ->icon('heroicon-m-ellipsis-horizontal')
                    ->size(ActionSize::ExtraLarge)
                    ->color('kod'),
            ])
            ->headerActions([
                Action::make('preset')
                    ->extraModalWindowAttributes([
                        'class' => 'subs-preset',
                    ])
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->color(function (): string {
                            return $this->preset_value ? 'primary' : 'gray';
                        });
                        $action->disabled(function (): bool {
                            return $this->preset_value ? false : true;
                        });
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Add</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')));
                    })
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Preset</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Add Preset</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->icon('heroicon-m-plus')
                    ->form([
                        Select::make('preset_id')
                            ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet-02 class="w-5 h-5" /><span class="ml-1 align-middle">Preset Sub</span></span>')))
                            ->live()
                            ->preload()
                            ->allowHtml()
                            ->required()
                            ->searchable()
                            ->columnSpan(1)
                            ->getSearchResultsUsing(function (string $search) {
                                // Step 1: Get the current selected preset IDs
                                $selectedPresetIds = Kod::where('parent_id', $this->getRecord()->id)
                                    ->whereNotNull('preset_id')
                                    ->pluck('preset_id')
                                    ->toArray();

                                // Create a unique cache key that includes selectedPresetIds and the search term
                                $cacheKey = 'presets_search_'.md5(serialize($selectedPresetIds));

                                // Attempt to retrieve the results from the cache
                                return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($search, $selectedPresetIds) {
                                    // Step 2: Get the filtered presets based on the search term
                                    $presets = Preset::whereNotIn('id', $selectedPresetIds)
                                        ->where('name', 'like', "{$search}%")
                                        ->get();

                                    // Step 3: Map presets to dropdown options
                                    return $presets->mapWithKeys(function ($preset) {
                                        return [
                                            $preset->id => static::getCleanOptionString($preset, $this->getRecord()->kod),
                                        ];
                                    })->toArray();
                                });
                            })
                            ->options(function () {
                                // Step 1: Get the current selected preset IDs
                                $selectedPresetIds = Kod::where('parent_id', $this->getRecord()->id)
                                    ->whereNotNull('preset_id')
                                    ->pluck('preset_id')
                                    ->toArray();

                                // Create a unique cache key that includes selectedPresetIds
                                $cacheKey = 'presets_options_'.md5(serialize($selectedPresetIds));

                                // Attempt to retrieve the results from the cache
                                return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($selectedPresetIds) {
                                    // Step 2: Get the remaining presets
                                    $presets = Preset::whereNotIn('id', $selectedPresetIds)
                                        ->get()
                                        ->mapWithKeys(function ($preset) {
                                            return [
                                                $preset->id => static::getCleanOptionString($preset, $this->getRecord()->kod),
                                            ];
                                        });

                                    return $presets->toArray();
                                });
                            })
                            ->afterStateUpdated(function ($state, Set $set) {
                                $this->preset = Preset::find($state);
                                $set('prefix', $this->preset?->prefix);
                                $set('suffix', $this->preset?->suffix);
                                $set('protocol', $this->preset?->type->protocol);
                                $set('value_label', $this->preset?->type->action);
                                $set('value', '');
                            })
                            ->getOptionLabelUsing(function ($value): string {
                                $preset = Preset::find($value);

                                return static::getCleanOptionString($preset, $this->getRecord()->kod);
                            }),
                        Hidden::make('prefix')->dehydrated(false),
                        Hidden::make('suffix')->dehydrated(false),
                        Hidden::make('protocol')->dehydrated(false),
                        TextInput::make('value')
                            ->required()
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                $prefix = $get('prefix');
                                $suffix = $get('suffix');
                                $this->preset_value = $state;

                                $set('value', $this->extractUsername($state, $prefix, $suffix));
                            })
                            ->live(debounce: 500)
                            ->visible(fn (Get $get) => $get('preset_id'))
                            ->label(fn (Get $get) => $get('value_label'))
                            ->prefix(fn (Get $get) => $get('protocol').$get('prefix'), isInline: true)
                            ->suffix(fn (Get $get) => $get('suffix'), isInline: true),
                        Placeholder::make('test_link')
                            ->label('Test Link')
                            ->visible(fn (Get $get) => $get('preset_id'))
                            ->content(function (Get $get): HtmlString {
                                $link = $get('protocol').$get('prefix').$get('value').$get('suffix');

                                return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                            }),
                    ])
                    ->action(function (array $data): void {
                        $preset = Preset::find($data['preset_id']);

                        $value = ($preset->prefix ?? '').$data['value'].($preset->suffix ?? '');

                        $kodData = array_merge($data, [
                            'kod' => $preset->sub,
                            'name' => $preset->name,
                            'parent_id' => $this->getRecord()->id,
                            'user_id' => auth()->id(),
                            'sub' => "{$this->getRecord()->kod}/{$preset->sub}",
                            'is_active' => true,
                        ]);

                        unset($kodData['value']);

                        $kod = Kod::create($kodData);

                        $kod->actions()->create([
                            'action_type_id' => $preset->action_type_id,
                            'name' => $preset->name,
                            'value' => $value,
                            'is_active' => true,
                        ]);
                    }),

                CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->mountUsing(function (Form $form) {
                        $this->kodAvailability = null;
                        $this->primary = $this->getRecord()->kod;
                        $form->fill();
                    })
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->color(fn (): string => $this->kodAvailability ? 'primary' : 'gray');
                        $action->disabled(fn (): bool => ! $this->kodAvailability !== false);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')));
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->extraModalWindowAttributes([
                        'class' => 'subs-create',
                    ])
                    ->createAnother(false)
                    ->successRedirectUrl(fn ($record): string => route('filament.app.resources.kods.actions', [
                        'record' => $record->id,
                    ]))
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['parent_id'] = $this->getRecord()->id;
                        $data['user_id'] = auth()->id();
                        $data['sub'] = $this->getRecord()->kod.'/'.$data['kod'];

                        return $data;
                    }),
            ])
            ->paginated([6, 14, 30])
            ->defaultPaginationPageOption(6)
            ->extremePaginationLinks();
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->extraAttributes([
                'x-data' => '{
                        kodPreviewLocal: $wire.primary + "/",
                        hubPreviewLocal: "@" + ($wire.primary + "/"),
                        kodPreview: window.filamentData.user.country_code + "/" + ($wire.primary + "/"),
                        hubPreview: "@" + window.filamentData.user.country_code + "/" + ($wire.primary + "/"),
                        sanitizeKod($event) {
                            $wire.data[\'kod\'] = $event.target.value.replace(/[^A-Za-z0-9~._-]/g, "");
                            let previousCheckAvailability = $wire.checkAvailability;
                            $wire.checkAvailability = $wire.data[\'kod\'].length < 1 ? false : true;
                            if (previousCheckAvailability !== $wire.checkAvailability || $wire.kodAvailability !== null) {
                                $wire.kodAvailability = null;
                                $wire.$refresh();
                            }
                        }
                    }',
                'x-init' => '$wire.data[\'kod\'] = "";',
                'x-effect' => '
                        kodPreviewLocal = $wire.primary + "/" + ($wire.data[\'kod\'] ?? ""),
                        hubPreviewLocal = "@" + kodPreviewLocal,
                        kodPreview = window.filamentData.user.country_code + "/" + kodPreviewLocal,
                        hubPreview = "@" + window.filamentData.user.country_code + "/" + kodPreviewLocal;
                    ',
            ])
            ->schema([
                TextInput::make('kod')
                    ->extraAlpineAttributes([
                        '@input' => 'sanitizeKod($event)',
                    ], true)
                    ->inputMode('text')
                    ->autocapitalize(false)
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet-02 class="w-5 h-5" /><span class="ml-1 align-middle">Sub</span></span>')))
                    ->columnSpanFull()
                    ->hintAction(\Filament\Forms\Components\Actions\Action::make('Check Availability')
                        ->label('Check Availability')
                        ->color(fn (): string => $this->checkAvailability ? 'primary' : 'gray')
                        ->icon('tabler-checkup-list')
                        ->action(function (Get $get, $state): void {
                            if (strlen($state) < 1 || strlen($state) > 33) {
                                $this->kodAvailability = false;

                                return;
                            }
                            $kod = ($get('affix') === 'suffix') ? $state.'kod' : 'kod'.$state;
                            if (Kod::withoutGlobalScopes(['user'])->where('kod', $kod)->where('parent_id')->exists()) {
                                $this->kodAvailability = false;
                            } else {
                                $this->kodAvailability = true;
                                $this->checkAvailability = false;
                            }
                        })
                    )
                    ->helperText('1-33 Characters (A-Z a-z 0-9 _-.~)')
                    ->suffixIcon(fn () => $this->kodAvailability === true
                        ? 'mdi-code-tags-check'
                        : ($this->kodAvailability === false ? 'gmdi-code-off' : null),
                        isInline: true
                    )
                    ->suffixIconColor(fn () => $this->kodAvailability ? 'success' : 'danger')
                    ->rules(fn () => [new CreateSub($this->getRecord()->id)])
                    ->autofocus()
                    ->autocomplete(false)
                    ->columnSpan(2)
                    ->required()
                    ->minLength(1)
                    ->maxLength(33)
                    ->prefix(fn () => $this->getRecord()->kod.' /', isInline: true)
                    ->visibleOn('create'),
                Tabs::make('Kod & Hub')
                    ->columnSpan(2)
                    ->contained(false)
                    ->tabs([
                        Tabs\Tab::make('local')
                            ->label('Local')
                            ->schema([
                                Placeholder::make('localKod')
                                    ->label('Kod')
                                    ->columnSpan(2)
                                    ->visibleOn('create')
                                    ->content(fn (): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="kodPreviewLocal"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="kodPreviewLocal"></span></span>')
                                    )),
                                Placeholder::make('localHub')
                                    ->label('Hub')
                                    ->columnSpan(2)
                                    ->visibleOn('create')
                                    ->content(fn (): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                <span class="align-middle"></span><span x-text="hubPreviewLocal"></span>
                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                            </span><br />
                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="hubPreviewLocal"></span></span>')
                                    )),
                            ]),
                        Tabs\Tab::make('international')
                            ->label('International')
                            ->schema([
                                Placeholder::make('localKod')
                                    ->label('Kod')
                                    ->columnSpan(2)
                                    ->visibleOn('create')
                                    ->content(fn (Get $get): HtmlString => new HtmlString(
                                        Blade::render('
                                                            <span class="kod-value-style inline-flex items-center text-lg">
                                                                <x-gmdi-chevron-left-r class="w-6 h-6" />
                                                                <span x-text="kodPreview" class="align-middle"></span>
                                                                <x-gmdi-chevron-right-r class="w-6 h-6" />
                                                            </span><br />
                                                            <span class="kod-value-style">'.config('filament.domain').'/<span x-text="kodPreview"></span></span>'
                                        )
                                    )),
                                Placeholder::make('localHub')
                                    ->label('Hub')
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
                            ]),
                    ])
                    ->visibleOn('create'),
                TextInput::make('name')
                    ->autocapitalize('words')
                    ->label('Name')
                    ->required()
                    ->columnSpan(2),
                RichEditor::make('desc')
                    ->hiddenOn('create')
                    ->label('Description')
                    ->columnSpanFull(),
                Fieldset::make('Security')
                    ->hiddenOn('create')
                    ->columnSpan(2)
                    ->columnStart(1)
                    ->schema([
                        Radio::make('is_secure')
                            ->columnSpanFull()
                            ->hiddenLabel()
                            ->inline()
                            ->options([
                                0 => 'None',
                                'passcode' => 'Passcode',
                                'password' => 'Password',
                            ])
                            ->default(0)
                            ->live(),
                        TextInput::make('passcode')
                            ->columns(1)
                            ->columnStart(1)
                            ->required(fn (?Model $record): bool => $record?->is_secure !== 'passcode')
                            ->password()
                            ->revealable()
                            ->rules('numeric|digits:6')
                            ->mask('999999')
                            ->hint('Enter a 6-digit passcode')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'passcode'),
                        TextInput::make('password')
                            ->columns(1)
                            ->columnStart(1)
                            ->required(fn (?Model $record): bool => $record?->is_secure !== 'password')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                    ]),
            ]);
    }

    public static function getCleanOptionString($preset, $primary): string
    {
        $image = Str::of($preset->name)->replace(' ', '')->lower();
        $sub = $primary.'/'.$preset->sub;

        return
            view('filament.components.select-preset-result')
                ->with('name', $preset->name)
                ->with('sub', $sub)
                ->with('image', $image)
                ->render();

    }

    public function extractUsername($value, $prefix, $suffix): string
    {
        $value = rtrim($value, '/');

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
}
