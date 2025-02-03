<x-filament::modal
    id="kod-ocr-modal"
    display-classes="block"
    :close-button="true"
    :close-by-clicking-away="true"
    width="md"
>
    <script src="
        https://cdn.jsdelivr.net/npm/tesseract.js@6.0.0/dist/tesseract.min.js
    "></script>

    <script>
        async function performOCR(file) {
            // 1) Create a Tesseract.js worker for English (eng)
            const worker = await Tesseract.createWorker('eng', 1, {
                logger: (m) => console.log('[Tesseract Log]', m),
            });

            // 2) Run OCR on the file
            const { data: { text } } = await worker.recognize(file);
            console.log('[performOCR] OCR text:', text);

            // 3) Terminate the worker to free resources
            await worker.terminate();

            // 4) Return an array or string, whichever suits your usage
            // If you want to parse "codes", do that here. For now we just return [text]
            return [text];
        }
    </script>

    <x-slot name="heading">
        Upload Image
    </x-slot>

    <div class="space-y-6">
        {{-- Upload Section --}}
        <div class="px-4 py-3">
            @livewire('components.kod-ocr.detect-from-upload')
        </div>

        <div class="relative px-4">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-2 text-sm text-gray-500 dark:bg-black dark:text-gray-400">OR</span>
            </div>
        </div>

        {{-- URL Section --}}
        <div class="px-4 py-3">
            <livewire:components.kod-ocr.detect-from-url />
        </div>

        <div class="relative px-4">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-2 text-sm text-gray-500 dark:bg-black dark:text-gray-400">OR</span>
            </div>
        </div>

        {{-- Camera Button --}}
        <div class="p-4">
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
        </div>
    </div>
</x-filament::modal>
