<?php

namespace App\Livewire;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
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
                TextInput::make('tt')
                    ->prefix('https://www.tiktok.com/@'),
                TextInput::make('fb')
                    ->prefix('https://www.facebook.com/'),
                TextInput::make('ig')
                    ->prefix('https://www.instagram.com/'),
                TextInput::make('x')
                    ->prefix('https://x.com/'),
                PhoneInput::make('wa')->ipLookup(function () {
                    dd(Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);

                    return rescue(fn () => Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);
                }),
            ])->statePath('data');
    }

    public function save()
    {
        $searchValue = 'saiffil';

        $this->record->subs->each(function ($sub) use ($searchValue) {
            match ($sub['kod']) {
                'tt' => $sub->value = 'https://www.tiktok.com/@'.$searchValue,
                'fb' => $sub->value = 'https://www.facebook.com/'.$searchValue,
                'ig' => $sub->value = 'https://www.instagram.com/'.$searchValue,
                'x' => $sub->value = 'https://x.com/'.$searchValue,
                'wa' => $sub->value = 'https://wa.me/'.$searchValue,
            };

            $sub->save();
        });

        dd($this->record->subs);
        dd($this->form->getState());
    }
}
