<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\GoogleVisionService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maestroerror\HeicToJpg;
use RuntimeException;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    #[Validate('required|max:10240')] // max 10MB
    public $image = null;  // Bound to file input

    public array $detectedKods = [];

    public string $imagePath = '';

    public bool $processing = false;

    public string $processingStep = '';

    public $detectedText;

    public string $mime = '';

    public function startProcessing()
    {
        $this->validate();
        $this->process();
    }

    public function convert($imagePath)
    {
        // If the image is HEIC, convert it to JPEG
        if (mb_stripos($this->mime, 'heic') !== false) {
            try {
                $this->processingStep = 'Converting image...';
                logger()->info('Converting HEIC to JPEG', ['path' => $imagePath]);
                if (PHP_OS_FAMILY === 'Darwin') {
                    HeicToJpg::convertOnMac($imagePath)->saveAs($imagePath.'.jpg');
                } else {
                    HeicToJpg::convert($imagePath)->saveAs($imagePath.'.jpg');
                }
                logger()->info('HEIC to JPEG conversion successful', ['path' => $imagePath.'.jpg']);

                return $imagePath.'.jpg';
            } catch (Exception $e) {
                logger()->error('HEIC to JPEG conversion failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                throw new RuntimeException('Failed to convert HEIC to JPEG: '.$e->getMessage());
            }
        } elseif (! in_array($this->mime, $this->getAcceptableMimes())) {
            // If not HEIC and not in the list of acceptable formats, throw an error
            $errorMessage = "Unsupported image format: {$this->mime}";
            $this->addError('image', $errorMessage);
            throw new RuntimeException($errorMessage);
        }

        return $imagePath;
    }

    
        public function process(): void
        {
            $this->processing = true;
            $this->processingStep = 'Uploading image...';
            try {
                // Store the uploaded file and get its relative path
                $relativePath = $this->image->store('temp');
                $this->imagePath = Storage::path($relativePath);

                logger()->info('File storage', [
                    'path' => $this->imagePath,
                    'exists' => file_exists($this->imagePath),
                ]);

                $this->mime = $this->getMimeType($relativePath);

                logger()->info('File details', [
                    'size' => $this->image->getSize(),
                    'mime' => $this->mime,
                    'path' => $this->imagePath,
                ]);

                $this->imagePath = $this->convert($this->imagePath);
                // Process the image using the parent's method
                $this->analyzeImage($this->imagePath);
            } catch (RuntimeException $e) {
                $this->processing = false;
            } finally {
                // Clean up temporary file
                if (isset($relativePath) && Storage::exists($relativePath)) {
                    Storage::delete($relativePath);
                }
                $this->image = null;
                $this->processing = false;
                $this->processingStep = '';
            }
        }

        /**
         * @return string[]
         */
        public function getAcceptableMimes(): array
        {
            $acceptableMimes = [
                'image/jpeg',
                'image/webp',
                'image/png',
                'image/gif',
                'image/tiff',
                'image/bmp',
                'image/raw',
                'image/ico',
                'image/pdf',
            ];

            return $acceptableMimes;
        }

        /**
         * Extract "kods" from a block of text.
         */
        public function extractKodsFromText(?string $texts): array
        {
            if (empty($texts)) {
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

            return $results;
        }
protected function getMimeType(string $relativePath): string
{
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $content = Storage::get($relativePath);
    if ($content !== null) {
        $mime = finfo_buffer($finfo, $content);
    } else {
        $mime = 'application/octet-stream'; // Default MIME type if file not found
    }
    finfo_close($finfo);

    return $mime;
}

        protected function analyzeImage($imagePath)
        {
        $visionService = new GoogleVisionService();

        $this->reset(['detectedText', 'detectedKods']);

        try {
            $this->processingStep = 'Analyzing image...';

            $result = $visionService->detectText($imagePath, $this->mime);

            $this->detectedKods = $this->extractKodsFromText($result);

            if (count($this->detectedKods) === 1) {
                redirect()->to(config('app.url').'/'.$this->detectedKods[0]);

                return;
            }
            if (count($this->detectedKods) > 1) {
                dd('count more than 1');

                return;
            }
            $this->addError('processing', 'No kods detected in image.');

        } catch (Exception $e) {
            $this->addError('processing', 'Failed to process image: '.$e->getMessage());
        } finally {
            $this->processing = false;
            $this->processingStep = '';
        }
    }
}
