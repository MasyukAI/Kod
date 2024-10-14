<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Page;

class Checkout extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.app.pages.checkout';

    protected static ?int $navigationSort = 40;

    protected ?string $heading = '';
}
