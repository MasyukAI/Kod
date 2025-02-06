<div
    x-data="{
        isProcessing: false,
    }"
    @set-processing.window="isProcessing = $event.detail"
>
    <form class="space-y-4" wire:submit.prevent="processUrl">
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
                    wire:model.defer="imageUrl"
                    :disabled="isProcessing"
                >
            </div>
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-lime-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 dark:bg-lime-500 dark:hover:bg-lime-600 dark:focus:ring-offset-gray-800"
                :disabled="isProcessing"
            >
                <span x-show="!isProcessing">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </span>
                <span x-show="isProcessing" class="animate-spin">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </span>
            </button>
        </div>

        {{-- Processing State --}}
        <div x-show="isProcessing" class="text-center py-4" wire:ignore>
            <div class="inline-block animate-spin rounded-full h-5 w-5 border-2 border-lime-600 border-t-transparent"></div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Processing...</p>
        </div>


        {{-- Results (if any) --}}
        @if($detectedText && !$processing)
            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800">
                <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Detected Text</h4>
                <pre class="mt-2 text-xs text-gray-500 dark:text-gray-400 whitespace-pre-wrap">{{ $detectedText }}</pre>

                @if(count($detectedKods))
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Found Kods</h4>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($detectedKods as $kod)
                                <div class="inline-flex items-center rounded-full bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">
                                    {{ $kod }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Error Messages --}}
        @error('imageUrl')
            <p class="text-sm text-danger-600">{{ $message }}</p>
        @enderror
        @error('processing')
            <p class="text-sm text-danger-600">{{ $message }}</p>
        @enderror
    </form>
</div>
