<?php

declare(strict_types=1);

namespace App\Filament\Directory\Resources;

use App\Filament\Directory\Resources\KodResource\Pages;
use App\Models\Kod;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function canAccess(): bool
    {
        return true;
    }

    public static function canView(Model $record): bool
    {
        return true;
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('parent_id')->with('user'))
            ->columns([
                Tables\Columns\TextColumn::make('kod')
                    ->searchable()
                    ->label('Kods'),
            ])
            ->filters([
                //
            ])
            ->actions([

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKods::route('/'),
            'create' => Pages\CreateKod::route('/create'),
            'edit' => Pages\EditKod::route('/{record}/edit'),
        ];
    }
}
