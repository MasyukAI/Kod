@php($canUpdate = Gate::check('update', $company))

<x-filament-companies::grid-section md="2">
    <x-slot name="title">
        {{ __('filament-companies-old::default.grid_section_titles.company_name') }}
    </x-slot>

    <x-slot name="description">
        {{ __('filament-companies-old::default.grid_section_descriptions.company_name') }}
    </x-slot>

    <x-filament::section>
        <x-filament-schemas::form wire:submit="updateCompanyName">

            {{-- Company Owner (replacement for field-wrapper.label) --}}
            <p class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 text-sm font-medium">
                {{ __('filament-companies-old::default.labels.company_owner') }}
            </p>

            <div class="flex items-center text-sm">
                <div class="shrink-0">
                    <x-filament-panels::avatar.user :user="$company->owner" style="height: 3rem; width: 3rem;" />
                </div>
                <div class="ml-4">
                    <div class="font-medium text-gray-900 dark:text-gray-200">{{ $company->owner->name }}</div>
                    <div class="text-gray-600 dark:text-gray-400">{{ $company->owner->email }}</div>
                </div>
            </div>

            {{-- Company Name --}}
            <x-filament-forms::field-wrapper
                id="name"
                statePath="name"
                required="required"
                label="{{ __('filament-companies-old::default.labels.company_name') }}"
            >
                <x-filament::input.wrapper class="overflow-hidden">
                    <x-filament::input
                        id="name"
                        type="text"
                        maxlength="255"
                        wire:model="state.name"
                        :disabled="!$canUpdate"
                    />
                </x-filament::input.wrapper>
            </x-filament-forms::field-wrapper>

            @if ($canUpdate)
                <div class="text-left">
                    <x-filament::button type="submit">
                        {{ __('filament-companies-old::default.buttons.save') }}
                    </x-filament::button>
                </div>
            @endif

        </x-filament-schemas::form>
    </x-filament::section>
</x-filament-companies::grid-section>
