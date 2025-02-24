<x-filament::modal
    id="kod-selection-modal"
    display-classes="block"
    :close-button="true"
    :close-by-clicking-away="true"
    width="md"
>
    <x-slot name="heading">
        Which Kod do you want to execute?
    </x-slot>

    <livewire:ocr.kod-selection />
</x-filament::modal>
