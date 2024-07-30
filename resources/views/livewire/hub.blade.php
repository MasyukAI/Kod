<div>
    <form wire:submit="create">
        {{ $this->form }}

        <div class="payment-button">
            <x-filament::button type="submit" size="xl" color="success" style="font-size: 12pt">
                BUAT PEMBAYARAN
            </x-filament::button>
        </div>
    </form>
</div>
