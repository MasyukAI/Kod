<div
    x-data="{
        isDragging: false,
        isProcessing: false,

        async processImage(file) {
            this.isProcessing = true;

            try {
                console.log('[detect-from-upload] Processing file:', file.name);

                // 1) Call the performOCR function we defined above
                const codes = await performOCR(file);

                // 2) If Tesseract found text or bracketed Kod, handle it
                if (codes && Array.isArray(codes) && codes.length > 0) {
                    @this.handleKodDetected(codes);
                } else {
                    $wire.setError('processing', 'No kod detected in image.');
                }

            } catch (error) {
                console.error('[detect-from-upload] OCR Error:', error);
                $wire.setError('processing', 'Failed to process image.');
            } finally {
                this.isProcessing = false;
            }
        }
    }"
    @dragover.prevent="isDragging = true"
    @dragleave.prevent="isDragging = false"
    @drop.prevent="
        isDragging = false;
        const files = $event.dataTransfer.files;
        if (files.length > 0 && files[0].type.startsWith('image/')) {
            processImage(files[0]);
        }
    "
    class="space-y-6 p-4"
>
    <!-- Drag-and-Drop Area -->
    <div
        class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-6 transition-colors duration-200"
        :class="{
            'border-gray-300 hover:border-gray-400 dark:border-gray-700 dark:hover:border-gray-600': !isDragging && !isProcessing,
            'border-lime-500 bg-lime-50 dark:border-lime-400 dark:bg-lime-950': isDragging,
            'border-yellow-500 bg-yellow-50 dark:border-yellow-400 dark:bg-yellow-950': isProcessing
        }"
        @click="!isProcessing && $refs.fileInput.click()"
    >
        <div class="mb-3 rounded-full" :class="isProcessing ? 'bg-yellow-100 dark:bg-yellow-900' : 'bg-lime-100 dark:bg-lime-900'">
            <!-- Idle Icon -->
            <div class="p-3" x-show="!isProcessing">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-lime-600 dark:text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
            </div>
            <!-- Processing Spinner -->
            <div class="p-3 animate-spin" x-show="isProcessing">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4
                             zm2 5.291A7.962 7.962 0 014 12H0c0 3.042
                             1.135 5.824 3 7.938l3-2.647z"/>
                </svg>
            </div>
        </div>

        <p class="mb-2 text-sm font-medium text-gray-900 dark:text-white" x-text="isProcessing ? 'Processing image...' : 'Drop your image here or browse'">
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-400" x-show="!isProcessing">PNG, JPG or GIF</p>

        <input
            type="file"
            class="hidden"
            accept="image/*"
            x-ref="fileInput"
            wire:model="image"
            @change="if ($event.target.files.length > 0) processImage($event.target.files[0])"
        />
    </div>

    <!-- Livewire Validation Error for 'image' -->
    @error('image')
    <div class="mt-2 rounded-md bg-red-50 p-4 dark:bg-red-900">
        <p class="text-sm text-red-600 dark:text-red-200">{{ $message }}</p>
    </div>
    @enderror

    <!-- Livewire Error for 'processing' (set via setError) -->
    @error('processing')
    <div class="mt-2 rounded-md bg-red-50 p-4 dark:bg-red-900">
        <p class="text-sm text-red-600 dark:text-red-200">{{ $message }}</p>
    </div>
    @enderror

    <!-- Success message from session()->flash -->
    @if (session()->has('message'))
        <div class="mt-2 rounded-md bg-green-50 p-4 dark:bg-green-900">
            <p class="text-sm text-green-600 dark:text-green-200">{{ session('message') }}</p>
        </div>
    @endif

    <!-- Display recognized Kods -->
    @if (count($detectedKods) > 0)
        <div class="mt-4 rounded-md bg-gray-50 p-4 dark:bg-gray-800">
            <h3 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Recently Detected Kods:</h3>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($detectedKods as $detectedKod)
                    <li class="text-sm text-gray-600 dark:text-gray-300">
                        {{ $detectedKod }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
