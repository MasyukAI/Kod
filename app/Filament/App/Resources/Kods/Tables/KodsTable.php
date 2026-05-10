<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Tables;

use App\Filament\App\Resources\Kods\KodResource;
use App\Models\Company;
use App\Notifications\Kods\KodCreatedNotification;
use App\Services\ActionTypeParser;
use App\Tables\Columns\ToggleSizeable;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Tables\Actions\HeaderActionsPosition;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

final class KodsTable
{
    public static function configure(Table $table): Table
    {
        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();

        return $table
            ->emptyStateIcon('untitledui-code-snippet')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-untitledui-code-snippet class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->emptyStateHeading('')
            ->recordClasses('mykods')
            ->recordUrl(null)
//            ->recordUrl(fn ($record) => KodResource::getUrl('actions', ['record' => $record->id]))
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
                                    ->copyableState(fn (\App\Models\Kod $record): string => '< '.KodResource::fullKod($record).' >')
                                    ->copyable()
//                                    ->searchable()
                                    ->copyMessage('<> copied')
                                    ->formatStateUsing(fn (\App\Models\Kod $record): HtmlString => new HtmlString(
                                        Blade::render('
                                            <span class="kod-style inline-flex items-center text-2xl">
                                                <x-gmdi-chevron-left-r class="w-8 h-8" />
                                                <span class="align-middle">{{ $kod }}</span>
                                                <x-gmdi-chevron-right-r class="w-8 h-8" />
                                            </span>', ['kod' => KodResource::fullKod($record)]
                                        ))
                                    ),
                                IconColumn::make('is_premium')
                                    ->extraAttributes(['class' => 'mb-2'])
                                    ->icon(fn ($record): ?string => $record->is_premium ? 'fluentui-premium-12' : null)
                                    ->size(IconSize::Medium)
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
                        Grid::make()
                            ->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ToggleSizeable::make('is_active')
                                    ->tooltip(fn ($record): string => $record->action_active === null ? 'Activate an action to enable <>' : '')
                                    ->grow(false)
                                    ->label('Active Status')
                                    ->afterStateUpdated(function (\App\Models\Kod $record): void {
                                        KodResource::forgetCache($record);
                                    })
                                    ->disabled(fn ($record): bool => ! $record?->action_active),
                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)
            ->headerActions([
                CreateAction::make()
                    ->mountUsing(function ($livewire): void {
                        $livewire->kodAvailability = null;
                    })
                    ->fillForm(fn (): array => [
                        'affix' => 'suffix',
                    ])
                    ->modalSubmitAction(function (Action $action, $livewire): void {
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
                    ->mutateDataUsing(function (array $data) use ($tenant): array {
                        if (Filament::getCurrentOrDefaultPanel()->getId() === 'app') {
                            $data['user_id'] = auth()->id();
                        } elseif (Filament::getCurrentOrDefaultPanel()->getId() === 'company') {
                            $data['company_id'] = $tenant->id;
                        }

                        $data['kod'] = $data['affix'] === 'suffix' ? $data['kod'].'kod' : 'kod'.$data['kod'];

                        if (array_key_exists('country', $data)) {
                            $data['country'] = $data['country'] ? mb_strtolower((string) auth()->user()?->country?->iso2) : null;
                        }

                        $data['expires_at'] = now()->addDays(90);

                        unset($data['affix']);

                        return $data;
                    }),
            ])
            ->headerActionsPosition(HeaderActionsPosition::Adaptive)
            ->recordActions(KodResource::actions())
            ->paginated(fn (): array|false => auth()->id() === 1 ? [6, 14, 30] : false);
    }
}
