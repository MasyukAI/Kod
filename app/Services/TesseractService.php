<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use RuntimeException;
use Symfony\Component\Process\Process;

final class TesseractService
{
    /**
     * Detect text in an image by resource using Tesseract OCR.
     */
    public function detectText(string $imageResource): ?string
    {
        try {
            // Create a temporary file
            $tempImagePath = tempnam(sys_get_temp_dir(), 'tesseract_image');
            file_put_contents($tempImagePath, $imageResource);

            // Execute tesseract command
            $process = new Process(['tesseract', $tempImagePath, 'stdout']);
            $process->run();

            // Delete the temporary file
            unlink($tempImagePath);

            if (! $process->isSuccessful()) {
                $error = 'Detecting texts failed : '.$process->getErrorOutput();
                throw new RuntimeException($error);
            }

            $fullText = trim($process->getOutput());
            $this->logger->logDetectedText('tesseract', $imageResource, $fullText); // Log Tesseract result

            return empty($fullText) ? null : $fullText;
        } catch (Exception $e) {
            throw $e; // Rethrow or handle as needed
        }
    }
}
