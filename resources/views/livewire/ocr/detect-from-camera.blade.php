<div>
    <div x-data="{
            stream: null,
            error: false,
            isActive: false,
            async startCamera() {
                try {
                    this.error = false;
                    this.stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment' }
                    });
                    this.isActive = true;
                    this.$nextTick(() => {
                        this.$refs.video.srcObject = this.stream;
                        this.$refs.video.play();
                    });
                } catch (err) {
                    console.error('Error accessing camera:', err);
                    this.error = true;
                }
            },
            stopCamera() {
                if (this.stream) {
                    this.stream.getTracks().forEach(track => track.stop());
                    this.stream = null;
                }
                this.isActive = false;
            },
            capturePhoto() {
                console.log('capturePhoto() function called');

                const video = this.$refs.video;
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                // Use the displayed size (CSS pixels) of the video element
                canvas.width = this.$refs.video.offsetWidth;
                canvas.height = this.$refs.video.offsetHeight;

                // Account for device pixel ratio for higher resolution on high-DPI screens
                const dpr = window.devicePixelRatio || 1;
                canvas.width *= dpr;
                canvas.height *= dpr;
                ctx.scale(dpr, dpr);

                // Calculate the scaling factor applied by object-cover
                const videoAspect = video.videoWidth / video.videoHeight;
                const containerAspect = canvas.width / canvas.height;

                let sourceX = 0;
                let sourceY = 0;
                let sourceWidth = video.videoWidth;
                let sourceHeight = video.videoHeight;

                if (videoAspect > containerAspect) {
                    // Video is wider than container, crop horizontally
                    sourceWidth = video.videoHeight * containerAspect;
                    sourceX = (video.videoWidth - sourceWidth) / 2;
                } else if (videoAspect < containerAspect) {
                    // Video is taller than container, crop vertically
                    sourceHeight = video.videoWidth / containerAspect;
                    sourceY = (video.videoHeight - sourceHeight) / 2;
                }

                // Draw the video frame, applying the exact cropping and scaling
                ctx.drawImage(
                    video,
                    sourceX, sourceY, sourceWidth, sourceHeight, // Source rectangle (cropped video)
                    0, 0, canvas.width / dpr, canvas.height / dpr // Destination rectangle (canvas, unscaled for CSS pixels)
                );

                // Add the angle brackets overlay
                ctx.fillStyle = 'rgba(132, 204, 22, 0.75)';
                ctx.font = 'bold 72px system-ui';

                const centerY = canvas.height / (2 * dpr); // Adjust for device pixel ratio
                const leftX = canvas.width * 0.20 / dpr;   // Slightly adjust to match UI placement
                const rightX = canvas.width * 0.80 / dpr;  // Slightly adjust to match UI placement

                ctx.fillText('<', leftX, centerY);
                ctx.fillText('>', rightX, centerY);

                // Generate and handle the image
                const image = canvas.toDataURL('image/jpeg');
                this.$wire.handleCapturedImage(image);
                this.stopCamera();
            }
        }" x-init="setTimeout(() => startCamera(), 100)" @deactivated.window="stopCamera"
         class="space-y-4"
    >
        {{-- Error State --}}
        <div x-show="error" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/50">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Camera Access Required</h3>
                    <div class="mt-2 text-sm text-red-700 dark:text-red-100">
                        <p>Please allow camera access to take a photo. Check your browser settings if you previously denied access.</p>
                        <div class="mt-2">
                            <button type="button" @click="startCamera"
                                    class="inline-flex items-center rounded bg-blue-500 text-white px-3 py-1 text-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                Retry
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Camera Feed --}}
        <template x-if="isActive">
            <div>
                <div class="relative aspect-video w-full overflow-hidden rounded-lg">
                    <video
                        x-ref="video"
                        autoplay
                        playsinline
                        muted
                        class="h-full w-full object-cover"
                    ></video>
                    <div class="absolute inset-0 flex items-center pointer-events-none">
                        <div class="w-full flex justify-between items-center px-4">
                            <span class="text-7xl font-bold drop-shadow-lg text-lime-500 opacity-75"><</span>
                            <span class="text-7xl font-bold drop-shadow-lg text-lime-500 opacity-75">></span>
                        </div>
                    </div>
                </div>

                {{-- Camera Controls --}}
                <div class="mt-4 flex justify-center">
                    <button
                        @click="capturePhoto"
                        type="button"
                        class="inline-flex items-center justify-center rounded-full bg-lime-600 p-3 text-white shadow-lg transition hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 dark:bg-lime-500 dark:hover:bg-lime-600 dark:focus:ring-offset-gray-800"
                        wire:loading.attr="disabled"
                    >
                        @if($processing)
                            <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                        </svg>
                        @endif
                    </button>
                </div>
            </div>
        </template>

        {{-- Display Captured Image --}}
        @if($tempImageUrl && !$processing)
            <div class="mt-4">
            <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Captured Image</h4>
            <div class="relative aspect-video w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                <img src="{{ $tempImageUrl }}" alt="Captured" class="h-full w-full object-contain" />
            </div>
            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                Image Path: {{ $imagePath }}
            </div>
        </div>
        @endif

        {{-- Processing State --}}
        @if($processing)
            <div class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-5 w-5 border-2 border-lime-600 border-t-transparent"></div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $processingStep }}</p>
        </div>
        @endif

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
                        <div
                            class="inline-flex items-center rounded-full bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">
                        {{ $kod }}
                    </div>
                    @endforeach
                </div>
            </div>
                @endif
        </div>
        @endif

        {{-- Error Messages --}}
        @error('capture')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('processing')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
