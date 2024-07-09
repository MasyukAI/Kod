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
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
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
            ->defaultSort('is_active', 'desc')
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
                            Split::make([
                                TextColumn::make('code')
                                    ->tooltip('Click to copy this KOD')
                                    ->grow(false)
//                                ->size(TextColumn\TextColumnSize::Large)
                                    ->lineClamp(1)
                                    ->weight(FontWeight::Black)
                                    ->sortable()
                                    ->copyableState(fn ($state) => '< '.$state.' >')
                                    ->copyable()
                                    ->copyMessage('KOD copied')
                                    ->searchable()
//                                    ->icon('heroicon-c-check-badge')
//                                    ->iconPosition(IconPosition::After)
//                                    ->iconColor('primary')
                                    ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<span class="kod-style">&lt; '.$state.' &gt;</span>')),
                                //                            TextColumn::make('name')
                                //                                ->sortable()
                                //                                ->searchable(),
                                //                        TextColumn::make('description')
                                //                            ->searchable(isIndividual: true, isGlobal: false)
                                //                            ->toggleable(isToggledHiddenByDefault: true),
                                IconColumn::make('is_paid')
                                    ->icon(function (Model $record) {
                                        return $record->is_paid ? 'heroicon-c-check-badge' : 'heroicon-c-check-badge';
                                    })
                                    ->color('primary'),
                            ]),
                            TextColumn::make('link')
                                ->tooltip("Click to copy this KOD's link")
//                            ->prefix('Link : ')
                                ->weight(FontWeight::SemiBold)
                                ->copyable()
                                ->copyMessage("KOD's link copied")
                                ->lineClamp(1)
                                ->copyableState(fn ($state) => 'https://'.$state)
                                ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<span class="kod-link-style">'.$state.'</span>')),
                            TextColumn::make('type')
                                ->sortable()
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.CodeType::fromValue($state)->getLabel().'</span>')),
                            TextColumn::make('value')
                                ->searchable()
                                ->url(function (Model $record, $state) {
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
                            ViewColumn::make('analytic')
                                ->view('tables.columns.analytic'),

                        ])->extraAttributes(['class' => 'codes-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'codes-grid-footer'])
                            ->schema([

                                ViewColumn::make('edit')
                                    // can i make this opened in a modal?
                                    ->grow(false)
                                    ->view('tables.columns.edit-row')
                                    ->url(fn ($record) => 'https://'.config('filament.account_domain').'/codes/'.$record->id.'/edit'),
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
                '3xl' => 3,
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
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                ]),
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
