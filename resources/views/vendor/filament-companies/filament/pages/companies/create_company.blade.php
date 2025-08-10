<x-filament-panels::page.simple>
    <x-filament-schemas::form wire:submit="register">
        {{ $this->form }}

        <x-filament-schemas::actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-schemas::form>
</x-filament-panels::page.simple>
