<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Enums\KodType;
use App\Filament\Account\Resources\KodResource;
use App\Filament\Account\Resources\SubKodResource\Pages\EditSubKod;
use App\Tables\Columns\ToggleSizeable;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class ManageSubKods extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'subKods';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return 'Sub Kods';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'view' => ListKods::route('/{record}'),
            'actions' => KodAction::route('/{record}/actions'),
            //            'create' => Pages\CreateKod::route('/create'),
            'edit' => EditKod::route('/{record}/edit'),
            //            'subs.index' => ListKods::route('/{parent}/subs'),
            //            'subs.create' => Pages\CreateSub::route('/{parent}/subs/create'),
            'subs.edit' => EditSubKod::route('/{parent}/subs/{record}/edit'),
            'subs' => ManageSubKods::route('/{record}/subs'),
        ];
    }

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->primary->kod.'/'.$this->getRecord()->kod.' > ' : '< '.$this->getRecord()->kod.' > Sub Kods';
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftjoin('actions', function (JoinClause $join) {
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
                                ViewColumn::make('view')
                                    ->grow(false)
                                    ->view('tables.columns.config-row')
//                                    ->url(fn ($record) => static::getUrl('edit', ['record' => $record->id]))
                                    ->url(function ($record) {
                                        //                                        return 'https://www.yahoo.com';
                                        //                                        if ($record->parent_id) {
                                        //                                            return static::getUrl('subs.edit', [
                                        //                                                'parent' => $record->parent_id,
                                        //                                                'record' => $record->id,
                                        //                                            ]);
                                        //                                        }
                                        return route('filament.account.resources.kods.actions', [
                                            'record' => $record->id,
                                        ]);
                                        //                                        return static::getUrl('actions', ['record' => $record->id]);
                                    }),
                                //                                ViewColumn::make('subkod')
                                //                                    ->hidden(fn ($record) => $record?->parent_id != null)
                                //                                    ->grow(false)
                                //                                    ->view('tables.columns.subkod-row')
                                //                                    ->url(fn ($record): string => static::getUrl('subs', [
                                //                                        'parent' => $record->id,
                                //                                    ])),
                                ToggleSizeable::make('is_active')
                                    ->grow(false)
                                    ->label('Active')
                                    ->onColor('success')
                                    ->offColor('danger')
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
                    ->options(KodType::class),
                TernaryFilter::make('is_active')->label('Active'),
                TernaryFilter::make('is_secure')->label('Security'),
                TernaryFilter::make('is_premium')->label('Premium'),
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
            ->headerActions([
                CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->label('Create Sub Kod')
                    ->modalHeading('Create Sub Kod')
                    ->createAnother(false)
                    ->successRedirectUrl(fn ($record): string => route('filament.account.resources.kods.actions', [
                        'record' => $record->id,
                    ]))
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['parent_id'] = $this->getRecord()->id;
                        $data['user_id'] = auth()->id();
                        $data['subkod'] = $this->getRecord()->kod.'/'.$data['kod'];

                        return $data;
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
        return $form
            ->schema([
                Forms\Components\TextInput::make('kod')
                    ->unique()
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
