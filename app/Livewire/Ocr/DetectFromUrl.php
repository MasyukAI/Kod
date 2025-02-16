<?php

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use RuntimeException;

final class DetectFromUrl extends Component
{
    private OcrService $ocrService;

    public $imageUrl = '';

    public bool $processing = false;

    public $detectedText;

    public array $detectedKods = [];

    public string $imagePath = '';

    public string $mime = '';

    protected $rules = [
        'imageUrl' => ['required', 'url']
    ];

    protected $messages = [
        'imageUrl.required' => 'Please enter an image URL.',
        'imageUrl.url' => 'Please enter a valid URL.'
    ];

    public function boot(OcrService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    public function mount()
    {
        // Ensure temp directory exists
        if (!Storage::exists('temp')) {
            Storage::makeDirectory('temp');
        }
    }

    public function processUrl()
    {
        $this->validate();

        try {
            $this->processing = true;
            
            $response = Http::get($this->imageUrl);

            if (!$response->successful()) {
                throw new RuntimeException('Could not download the image from the URL.');
            }

            $contentType = $response->header('Content-Type');
            if (!str_starts_with($contentType, 'image/')) {
                throw new RuntimeException('The URL must point to an image file.');
            }

            // Generate unique filename and save downloaded image
            $filename = 'url_' . Str::uuid();
            $relativePath = 'temp/' . $filename;
            Storage::put($relativePath, $response->body());
            
            $this->imagePath = Storage::disk('local')->path($relativePath);

            // Get MIME type
            $this->mime = $this->ocrService->getMimeType($this->imagePath);

            // Convert image if needed
            $conversionResult = $this->ocrService->convert($this->imagePath, $this->mime);
            if (!$conversionResult['success']) {
                throw new RuntimeException($conversionResult['error']);
            }
            $this->imagePath = $conversionResult['path'];

            // Process the image
            $result = $this->ocrService->processImage($this->imagePath, $this->mime);
            
            if (!$result['success']) {
                throw new RuntimeException($result['error']);
            }

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            // Handle detected kods
            if (count($this->detectedKods) > 0) {
                foreach ($this->detectedKods as $kod) {
                    $this->dispatch('kod-detected', $kod);
                }
                $this->dispatch('close-modal', ['id' => 'kod-ocr-modal']);
            }

        } catch (Exception $e) {
            $this->addError('imageUrl', 'Failed to process the image URL: ' . $e->getMessage());
        } finally {
            if (isset($relativePath)) {
                $this->cleanup($relativePath);
            }
            $this->processing = false;
            $this->imageUrl = '';
        }
    }

    public function cleanup($relativePath)
    {
        if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }

        $this->processing = false;
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-url');
    }
}
