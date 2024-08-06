<div>
    <form wire:submit="save">
        {{ $this->form }}

        <br />
        <div class="payment-button">
            <x-filament::button type="save">Save</x-filament::button>
        </div>
    </form>
</div>
