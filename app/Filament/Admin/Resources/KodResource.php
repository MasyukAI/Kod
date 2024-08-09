<?php

namespace App\Filament\Admin\Resources;

use App\Enums\KodType;
use App\Filament\Admin\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Models\Action;
use App\Models\Kod;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Str;
use Livewire\Component;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'kod';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes(['user']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(Kod::getFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftJoin('actions', function (JoinClause $join) {
                    $join->on('actions.kod_id', '=', 'kods.id')
                        ->where('actions.is_active', true);
                })->select('kods.*', 'actions.type as type', 'actions.value as value', 'actions.is_active as action_active');
            })
            ->columns([
                TextColumn::make('user_id'),
                TextColumn::make('kod')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false),
                TextColumn::make('user.name')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->visible(fn (Component $livewire): bool => $livewire->getName() == 'app.filament.resources.kod-resource.pages.list-kods'),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => KodType::fromValue($state)->getLabel()),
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

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable()
                    ->disabled(function (Model $record) {
                        $action = Action::where('kod_id', $record->id)
                            ->where('is_active', true)
                            ->first();

                        return empty($action);
                    }),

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
                    ->options(KodType::class)
                    ->multiple(),
                SelectFilter::make('is_active')
                    ->options([
                        1 => 'Yes',
                        0 => 'No',
                    ]),
                DateRangeFilter::make('created_at'),
                DateRangeFilter::make('updated_at'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                ]),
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
            'index' => \App\Filament\Admin\Resources\KodResource\Pages\ListKods::route('/'),
            'create' => \App\Filament\Admin\Resources\KodResource\Pages\CreateKod::route('/create'),
            'edit' => \App\Filament\Admin\Resources\KodResource\Pages\EditKod::route('/{record}/edit'),
        ];
    }
}
