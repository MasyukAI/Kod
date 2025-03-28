<div class="mt-8">
        <label for="footer-toggle" class="inline-flex items-center cursor-pointer">
            <x-filament::input.checkbox
                id="footer-toggle"
                wire:model.live="footerEnabled"
                wire:change="toggleFooter"
            />
            <span class="ml-3 text-sm">Show Footer Content</span>
        </label>
</div>

<div class="mt-2">
    <h3 class="mb-2 text-gray-900 dark:text-white">Footer Content</h3>
    <form wire:submit="saveFooter">
        {{ $this->footerForm }}

        <div class="flex justify-start">
            <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
        </div>
    </form>
</div>
