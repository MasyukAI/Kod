<?php

namespace App\Livewire;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;
use Livewire\Component;

class Toggle extends Component implements HasForms
{
    use InteractsWithForms;

    public Model $record;

    public bool $is_active;

    //    public ?array $data = [];

    public function mount(Model $record): void
    {
        $this->is_active = $record->is_active;
    }

    //
    #[On('refreshKod')]
    public function refresh(): void
    {
        $this->is_active = $this->record->is_active;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->inlineLabel()
                    ->live()
                    ->afterStateUpdated(fn () => $this->toggleRecord())
                    ->disabled(function () {
                        if (empty($this->record->action())) {
                            return true;
                        } else {
                            return false;
                        }
                    })
                    ->hint(function () {
                        if (empty($this->record->action())) {
                            return 'Please activate the associated action to activate this kod.';
                        } else {
                            return null;
                        }
                    })
                    ->hintColor('primary'),
            ]);
    }

    public function toggleRecord()
    {
        $this->record->update([
            'is_active' => ! $this->record->is_active,
        ]);
    }

    public function render()
    {
        return view('livewire.toggle');
    }
}
