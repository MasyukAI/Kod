<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Throwable;

final class DetectFromUrl extends Component
{
    #[Validate('required|url')]
    public string $imageUrl = '';

    public bool $processing = false;

    public ?string $detectedText = null;

    public array $detectedKods = [];

    private OcrService $ocrService;

    //    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->resetValidation();
        $this->processing = false;
        $this->detectedText = null;
        $this->detectedKods = [];
        $this->imageUrl = '';
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function processUrl(): void
    {

        $this->validate();
        $this->process();
    }

    private function process(): void
    {
        $this->processing = true;

        $tempPath = null;

        try {
            // Use Laravel HTTP client to fetch the image
            $response = Http::timeout(30)
                ->get($this->imageUrl);

            throw_unless($response->successful(), new Exception('Failed to download image from URL: '.$response->status()));

            // Extract the original filename from the URL
            $fileName = basename(parse_url($this->imageUrl, PHP_URL_PATH));

            // If no filename is found or it's empty, provide a fallback
            if ($fileName === '' || $fileName === '0') {
                $fileName = 'downloaded_image_'.\Carbon\Carbon::now()->getTimestamp().'.tmp';
            }

            // Store the image content in the 'local' disk using the original filename
            Storage::disk('local')->put($fileName, $response->body());
            $tempPath = Storage::disk('local')->path($fileName);

            // Convert to TemporaryUploadedFile for OCR processing
            $temporaryFile = TemporaryUploadedFile::createFromLivewire($tempPath);

            // Process the image with OCR service
            $result = $this->ocrService->processImage($temporaryFile);

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            $this->processing = false;

            // Clean up temporary file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            if (count($this->detectedKods) > 0) {
                $this->dispatch('kod-detected', $this->detectedKods);
            }

        } catch (Throwable $e) {
            $this->addError('processing', $e->getMessage());
            $this->processing = false;
            $this->imageUrl = '';

            // Clean up in case of error
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    private function cleanup(string $relativePath): void
    {

        if (Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }
    }

    private function getAcceptableMimes(): array
    {
        return [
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
            'image/svg+xml',      // SVG format
            'image/x-canon-cr2',  // Canon RAW
            'image/x-nikon-nef',   // Nikon RAW
            'image/x-sony-arw',    // Sony RAW
            'image/x-fuji-raf',    // Fuji film RAW
            'image/x-panasonic-rw2', // Panasonic RAW
            'image/x-adobe-dng',   // Adobe RAW
            'application/pdf',
        ];
    }
}
