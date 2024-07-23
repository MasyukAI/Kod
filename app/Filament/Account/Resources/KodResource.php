<?php

namespace App\Filament\Account\Resources;

use App\Enums\KodType;
use App\Filament\Account\Resources\KodResource\Pages\EditKod;
use App\Filament\Account\Resources\KodResource\Pages\InsightsKod;
use App\Filament\Account\Resources\KodResource\Pages\KodAction;
use App\Filament\Account\Resources\KodResource\Pages\LinksKod;
use App\Filament\Account\Resources\KodResource\Pages\ListKods;
use App\Filament\Account\Resources\KodResource\Pages\ManageSubKods;
use App\Filament\Account\Resources\KodResource\Pages\ViewKod;
use App\Filament\Account\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Filament\Account\Resources\SubKodResource\Pages\EditSubKod;
use App\Livewire\Toggle;
use App\Models\Kod;
use App\Tables\Columns\ToggleSizeable;
use CodeWithDennis\SimpleAlert\Components\Infolists\SimpleAlert;
use Filament\Facades\Filament;
use Filament\Forms\Form;
use Filament\Infolists\Components\Livewire;
use Filament\Infolists\Infolist;
use Filament\Pages\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Route;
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
                $query->where('parent_id', null)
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
                            //                                ->view('tables.columns.analytic'),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ViewColumn::make('config')
                                    ->grow(false)
                                    ->view('tables.columns.config-row')
                                    ->url(function ($record) {
                                        return route('filament.account.resources.kods.actions', [
                                            'record' => $record->id,
                                        ]);
                                    }),
                                ToggleSizeable::make('is_active')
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
                //                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                ]),
            ])
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->extremePaginationLinks();
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                //                SimpleAlert::make('alert')
                //                    ->warning()
                //                    ->title(new HtmlString('<strong>Hoorraayy! Your request has been approved! 🎉</strong>'))
                //                    ->description('Lorem ipsum dolor sit amet consectetur adipisicing elit.')
                //                    ->link('https://filamentphp.com')
                //                    ->linkLabel('Read more!'),
                //                    ->linkBlank(),
                //                TextEntry::make('name')
                //                    ->inlineLabel()
                //                    ->visible(fn () => dd($record)),
                //                                    ->visible(fn ($record) => (bool) $record->name),
                //                TextEntry::make('description')
                //                    ->inlineLabel()
                //                    ->visible(fn ($record) => (bool) $record->description),
                //                TextEntry::make('is_secure')
                //                    ->label('Security')
                //                    ->inlineLabel()
                //                    ->formatStateUsing(fn ($record) => $record->is_secure ? ucfirst($record->is_secure) : 'None'),
                Livewire::make(Toggle::class)
                    ->columnSpanFull(),
            ]);
    }

    public static function overview(Infolist $infolist): Infolist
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

    public static function links(Infolist $infolist): Infolist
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
            KodAction::class,
            EditKod::class,
            ManageSubKods::class,
            LinksKod::class,
            InsightsKod::class,
            ViewKod::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'view' => ViewKod::route('/{record}'),
            'actions' => KodAction::route('/{record}/actions'),
            'insights' => InsightsKod::route('/{record}/insights'),
            'links' => LinksKod::route('/{record}/links'),
            //            'create' => Pages\CreateKod::route('/create'),
            'edit' => EditKod::route('/{record}/edit'),
            //            'subs.index' => ListKods::route('/{parent}/subs'),
            //            'subs.create' => Pages\CreateSub::route('/{parent}/subs/create'),
            'subs.edit' => EditSubKod::route('/{parent}/subs/{record}/edit'),
            'subs' => ManageSubKods::route('/{record}/subs'),
        ];
    }

    public static function getUrl(string $name = 'index', array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null): string
    {
        $parameters['tenant'] ??= ($tenant ?? Filament::getTenant());

        $routeBaseName = static::getRouteBaseName(panel: $panel);
        $routeFullName = "{$routeBaseName}.{$name}";
        $routePath = Route::getRoutes()->getByName($routeFullName)->uri();

        if (str($routePath)->contains('{parent}')) {
            $parameters['parent'] ??= (request()->route('parent') ?? request()->input('parent'));
        }

        return route($routeFullName, $parameters, $isAbsolute);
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
