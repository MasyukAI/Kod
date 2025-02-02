<x-filament::modal
    id="camera-modal"
    display-classes="block"
    :close-button="true"
    :close-by-clicking-away="false"
    width="md"
>
    <x-slot name="heading">
        Take Photo
    </x-slot>

    <livewire:components.kod-o-c-r.detect-from-camera />
</x-filament::modal>