@php
    $record = \Livewire\Livewire::current()->record;

    $theme = $record->theme === null;

    $endpoint = 'https://kod.sgp1.digitaloceanspaces.com/';

    if ($record->country) {
        $logo = 'logo/' . $record->country . '/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
    } else {
        $logo = 'logo/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
    }

    $fileExists = Storage::disk('spaces')->exists($logo);

    $img = $theme ? 'storage/images/logo.png' : 'storage/images/logo-whitebg.png';

    $version = Cache::get('hl-' . $record->id);
    $imageUrl = $fileExists ? $endpoint . $logo . '?v=' . now()->timestamp : asset($img);
@endphp

<div
    class="{{ $theme ? 'bg-black' : 'bg-white' }} mx-auto items-center rounded-lg border-white px-10 pb-5 text-center"
>
    <img class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px] py-4" src="{{ $imageUrl }}" alt="Kod" />

    <div class="flex flex-col items-center space-y-2">
        <div class="mb-3 flex gap-x-3">
            <x-filament::button wire:loading.attr="disabled" wire:click="mountTableAction('upload-logo')">
                @if ($fileExists)
                    {{ __('Replace Logo') }}
                @else
                    {{ __('Upload Logo') }}
                @endif
            </x-filament::button>

            @if ($fileExists)
                <x-filament::button wire:click="delete" wire:confirm="Are you sure you want to delete this logo?">
                    {{ __('Delete') }}
                </x-filament::button>
            @endif
        </div>
        {{-- <input type="checkbox" wire:model.live="theme" /> --}}
        <label class="inline-flex cursor-pointer">
            <input type="checkbox" wire:model.live="theme" class="peer sr-only" />
            <div
                class="peer relative h-6 w-11 rounded-full bg-gray-200 after:absolute after:start-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-[#33cc33] peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:ring-4 peer-focus:ring-green-300 rtl:peer-checked:after:-translate-x-full dark:border-gray-600 dark:bg-gray-700 dark:peer-focus:ring-green-800"
            ></div>
            <span
                class="{{ $theme ? 'dark:text-white' : 'dark:text-black' }} ms-3 text-sm font-medium dark:text-gray-300"
            >
                Dark Theme
            </span>
        </label>
        {{-- <input type="checkbox" wire:click="mountTableAction('toggle-theme')" /> --}}
    </div>
</div>
