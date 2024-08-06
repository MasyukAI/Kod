<?php

namespace App\Livewire;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class HubKod extends Component implements HasForms
{
    use InteractsWithForms;

    public Model $record;

    public ?array $data = [];

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('tiktok')
                    ->prefix('https://www.tiktok.com/@'),
                TextInput::make('facebook')
                    ->prefix('https://www.facebook.com/'),
                TextInput::make('instagram')
                    ->prefix('https://www.instagram.com/'),
                TextInput::make('x')
                    ->prefix('https://x.com/'),
                PhoneInput::make('whatsapp'),
            ])->statePath('data');
    }

    public function save()
    {
        dd($this->record);
        dd($this->form->getState());
    }
}
