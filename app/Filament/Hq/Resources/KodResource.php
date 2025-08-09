<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Hq\Resources\KodResource\Pages\ListKods;
use App\Filament\Hq\Resources\KodResource\Pages\CreateKod;
use App\Filament\Hq\Resources\KodResource\Pages\EditKod;
use App\Filament\Hq\Resources\KodResource\Pages;
use App\Filament\Hq\Resources\KodResource\RelationManagers\SubRelationManager;
use App\Filament\Hq\Resources\KodResource\RelationManagers\HubRelationManager;
use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use App\Models\Kod;
use Exception;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Override;

final class KodResource extends Resource
{
    protected static ?string $model = Kod::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('parent_id')
                    ->default(null),
                TextInput::make('preset_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('kod')
                    ->required()
                    ->maxLength(33),
                TextInput::make('sub')
                    ->maxLength(67)
                    ->default(null),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->default(null),
                Textarea::make('desc')
                    ->columnSpanFull(),
                TextInput::make('is_secure')
                    ->required()
                    ->maxLength(255)
                    ->default(0),
                Toggle::make('is_premium')
                    ->required(),
                TextInput::make('passcode')
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('password')
                    ->password()
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('country')
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('status')
                    ->maxLength(255)
                    ->default(null),
                DateTimePicker::make('expires_at'),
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
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(fn ($record): string => route('filament.hq.resources.users.view', $record->user)),
                TextColumn::make('fullKod')
                    ->label('Kods')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('primary.kod')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('preset.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('kod')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('sub')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label('Is Active')
                    ->boolean(),
                TextColumn::make('is_secure')
                    ->label(('Is Secure'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                IconColumn::make('is_premium')
                    ->label('Is Premium')
                    ->boolean(),
                IconColumn::make('is_test')
                    ->label('Is Test')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->boolean(),
                IconColumn::make('is_private')
                    ->label('Is Private')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->boolean(),
                TextColumn::make('country')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('status')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('expires_at')
                    ->dateTime()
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
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('is_test')
                    ->label('Test Kod')
                    ->default(false),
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
            SubRelationManager::class,
            HubRelationManager::class,
        ];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'create' => CreateKod::route('/create'),
            'edit' => EditKod::route('/{record}/edit'),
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
