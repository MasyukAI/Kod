<?php

namespace App\Filament\Account\Resources;

use App\Enums\CodeType;
use App\Filament\Account\Resources\CodeResource\Pages;
use App\Filament\Account\Resources\CodeResource\RelationManagers\ActionsRelationManager;
use App\Models\Action;
use App\Models\Code;
use App\Tables\Columns\ToggleSizeable;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class CodeResource extends Resource
{
    protected static ?string $model = Code::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(Code::getFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftjoin('actions', function (JoinClause $join) {
                    $join->on('actions.code_id', '=', 'codes.id')
                        ->where('actions.is_active', true);
                })->select('codes.*', 'actions.type as type', 'actions.value as value');
            })
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'codes-grid'])
                    ->schema([
                        Stack::make([
                            TextColumn::make('code')
                                ->tooltip('Click to copy this KOD')
                                ->size(TextColumn\TextColumnSize::Large)
                                ->weight(FontWeight::Black)
                                ->sortable()
                                ->copyableState(fn ($state) => '< '.$state.' >')
                                ->copyable()
                                ->copyMessage('KOD copied')
                                ->searchable()
                                ->icon('heroicon-s-check-badge')
                                ->iconPosition(IconPosition::After)
                                ->iconColor('primary')
                                ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<strong style="font-size: x-large;">&lt; '.$state.' &gt;</strong>')),
                            TextColumn::make('name')
                                ->sortable()
                                ->searchable(),
                            //                        TextColumn::make('description')
                            //                            ->searchable(isIndividual: true, isGlobal: false)
                            //                            ->toggleable(isToggledHiddenByDefault: true),
                            TextColumn::make('link')
                                ->tooltip("Click to copy this KOD's link")
//                            ->prefix('Link : ')
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage("KOD's link copied")
                                ->copyableState(fn ($state) => 'https://'.$state)
                                ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<span class="text-primary-400">'.$state.'</span>')),
                            TextColumn::make('type')
                                ->prefix('Type : ')
                                ->sortable()
                                ->formatStateUsing(fn ($state) => CodeType::fromValue($state)->getLabel()),
                            TextColumn::make('value')
                                ->searchable()
                                ->url(function (Model $record, $state) {
                                    if ($record->type == 'url') {
                                        return Str::start($state, 'https://');
                                    } else {
                                        return null;
                                    }
                                })
                                ->openUrlInNewTab()
                                ->lineClamp(2)
                                ->html(),
                            ViewColumn::make('analytic')
                                ->view('tables.columns.analytic'),

                        ])->extraAttributes(['class' => 'codes-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'codes-grid-footer'])
                            ->schema([
                                //                        Stack::make([

                                ViewColumn::make('edit')
//                                -rowStart(2)
                                    ->grow(false)
                                    ->view('tables.columns.edit-row')
                                    ->url(fn ($record) => 'https://'.config('filament.account_domain').'/codes/'.$record->id.'/edit'),
                                //                        ])->alignment(Alignment::End)->space(3),
                                ToggleSizeable::make('is_active')
//                                ->columnStart(1)
                                    ->grow(false)
                                    ->label('Active')
                                    ->sortable()
                                    ->disabled(function (Model $record) {
                                        $action = Action::where('code_id', $record->id)
                                            ->where('is_active', true)
                                            ->first();

                                        return empty($action);
                                    }),

                            ]),
                    ]),
            ])
            ->contentGrid([
                '2xl' => 2,
                '4xl' => 3,
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(CodeType::class)
                    ->multiple(),
                SelectFilter::make('action.status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
                DateRangeFilter::make('created_at'),
                DateRangeFilter::make('updated_at'),
            ])
            ->actions([
                //                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->extremePaginationLinks();
    }

    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCodes::route('/'),
            'create' => Pages\CreateCode::route('/create'),
            'edit' => Pages\EditCode::route('/{record}/edit'),
        ];
    }
}
