<?php

namespace App\Filament\Account\Pages;

use Filament\Pages\Page;

class Search extends Page
{
    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.account.pages.search';
}
