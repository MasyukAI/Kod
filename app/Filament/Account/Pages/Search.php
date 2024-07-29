<?php

namespace App\Filament\Account\Pages;

use App\Models\Kod;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Pages\Page;

class Search extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.account.pages.search';

    protected static ?int $navigationSort = 10;

    public $search;

    protected ?string $heading = '';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('search')
                    ->live(),
                Placeholder::make('results')
                    ->live()
                    ->content(function (Get $get) {
                        return Kod::where('kod', 'like', '%'.$get('search').'%')->get();
                    }),
            ]);
    }
}
