<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

final class KodInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('factory_id')
                    ->numeric(),
                TextEntry::make('email_verified_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
