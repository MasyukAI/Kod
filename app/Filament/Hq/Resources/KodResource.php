<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use App\Filament\Hq\Resources\KodResource\Pages;
use App\Models\Kod;
use Exception;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Override;

final class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\TextInput::make('parent_id')
                    ->numeric()
                    ->default(null),
                Forms\Components\TextInput::make('preset_id')
                    ->numeric()
                    ->default(null),
                Forms\Components\TextInput::make('kod')
                    ->required()
                    ->maxLength(33),
                Forms\Components\TextInput::make('sub')
                    ->maxLength(67)
                    ->default(null),
                Forms\Components\TextInput::make('name')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\Textarea::make('desc')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
                Forms\Components\TextInput::make('is_secure')
                    ->required()
                    ->maxLength(255)
                    ->default(0),
                Forms\Components\Toggle::make('is_premium')
                    ->required(),
                Forms\Components\Toggle::make('is_social')
                    ->required(),
                Forms\Components\TextInput::make('passcode')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('countries')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('status')
                    ->maxLength(255)
                    ->default(null),
            ]);
    }

    /**
     * @throws Exception
     */
    #[Override]
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query): void {
                $query->withoutGlobalScopes(['owner']);
            })
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(fn ($record): string => route('filament.hq.resources.users.view', $record->user)),
                Tables\Columns\TextColumn::make('fullKod')
                    ->label('Kods')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('primary.kod')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('preset.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('kod')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Is Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('is_secure')
                    ->label(('Is Secure'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_premium')
                    ->label('Is Premium')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_test')
                    ->label('Is Test')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_private')
                    ->label('Is Private')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->boolean(),
                Tables\Columns\TextColumn::make('countries')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('is_test')
                    ->label('Test Kod')
                    ->default(false),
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

    #[Override]
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKods::route('/'),
            'create' => Pages\CreateKod::route('/create'),
            'edit' => Pages\EditKod::route('/{record}/edit'),
        ];
    }

    #[Override]
    public static function canView(Model $record): bool
    {
        return auth()->user()->can('view_kod');
    }

    #[Override]
    public static function canEdit(Model $record): bool
    {
        return auth()->user()->can('update_kod');
    }

    #[Override]
    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_any_kod');
    }
}
