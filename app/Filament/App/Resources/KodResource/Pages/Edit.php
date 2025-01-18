<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Models\Kod;
use App\Notifications\Kods\KodUpdatedNotification;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use Override;

/**
 * @property Kod $record
 */
final class Edit extends EditRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Edit';

    protected static ?string $navigationIcon = 'far-edit';

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Edit</span></span>'));
    }

    protected function afterSave(): void
    {
        $kod = $this->record->sub ? $this->record->primary->kod : $this->record->kod;
        $sub = $this->record->sub ? $this->record->kod : null;
        $key = 'q_'.$this->record->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        $hub = 'h_'.$this->record->country.'$'.$this->record->kod;

        Cache::forget($key);
        Cache::forget($hub);

        if (auth()->check()) {
            Cache::forget($key.'$'.auth()->id());
            Cache::forget($hub.'$'.auth()->id());
        }
    }

    #[Override]
    protected function getSavedNotification(): Notification
    {
        return (new KodUpdatedNotification($this->record, $this->record->sub))();
    }
}
