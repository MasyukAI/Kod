<?php

namespace App\Filament\App\Pages;

use App\Models\Kod;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class Directory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'entypo-list';

    protected static string $view = 'filament.app.pages.directory';

    protected static bool $shouldRegisterNavigation = true;

    protected static ?int $navigationSort = 20;

    protected ?string $heading = '';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kod')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($record) => $record->fullKod),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('desc'),
                TextColumn::make('action.type.action'),
            ])
            ->query(Kod::query()->withoutGlobalScope('user'));
    }
}
