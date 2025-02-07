<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Log;

final class OcrLoggerService
{
    private const CHANNEL = 'ocr';

    public function logImageUpload(string $relativePath, string $mime): void
    {
        Log::channel(self::CHANNEL)->info('Image uploaded', [
            'path' => $relativePath,
            'mime' => $mime,
        ]);
    }

    public function logConversionStart(string $imagePath, string $mime): void
    {
        Log::channel(self::CHANNEL)->info('Starting image conversion', [
            'path' => $imagePath,
            'mime' => $mime,
        ]);
    }

    public function logConversionComplete(string $imagePath): void
    {
        Log::channel(self::CHANNEL)->info('Image conversion completed', [
            'path' => $imagePath,
        ]);
    }

    public function logConversionError(string $message, array $context = []): void
    {
        Log::channel(self::CHANNEL)->error('Image conversion failed: ' . $message, $context);
    }

    public function logOcrStart(string $relativePath): void
    {
        Log::channel(self::CHANNEL)->info('Starting OCR detection', [
            'path' => $relativePath,
        ]);
    }

    public function logOcrComplete(string $relativePath, ?string $fullText): void
    {
        Log::channel(self::CHANNEL)->info('OCR detection completed', [
            'path' => $relativePath,
            'text_length' => strlen($fullText ?? ''),
            'has_text' => !empty($fullText),
        ]);
    }

    public function logOcrError(string $message, array $context = []): void
    {
        Log::channel(self::CHANNEL)->error('OCR detection failed: ' . $message, $context);
    }

    public function logKodExtraction(array $kods): void
    {
        Log::channel(self::CHANNEL)->info('Extracted kods from text', [
            'count' => count($kods),
            'kods' => $kods,
        ]);
    }

    public function logKodExtractionFailure(string $text): void
    {
        Log::channel(self::CHANNEL)->warning('No kods extracted from text', [
            'text_length' => strlen($text ?? ''),
            'text_preview' => substr($text ?? '', 0, 100),
        ]);
    }

    public function logRedirect(string $kod): void
    {
        Log::channel(self::CHANNEL)->info('Redirecting to kod', [
            'kod' => $kod,
        ]);
    }

    public function logMultipleKods(array $kods): void
    {
        Log::channel(self::CHANNEL)->warning('Multiple kods detected', [
            'count' => count($kods),
            'kods' => $kods,
        ]);
    }

    public function logProcessingState(string $state, array $context = []): void
    {
        Log::channel(self::CHANNEL)->info('Processing state changed', [
            'state' => $state,
            ...$context,
        ]);
    }

    public function logCleanup(string $relativePath): void
    {
        Log::channel(self::CHANNEL)->info('Cleaning up temporary files', [
            'path' => $relativePath,
        ]);
    }
}