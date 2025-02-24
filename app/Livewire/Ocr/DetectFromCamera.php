<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use RuntimeException;

final class DetectFromCamera extends Component
{
    private OcrService $ocrService;

    public bool $processing = false;

    public $detectedText;
    public array $detectedKods = [];
    public array $multipleDetectedKods = [];
    public string $imagePath = '';
    public string $mime = 'image/jpeg'; // Camera captures are always JPEG

    public $tempImageUrl = null;

    private bool $debugMode = true; // Set to true for debugging

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->reset([
            'processing',
            'detectedText',
            'detectedKods',
            'multipleDetectedKods',
            'imagePath',
        ]);
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function mount(): void
    {
        // Ensure temp directory exists
        if (! Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function handleCapturedImage($base64Image): void
    {
        $relativePath = null;
        $this->processing = true;

        try {
            // Strip out data URL header and decode base64 image
            $imageData = base64_decode(
                preg_replace('#^data:image/\w+;base64,#i', '', $base64Image)
            );

            // Generate unique filename and store
            $filename = 'capture_'.Str::uuid().'.jpg';
            // Store in debug directory if in debug mode
            $relativePath = $this->debugMode ? 'debug/'.$filename : 'temp/'.$filename;

            // Ensure debug directory exists
            if ($this->debugMode && ! Storage::disk('local')->exists('debug')) {
                Storage::disk('local')->makeDirectory('debug');
            }

            Storage::disk('local')->put($relativePath, $imageData);

            $this->imagePath = Storage::disk('local')->path($relativePath);
            logger()->info('Camera Capture - Initial Save:', [
                'debugMode' => $this->debugMode,
                'relativePath' => $relativePath,
                'fullPath' => $this->imagePath,
                'exists' => file_exists($this->imagePath),
            ]);

            // Convert image if needed
            $conversionResult = $this->ocrService->convert(
                $this->imagePath,
                $this->mime
            );
            if (! $conversionResult['success']) {
                throw new RuntimeException($conversionResult['error']);
            }

            // If path changed, it means conversion happened
            logger()->info('Camera Capture - After Conversion:', [
                'originalPath' => $this->imagePath,
                'conversionPath' => $conversionResult['path'],
                'conversionSuccess' => $conversionResult['success'],
            ]);

            if ($conversionResult['path'] !== $this->imagePath) {
                $this->imagePath = $conversionResult['path'];
                logger()->info('Camera Capture - Path Updated:', [
                    'newPath' => $this->imagePath,
                    'exists' => file_exists($this->imagePath),
                ]);
            }

            // Set temporary URL for viewing
            $this->tempImageUrl = Storage::disk('local')->url($relativePath);
            logger()->info('Camera Capture - Image URL:', [
                'tempUrl' => $this->tempImageUrl,
                'path' => $this->imagePath,
            ]);


            // Get video element dimensions from Javascript - these values are hardcoded for now for debugging
            $videoWidth = 640;
            $videoHeight = 480;
            $offsetWidth = 400;
            $offsetHeight = 225;

            // Calculate aspect ratios
            $videoAspectRatio = $videoWidth / $videoHeight;
            $canvasAspectRatio = $offsetWidth / $offsetHeight;


            logger()->info('Camera Capture - Dimensions:', [
                'videoWidth' => $videoWidth,
                'videoHeight' => $videoHeight,
                'offsetWidth' => $offsetWidth,
                'offsetHeight' => $offsetHeight,
                'videoAspectRatio' => $videoAspectRatio,
                'canvasAspectRatio' => $canvasAspectRatio,
            ]);


            $sourceX = 0;
            $sourceY = 0;
            $sourceWidth = $videoWidth;
            $sourceHeight = $videoHeight;
            $destWidth = $offsetWidth;
            $destHeight = $offsetHeight;

            if ($videoAspectRatio > $canvasAspectRatio) {
                // Video is wider than canvas, crop horizontally
                $sourceWidth = $videoHeight * $canvasAspectRatio;
                $sourceX = ($videoWidth - $sourceWidth) / 2;
            } elseif ($videoAspectRatio < $canvasAspectRatio) {
                // Video is taller than canvas, crop vertically
                $sourceHeight = $videoWidth / $canvasAspectRatio;
                $sourceY = ($videoHeight - $sourceHeight) / 2;
            }


            logger()->info('Camera Capture - Cropping Params:', [
                'sourceX' => $sourceX,
                'sourceY' => $sourceY,
                'sourceWidth' => $sourceWidth,
                'sourceHeight' => $sourceHeight,
                'destWidth' => $destWidth,
                'destHeight' => $destHeight,
            ]);


            // Process the image
            $result = $this->ocrService->processImage($this->imagePath, $this->mime);

            if (! $result['success']) {
                throw new RuntimeException($result['error']);
            }

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            // Handle detected kods
            if (count($this->detectedKods) > 1) {
                $this->processing = false;
                $this->dispatch('multiple-kods-detected', multipleDetectedKods: $this->detectedKods);
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
            } elseif (count($this->detectedKods) === 1) {
                $this->dispatch('kod-detected', $this->detectedKods[0]);
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
            } else {
                $this->processing = false;
                $this->addError('processing', 'No kods detected in image.');
            }
        } catch (Exception $e) {
            $this->addError('processing', $e->getMessage());
            logger()->error('Camera Capture Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->processing = false;
        } finally {
            if (isset($relativePath)) {
                $this->cleanup($relativePath);
            }
        }
    }

    public function cleanup($relativePath): void
    {
        if ($this->debugMode) {
            logger()->info('Camera Capture - Skipping Cleanup (Debug Mode):', [
                'relativePath' => $relativePath,
                'imagePath' => $this->imagePath,
            ]);

            return;
        }

        if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }

        if (Storage::disk('local')->exists($this->imagePath)) {
            Storage::disk('local')->delete($this->imagePath);
        }
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-camera');
    }
}
