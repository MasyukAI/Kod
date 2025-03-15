<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use App\Filament\Hq\Resources\PresetResource\Pages;
use App\Models\ActionType;
use App\Models\Preset;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Override;

final class PresetResource extends Resource
{
    protected static ?string $model = Preset::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function getBreadcrumb(): string
    {
        return '';
    }

    #[Override]
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('action_type_id')
                    ->relationship('actionType', 'action')
                    ->required(),
                FileUpload::make('logo')
                    ->dehydrated(false)
                    ->disk('cloud')
                    ->directory('ui/presets')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/svg+xml'])
                    ->getUploadedFileNameForStorageUsing(fn ($record): string => mb_strtolower(str_replace(' ', '', $record->name)).'.svg'),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('sub')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('prefix')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->defaultImageUrl(function ($record) {
                        $name = mb_strtolower(str_replace(' ', '', $record->name));
                        $timestamp = \Carbon\Carbon::now()->timestamp; // Get the current timestamp

                        return Storage::url('ui/presets/'.$name.'.svg');
                    }),
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('actionType.action')
                    ->sortable(),
                Tables\Columns\TextColumn::make('prefix')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('suffix')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Is Active')
                    ->toggleable(isToggledHiddenByDefault: true),
//                Tables\Columns\IconColumn::make('is_active')
//                    ->label('Is Active')
//                    ->boolean()
//                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            )
            ->reorderable('sort')
            ->striped()
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Is Active'),
                Tables\Filters\SelectFilter::make('action_type_id')
                    ->label('Action Type')
                    ->relationship('actionType', 'action')
                    ->options(fn () => ActionType::pluck('action', 'id')->toArray()),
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
            'index' => Pages\ListPresets::route('/'),
            'create' => Pages\CreatePreset::route('/create'),
            'edit' => Pages\EditPreset::route('/{record}/edit'),
        ];
    }
}
