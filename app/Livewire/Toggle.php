<?php

namespace App\Livewire;

use App\Enums\KodType;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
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
                Fieldset::make('Setup')
                    ->columns(1)
                    ->schema([
                        Placeholder::make('placeholder')
                            ->hiddenLabel()
                            ->content(function () {
                                if ($this->record->action()) {
                                    return new HtmlString(KodType::fromValue($this->record->action()->type)->getLabel().' : '.$this->record->action()->value);
                                } else {
                                    return 'No action has been setup for this kod';
                                }
                            }),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->onColor('success')
                            ->offColor('danger')
//                            ->inlineLabel()
                            ->live()
                            ->afterStateUpdated(fn () => $this->toggleRecord())
                            ->disabled(function () {
                                if (empty($this->record->action())) {
                                    return true;
                                } else {
                                    return false;
                                }
                            }),
                        Placeholder::make('hint')
                            ->hiddenLabel()
                            ->hintColor('primary')
                            ->hint(function () {
                                if (empty($this->record->action())) {
                                    return 'Activate an action to activate this kod';
                                } else {
                                    return null;
                                }
                            }),

                    ]),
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
