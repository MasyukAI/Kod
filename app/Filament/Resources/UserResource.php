<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use STS\FilamentImpersonate\Tables\Actions\Impersonate;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('email')
                            ->required()
                            ->email()
                            ->unique(table: static::$model, ignorable: fn ($record) => $record),
                        TextInput::make('password')
                            ->same('passwordConfirmation')
                            ->password()
                            ->maxLength(255)
                            ->required(fn ($component, $get, $livewire, $model, $record, $set, $state) => $record === null)
                            ->dehydrateStateUsing(fn ($state) => ! empty($state) ? Hash::make($state) : ''),
                        TextInput::make('passwordConfirmation')
                            ->password()
                            ->dehydrated(false)
                            ->maxLength(255),
                        Select::make('roles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload(),
                        Select::make('system')
                            ->required()
                            ->options(['MY' => 'Malaysia'])
                            ->default('MY'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->toggleable(false)
                    ->sortable(),
                TextColumn::make('name')
                    ->toggleable(false)
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->toggleable(false)
                    ->sortable()
                    ->searchable(),
                /*IconColumn::make('email_verified_at')
                    ->icons([
                        'heroicon-o-check-circle',
                        'heroicon-o-x-circle' => fn ($state): bool => $state === null,
                    ])
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === null,
                    ]),*/
                TextColumn::make('roles.name')
                    ->toggleable(false)
                    ->sortable()
                    ->separator(',')
                    ->badge()
                    ->colors(['success'])
                    ->formatStateUsing(fn ($state): string => Str::headline($state)),
                /*TextColumn::make('created_at')
                    ->dateTime('Y-m-d H:i:s'),*/
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Impersonate::make(),
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        if (empty($data['password'])) {
                            unset($data['password']);
                        }

                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
            'view' => Pages\ViewUser::route('/{record}'),
            //'edit' => Pages\EditUser::route('/{record}/edit')
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Split::make([
                    \Filament\Infolists\Components\Section::make([
                        TextEntry::make('name')
                            ->weight(FontWeight::Bold),
                        TextEntry::make('email'),
                    ])->grow(),
                    \Filament\Infolists\Components\Section::make([
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('roles.name')
                            ->formatStateUsing(fn ($state): string => Str::headline($state))
                            ->colors(['success'])
                            ->listWithLineBreaks(),
                        TextEntry::make('system')
                            ->formatStateUsing(fn ($state): string => ($state === 'MY') ? 'Malaysia' : 'Super Account'),
                    ]),
                ])->from('md'),
            ]);
    }
}
