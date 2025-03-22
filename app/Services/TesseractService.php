<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\Process\Process;

final class TesseractService
{
    public function detectText(string $imagePath, string $mime): ?string
    {
        Log::debug('TesseractService.php: detectText method called', [
            'imagePath' => $imagePath,
            'mime' => $mime,
        ]);

        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            Log::debug('TesseractService.php: Unsupported MIME type', ['mime' => $mime]);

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

            Log::debug('TesseractService.php: Starting Tesseract process', [
                'command' => $process->getCommandLine(),
                'arguments' => [
                    'oem' => '1 (LSTM only)',
                    'language' => 'eng+msa',
                    'psm' => '3 (Fully automatic page segmentation)',
                ],
            ]);

            $process->run();

            if (! $process->isSuccessful()) {
                $errorOutput = $process->getErrorOutput();
                Log::error('TesseractService.php: Tesseract process failed', [
                    'error' => $errorOutput,
                    'exit_code' => $process->getExitCode(),
                ]);
                throw new RuntimeException($errorOutput);
            }

            $fullText = mb_trim($process->getOutput());

            Log::debug('TesseractService.php: Tesseract process completed', [
                'text_found' => $fullText !== '' && $fullText !== '0',
                'text_length' => mb_strlen($fullText),
                'exit_code' => $process->getExitCode(),
            ]);

            return $fullText === '' || $fullText === '0' ? null : $fullText;
        } catch (Exception $e) {
            Log::error('TesseractService.php: Exception in detectText', [
                'exception' => $e->getMessage(),
                'imagePath' => $imagePath,
                'mime' => $mime,
            ]);
            throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @return string[]
     */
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
