<?php

namespace App\Livewire\App;

use App\Enums\KodType;
use CodeWithDennis\SimpleAlert\Components\Forms\SimpleAlert;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;
use Livewire\Component;

class ActionsKod extends Component implements HasForms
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
                    ->columnSpanFull()
                    ->schema([
                        Placeholder::make('placeholder')
                            ->columnSpanFull()
                            ->hiddenLabel()
                            ->content(function () {
                                if ($this->record->action()) {
                                    $action = new HtmlString('<span class="inline-flex items-center">'.KodType::fromValue($this->record->action()->type->key)->getLabel().' : <span class="ml-1 kod-value-style">'.$this->record->action()->value.'</span></span>');

                                    $name = $this->record->action()->name;

                                    return new HtmlString($name ? '<span class="font-bold">'.$name.'</span><br>'.$action : $action);

                                } else {
                                    return new HtmlString('<span class="text-lg">No action has been setup for < '.$this->record->kod.' ></span>');
                                }
                            }),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->columnStart(1)
                            ->onColor('success')
                            ->live()
                            ->afterStateUpdated(fn () => $this->toggleRecord())
                            ->disabled(function () {
                                if (empty($this->record->action())) {
                                    return true;
                                } else {
                                    return false;
                                }
                            }),
                        SimpleAlert::make('alert')
                            ->extraFieldWrapperAttributes(['class' => 'action-disabled'])
                            ->warning()
                            ->columnStart(1)
                            ->visible(fn () => $this->record->action() ? false : true)
                            ->description('Activate an action below'),
                        SimpleAlert::make('alert')
                            ->extraFieldWrapperAttributes(['class' => 'kod-disabled'])
                            ->warning()
                            ->columnStart(1)
                            ->visible(function () {
                                if ($this->record->action()) {
                                    if ($this->record->is_active) {
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }

                                return false;
                            })
                            ->description('Caution : Enable your Kod'),
                    ]),
            ]);
    }

    public function toggleRecord()
    {
        $this->record->update([
            'is_active' => ! $this->record->is_active,
        ]);
    }
}
