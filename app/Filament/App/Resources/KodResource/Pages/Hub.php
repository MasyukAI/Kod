<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
        return 'Hub';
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
            ])
            ->headerActions([
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->attachAnother(false)
                    ->recordSelectSearchColumns(['kod'])
                    ->recordSelectOptionsQuery(function (Builder $query) {
                        // Get the IDs of sub kods that are related to the current kod using the hub relationship
                        $hubIds = $this->record->hub()->pluck('id');

                        // Query the kods table where parent_id matches but exclude the ids found in hub
                        $query->where('parent_id', $this->record->id)
                            ->whereNotIn('id', $hubIds);
                    }),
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

    public function form(Form $form): Form
    {
        return $form->schema([
        ]);
    }
}
