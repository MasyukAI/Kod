<?php

namespace App\Filament\App\Resources;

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
use App\Livewire\App\ActionsKod;
use App\Livewire\App\QrKod as QrKodComponent;
use App\Models\Kod;
use App\Rules\CreateKod;
use App\Tables\Columns\ToggleSizeable;
use CodeWithDennis\SimpleAlert\Components\Infolists\SimpleAlert;
use Filament\Actions\StaticAction;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Infolists\Components\Livewire;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Pages\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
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
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationLabel = 'Kods';

    protected static ?string $navigationIcon = 'untitledui-code-snippet';

    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    public static function table(Table $table): Table
    {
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
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('parent_id')
                    ->leftJoin('actions', function (JoinClause $join) {
                        $join->on('actions.kod_id', '=', 'kods.id')
                            ->where('actions.is_active', true)
                            ->leftJoin('action_types', function (JoinClause $join) {
                                $join->on('actions.action_type_id', '=', 'action_types.id');
                            });
                    })->select(
                        'kods.*',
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
                                TextColumn::make('kod')
                                    ->tooltip('Click to copy this <>')
                                    ->grow(false)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
//                                    ->sortable()
                                    ->copyableState(fn ($state, $record) => '< '.($record->parent_id ? $record->primary->kod.'/' : '').$state.' >')
                                    ->copyable()
//                                    ->searchable()
                                    ->copyMessage('<> copied')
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
//                                ->searchable(query: function (Builder $query, string $search) {
//                                    $query->where('kods.name', 'LIKE', "%{$search}%");
//                                })
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                            TextColumn::make('link')
                                ->tooltip('Click to copy this <> link')
                                ->grow(false)
                                ->extraAttributes(['class' => 'kod-link-wrapper'])
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage('<> link copied')
                                ->lineClamp(1)
                                ->copyableState(fn ($state) => 'https://'.$state)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('action_type')
//                                ->sortable()
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.$state.'</span>')),
                            TextColumn::make('value')
//                                ->searchable()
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
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ToggleSizeable::make('is_active')
                                    ->tooltip(fn ($record) => $record->action_active == 0 ? 'Activate an action to enable <>' : '')
                                    ->grow(false)
                                    ->label('Active Status')
//                                    ->sortable()
                                    ->disabled(fn ($record) => $record->action_active == 0),
                                //                                ViewColumn::make('is_secure')->view('tables.columns.security'),
                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
//            ->filters([
//                SelectFilter::make('type')
//                    ->options(KodType::class)
//                    ->multiple(),
//                TernaryFilter::make('is_active'),
//                TernaryFilter::make('is_secure'),
//                TernaryFilter::make('is_premium'),
//                SelectFilter::make('action.status')
//                    ->options([
//                        1 => 'Active',
//                        0 => 'Inactive',
//                    ]),
//                DateRangeFilter::make('created_at')
//                    ->withIndicator(),
//                DateRangeFilter::make('kods.updated_at'),
//            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->headerActions([
                CreateAction::make()
                    ->mountUsing(function (Form $form, $livewire) {
                        $livewire->kodAvailability = null;
                        $form->fill();
                    })
                    ->disabled(fn () => auth()->user()->country == null)
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->color(fn (): string => $livewire->kodAvailability ? 'primary' : 'gray');
                        $action->disabled(fn (): bool => ! $livewire->kodAvailability !== false);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')));
                    })
                    ->icon('heroicon-m-plus')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')))
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet class="w-5 h-5" /></span>')))
                    ->extraModalWindowAttributes([
                        'class' => 'kods-create',
                    ])
                    ->createAnother(false)
                    ->successRedirectUrl(fn ($record): string => route('filament.app.resources.kods.actions', [
                        'record' => $record->id,
                    ]))
                    ->databaseTransaction()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();

                        $data['kod'] = $data['affix'] === 'suffix' ? $data['kod'].'kod' : 'kod'.$data['kod'];

                        unset($data['affix']);

                        return $data;
                    }),
            ])
            ->headerActionsPosition(HeaderActionsPosition::Adaptive)
            ->actions([
                ActionGroup::make([
                    Action::make('actions')
                        ->icon('bi-arrow-return-left')
                        ->color('whiteish')
                        ->label('Actions')
                        ->url(fn ($record) => route('filament.app.resources.kods.actions', ['record' => $record->id])),
                    Action::make('subs')
                        ->color('whiteish')
                        ->icon('untitledui-code-snippet-02')
                        ->label('Subs')
                        ->url(fn ($record) => route('filament.app.resources.kods.subs', ['record' => $record->id])),
                    Action::make('hub')
                        ->color('whiteish')
                        ->icon('heroicon-c-at-symbol')
                        ->label('Hub')
                        ->url(fn ($record) => route('filament.app.resources.kods.hub', ['record' => $record->id])),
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
            ->paginated(fn () => auth()->id() == 1 ? [6, 14, 30] : false);
        //            ->paginated([6, 14, 30])
        //            ->defaultPaginationPageOption(6)
        //            ->extremePaginationLinks();
    }

    public static function actions(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Livewire::make(ActionsKod::class)
                    ->columnSpanFull(),
            ]);
    }

    public static function overview(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('kod')
                    ->formatStateUsing(fn ($state) => '< '.$state.' >'),
                TextEntry::make('actions'),
                TextEntry::make('updated_at'),
                TextEntry::make('created_at'),
            ]);
    }

    public static function qr(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Livewire::make(QrKodComponent::class),
            ])->columns(1);
    }

    public static function share(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Livewire::make(QrKodComponent::class),
            ])->columns(1);
    }

    public static function insights(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                SimpleAlert::make('alert')
                    ->warning()
                    ->title(new HtmlString('<strong>Hoorraayy! Char key! 🎉</strong>'))
                    ->description('Lorem ipsum dolor sit amet consectetur adipisicing elit.')
                    ->link('https://filamentphp.com')
                    ->linkLabel('Read more!'),
            ]);
    }

    public static function getRecordTitle(?Model $record): string|null|Htmlable
    {
        return $record->kod;
    }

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
            Overview::class,

        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'overview' => Overview::route('/{record}/overview'),
            'actions' => Actions::route('/{record}/actions'),
            'analytics' => Analytics::route('/{record}/analytics'),
            'insights' => Insights::route('/{record}/insights'),
            'hub' => Hub::route('/{record}/hub'),
            'edit' => Edit::route('/{record}/edit'),
            'subs' => Subs::route('/{record}/subs'),
            'qr' => Qr::route('/{record}/qr'),
            'share' => Share::route('/{record}/share'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->extraAttributes([
                'x-data' => '{
                    kodPreviewLocal: "kod",
                    kodPreview: window.filamentData.user.country_code + "/kod",
                    hubPreviewLocal: "@kod",
                    hubPreview: "@" + window.filamentData.user.country_code + "/kod",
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
                'x-init' => '$wire.data[\'kod\'] = "", $wire.data[\'affix\'] = "suffix"',
                'x-effect' => 'kodPreviewLocal = $wire.data[\'affix\'] === "prefix" ? "kod" + $wire.data[\'kod\'] : $wire.data[\'kod\'] + "kod",
                               kodPreview = window.filamentData.user.country_code + "/" + kodPreviewLocal,
                               hubPreviewLocal = "@" + kodPreviewLocal,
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
                        ->label('Check Availability')
                        ->color(fn ($livewire): string => $livewire->checkAvailability ? 'primary' : 'grey')
                        ->icon('tabler-checkup-list')
                        ->action(function (Get $get, $livewire, $state): void {
                            if (strlen($state) < 5 || strlen($state) > 30) {
                                $livewire->kodAvailability = false;

                                return;
                            }
                            $kod = ($get('affix') === 'suffix') ? $state.'kod' : 'kod'.$state;
                            if (Kod::withoutGlobalScopes(['user'])->where('kod', $kod)->where('parent_id')->exists()) {
                                $livewire->kodAvailability = false;
                            } else {
                                $livewire->kodAvailability = true;
                                $livewire->checkAvailability = false;
                            }
                        })
                    )
                    ->helperText('5-30 Characters (A-Z a-z 0-9 _-.~)')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet class="w-5 h-5" /><span class="ml-1 align-middle">Kod</span></span>')))
                    ->rules(fn (Get $get) => new CreateKod($get('affix')))
                    ->autofocus()
                    ->required()
                    ->maxLength(30)
                    ->minLength(5)
                    ->prefix(fn (Get $get) => $get('affix') == 'prefix' ? 'kod' : '', isInline: true)
                    ->suffix(fn (Get $get) => $get('affix') == 'suffix' ? 'kod' : '', isInline: true)
                    ->suffixIcon(fn ($livewire) => $livewire->kodAvailability === true
                        ? 'mdi-code-tags-check'
                        : ($livewire->kodAvailability === false ? 'gmdi-code-off' : null),
                        isInline: true
                    )
                    ->suffixIconColor(fn ($livewire) => $livewire->kodAvailability ? 'success' : 'danger')
                    ->columnSpan(2)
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
                    ->afterStateUpdated(function (Get $get, $livewire) {
                        $livewire->kodAvailability = null;
                        if (strlen($get('kod')) > 5) {
                            $livewire->checkAvailability = true;
                        }
                    })
                    ->required()
                    ->default('suffix')
                    ->columnSpan(2)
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
                    ->maxLength(255)
                    ->required()
                    ->columnSpan(fn ($operation) => $operation === 'create' ? 2 : 1),
                RichEditor::make('desc')
                    ->hiddenOn('create')
                    ->label('Description')
                    ->columnSpan(2)
                    ->columnStart(1),
                Fieldset::make('Security')
                    ->hiddenOn('create')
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
                            ->default(0)
                            ->live(),
                        TextInput::make('passcode')
                            ->extraFieldWrapperAttributes(['class' => 'passcode-field'])
                            ->columnSpan(2)
                            ->required(fn (?Model $record): bool => $record?->is_secure !== 'passcode')
                            ->password()
                            ->placeholder(fn (?Model $record): string => $record?->is_secure !== 'passcode' ? '' : 'Leave empty to keep current passcode')
                            ->revealable()
                            ->rules('numeric|digits:6')
                            ->mask('999999')
                            ->hint('Enter a 6-digit number')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'passcode'),
                        TextInput::make('password')
                            ->extraFieldWrapperAttributes(['class' => 'password-field'])
                            ->placeholder(fn (?Model $record): string => $record?->is_secure !== 'password' ? '' : 'Leave empty to keep current password')
                            ->columnSpan(2)
                            ->required(fn (?Model $record): bool => $record?->is_secure !== 'password')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                    ]),
            ]);
    }
}
