<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use App\Filament\Hq\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

final class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    #[\Override]
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('image')
                    ->content(fn ($record): \Illuminate\Support\HtmlString => new HtmlString('<img style="height: 2.5rem;" class="max-w-none object-cover object-center ring-white dark:ring-gray-900" src="'.Storage::url($record->getPathRelativeToRoot().'?v='.now()->timestamp).'" alt="logo" />')),
                Forms\Components\TextInput::make('name')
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

    #[\Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images')
                    ->defaultImageUrl(function ($record) {
                        $name = mb_strtolower(str_replace(' ', '', $record->file_name));

                        return Storage::url('ui/qr-logos/'.$name.'?v='.now()->timestamp);
                    }),
                Tables\Columns\TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('model_type')
                    ->label('Model Type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('collection_name')
                    ->label('Collection Name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('file_name')
                    ->label('Filename')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('mime_type')
                    ->label('Mime Type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('size')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('order_column')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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

    #[\Override]
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}
