<?php

namespace App\Filament\Resources;

use App\Enums\CodeType;
use App\Filament\Resources\CodeResource\Pages;
use App\Filament\Resources\CodeResource\RelationManagers\ActionsRelationManager;
use App\Models\Action;
use App\Models\Code;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

class CodeResource extends Resource
{
    protected static ?string $model = Code::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'code';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes(['user']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(Code::getFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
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
                            ->sortable()
                            ->searchable(isIndividual: true, isGlobal: false)
                            ->icon('heroicon-s-check-badge')
                            ->iconPosition(IconPosition::After)
                            ->iconColor('kod')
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
                            ->color('kod')
                            ->weight(FontWeight::SemiBold),
                        TextColumn::make('type')
                            ->sortable()
                            ->formatStateUsing(fn ($state) => CodeType::fromValue($state)->getLabel()),
                        TextColumn::make('value')
                            ->searchable(isIndividual: true, isGlobal: false)
                            ->wrap()
                            ->formatStateUsing(function (Model $record, $state) {
                                if ($record->type == 'url') {
                                    return Str::start($state, 'https://');
                                } else {
                                    return $state;
                                }
                            })
                            ->html(),
                    ]),

                    Stack::make([

                        ToggleColumn::make('is_active')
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

                TextColumn::make('created_at')
                    ->sortable()
                    ->formatStateUsing(function ($state) {
                        return $state->format(
                            $state->year === now()->year
                                ? 'd M, g:i A'
                                : 'd M, Y, g:i A'
                        );
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->sortable()
                    ->formatStateUsing(function ($state) {
                        return $state->format(
                            $state->year === now()->year
                                ? 'd M, g:i A'
                                : 'd M, Y, g:i A'
                        );
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
            AuditsRelationManager::class,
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
