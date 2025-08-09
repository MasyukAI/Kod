<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\Action;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Hq\Resources\PresetResource\Pages\ListPresets;
use App\Filament\Hq\Resources\PresetResource\Pages\CreatePreset;
use App\Filament\Hq\Resources\PresetResource\Pages\EditPreset;
use App\Filament\Hq\Resources\PresetResource\Pages;
use App\Models\ActionType;
use App\Models\Preset;
use Exception;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Override;

final class PresetResource extends Resource
{
    protected static ?string $model = Preset::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function getBreadcrumb(): string
    {
        return '';
    }

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('action_type_id')
                    ->relationship('actionType', 'action')
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('sub')
                    ->required()
                    ->maxLength(255),
                TextInput::make('prefix')
                    ->maxLength(255),
                TextInput::make('suffix')
                    ->maxLength(255),
                FileUpload::make('preset-logo')
                    ->dehydrated(false)
                    ->disk('cloud')
                    ->directory('ui/presets')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/svg+xml'])
                    ->getUploadedFileNameForStorageUsing(fn ($record): string => mb_strtolower(str_replace(' ', '', $record->name)).'.svg'),
            ]);
    }

    /**
     * @throws Exception
     */
    #[Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->defaultImageUrl(function ($record) {
                        $name = mb_strtolower(str_replace(' ', '', $record->name));

                        return Storage::url('ui/presets/'.$name.'.svg?v='.now()->timestamp);
                    }),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('sub')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('actionType.action')
                    ->sortable(),
                TextColumn::make('prefix')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('suffix')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label('Is Active')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            )
            ->reorderable('sort')
            ->striped()
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Is Active'),
                SelectFilter::make('action_type_id')
                    ->label('Action Type')
                    ->relationship('actionType', 'action')
                    ->options(fn () => ActionType::pluck('action', 'id')->toArray()),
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
            'index' => ListPresets::route('/'),
            'create' => CreatePreset::route('/create'),
            'edit' => EditPreset::route('/{record}/edit'),
        ];
    }
}
