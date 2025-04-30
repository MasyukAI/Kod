<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Models\Kod;
use App\Models\Action;
use Filament\Infolists\Components\Livewire;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

/**
 * @property Kod $record
 */
final class Web extends ViewRecord
{
    use BackToMain;

    public ?string $actionId = null;

    public ?Action $action = null;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Web';

    protected static ?string $navigationIcon = 'phosphor-share-network-bold';

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return false;
    }

    #[Override]
    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->actionId = Str::afterLast(request()->getRequestUri(), '/');

        // If action_id is provided, load data from the action
        if ($this->actionId) {
            $this->action = Action::find($this->actionId);

            // if ($this->action && $this->action->kod_id === $this->record->id) {
            //     // Load data from action's message column if available
            //     $actionData = $this->action->message
            //         ? json_decode($this->action->message, true)
            //         : [];

            //     $this->form->fill($actionData);
            // }
        }
    }

    #[Override]
    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Share</span></span>'));
    }

    #[Override]
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Livewire::make(\App\Livewire\Web::class, ['action' => $this->action])
                    ->columnSpanFull()
            ])->columns(1);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
