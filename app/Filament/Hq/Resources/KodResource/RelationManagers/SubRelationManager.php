<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\RelationManagers;

use App\Models\Kod;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Override;

final class SubRelationManager extends RelationManager
{
    protected static string $relationship = 'subs';

    #[Override]
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        if (! $ownerRecord instanceof Kod) {
            return false;
        }

        return $ownerRecord->parent_id === null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kod')->label('Kod'),
                TextColumn::make('name')->label('Name'),
                TextColumn::make('status')->label('Status'),
                TextColumn::make('created_at')->dateTime()->label('Created At'),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
