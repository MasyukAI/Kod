<?php

namespace App\Livewire\Ocr;

use App\Services\GoogleVisionService;
use App\Services\OcrLoggerService;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Maestroerror\HeicToJpg;
use RuntimeException;
use Imagick;
use ImagickPixel;

final class DetectFromUrl extends Component
{
    private OcrLoggerService $logger;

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

    public function boot(OcrLoggerService $logger)
    {
        $this->logger = $logger;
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
        $this->logger->logProcessingState('started');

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
            $this->logger->logImageUpload($relativePath, $contentType);

            // Process the image
            $this->mime = $this->getMimeType($this->imagePath);
            $this->imagePath = $this->convert($this->imagePath);
            $this->analyzeImage($this->imagePath);

        } catch (Exception $e) {
            $this->logger->logProcessingState('failed', ['error' => $e->getMessage()]);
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
            $this->logger->logCleanup($relativePath);
            Storage::disk('local')->delete($relativePath);
        }

        $this->processing = false;
        $this->logger->logProcessingState('completed');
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
                $this->addError('imageUrl', $errorMessage);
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

    public function getMimeType($imagePath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $imagePath);
        finfo_close($finfo);

        return $mimeType;
    }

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
