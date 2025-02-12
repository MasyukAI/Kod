<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\GoogleVisionService;
use App\Services\OcrLoggerService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maestroerror\HeicToJpg;
use RuntimeException;
use Imagick;
use ImagickPixel;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    private OcrLoggerService $logger;

    #[Validate('required|max:10240')] // max 10MB
    public $image = null;  // Bound to file input

    public array $detectedKods = [];

    public string $imagePath = '';

    public bool $processing = false;

    public $detectedText;

    public string $mime = '';

    public function boot(OcrLoggerService $logger)
    {
        $this->logger = $logger;
    }

    public function startProcessing(): void
    {
        $this->validate();
        $this->logger->logProcessingState('started');
        $this->process();
    }

    public function convert($imagePath)
    {
        try {
            $this->logger->logConversionStart($imagePath, $this->mime);

            // If the image is HEIC or SVG, convert it to JPEG
            if (mb_stripos($this->mime, 'heic') !== false) {
                try {
                    $jpgPath = $imagePath.'.jpg';

                    if (PHP_OS_FAMILY === 'Darwin') {
                        HeicToJpg::convertOnMac($imagePath)->saveAs($jpgPath);
                    } else {
                        HeicToJpg::convert($imagePath)->saveAs($jpgPath);
                    }

                    $this->logger->logConversionComplete($jpgPath);
                    return $jpgPath;
                } catch (Exception $e) {
                    $error = 'Failed to convert HEIC to JPEG: '.$e->getMessage();
                    $this->logger->logConversionError($error, [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ]);
                    throw new RuntimeException($error);
                }
            } elseif (mb_stripos($this->mime, 'svg') !== false) {
                try {
                    $jpgPath = $imagePath.'.jpg';
                    
                    // Create Imagick instance
                    $image = new Imagick();
                    $image->readImage($imagePath);
                    
                    // Set background to white for transparency
                    $image->setBackgroundColor(new ImagickPixel('white'));
                    $image->setImageFormat('jpg');
                    
                    // Write the converted image
                    $image->writeImage($jpgPath);
                    $image->clear();
                    
                    $this->logger->logConversionComplete($jpgPath);
                    return $jpgPath;
                } catch (Exception $e) {
                    $error = 'Failed to convert SVG to JPEG: '.$e->getMessage();
                    $this->logger->logConversionError($error, [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ]);
                    throw new RuntimeException($error);
                }
            } elseif (! in_array($this->mime, $this->getAcceptableMimes())) {
                // If not HEIC and not in the list of acceptable formats, throw an error
                $errorMessage = "Unsupported image format: {$this->mime}";
                $this->addError('image', $errorMessage);
                $this->logger->logConversionError($errorMessage);
                throw new RuntimeException($errorMessage);
            }

            return $imagePath;
        } catch (Exception $e) {
            $this->logger->logConversionError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            throw $e;
        }
    }

    public function process(): void
    {
        $this->processing = true;

        try {
            // Store the uploaded file and get its relative path, explicitly using the 'local' disk
            $relativePath = $this->image->store('temp');
            $this->imagePath = Storage::disk('local')->path($relativePath);

            $this->logger->logImageUpload($relativePath, $this->mime);

            // Determine MIME type based on extension
            $this->mime = $this->getMimeType($this->imagePath);

            $this->imagePath = $this->convert($this->imagePath);

            // Process the image
            $this->analyzeImage($this->imagePath);
        } catch (RuntimeException $e) {
            $this->logger->logProcessingState('failed', ['error' => $e->getMessage()]);
            $this->processing = false;
        }
    }

    public function cleanup($relativePath)
    {
        if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
            $this->logger->logCleanup($relativePath);
            Storage::disk('local')->delete($relativePath);
        }

        $this->image = null;
        $this->processing = false;
        $this->logger->logProcessingState('completed');
    }

    /**
     * @return string[]
     */
    public function getAcceptableMimes(): array
    {
        return [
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
            'application/pdf',
        ];
    }

    public function getMimeType($imagePath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE); // Open file info resource
        $mimeType = finfo_file($finfo, $imagePath);
        finfo_close($finfo);

        return $mimeType;
    }

    /**
     * Extract "kods" from a block of text.
     */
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

    protected function analyzeImage($imagePath)
    {
        $visionService = app(GoogleVisionService::class);

        $this->reset(['detectedText', 'detectedKods']);

        try {
            $relativePath = str_replace(Storage::disk('local')->path(''), '', $imagePath);

            $result = $visionService->detectText($relativePath, $this->mime);
            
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
                redirect()->to(config('app.url').'/'.$this->detectedKods[0]);
                return;
            }
            
            if (count($this->detectedKods) > 1) {
                $this->logger->logMultipleKods($this->detectedKods);
                dd('count more than 1');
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
}
