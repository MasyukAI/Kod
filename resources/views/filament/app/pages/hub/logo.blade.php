<div class="mx-auto items-center">
    @php
        $record = \Livewire\Livewire::current()->record;
        $endpoint = 'https://kod.sgp1.digitaloceanspaces.com/';

        if ($record->country) {
            $logo = 'logo/' . $record->country . '/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
        } else {
            $logo = 'logo/' . Str::lower(Str::substr($record->kod, 0, 1)) . '/' . $record->kod;
        }

        $fileExists = Storage::disk('spaces')->exists($logo);
        $imageUrl = $fileExists ? $endpoint . $logo . '?v=' . now() : asset('storage/images/logo.png');
    @endphp

    <img class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]" src="{{ $imageUrl }}" alt="Kod" />

    @if ($fileExists)
        <x-filament::button wire:click="delete" class="mt-5">
            {{ __('Delete') }}
        </x-filament::button>
    @endif
</div>
