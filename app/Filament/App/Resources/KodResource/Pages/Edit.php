<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Notifications\Kods\KodUpdatedNotification;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

final class Edit extends EditRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Edit';

    protected static ?string $navigationIcon = 'far-edit';

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Edit</span></span>'));
    }

    protected function afterSave(): void
    {
        $kod = $this->getRecord()->sub ? $this->getRecord()->primary->kod : $this->getRecord()->kod;
        $sub = $this->getRecord()->sub ? $this->getRecord()->kod : null;
        $key = 'q_'.$this->getRecord()->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        if (auth()->check()) {
            $userkey = $key.'$'.auth()->id();
            Cache::forget($userkey);
        }
        Cache::forget($key);
        $hub = 'h_'.$this->getRecord()->country.'$'.$this->getRecord()->kod;
        Cache::forget($hub);
    }

    protected function getSavedNotification(): ?Notification
    {
        return (new KodUpdatedNotification($this->getRecord(), $this->getRecord()->sub))();
    }
}
