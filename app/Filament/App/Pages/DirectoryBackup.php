<?php

namespace App\Filament\App\Pages;

use App\Models\Kod;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Pages\Page;

class DirectoryBackup extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'lucide-search-code';

    protected static string $view = 'filament.app.pages.directory';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?int $navigationSort = 20;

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
