<x-filament::modal
    id="image-upload-modal"
    display-classes="block"
    :close-button="true"
    :close-by-clicking-away="true"
    width="md"
>
    <x-slot name="heading">
        Upload Image
    </x-slot>

    <div
        x-data="{ isDragging: false }"
        class="space-y-6 p-4"
        x-on:dragover.prevent="isDragging = true"
        x-on:dragleave.prevent="isDragging = false"
        x-on:drop.prevent="
            isDragging = false;
            const files = $event.dataTransfer.files;
            if (files.length > 0 && files[0].type.startsWith('image/')) {
                $wire.upload('image', files[0]);
            }
        "
    >
        <div
            class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-6 transition-colors duration-200"
            :class="{
                'border-gray-300 hover:border-gray-400 dark:border-gray-700 dark:hover:border-gray-600': !isDragging,
                'border-lime-500 bg-lime-50 dark:border-lime-400 dark:bg-lime-950': isDragging
            }"
            @click="$refs.fileInput.click()"
        >
            <div class="mb-3 rounded-full bg-lime-100 p-3 dark:bg-lime-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                    class="h-6 w-6 text-lime-600 dark:text-lime-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
            </div>
            
            <p class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Drop your image here or <span class="text-lime-600 dark:text-lime-400">browse</span>
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG or GIF (max. 800x400px)</p>
            
            <input
                type="file"
                class="hidden"
                accept="image/*"
                wire:model.live="image"
                x-ref="fileInput"
            >
        </div>

        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-2 text-sm text-gray-500 dark:bg-black dark:text-gray-400">OR</span>
            </div>
        </div>

        <form class="space-y-4" wire:submit.prevent="uploadFromUrl">
            <div class="flex items-center gap-2">
                <div class="relative flex-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                            class="h-5 w-5 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                        </svg>
                    </div>
                    <input
                        type="url"
                        placeholder="Paste image URL"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-500 focus:border-lime-500 focus:outline-none focus:ring-1 focus:ring-lime-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-lime-400 dark:focus:ring-lime-400"
                        wire:model="imageUrl"
                    >
                </div>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-lime-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 dark:bg-lime-500 dark:hover:bg-lime-600 dark:focus:ring-offset-gray-800"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </button>
            </div>
        </form>

        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-2 text-sm text-gray-500 dark:bg-black dark:text-gray-400">OR</span>
            </div>
        </div>

        <button
            type="button"
            class="inline-flex w-full items-center justify-center rounded-lg bg-lime-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 dark:bg-lime-500 dark:hover:bg-lime-600 dark:focus:ring-offset-gray-800"
            @click="$dispatch('open-modal', { id: 'camera-modal' })"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                class="mr-2 h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
            </svg>
            Take Photo
        </button>

        @error('processing')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</x-filament::modal>