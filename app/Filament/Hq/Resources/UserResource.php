<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources;

use App\Filament\Hq\Resources\UserResource\Pages\CreateUser;
use App\Filament\Hq\Resources\UserResource\Pages\EditUser;
use App\Filament\Hq\Resources\UserResource\Pages\ListUsers;
use App\Filament\Hq\Resources\UserResource\Pages\ViewUser;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Override;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

final class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                DateTimePicker::make('email_verified_at'),
                Select::make('country_id')
                    ->relationship('country', 'name'),
                TextInput::make('password')
                    ->password()
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('profile_photo_path')
                    ->maxLength(2048)
                    ->default(null),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(function (User $record, $state): void {
                        $record->roles()->syncWithPivotValues($state, [config('permission.column_names.team_foreign_key') => getPermissionsTeamId()]);
                    })
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Select::make('permissions')
                    ->relationship('permissions', 'name')
                    ->saveRelationshipsUsing(function (User $record, $state): void {
                        $record->permissions()->syncWithPivotValues($state, [config('permission.column_names.team_foreign_key') => getPermissionsTeamId()]);
                    })
                    ->multiple()
                    ->preload()
                    ->searchable(),
            ]);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        $recordActions = [
            EditAction::make(),
        ];

        if (class_exists('STS\\FilamentImpersonate\\Tables\\Actions\\Impersonate')) {
            $impersonateAction = 'STS\\FilamentImpersonate\\Tables\\Actions\\Impersonate';
            $recordActions[] = call_user_func([$impersonateAction, 'make']);
        }

        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('country.name')
                    ->searchable(),
                ImageColumn::make('profile_photo_path')
                    ->label('Profile Photo')
                    ->defaultImageUrl(function ($record) {
                        if (! $record->profile_photo_path) {
                            return null;
                        }

                        return Storage::url($record->profile_photo_path);
                    }),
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
            ->recordActions($recordActions)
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
            AuditsRelationManager::class,
        ];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
            'view' => ViewUser::route('/{record}'),
        ];
    }
}
