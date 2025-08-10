<x-filament-panels::page.simple>
    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}

            {{ $this->registerAction }}
        </x-slot>
    @endif

    <x-filament-schemas::form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-schemas::actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-schemas::form>

    @if (Wallo\FilamentCompanies\FilamentCompanies::hasSocialiteFeatures())
        <x-filament-companies::socialite :error-message="$errors->first('filament-companies')" />
    @endif
</x-filament-panels::page.simple>
