<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use RuntimeException;
use Symfony\Component\Process\Process;

final class TesseractService
{
    public function detectText(string $imagePath, string $mime): ?string
    {
        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            return null;
        }

        try {
            $process = new Process([
                'tesseract',
                $imagePath,
                'stdout',
                '--oem',
                '1', // LSTM only
                '-l',
                'eng+msa', // English language
                '--psm',
                '3', // Fully automatic page segmentation, but no OSD (default)
            ]);

            $process->run();

            if (! $process->isSuccessful()) {
                throw new RuntimeException($process->getErrorOutput());
            }

            $fullText = trim($process->getOutput());

            return empty($fullText) ? null : $fullText;
        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage());
        }
    }

    public function getAcceptableMimes(): array
    {
        return [
            'image/jpg',
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/heic',
            'image/heif',
            'image/svg+xml',
            'image/tiff',
            'image/x-tiff',
            'image/bmp',
            'image/x-ms-bmp',
        ];
    }
}
