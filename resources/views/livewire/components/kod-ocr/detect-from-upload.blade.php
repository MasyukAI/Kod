<div
    x-data="{
        isDragging: false,
        async processImage(file) {
            let imageUrl = null;
            try {
                const { performOCR } = await import('../../../js/kod-ocr.js');
                console.log('Processing file:', file.name);
                
                // Create a blob URL for the image
                imageUrl = URL.createObjectURL(file);
                console.log('Created blob URL for image');
                
                const codes = await performOCR(imageUrl);
                console.log('Detected codes:', codes);
                
                if (codes.length > 0) {
                    // Send first detected code to Livewire
                    @this.dispatch('kod-detected', codes[0]);
                } else {
                    @this.setError('processing', 'No kod detected in image.');
                }
            } catch (error) {
                console.error('OCR Error:', error);
                @this.setError('processing', 'Failed to process image.');
            } finally {
                // Clean up the blob URL
                if (imageUrl) {
                    URL.revokeObjectURL(imageUrl);
                    console.log('Cleaned up blob URL');
                }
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
        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG or GIF</p>
        
        <input
            type="file"
            class="hidden"
            accept="image/*"
            x-ref="fileInput"
            @change="if ($event.target.files.length > 0) processImage($event.target.files[0])"
        >
    </div>

    @error('image')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror

    @error('processing')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>