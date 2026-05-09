<?php

declare(strict_types=1);

// Example usage of ToggleSizeable in a Filament Resource table

use App\Tables\Columns\ToggleSizeable;
use Filament\Support\Enums\IconSize;
use Filament\Tables\Table;

// In your Resource's table() method:

function tableExample(Table $table): Table
{
    return $table
        ->columns([
            // Small toggle
            ToggleSizeable::make('is_active')
                ->label('Active')
                ->size(IconSize::Small),

            // Medium toggle (default)
            ToggleSizeable::make('is_featured')
                ->label('Featured')
                ->size(IconSize::Medium),

            // Large toggle
            ToggleSizeable::make('is_published')
                ->label('Published')
                ->size(IconSize::Large),

            // Extra large toggle
            ToggleSizeable::make('is_premium')
                ->label('Premium')
                ->size(IconSize::ExtraLarge),

            // You can also use string values
            ToggleSizeable::make('notifications_enabled')
                ->label('Notifications')
                ->size('lg'),
        ]);
}
