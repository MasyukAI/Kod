<div>
    <form wire:submit="saveFooter">
        {{ $this->footerForm }}

        <div class="flex justify-end">
            <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
        </div>
    </form>
</div>
