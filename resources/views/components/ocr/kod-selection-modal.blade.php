<div
    @open-modal="document.body.classList.add('modal-open');"
    @close-modal="document.body.classList.remove('modal-open'); "
>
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
</div>
