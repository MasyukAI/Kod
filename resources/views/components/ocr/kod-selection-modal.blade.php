<div>
    <x-filament::modal
        id="kod-selection-modal"
        width="max-w-[90vw] sm:max-w-md md:max-w-prose"
        display-classes="displayClasses"
        :close-button="true"
        :close-by-clicking-away="true"
    >
        <x-slot name="heading">
            <span class="text-gray-700 dark:text-white">Which Kod do you want to execute?</span>
        </x-slot>

        <livewire:ocr.kod-selection />
    </x-filament::modal>
</div>
