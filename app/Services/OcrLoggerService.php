<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\OcrLog;
use Illuminate\Support\Facades\Auth;

final class OcrLoggerService
{
    /**
     * Log OCR detection results.
     */
    public function logOcrProcess(
        string $mimeType,
        ?string $detectedText = null,
        ?array $detectedKods = null,
        ?string $serviceName = null
    ): void {
        OcrLog::create([
            'user_id' => Auth::id() ?? null,
            'mime_type' => $mimeType,
            'text' => $detectedText,
            'kods' => $detectedKods ? json_encode($detectedKods) : null,
            'service' => $serviceName,
        ]);
    }
}
