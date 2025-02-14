<?php

namespace App\Livewire\Ocr;

use App\Services\GoogleVisionService;
use App\Services\OcrLoggerService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;

class DetectFromCamera extends Component
{
    public $processing = false;
    public $processingStep = '';
    public $detectedText;
    public $detectedKods = [];

    private OcrLoggerService $logger;
    private GoogleVisionService $visionService;

    public function boot(OcrLoggerService $logger, GoogleVisionService $visionService)
    {
        $this->logger = $logger;
        $this->visionService = $visionService;
    }

    public function mount()
    {
        // Ensure temp directory exists
        if (!Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function handleCapturedImage($base64Image)
    {
        try {
            $this->processing = true;
            $this->processingStep = 'Processing captured image...';
            $this->logger->logProcessingState('started');

            // Strip out data URL header and decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

            // Generate unique filename
            $filename = 'capture_' . Str::uuid() . '.jpg';
            $path = Storage::disk('local')->path('temp/' . $filename);

            // Save image to temporary file
            file_put_contents($path, $imageData);

            $this->logger->logImageUpload($path, 'image/jpeg');

            // Process the image
            $this->analyzeImage($path);

        } catch (Exception $e) {
            $this->logger->logProcessingState('failed', ['error' => $e->getMessage()]);
            $this->addError('capture', 'Failed to process captured image: ' . $e->getMessage());
            logger()->error('Camera Capture Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        } finally {
            // Cleanup temp file
            if (isset($path) && file_exists($path)) {
                $this->logger->logCleanup($path);
                unlink($path);
            }
            $this->processing = false;
            $this->processingStep = '';
        }
    }

    protected function analyzeImage($imagePath)
    {
        $this->reset(['detectedText', 'detectedKods']);

        try {
            $relativePath = str_replace(Storage::disk('local')->path(''), '', $imagePath);

            $result = $this->visionService->detectText($relativePath, 'image/jpeg');
            
            $this->detectedText = $result;
            
            if (empty($result)) {
                $this->logger->logProcessingState('no_text_detected');
                $this->addError('processing', 'No text detected in image.');
                $this->processing = false;
                return;
            }

            $this->detectedKods = $this->extractKodsFromText($result);

            if (count($this->detectedKods) === 1) {
                $this->logger->logRedirect($this->detectedKods[0]);
                $this->dispatch('kod-detected', $this->detectedKods[0]);
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
                return;
            }
            
            if (count($this->detectedKods) > 1) {
                $this->logger->logMultipleKods($this->detectedKods);
                foreach ($this->detectedKods as $kod) {
                    $this->dispatch('kod-detected', $kod);
                }
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
                return;
            }

            $this->logger->logProcessingState('no_kods_detected');
            $this->addError('processing', 'No kods detected in image.');
            $this->processing = false;
        } catch (Exception $e) {
            $this->logger->logProcessingState('error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            $this->addError('processing', 'Failed to process image: '.$e->getMessage());
        }
    }

    public function extractKodsFromText(?string $texts): array
    {
        if (empty($texts)) {
            $this->logger->logKodExtractionFailure($texts ?? '');
            return [];
        }

        $results = [];

        // This pattern captures any text inside angle brackets
        $pattern = '/<([^>]*)>/';

        if (preg_match_all($pattern, $texts, $matches)) {
            foreach ($matches[1] as $innerText) {
                // Remove all whitespace from the captured text
                $innerNoSpace = preg_replace('/\s+/', '', $innerText);

                // Validate that the stripped text contains only allowed characters
                if (preg_match('/^[a-zA-Z0-9~._@\/-]+$/', $innerNoSpace)) {
                    $results[] = $innerNoSpace;
                }
            }
        }

        if (empty($results)) {
            $this->logger->logKodExtractionFailure($texts);
        } else {
            $this->logger->logKodExtraction($results);
        }

        return $results;
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-camera');
    }
}
