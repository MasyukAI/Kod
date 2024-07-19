<?php

namespace App\Filament\Account\Resources;

use App\Filament\Account\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Filament\Account\Resources\SubKodResource\Pages\ListSubKods;
use App\Models\SubKod;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class SubKodResource extends Resource
{
    public static string $parentResource = KodResource::class;

    protected static ?string $model = SubKod::class;

    protected static bool $shouldRegisterNavigation = false;

    public static function getRecordTitle(?Model $record): string|null|Htmlable
    {
        return $record->kod;
    }

    public static function form(Form $form): Form
    {
        return KodResource::form($form);
    }

    public static function table(Table $table): Table
    {
        return KodResource::table($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubKods::route('/'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }
}
