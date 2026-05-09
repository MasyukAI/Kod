<x-filament-companies::grid-section md="2">
    <x-slot name="title">
        {{ __('Regional Settings') }}
    </x-slot>

    <x-slot name="description">
        <span class="block mb-2">{{
            __(
                'Customize how dates, times, and language are displayed across the application.',
            )
        }}</span>
        <span class="block mb-3">{{
            __(
                'By default, we use your current location to determine the appropriate timezone.',
            )
        }}</span>

        <span class="block mb-2 font-medium">{{ __('You can override these settings to:') }}</span>
        <span class="block ml-5 mb-1"
            >• {{
                __(
                    'Set your preferred timezone to see all dates and times in your local time',
                )
            }}</span
        >
        <span class="block ml-5 mb-1"
            >• {{
                __(
                    'Choose your preferred language for the application interface and content',
                )
            }}</span
        >
    </x-slot>

    <div>
        <form wire:submit="save">
            {{ $this->form }}

            <div class="text-left">
                <x-filament::button type="submit"> {{ __('Save') }} </x-filament::button>
            </div>
        </form>

        <x-filament-actions::modals />
    </div>
    {{--    <x-filament::section>--}}
    {{--        <x-filament-schemas::form wire:submit="save">--}}
    {{--            {{ $this->form }}--}}

    {{--            <div class="text-left">--}}
    {{--                <x-filament::button type="submit">--}}
    {{--                    {{ __('Save') }}--}}
    {{--                </x-filament::button>--}}
    {{--            </div>--}}
    {{--        </x-filament-schemas::form>--}}
    {{--    </x-filament::section>--}}
</x-filament-companies::grid-section>
