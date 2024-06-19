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
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Tables;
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
//            ->actionsPosition(ActionsPosition::BeforeCells)
            ->recordUrl(null)
            ->recordAction(null)
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftjoin('actions', function (JoinClause $join) {
                    $join->on('actions.code_id', '=', 'codes.id')
                        ->where('actions.is_active', true);
                })->select('codes.*', 'actions.type as type', 'actions.value as value');
            })
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('code')
                            ->tooltip('Click to copy this KOD')
                            ->size(TextColumn\TextColumnSize::Large)
                            ->weight(FontWeight::Black)
                            ->sortable()
                            ->copyableState(fn ($state) => '< '.$state.' >')
                            ->copyable()
                            ->copyMessage('KOD copied')
                            ->searchable(isIndividual: true, isGlobal: false)
                            ->icon('heroicon-s-check-badge')
                            ->iconPosition(IconPosition::After)
                            ->iconColor('primary')
                            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<strong style="font-size: x-large;">&lt; '.$state.' &gt;</strong>')),
                        //            TextColumn::make('user.name')
                        //                ->sortable()
                        //                ->searchable(isIndividual: true, isGlobal: false)
                        //                ->toggleable(isToggledHiddenByDefault: true)
                        //                ->visible(fn (Component $livewire): bool => $livewire->getName() == 'app.filament.resources.code-resource.pages.list-codes'),
                        //            TextColumn::make('name')
                        //                ->sortable()
                        //                ->searchable(isIndividual: true, isGlobal: false)
                        //                ->toggleable(isToggledHiddenByDefault: true),
                        //            TextColumn::make('description')
                        //                ->searchable(isIndividual: true, isGlobal: false)
                        //                ->toggleable(isToggledHiddenByDefault: true),
                        TextColumn::make('kodUrl')
                            ->tooltip("Click to copy this KOD's shortlink")
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->copyable()
                            ->copyMessage("KOD's shortlink copied")
                            ->copyableState(fn ($state) => 'https://'.$state),
                        TextColumn::make('type')
                            ->sortable()
                            ->formatStateUsing(fn ($state) => CodeType::fromValue($state)->getLabel()),
                        TextColumn::make('value')
                            ->searchable(isIndividual: true, isGlobal: false)
                            ->formatStateUsing(function (Model $record, $state) {
                                if ($record->type == 'url') {
                                    return Str::start($state, 'https://');
                                } else {
                                    return $state;
                                }
                            })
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
                    ]),

                    Stack::make([

                        ToggleSizeable::make('is_active')
                            ->label('Active')
                            ->sortable()
                            ->disabled(function (Model $record) {
                                $action = Action::where('code_id', $record->id)
                                    ->where('is_active', true)
                                    ->first();

                                return empty($action);
                            })->grow(false),
                        ViewColumn::make('edit')
                            ->grow(false)
                            ->view('tables.columns.edit-row')
                            ->url(fn ($record) => 'https://'.config('filament.account_domain').'/codes/'.$record->id.'/edit'),
                    ])->alignment(Alignment::End)->space(3),
                ]),

            ])
            ->contentGrid([
                'xl' => 2,
                '2xl' => 3,
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(CodeType::class)
                    ->multiple(),
                SelectFilter::make('status')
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
