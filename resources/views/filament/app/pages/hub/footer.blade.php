<div>
    <form wire:submit="saveFooter">
        {{ $this->footerForm }}

        <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
    </form>
</div>
