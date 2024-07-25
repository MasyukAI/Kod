<?php

namespace App\Filament\Account\Pages;

use Filament\Pages\Page;

class Search extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.account.pages.search';

    protected static ?int $navigationSort = 10;
}
