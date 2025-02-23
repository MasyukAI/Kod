<div>
    <div
        x-data="{
            uploading: false,
            progress: 0,
            isDragging: false,
            isProcessing: @entangle('processing'),
            resetState() {
                this.uploading = false;
                this.progress = 0;
                this.isDragging = false;
                this.isProcessing = false;
            }
        }"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false"
        x-on:livewire-upload-start="uploading = true; isProcessing = false"
        x-on:livewire-upload-finish="uploading = false; isProcessing = true"
        x-on:livewire-upload-cancel="resetState()"
        x-on:livewire-upload-error="resetState()"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        class="space-y-4"
    >
        <!-- Drag-and-Drop Area -->
        <div
            wire:ignore
            class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-5 transition-colors duration-200"
            :class="{
                'border-gray-300 hover:border-gray-400 dark:border-gray-700 dark:hover:border-gray-600': !isDragging && !isProcessing,
                'border-lime-500 bg-lime-50 dark:border-lime-400 dark:bg-lime-950': isDragging,
                'border-yellow-500 bg-yellow-50 dark:border-yellow-400 dark:bg-yellow-950': isProcessing
            }"
            @click="!isProcessing && $refs.fileInput.click()"
        >
            <div class="rounded-full" :class="isProcessing ? 'bg-yellow-100 dark:bg-yellow-900' : 'bg-lime-100 dark:bg-lime-900'">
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
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                    </svg>
                </div>
            </div>

            <div class="pt-5 text-sm font-medium text-gray-900 dark:text-white" x-text="isProcessing ? 'Processing image...' : 'Drop image / file here or browse'"></div>

            <input
                type="file"
                class="hidden"
                accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.tiff,.tif,.ico,.heic,.heif,.cr2,.cr3,.nef,.arw,.raf,.rw2,.dng,.pdf,.svg"
                x-ref="fileInput"
                wire:model.defer="image"
                @change="checkFileType"
                :disabled="isProcessing"
            />
        </div>

        <script>
            function checkFileType(event) {
                const fileInput = event.target;
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const allowedMimes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/gif',
                        'image/tiff',
                        'image/tif',
                        'image/bmp',
                        'image/x-ms-bmp',
                        'image/x-icon',
                        'image/ico',
                        'image/heic',
                        'image/heif',
                        'image/svg+xml',      // SVG format
                        'image/x-canon-cr2',  // Canon RAW
                        'image/x-nikon-nef',   // Nikon RAW
                        'image/x-sony-arw',    // Sony RAW
                        'image/x-fuji-raf',    // Fujifilm RAW
                        'image/x-panasonic-rw2', // Panasonic RAW
                        'image/x-adobe-dng',   // Adobe RAW
                        'application/pdf'
                    ];

                    if (!allowedMimes.includes(file.type)) {
                        alert('Invalid file type. Please upload an image.');
                        fileInput.value = ''; // Clear the file input
                        return;
                    }

                    // If the file type is valid, set the Livewire property
                    @this.upload('image', file, (uploadedFilename) => {
                        // Success callback
                        setTimeout(() => {
                            @this.call('startProcessing');
                        }, 500); // 500ms delay
                    }, (error) => {
                        // Error callback
                        console.error('Upload failed:', error);
                        alert('Upload failed: ' + error);
                        fileInput.value = '';
                    }, (event) => {
                        // Progress callback (optional)
                        // You can update a progress bar here if needed
                    });
                }
            }
        </script>

        <!-- Upload Progress -->
        <div x-show="uploading" class="space-y-2">
            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-2 bg-blue-600 transition-all duration-150 ease-out rounded-full"
                     x-bind:style="'width: ' + progress + '%'">
                </div>
            </div>
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-600" x-text="progress + '%' + ' uploaded'"></p>
                <button type="button"
                        class="text-sm text-red-600 hover:text-red-500"
                        x-show="uploading"
                        @click="$wire.cancel('image'); resetState()"
                >
                    Cancel
                </button>
            </div>
        </div>

        @error('image')
            <p class="text-sm !text-center !justify-center !text-red-600 !dark:text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if(!count($detectedKods) && $detectedText)
        <h4 class="text-sm justify-center text-center font-medium !text-red-600 !dark:text-red-600">No Kod Detected</h4>
    @endif

    <!-- Multiple Kod Options -->
    @if(count($multipleDetectedKods ?? []) > 1)
        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800">
            <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Multiple Kods Detected</h4>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Please select which KOD you want to run:</p>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach($multipleDetectedKods as $kod)
                    <button wire:click="$dispatch('kod-detected', { kod: '{{ $kod }}' })"
                            class="inline-flex items-center rounded-full bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 dark:bg-primary-400/10 dark:text-primary-400 hover:bg-primary-100 dark:hover:bg-primary-500/10">
                        < {{ $kod }} >
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Show Results (if any) -->
{{--    @if($detectedText && !$processing)--}}
{{--        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800">--}}
{{--            <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Detected Text</h4>--}}
{{--            <pre class="mt-2 text-xs text-gray-500 dark:text-gray-400 whitespace-pre-wrap">{{ $detectedText }}</pre>--}}

{{--            @if(count($detectedKods))--}}
{{--                <div class="mt-4">--}}
{{--                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Found Kods</h4>--}}
{{--                    <div class="mt-2 flex flex-wrap gap-2">--}}
{{--                        @foreach($detectedKods as $kod)--}}
{{--                            <div class="inline-flex items-center rounded-full bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">--}}
{{--                                {{ $kod }}--}}
{{--                            </div>--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    @endif--}}

    @error('processing')
        <p class="text-sm text-center !text-red-600 !dark:text-red-600">{{ $message }}</p>
    @enderror
</div>
