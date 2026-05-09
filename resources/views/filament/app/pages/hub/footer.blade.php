<div class="mt-8">
    <h3 class="mb-2 text-gray-900 dark:text-white">Footer Content</h3>
    <form wire:submit="saveFooter">
        {{ $this->footerForm }}

        <div class="flex justify-start">
            <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
        </div>
    </form>

    <div class="mt-10">
        <div class="flex items-center">
            <label for="footer-toggle" class="relative inline-flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    id="footer-toggle"
                    class="sr-only peer"
                    wire:model.live="footerEnabled"
                    wire:change="toggleFooter"
                />
                <div
                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"
                ></div>
                <span class="ml-3 text-sm font-medium">Show Footer Content</span>
            </label>
        </div>
    </div>
</div>
