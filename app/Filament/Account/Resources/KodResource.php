<?php

namespace App\Filament\Account\Resources;

use App\Enums\KodType;
use App\Filament\Account\Resources\KodResource\Pages\AnalyticsKod;
use App\Filament\Account\Resources\KodResource\Pages\EditKod;
use App\Filament\Account\Resources\KodResource\Pages\InsightsKod;
use App\Filament\Account\Resources\KodResource\Pages\KodAction;
use App\Filament\Account\Resources\KodResource\Pages\LinksKod;
use App\Filament\Account\Resources\KodResource\Pages\ListKods;
use App\Filament\Account\Resources\KodResource\Pages\ManageSubs;
use App\Filament\Account\Resources\KodResource\Pages\QrKod;
use App\Filament\Account\Resources\KodResource\Pages\ViewKod;
use App\Filament\Account\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Livewire\ToggleActiveKod;
use App\Models\Kod;
use App\Tables\Columns\ToggleSizeable;
use CodeWithDennis\SimpleAlert\Components\Infolists\SimpleAlert;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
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
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationLabel = 'My Kods';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('parent_id')
                    ->leftJoin('actions', function (JoinClause $join) {
                        $join->on('actions.kod_id', '=', 'kods.id')
                            ->where('actions.is_active', true);
                    })->select('kods.*', 'actions.type as type', 'actions.value as value', 'actions.is_active as action_active');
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
                                    ->tooltip('Click to copy this KOD')
                                    ->grow(false)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
                                    ->sortable()
                                    ->copyableState(fn ($state, $record) => '< '.($record->parent_id ? $record->primary->kod.'/' : '').$state.' >')
                                    ->copyable()
                                    ->copyMessage('KOD copied')
                                    ->searchable()
                                    ->formatStateUsing(fn ($state, $record): HtmlString => new HtmlString('<span class="kod-style">&lt; '.($record->parent_id ? $record->primary->kod.'/' : '').$state.' &gt;</span>')),
                                IconColumn::make('is_premium')
                                    ->icon(function ($record) {
                                        return $record->is_premium ? 'heroicon-c-check-badge' : null;
                                    })
                                    ->color('primary'),
                            ]),
                            TextColumn::make('link')
                                ->tooltip("Click to copy this KOD's link")
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage("KOD's link copied")
                                ->lineClamp(1)
                                ->copyableState(fn ($state) => 'https://'.$state)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('type')
                                ->label('Action Type')
                                ->sortable()
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.KodType::fromValue($state)->getLabel().'</span>')),
                            TextColumn::make('value')
                                ->searchable()
                                ->url(function ($record, $state) {
                                    if ($record->type == 'url') {
                                        return Str::start($state, 'https://');
                                    } else {
                                        return null;
                                    }
                                })
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>'))
                                ->openUrlInNewTab()
                                ->lineClamp(1)
                                ->html(),
                            //                            ViewColumn::make('analytic')
                            //                                ->view('tables.columns.analytic')
                            //                                ->url(function ($record) {
                            //                                    return route('filament.account.resources.kods.analytics', [
                            //                                        'record' => $record->id,
                            //                                    ]);
                            //                                }),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                //                                Livewire::make(KodMenu::class)
                                //                                    ->columnSpanFull(),

                                //                                ViewColumn::make('subkods')
                                //                                    ->grow(false)
                                //                                    ->view('tables.columns.subkods-row')
                                //                                    ->url(function ($record) {
                                //                                        return route('filament.account.resources.kods.subs', [
                                //                                            'record' => $record->id,
                                //                                        ]);
                                //                                    }),
                                //                                ViewColumn::make('menu')
                                //                                    ->grow(false)
                                //                                    ->view('tables.columns.menu'),
                                //                                ViewColumn::make('actions')
                                //                                    ->grow(false)
                                //                                    ->view('tables.columns.actions-row')
                                //                                    ->url(function ($record) {
                                //                                        return route('filament.account.resources.kods.actions', [
                                //                                            'record' => $record->id,
                                //                                        ]);
                                //                                    }),
                                ToggleSizeable::make('is_active')
                                    ->tooltip(fn ($record) => $record->action_active == 0 ? 'Activate an action to enable kod' : '')
                                    ->grow(false)
                                    ->label('Active Status')
                                    ->sortable()
                                    ->disabled(fn ($record) => $record->action_active == 0),

                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(KodType::class)
                    ->multiple(),
                TernaryFilter::make('is_active'),
                TernaryFilter::make('is_secure'),
                TernaryFilter::make('is_premium'),
                SelectFilter::make('action.status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
                DateRangeFilter::make('created_at')
                    ->withIndicator(),
                DateRangeFilter::make('kods.updated_at'),
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('view'),
                    Action::make('edit'),
                    Action::make('delete'),
                ])

                    ->label('')
//                    ->iconButton()
                    ->icon('heroicon-m-ellipsis-horizontal')
                    ->size(ActionSize::Small)
                    ->color('primary')
                    ->button(),
            ], position: ActionsPosition::BeforeColumns)
            ->bulkActions([
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                ]),
            ])
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->extremePaginationLinks();
    }

    public static function actions(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Livewire::make(ToggleActiveKod::class)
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

    public static function links(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('facebook')
                    ->inlinelabel()
                    ->prefix('https://www.facebook.com/'),
                TextInput::make('instagram')
                    ->columnStart(1)
                    ->inlinelabel()
                    ->prefix('https://www.instagram.com/'),
                TextInput::make('tiktok')
                    ->columnStart(1)
                    ->inlinelabel()
                    ->prefix('https://www.tiktok.com/@'),
                TextInput::make('x')
                    ->columnStart(1)
                    ->inlinelabel()
                    ->prefix('https://x.com/'),
            ]);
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
            EditKod::class,
            KodAction::class,
            QrKod::class,
            LinksKod::class,
            AnalyticsKod::class,
            InsightsKod::class,
            ManageSubs::class,
            ViewKod::class,

        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'view' => ViewKod::route('/{record}'),
            'actions' => KodAction::route('/{record}/actions'),
            'analytics' => AnalyticsKod::route('/{record}/analytics'),
            'insights' => InsightsKod::route('/{record}/insights'),
            'links' => LinksKod::route('/{record}/links'),
            'edit' => EditKod::route('/{record}/edit'),
            'subs' => ManageSubs::route('/{record}/subs'),
            'qr' => QrKod::route('/{record}/qr'),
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
            ->schema(Kod::getFormSchema());
    }
}
