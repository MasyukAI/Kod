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
    public bool $processing = false;

    public string $processingStep = '';

    public $detectedText;

    public array $detectedKods = [];

    public array $multipleDetectedKods = [];

    public string $imagePath = '';

    public string $mime = 'image/jpeg'; // Camera captures are always JPEG

    private OcrService $ocrService;

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->reset(['processing', 'processingStep', 'detectedText', 'detectedKods', 'multipleDetectedKods', 'imagePath']);
    }

    public function mount(): void
    {
        // Ensure temp directory exists
        if (! Storage::disk('local')->exists('temp/captures')) {
            Storage::disk('local')->makeDirectory('temp/captures');
        }
    }

    public function handleCapturedImage($base64Image): void
    {
        try {
            $this->processing = true;
            $this->processingStep = 'Processing captured image...';

            // Strip out data URL header and decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

            // Generate unique filename
            $filename = 'capture_'.Str::uuid().'.jpg';
            $relativePath = 'temp/captures/'.$filename;
            $this->imagePath = Storage::disk('local')->path($relativePath);

            // Save image to temporary file
            Storage::disk('local')->put($relativePath, $imageData);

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
            $this->addError('capture', 'Failed to process captured image: '.$e->getMessage());
            logger()->error('Camera Capture Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        } finally {
            // Cleanup temporary files
            if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
                Storage::disk('local')->delete($relativePath);
            }
            $this->processing = false;
            $this->processingStep = '';
        }
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-camera');
    }
}
