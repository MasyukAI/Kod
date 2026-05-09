<div>
    <form class="space-y-4" wire:submit.prevent="processUrl">
        @csrf
        <div class="flex items-center gap-2">
            <div class="relative flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="h-5 w-5 text-gray-400"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                    </svg>
                </div>
                <input
                    type="url"
                    placeholder="Paste image URL"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-500 focus:border-lime-500 focus:outline-none focus:ring-1 focus:ring-lime-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-lime-400 dark:focus:ring-lime-400"
                    wire:model.defer="imageUrl"
                    wire:loading.attr="disabled"
                    wire:target="processUrl"
                    @click="$dispatch('resetOcr')"
                />
            </div>
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-lime-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 dark:bg-lime-500 dark:hover:bg-lime-600 dark:focus:ring-offset-gray-800"
                wire:loading.attr="disabled"
                wire:target="processUrl"
            >
                <div wire:loading.remove wire:target="processUrl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </div>
                <div wire:loading wire:target="processUrl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                </div>
            </button>
        </div>

        <!-- Processing State -->
        <div
            wire:loading
            wire:target="processUrl"
            class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title"
            role="dialog"
            aria-modal="true"
        >
            <div class="absolute inset-0 flex items-center justify-center px-4 text-center">
                <!-- Background overlay -->
                <div class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                <!-- Spinner -->
                <div
                    class="inline-block bg-white rounded-lg px-4 pb-4 pt-5 text-left overflow-hidden shadow-xl transform transition-all sm:max-w-sm sm:w-full sm:p-6 dark:bg-gray-800"
                >
                    <div class="text-center">
                        <div
                            class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 dark:bg-yellow-900"
                        >
                            <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                Processing Image
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Please wait while we analyze your image...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (!count($detectedKods) && !is_null($detectedText))
            <h4 class="text-sm justify-center text-center font-medium text-red-600! !dark:text-red-600">
                No Kod Detected
            </h4>
        @endif

        <!-- Error Messages -->
        @error ('imageUrl')
            <p class="text-sm text-center! justify-center! text-red-600! !dark:text-red-600">{{ $message }}</p>
        @enderror

        @error ('processing')
            <p class="text-sm text-center text-red-600! !dark:text-red-600">{{ $message }}</p>
        @enderror
    </form>
</div>
