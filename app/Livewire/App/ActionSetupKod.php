<?php

declare(strict_types=1);

namespace App\Livewire\App;

use App\Filament\App\ActionType\DisplayMessage;
use App\Models\Kod;
use App\Services\ActionTypeParser;
use CodeWithDennis\SimpleAlert\Components\SimpleAlert;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * @property Kod $record
 */
final class ActionSetupKod extends Component implements HasForms
{
    use InteractsWithForms;

    public Kod $record;

    public bool $is_active;

    public function mount(Kod $record): void
    {
        $this->is_active = $record->is_active;
    }

    #[On('refreshKod')]
    public function refresh(): void
    {
        $this->is_active = $this->record->is_active;
    }

    public function form(Schema $schema): Schema
    {
        $exists = $this->record->action()->exists();

        return $schema
            ->components([
                Fieldset::make('Setup')
                    ->extraAttributes(['class' => 'actions-setup'])
                    ->columnSpanFull()
                    ->schema([
                        Placeholder::make('placeholder')
                            ->columnSpanFull()
                            ->hiddenLabel()
                            ->content(function () use ($exists): HtmlString {
                                if ($exists) {
                                    $classWithNamespace = new ActionTypeParser($this->record->action->type->action)();

                                    if ($classWithNamespace instanceof DisplayMessage) {
                                        $data = $classWithNamespace::displaySetup($this->record->action->message, $this->record);
                                        $html = '<span class="italic prose dark:prose-invert">'.$this->record->action->type->action.'</span><br>';
                                        $html .= '<div class="break-words prose dark:prose-invert">'.tiptap_converter()->asHTML($data).'</div>';
                                        $action = new HtmlString($html);
                                    } else {
                                        $data = $classWithNamespace::displaySetup($this->record->action->value, $this->record);
                                        $action = new HtmlString('<span class="italic prose dark:prose-invert">'.$this->record->action->type->action.'</span><br><div class="break-words prose dark:prose-invert">'.$data.'</div>');
                                    }

                                    $name = $this->record->action->name;

                                    return new HtmlString($name ? '<span class="font-bold prose dark:prose-invert">'.$name.'</span><br>'.$action : $action);
                                }

                                return new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">No action</span><x-eos-keyboard-return class="w-4 h-4" />
                                        <span class="ml-1 align-middle">has been set up yet :</span></span><span class="block h-4"></span>'.
                                    '<span class="inline-flex items-center"><span class="mr-1 align-middle">1. Create an action</span><x-eos-keyboard-return class="w-4 h-4" /></span><span class="block h-2"></span>'.
                                    '<span class="inline-flex items-center"><span class="mr-1 align-middle">2. Activate the action</span><x-eos-keyboard-return class="w-4 h-4" /></span><span class="block h-2"></span>'.
                                    '<span class="inline-flex items-center"><span class="mr-1 align-middle">3. Activate this kod</span><x-untitledui-code-snippet class="w-4 h-4" /></span>'
                                ));
                            }),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->columnStart(1)
                            ->onColor('success')
                            ->live()
                            ->afterStateUpdated(function ($state): void {
                                $this->updateRecord($state);
                                $this->forgetCache();
                                $this->dispatch('badgeUpdated');
                            })
                            ->disabled(fn (): bool => ! $exists),
                        Grid::make()
                            ->columnSpanFull()
                            ->extraAttributes(['class' => 'action-disabled'])
                            ->columns(2)
                            ->schema([
                                SimpleAlert::make('alert')
                                    ->extraFieldWrapperAttributes(['class' => 'action-disabled'], true)
                                    ->extraAttributes(['class' => 'action-disabled'], true)
                                    ->info()
                                    ->columnSpanFull()
                                    ->visible(fn (): bool => ! $exists)
                                    ->description(new HtmlString(Blade::render('<span class="inline-flex items-center text-white"><span class="mr-1 align-middle">Activate an action</span><x-eos-keyboard-return class="mr-1 w-5 h-5" />below</span>'))),
                            ]),

                        SimpleAlert::make('alert')
                            ->extraFieldWrapperAttributes(['class' => 'kod-disabled'])
                            ->warning()
                            ->columnSpanFull()
                            ->visible(function () use ($exists): bool {
                                if (! $exists) {
                                    return false;
                                }

                                return ! $this->record->is_active;
                            })
                            ->description(new HtmlString(Blade::render('<span class="inline-flex items-center text-white"><span class="mr-1 align-middle">Don\'t forget to activate your action</span><x-eos-keyboard-return class="mr-1 w-5 h-5" />here</span>'))),
                    ]),
            ]);
    }

    public function updateRecord($state): void
    {
        $this->record->update([
            'is_active' => $state,
        ]);

        if (! $state && $this->record->sub) {
            $this->record->primary->hub()->detach($this->record->id);
        }
    }

    public function forgetCache(): void
    {
        $kod = $this->record->sub ? $this->record->primary->kod : $this->record->kod;
        $sub = $this->record->sub ? $this->record->kod : null;
        $key = 'q_'.$this->record->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        $hub = 'h_'.$this->record->country.'$'.$kod;

        Cache::forget(Str::lower($key));
        Cache::forget(Str::lower($hub));
    }
}
