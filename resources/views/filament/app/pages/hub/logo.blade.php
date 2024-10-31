<div class="mx-auto items-center text-center">
    @php
        $record = \Livewire\Livewire::current()->record;
        $endpoint = 'https://kod.sgp1.digitaloceanspaces.com/';

        if ($record->country) {
            $logo = 'logo/' . $record->country . '/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
        } else {
            $logo = 'logo/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
        }

        $fileExists = Storage::disk('spaces')->exists($logo);

        $version = Cache::get('hl-' . $record->id);
        $imageUrl = $fileExists ? $endpoint . $logo . '?v=' . now()->timestamp : asset('storage/images/logo.png');
    @endphp

    <img class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]" src="{{ $imageUrl }}" alt="Kod" />

    <div class="mt-3 flex flex-col items-center space-y-2">
        <div class="flex gap-x-3">
            <x-filament::button wire:loading.attr="disabled" wire:click="mountTableAction('logo')">
                {{ __('Upload Logo') }}
            </x-filament::button>

            @if ($fileExists)
                <x-filament::button wire:click="delete">
                    {{ __('Delete') }}
                </x-filament::button>
            @endif
        </div>
    </div>
</div>
