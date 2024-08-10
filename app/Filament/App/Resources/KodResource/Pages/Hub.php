<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class Hub extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public static function getNavigationLabel(): string
    {
        return '@';
    }

    public function getTitle(): string
    {
        return '< '.$this->getRecord()->kod.' > Hub';
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('kod')
            ->emptyStateDescription('Create a Sub to get started')
            ->emptyStateHeading('No Sub yet')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Create Sub')
                    ->icon('heroicon-m-plus'),
            ])
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Split::make([
                                TextColumn::make('kod'),
                                //                                    ->label('Sub Kod')
                                //                                    ->tooltip('Click to copy this KOD')
                                //                                    ->grow(false)
                                //                                    ->lineClamp(1)
                                //                                    ->weight(FontWeight::Black)
                                //                                    ->sortable()
                                //                                    ->copyableState(fn ($state, $record) => '< '.($record->parent_id ? $record->primary->kod.'/' : '').$state.' >')
                                //                                    ->copyable()
                                //                                    ->copyMessage('KOD copied')
                                //                                    ->searchable()
                                //                                    ->formatStateUsing(fn ($state, $record): HtmlString => new HtmlString('<span class="kod-style">&lt; '.($record->parent_id ? $record->primary->kod.'/' : '').$state.' &gt;</span>')),
                                //                                IconColumn::make('is_premium')
                                //                                    ->icon(function ($record) {
                                //                                        return $record->is_premium ? 'heroicon-c-check-badge' : null;
                                //                                    })
                                //                                    ->color('primary'),
                            ]),
                            //                            TextColumn::make('link')
                            //                                ->tooltip("Click to copy this KOD's link")
                            //                                ->weight(FontWeight::SemiBold)
                            //                                ->copyable()
                            //                                ->copyMessage("KOD's link copied")
                            //                                ->lineClamp(1)
                            //                                ->copyableState(fn ($state) => 'https://'.$state)
                            //                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            //                            TextColumn::make('type')
                            //                                ->label('Action Type')
                            //                                ->sortable()
                            //                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.KodType::fromValue($state)->getLabel().'</span>')),
                            //                            TextColumn::make('value')
                            //                                ->searchable()
                            //                                ->url(function ($record, $state) {
                            //                                    if ($record->type == 'url') {
                            //                                        return Str::start($state, 'https://');
                            //                                    } else {
                            //                                        return null;
                            //                                    }
                            //                                })
                            //                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>'))
                            //                                ->openUrlInNewTab()
                            //                                ->lineClamp(1)
                            //                                ->html(),
                            //                            //                            ViewColumn::make('analytic')
                            //                            //                                ->view('tables.columns.analytic'),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        //                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                        //                            ->schema([
                        //                                ToggleSizeable::make('is_active')
                        //                                    ->grow(false)
                        //                                    ->label('Active Status')
                        //                                    ->sortable()
                        //                                    ->disabled(fn ($record) => $record->action_active == 0),
                        //
                        //                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '3xl' => 3,
            ])
            ->filters([
            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->actions([
                DetachAction::make(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Attach </>')
                    ->modalHeading('Attach </>')
                    ->recordSelectSearchColumns(['kod', 'name'])
                    ->preloadRecordSelect()
                    ->multiple()
                    ->attachAnother(false)
                    ->recordSelect(function (Select $select) {
                        $hubIds = $this->record->hub()->pluck('id');

                        return $select->placeholder(fn () => new HtmlString('Select </>'))
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                $hubIds = $this->record->hub()->pluck('id');
                                $kods = Kod::where('parent_id', $this->record->id)
                                    ->where('is_active', true)
                                    ->when(! empty($search), function ($query) use ($search) {
                                        $query->whereAny(['kod', 'name'], 'like', '%'.$search.'%');
                                    })
                                    ->whereNotIn('id', $hubIds)
                                    ->get();

                                return $kods->mapWithKeys(function ($kod) {
                                    return [$kod->getKey() => '< '.$kod->sub.' > - '.$kod->name];
                                })->toArray();
                            })
                            ->options([
                                $this->record->activeSubs->whereNotIn('id', $hubIds)->mapWithKeys(function ($item) {
                                    return [$item->id => '< '.$item->sub.' > - '.$item->name];
                                })->toArray(),
                            ]);
                    })
                    ->recordSelectOptionsQuery(function (Builder $query) {
                        $hubIds = $this->record->hub()->pluck('id');
                        $query->where('parent_id', $this->record->id)
                            ->where('is_active', true)
                            ->whereNotIn('id', $hubIds);
                    }),
            ])
            ->bulkActions([])
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->extremePaginationLinks();
    }

    public function form(Form $form): Form
    {
        return $form->schema([
        ]);
    }
}
