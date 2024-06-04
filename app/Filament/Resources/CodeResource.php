<?php

namespace App\Filament\Resources;

use App\Enums\CodeType;
use App\Filament\Resources\CodeResource\Pages;
use App\Filament\Resources\CodeResource\RelationManagers\ActionsRelationManager;
use App\Models\Action;
use App\Models\Code;
use Closure;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Hash;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

class CodeResource extends Resource
{
    protected static ?string $model = Code::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'code';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->columns(1)
                            ->required(),
                        RichEditor::make('description')
                            ->columns(1)
                            ->columnStart(1),
                        Select::make('is_secure')
                            ->columns(1)
                            ->columnStart(1)
                            ->label('Security')
                            ->options([
                                null => 'None',
                                'passcode' => 'Passcode',
                                'password' => 'Password',
                            ])
                            ->live(),
                        TextInput::make('passcode')
                            ->columns(1)
                            ->columnStart(1)
                            ->required()
                            ->password()
                            ->revealable()
                            ->rules('numeric|digits:6')
                            ->mask('999999')
                            ->hint('Enter a 6-digit passcode')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'passcode'),
                        TextInput::make('password')
                            ->columns(1)
                            ->columnStart(1)
                            ->required()
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                    ]),
                Toggle::make('is_active')
                    ->label('Active')
                    ->rules([
                        fn (Model $record, Set $set): Closure => function (string $attribute, $value, Closure $fail) use ($record, $set) {
                            if ($value) {
                                $action = Action::where('code_id', $record->id)
                                    ->where('is_active', true)
                                    ->first();

                                if (empty($action)) {
                                    $fail('To activate this code, the associated action needs to be active as well.');
                                    $set('is_active', false);
                                }
                            }
                        },
                    ]),
            ]);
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
                TextColumn::make('code')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false),
                TextColumn::make('user.name')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => CodeType::fromValue($state)->getLabel()),
                TextColumn::make('value')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->wrap(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->sortable()
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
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
