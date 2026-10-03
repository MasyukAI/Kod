<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    // max 20MB; mime list mirrors OcrService (jpg/png/webp/gif/bmp/ico/heic/svg/RAW/pdf)
    public ?TemporaryUploadedFile $image = null;  // Bound to file input

    public bool $processing = false;

    public ?string $detectedText = null;

    public array $detectedKods = [];

    private OcrService $ocrService;

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->resetValidation();
        $this->processing = false;
        $this->detectedText = null;
        $this->detectedKods = [];
        $this->image = null;
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'image' => 'required|file|max:20480|mimetypes:'.implode(',', OcrService::ACCEPTABLE_MIMES),
        ];
    }

    public function startProcessing(): void
    {
        $this->validate();
        $this->process();
    }

    private function process(): void
    {
        $this->processing = true;

        try {
            $result = $this->ocrService->processImage($this->image);

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            $this->processing = false;

            if (count($this->detectedKods) > 0) {
                $this->dispatch('kod-detected', $this->detectedKods);
            }

        } catch (Throwable $e) {
            $this->addError('processing', $e->getMessage());
            $this->processing = false;
            $this->image = null;
        }
    }
}
