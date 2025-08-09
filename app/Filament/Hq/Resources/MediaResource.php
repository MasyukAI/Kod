<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Hq\Resources\MediaResource\Pages\ListMedia;
use App\Filament\Hq\Resources\MediaResource\Pages\CreateMedia;
use App\Filament\Hq\Resources\MediaResource\Pages\EditMedia;
use App\Filament\Hq\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Override;

final class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Placeholder::make('image')
                    ->content(fn ($record): HtmlString => new HtmlString('<img style="height: 2.5rem;" class="max-w-none object-cover object-center ring-white dark:ring-gray-900" src="'.Storage::url($record->getPathRelativeToRoot().'?v='.now()->timestamp).'" alt="logo" />')),
                TextInput::make('name')
                    ->columnStart(1)
                    ->required()
                    ->maxLength(255),
                FileUpload::make('media')
                    ->columnStart(1)
                    ->dehydrated(false)
                    ->disk(app()->environment('production') ? 'cloud' : 'public')
                    ->directory(fn ($record): string => dirname((string) $record->getPathRelativeToRoot()))
                    ->visibility('public')
                    ->acceptedFileTypes(fn ($record): array => [$record->mime_type])
                    ->getUploadedFileNameForStorageUsing(fn ($record): string => $record->file_name),
            ]);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images')
                    ->defaultImageUrl(function ($record) {
                        $name = mb_strtolower(str_replace(' ', '', $record->file_name));

                        return Storage::url('ui/qr-logos/'.$name.'?v='.now()->timestamp);
                    }),
                TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('model_type')
                    ->label('Model Type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('collection_name')
                    ->label('Collection Name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('file_name')
                    ->label('Filename')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('mime_type')
                    ->label('Mime Type')
                    ->searchable(),
                TextColumn::make('size')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('order_column')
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
            'index' => ListMedia::route('/'),
            'create' => CreateMedia::route('/create'),
            'edit' => EditMedia::route('/{record}/edit'),
        ];
    }
}
