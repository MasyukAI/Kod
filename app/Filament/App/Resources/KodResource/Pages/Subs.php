<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\ActionType\ComposeEmail;
use App\Filament\App\ActionType\ConnectwithFaceTime;
use App\Filament\App\ActionType\ConnectwithiMessage;
use App\Filament\App\ActionType\ConnectwithWhatsApp;
use App\Filament\App\ActionType\MakeCall;
use App\Filament\App\ActionType\OpenSecureURL;
use App\Filament\App\ActionType\SendSMS;
use App\Filament\App\Resources\KodResource;
use App\Models\ActionType;
use App\Models\Company;
use App\Models\Kod;
use App\Models\Preset;
use App\Notifications\Hub\SubAttachedNotification;
use App\Notifications\Hub\SubDetachedNotification;
use App\Notifications\Subs\PresetAddedNotification;
use App\Notifications\Subs\SubCreatedNotification;
use App\Rules\CreateSub;
use App\Services\ActionTypeParser;
use App\Tables\Columns\ToggleSizeable;
use Exception;
use Filament\Actions\StaticAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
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
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Override;
use Throwable;

/**
 * @property Kod $record
 */
final class Subs extends ManageRelatedRecords
{
    public array $data = [];

    public bool $checkAvailability = false;

    public ?bool $kodAvailability = null;

    public string $primary;

    public string $prefix = '';

    public string $suffix = '';

    public ?Company $tenant = null;

    protected static ?array $selectedPresetIdsCache = null;

    protected static string $resource = KodResource::class;

    protected static string $relationship = 'subs';

    protected static ?string $navigationIcon = 'untitledui-code-snippet-02';

    //    protected ?Preset $preset = null;

    #[Override]
    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    #[Override]
    public static function getNavigationLabel(): string
    {
        return 'Subs';
    }

    /**
     * @throws Throwable
     */
    public static function getCleanOptionString($preset, string $primary): string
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

    #[Override]
    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->tenant = Filament::getTenant() instanceof Company
            ? Filament::getTenant()
            : null;
    }

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Subs</span></span>'));
    }

    /**
     * @throws Exception
     */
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
            ->recordAction('viewAction')
            ->modifyQueryUsing(function (Builder $query): void {
                $query->with('preset')
                    ->leftjoin('actions', function (JoinClause $join): void {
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
                        'actions.id as action_id',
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
                                TextColumn::make('sub')
                                    ->tooltip('Click to copy this </>')
                                    ->grow(false)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
//                                    ->sortable()
                                    ->copyableState(fn ($record): string => '< '.$record->fullKod.' >')
                                    ->copyable()
                                    ->copyMessage('</> copied')
                                    ->searchable()
                                    ->formatStateUsing(fn ($record): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-style inline-flex items-center text-2xl">
                                                <x-gmdi-chevron-left-r class="w-8 h-8" />
                                                <span class="align-middle">{{ $sub }}</span>
                                                <x-gmdi-chevron-right-r class="w-8 h-8" />
                                            </span>', ['sub' => $record->fullKod]
                                        ))
                                    ),
                                IconColumn::make('is_premium')
                                    ->icon(fn ($record): ?string => $record->is_premium ? 'heroicon-c-check-badge' : null)
                                    ->size(IconColumn\IconColumnSize::Medium)
                                    ->color('primary'),
                            ]),
                            TextColumn::make('name')
                                ->searchable(query: function (Builder $query, string $search): void {
                                    $query->where('kods.name', 'ILIKE', "%$search%");
                                })
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                            TextColumn::make('link')
                                ->tooltip('Click to copy this </> link')
                                ->weight(FontWeight::SemiBold)
                                ->grow(false)
                                ->copyable()
                                ->copyMessage('</> link copied')
                                ->lineClamp(1)
                                ->copyableState(fn ($state): string => 'https://'.$state)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('action_type')
                                ->label('Action Type')
                                ->formatStateUsing(fn ($state, $record): HtmlString => new HtmlString(Blade::render('<span class="inline-flex items-center kod-type-style">'.$state.'</span>'))),
                            TextColumn::make('value')
                                ->searchable()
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
                                    ->grow(false)
                                    ->label('Active Status')
                                    ->afterStateUpdated(function ($record, $state): void {
                                        if (! $state) {
                                            $this->record->hub()->detach($record->id);
                                        }
                                        $this->forgetCache($record->kod);
                                    })
                                    ->disabled(fn ($record): bool => ! $record?->action_active),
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
                    ->options(ActionType::pluck('action', 'action'))
                    ->query(function (Builder $query, array $data): void {
                        if (! empty($data['value'])) {
                            $query->where('action', $data['value']);
                        }
                    }),
                TernaryFilter::make('kods.preset_id')->label('Preset')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('kods.preset_id'),
                        false: fn (Builder $query) => $query->whereNull('kods.preset_id'),
                        blank: fn (Builder $query): Builder => $query, // In this example, we do not want to filter the query when it is blank.
                    ),
                TernaryFilter::make('kods.is_active')->label('Active'),
                TernaryFilter::make('kods.is_secure')->label('Security')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('kods.is_secure'),
                        false: fn (Builder $query) => $query->where('kods.is_secure', '0'),
                        blank: fn (Builder $query): Builder => $query, // In this example, we do not want to filter the query when it is blank.
                    ),
            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->actions([
                Action::make('security')
                    ->fillForm(fn ($record): array => [
                        'is_secure' => $record->is_secure,
                        'passcode' => $record->passcode,
                        'password' => $record->password,
                    ])
                    ->action(function (array $data, $record): void {
                        $record->is_secure = $data['is_secure'];
                        $record->passcode = $data['passcode'] ?? $record->passcode;
                        $record->password = $data['password'] ?? $record->password;
                        $record->save();
                    })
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
                        $this->forgetCache($record->kod);
                    })
                    ->icon(fn ($record): string => $record->is_secure ? 'heroicon-c-lock-closed' : 'heroicon-c-lock-open'),
                Action::make('hub')
                    ->icon('heroicon-c-at-symbol')
                    ->color(function ($record) {
                        return $this->getOwnerRecord()->hub()->where('sub_id', $record->id)->exists()
                            ? 'primary'
                            : 'gray';
                    })
                    ->label('')
                    ->requiresConfirmation()
                    ->modalIcon('heroicon-c-at-symbol')
                    ->modalIconColor(function ($record) {
                        return $this->getOwnerRecord()->hub()->where('sub_id', $record->id)->exists()
                            ? 'gray'
                            : 'primary';
                    })
                    ->modalHeading(function ($record) {
                        return $this->getOwnerRecord()->hub()->where('sub_id', $record->id)->exists()
                            ? 'Detach Sub from Hub'
                            : 'Attach Sub to Hub';
                    })
                    ->modalDescription(function ($record) {
                        $isAttached = $this->getOwnerRecord()->hub()->where('sub_id', $record->id)->exists();
                        $action = $isAttached ? 'detach' : 'attach';

                        return "Are you sure you want to {$action} this Sub?";
                    })
                    ->modalSubmitActionLabel(function ($record) {
                        return $this->getOwnerRecord()->hub()->where('sub_id', $record->id)->exists()
                            ? 'Detach'
                            : 'Attach';
                    })
                    ->action(function (array $data, $record): void {
                        $hub = $this->getOwnerRecord()->hub();
                        $isAttached = $hub->where('sub_id', $record->id)->exists();

                        if ($isAttached) {
                            // If attached, detach it
                            $hub->detach($record->id);
                            // Send detach notification
                            (new SubDetachedNotification(['kod' => $record->kod], $this->getOwnerRecord()))();
                        } else {
                            // If not attached, attach it
                            $hub->attach($record->id);
                            // Send attach notification
                            (new SubAttachedNotification(['kod' => $record->kod], $this->getOwnerRecord()))();
                        }

                        // Clear any cached data
                        $this->forgetCache($record->kod);
                    }),
                ActionGroup::make([
                    Action::make('actions')
                        ->icon('eos-keyboard-return')
                        ->color('primary')
                        ->label('Actions')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.actions',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('edit')
                        ->icon('far-edit')
                        ->color('primary')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.edit',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('qr')
                        ->icon('solar-qr-code-outline')
                        ->color('primary')
                        ->label('QR')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.qr',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('share')
                        ->color('primary')
                        ->icon('phosphor-share-network-bold')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.share',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('insights')
                        ->icon('carbon-ibm-aiops-insights')
                        ->color('primary')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.insights',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('analytics')
                        ->icon('majestic-analytics-plus-line')
                        ->color('primary')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.analytics',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
                    Action::make('overview')
                        ->icon('bi-eye')
                        ->color('primary')
                        ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.overview',
                            ['record' => $record->id, 'tenant' => $this->tenant?->id])),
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
                    ->modalSubmitAction(function (StaticAction $action): void {
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Add</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')));
                    })
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Preset</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Add Preset</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->icon('heroicon-m-plus')
                    ->form($this->presetFields())
                    ->action(function (array $data): void {
                        $preset = Preset::find($data['preset_id']);

                        $value = $data['value'];

                        $kodData = array_merge($data, [
                            'kod' => $preset->sub,
                            'name' => $preset->name,
                            'parent_id' => $this->record->id,
                            'sub' => "{$this->record->kod}/$preset->sub",
                            'is_active' => true,
                            'is_test' => $this->record->is_test,
                            'country' => $this->record->country,
                        ]);

                        if (Filament::getCurrentPanel()->getId() === 'app') {
                            $kodData['user_id'] = auth()->id();
                        } elseif (Filament::getCurrentPanel()->getId() === 'company') {
                            $kodData['company_id'] = $this->tenant->id;
                        }

                        unset($kodData['value']);

                        $kod = Kod::create($kodData);

                        $kod->actions()->create([
                            'action_type_id' => $preset->action_type_id,
                            'name' => $preset->name,
                            'value' => $value,
                            'is_active' => true,
                        ]);

                        new PresetAddedNotification($preset)();
                    })
                    ->mutateFormDataUsing(function (array $data): array {
                        $classWithNamespace = new ActionTypeParser($data['action_type'])();
                        $data = $classWithNamespace::setMutateDataForm($data);
                        unset($data['action_type']);

                        return $data;
                    }),
                CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->mountUsing(function (Form $form): void {
                        $this->kodAvailability = null;
                        $this->primary = $this->record->fullKod;
                        $form->fill();
                    })
                    ->modalSubmitAction(function (StaticAction $action): void {
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')));
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->extraModalWindowAttributes([
                        'class' => 'subs-create',
                    ])
                    ->createAnother(false)
                    ->successRedirectUrl(fn ($record): string => match ($record->owner_type) {
                        'user' => route('filament.app.resources.kods.actions', ['record' => $record->id]),
                        'company' => route('filament.company.resources.kods.actions', ['record' => $record->id, 'tenant' => $this->tenant->id]),
                        default => route('filament.dashboard'), // Optional fallback route
                    })
                    ->successNotification(fn ($data) => new SubCreatedNotification($data, $this->record)())
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['parent_id'] = $this->record->id;
                        if (Filament::getCurrentPanel()->getId() === 'app') {
                            $data['user_id'] = auth()->id();
                        } elseif (Filament::getCurrentPanel()->getId() === 'company') {
                            $data['company_id'] = $this->tenant->id;
                        }
                        $data['sub'] = $this->record->kod.'/'.$data['kod'];
                        $data['country'] = $this->record->country;
                        $data['is_test'] = $this->record->is_test;

                        return $data;
                    }),
            ])
            ->paginated([6, 14, 30])
            ->defaultPaginationPageOption(6)
            ->extremePaginationLinks();
    }

    public function forgetCache(string $sub): void
    {
        $key = 'q_'.$this->record->country.'$'.$this->record->kod.'$'.$sub;
        $hub = 'h_'.$this->record->country.'$'.$this->record->kod;

        Cache::forget($key);
        Cache::forget($hub);

        if (auth()->check()) {
            Cache::forget($key.'$'.auth()->id());
            Cache::forget($hub.'$'.auth()->id());
        }
    }

    #[Override]
    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->extraAttributes([
                'x-data' => '{
                        kodPreview: $wire.primary + "/",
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
                        kodPreview = $wire.primary + "/" + ($wire.data[\'kod\'] ?? "");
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
                        ->hidden(fn (): bool => ! $this->checkAvailability)
                        ->label('Check Availability')
                        ->color(fn (): string => $this->checkAvailability ? 'primary' : 'gray')
                        ->icon('tabler-checkup-list')
                        ->action(function ($state, $livewire): void {
                            if (mb_strlen($state) < 1 || mb_strlen($state) > 33) {
                                $this->kodAvailability = false;

                                return;
                            }

                            $exists = Kod::where('kod', $state)
                                ->where('parent_id', $this->record->id)
                                ->exists();

                            $preset = Preset::where('sub', $state)->exists();

                            $this->kodAvailability = ! $exists && ! $preset;

                            $this->checkAvailability = false;

                            $livewire->resetErrorBag('data.kod');

                            $livewire->validateOnly('data.kod', [
                                'data.kod' => new CreateSub($this->record->id, $exists, $preset),
                            ]);
                        })
                    )
                    ->helperText('1-33 Characters (A-Z a-z 0-9 _-.~)')
                    ->suffixIcon(fn (): ?string => $this->kodAvailability === true
                        ? 'mdi-code-tags-check'
                        : ($this->kodAvailability === false ? 'gmdi-code-off' : null),
                        isInline: true
                    )
                    ->suffixIconColor(fn (): string => $this->kodAvailability ? 'success' : 'danger')
                    ->rules(fn (): array => [new CreateSub($this->record->id)])
                    ->autofocus()
                    ->autocomplete(false)
                    ->columnSpan(2)
                    ->required()
                    ->minLength(1)
                    ->maxLength(33)
                    ->prefix(fn (): string => $this->record->fullKodWithSpaces.' /', isInline: true)
                    ->visibleOn('create'),
                Placeholder::make('localKod')
                    ->label('Sub')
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
                            ->required(fn (?Kod $record): bool => $record?->is_secure !== 'passcode')
                            ->password()
                            ->revealable()
                            ->rules('numeric|digits:6')
                            ->mask('999999')
                            ->hint('Enter a 6-digit passcode')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get): bool => $get('is_secure') === 'passcode'),
                        TextInput::make('password')
                            ->columns(1)
                            ->columnStart(1)
                            ->required(fn (?Kod $record): bool => $record?->is_secure !== 'password')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get): bool => $get('is_secure') === 'password'),
                    ]),
            ]);
    }

    public function viewAction($record): void
    {
        redirect()->route('filament.app.resources.kods.actions', ['record' => $record]);
    }

    protected function presetFields(): array
    {
        $fields = $this->selectPresetsField();

        $fields = array_merge($fields, OpenSecureURL::getPresetFields());
        $fields = array_merge($fields, ConnectwithWhatsApp::getFields());
        $fields = array_merge($fields, ConnectwithFaceTime::getFields());
        $fields = array_merge($fields, ComposeEmail::getFields());
        $fields = array_merge($fields, MakeCall::getFields());
        $fields = array_merge($fields, ConnectwithiMessage::getFields());

        return array_merge($fields, SendSMS::getFields());
    }

    protected function selectPresetsField(): array
    {
        return [
            Select::make('preset_id')
                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet-02 class="w-5 h-5" /><span class="ml-1 align-middle">Preset Sub</span></span>')))
                ->live()
                ->validationAttribute('Preset Sub')
                ->preload()
                ->allowHtml()
                ->required()
                ->searchable()
                ->noSearchResultsMessage('No presets match your search.')
                ->columnSpan(1)
                ->getSearchResultsUsing(function (string $search) {
                    $selectedPresetIds = $this->getSelectedPresetIds();

                    // Create a unique cache key for search results:
                    // The combination of record ID, selected IDs, and the search term.
                    $searchKey = 'presets_search_'.md5(serialize($selectedPresetIds).$this->record->id.$search);

                    return Cache::remember($searchKey, now()->addMinutes(10), fn () => Preset::whereNotIn('id', $selectedPresetIds)
                        ->where('name', 'ILIKE', '%'.$search.'%')
                        ->where('is_active', true)
                        ->get()
                        ->mapWithKeys(fn ($preset) => [
                            $preset->id => self::getCleanOptionString($preset, $this->record->fullKod),
                        ])->toArray());
                })
                ->options(function () {

                    $selectedPresetIds = $this->getSelectedPresetIds();

                    // Another stable key for the options without any search term
                    $optionsKey = 'presets_options_'.md5(serialize($selectedPresetIds).$this->record->id);

                    return Cache::remember($optionsKey, now()->addMinutes(10), fn () => Preset::whereNotIn('id', $selectedPresetIds)
                        ->where('is_active', true)
                        ->get()
                        ->mapWithKeys(fn ($preset) => [
                            $preset->id => self::getCleanOptionString($preset, $this->record->fullKod),
                        ])
                        ->toArray());
                })
                ->optionsLimit(100)
                ->after(function (): void {
                    Cache::forget('selected_preset_ids_'.$this->record->id);
                    self::$selectedPresetIdsCache = null;
                })
                ->afterStateUpdated(function ($state, Set $set): void {
                    $preset = Preset::find($state);
                    $set('sub', $preset?->sub);
                    $set('prefix', $preset?->prefix);
                    $set('suffix', $preset?->suffix);
                    $set('domain', $preset?->domain);
                    $set('protocol', $preset?->type->protocol);
                    $set('action_type', $preset?->type->action);
                })
                ->getOptionLabelUsing(function ($value): string {
                    $preset = Preset::find($value);

                    return self::getCleanOptionString($preset, $this->record->fullKod);
                }),
            Hidden::make('sub')->dehydrated(false),
            Hidden::make('prefix')->dehydrated(false),
            Hidden::make('suffix')->dehydrated(false),
            Hidden::make('domain')->dehydrated(false),
            Hidden::make('protocol')->dehydrated(false),
            Hidden::make('action_type'),
        ];
    }

    /**
     * Retrieve the selected preset IDs, caching them for the duration of the request
     * and persistently if they haven't changed.
     */
    protected function getSelectedPresetIds(): array
    {
        if (self::$selectedPresetIdsCache !== null) {
            return self::$selectedPresetIdsCache;
        }

        // Construct a stable key using the record ID
        $cacheKey = 'selected_preset_ids_'.$this->record->id;

        // Attempt to retrieve the selectedPresetIds from the persistent cache.
        $selectedPresetIds = Cache::remember($cacheKey, now()->addMinutes(10), fn () => Kod::where('parent_id', $this->record->id)
            ->whereNotNull('preset_id')
            ->pluck('preset_id')
            ->toArray());

        // Store in a static property so that within this request cycle we don't re-hit the cache.
        self::$selectedPresetIdsCache = $selectedPresetIds;

        return $selectedPresetIds;
    }

    protected function canCreate(): bool
    {
        return $this->record->subs()->count() < 30;
    }
}
