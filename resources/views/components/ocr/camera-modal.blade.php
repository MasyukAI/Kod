<x-filament::modal
    id="camera-modal"
    display-classes="block"
    :close-button="true"
    :close-by-clicking-away="false"
    width="md"
    class="custom-camera-modal"
>
    <x-slot name="heading">
        Take Photo
    </x-slot>

    <livewire:ocr.detect-from-camera />
</x-filament::modal>
