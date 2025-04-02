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
use Override;

final class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function canAccess(): bool
    {
        return true;
    }

    #[Override]
    public static function canView(Model $record): bool
    {
        return true;
    }

    #[Override]
    public static function canViewAny(): bool
    {
        return true;
    }

    #[Override]
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        return $table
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

    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('is_private', false)
            ->where('is_active', true)
            ->where('is_test', false)
            ->whereNull('parent_id')
            ->with('user', 'company');
    }
}
