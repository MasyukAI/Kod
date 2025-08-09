<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Hq\Resources\ReservedKodResource\Pages\ListReservedKods;
use App\Filament\Hq\Resources\ReservedKodResource\Pages\CreateReservedKod;
use App\Filament\Hq\Resources\ReservedKodResource\Pages\EditReservedKod;
use App\Filament\Hq\Resources\ReservedKodResource\Pages;
use App\Models\ReservedKod;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Override;

final class ReservedKodResource extends Resource
{
    protected static ?string $model = ReservedKod::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('kod')
                    ->required()
                    ->maxLength(255),
                TextInput::make('country')
                    ->maxLength(2)
                    ->default(null),
                TextInput::make('reason')
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('price')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                TextInput::make('min_price')
                    ->numeric()
                    ->default(null),
            ]);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kod')
                    ->searchable(),
                TextColumn::make('country')
                    ->searchable(),
                TextColumn::make('reason')
                    ->searchable(),
                TextColumn::make('price')
                    ->money()
                    ->sortable(),
                TextColumn::make('min_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListReservedKods::route('/'),
            'create' => CreateReservedKod::route('/create'),
            'edit' => EditReservedKod::route('/{record}/edit'),
        ];
    }
}
