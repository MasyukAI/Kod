<div>
    <div
        x-data="{
            uploading: false,
            progress: 0,
            isDragging: false,
            isProcessing: @entangle('processing'),
            resetState() {
                console.debug('OCR Upload: Resetting state');
                this.uploading = false;
                this.progress = 0;
                this.isDragging = false;
                this.isProcessing = false;
            }
        }"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="
            $dispatch('resetOcr');
            isDragging = false;
            const file = $event.dataTransfer.files[0];
            if (file) {
                const allowedMimes = [
                    'image/jpg', 'image/jpeg', 'image/png', 'image/webp',
                    'image/gif', 'image/bmp', 'image/x-ms-bmp', 'image/tiff',
                    'image/ico', 'image/heic', 'image/heif', 'image/svg+xml',
                    'image/x-canon-cr2', 'image/x-nikon-nef', 'image/x-sony-arw',
                    'image/x-fuji-raf', 'image/x-panasonic-rw2', 'image/x-adobe-dng',
                    'application/pdf'
                ];

                if (!allowedMimes.includes(file.type)) {
                    console.error('OCR Upload: Invalid file type', file.type);
                    alert('Invalid file type. Please upload an image.');
                    return;
                }

                uploading = true;
                isProcessing = false;
                progress = 0;
                console.debug('OCR Upload: Starting upload');

                @this.upload('image', file,
                    (uploadedFilename) => {
                        console.debug('OCR Upload: File uploaded successfully', uploadedFilename);
                        uploading = false;
                        isProcessing = true;
                        console.debug('OCR Upload: Starting processing');
                        @this.call('startProcessing');
                    },
                    (error) => {
                        console.error('OCR Upload: Upload failed', error);
                        alert('Upload failed: ' + error);
                        resetState();
                    },
                    (event) => {
                        progress = event.detail.progress;
                        console.debug('OCR Upload: Upload progress', progress + '%');
                    }
                );
            }
        "
        x-on:livewire-upload-start="
            uploading = true;
            isProcessing = false;
            console.debug('OCR Upload: Starting upload');
        "
        x-on:livewire-upload-finish="
            uploading = false;
            isProcessing = true;
            console.debug('OCR Upload: Upload finished');
        "
        x-on:livewire-upload-cancel="
            resetState();
            console.debug('OCR Upload: Upload cancelled');
        "
        x-on:livewire-upload-error="
            resetState();
            console.error('OCR Upload: Upload failed');
        "
        x-on:livewire-upload-progress="
            progress = $event.detail.progress;
            console.debug('OCR Upload: Progress', progress + '%');
        "
        class="space-y-4"
    >
        <!-- Drag-and-Drop Area -->
        <div
            wire:ignore
            class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-12 transition-colors duration-200"
            :class="{
                'border-zinc-500 hover:border-black dark:border-zinc-500 dark:hover:border-white':
                    !isDragging && !isProcessing,
                'border-lime-500 bg-lime-50 dark:border-lime-400 dark:bg-lime-950': isDragging,
                'border-yellow-500 bg-yellow-50 dark:border-yellow-400 dark:bg-yellow-950': isProcessing,
            }"
            @click="
                !isProcessing && $refs.fileInput.click();
                $dispatch('resetOcr');
            "
        >
            <div
                class="rounded-full"
                :class="isProcessing ? 'bg-yellow-100 dark:bg-yellow-900' : 'bg-lime-100 dark:bg-lime-900'"
            >
                <!-- Idle Icon -->
                <div class="p-3" x-show="!isProcessing">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-lime-600 dark:text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </div>
                <!-- Processing Spinner -->
                <div class="p-3 animate-spin" x-show="isProcessing">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                </div>
            </div>

            <div
                class="pt-5 text-sm font-medium text-black/80 dark:text-white"
                x-text="isProcessing ? 'Processing image...' : 'Drop image / file here or browse'"
            ></div>

            <input
                type="file"
                class="hidden"
                accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.ico,.heic,.heif,.cr2,.cr3,.nef,.arw,.raf,.rw2,.dng,.pdf,.svg,.tiff"
                x-ref="fileInput"
                wire:model.defer="image"
                @change="checkFileType"
                :disabled="isProcessing"
            />
        </div>

        <script>
            function checkFileType(event) {
                console.debug('OCR Upload: Checking file type');
                const fileInput = event.target;
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    console.debug('OCR Upload: File details', {
                        name: file.name,
                        type: file.type,
                        size: file.size,
                    });

                    const allowedMimes = [
                        'image/jpg',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/gif',
                        'image/bmp',
                        'image/x-ms-bmp',
                        'image/x-icon',
                        'image/ico',
                        'image/heic',
                        'image/heif',
                        'image/tiff',
                        'image/svg+xml', // SVG format
                        'image/x-canon-cr2', // Canon RAW
                        'image/x-nikon-nef', // Nikon RAW
                        'image/x-sony-arw', // Sony RAW
                        'image/x-fuji-raf', // Fujifilm RAW
                        'image/x-panasonic-rw2', // Panasonic RAW
                        'image/x-adobe-dng', // Adobe RAW
                        'application/pdf',
                    ];

                    if (!allowedMimes.includes(file.type)) {
                        console.error('OCR Upload: Invalid file type', file.type);
                        alert('Invalid file type. Please upload an image.');
                        fileInput.value = ''; // Clear the file input
                        return;
                    }

                    // If the file type is valid, set the Livewire property
                    console.debug('OCR Upload: Starting Livewire upload');
                    @this.upload(
                        'image',
                        file,
                        (uploadedFilename) => {
                            // Success callback
                            console.debug('OCR Upload: File uploaded successfully', uploadedFilename);
                            setTimeout(() => {
                                console.debug('OCR Upload: Starting processing');
                                @this.call('startProcessing');
                            }, 500); // 500ms delay
                        },
                        (error) => {
                            // Error callback
                            console.error('OCR Upload: Upload failed', error);
                            alert('Upload failed: ' + error);
                            fileInput.value = '';
                        },
                        (event) => {
                            // Progress callback
                            console.debug('OCR Upload: Upload progress', event.detail.progress + '%');
                        },
                    );
                }
            }
        </script>

        <!-- Upload Progress -->
        <div x-show="uploading" class="space-y-2">
            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                <div
                    class="h-2 bg-blue-600 transition-all duration-150 ease-out rounded-full"
                    x-bind:style="'width: ' + progress + '%'"
                ></div>
            </div>
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-600" x-text="progress + '%' + ' uploaded'"></p>
                <button
                    type="button"
                    class="text-sm text-red-600 hover:text-red-500"
                    x-show="uploading"
                    @click="
                        $wire.cancel('image');
                        resetState();
                    "
                >
                    Cancel
                </button>
            </div>
        </div>

        @error ('image')
            <p class="text-sm text-center! justify-center! text-red-600! !dark:text-red-600">An error occurred: Please try again</p>
        @enderror
    </div>

    @if (!count($detectedKods) && !is_null($detectedText))
        <h4 class="text-sm justify-center text-center font-medium text-red-600! !dark:text-red-600">No Kod Detected</h4>
    @endif

    @error ('processing')
        <p class="text-sm text-center text-red-600! !dark:text-red-600">{{ $message }}</p>
    @enderror
</div>
