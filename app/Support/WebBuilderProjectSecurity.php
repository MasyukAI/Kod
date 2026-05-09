<?php

declare(strict_types=1);

namespace App\Support;

use JsonException;

final class WebBuilderProjectSecurity
{
    /**
     * @var array<string, string>
     */
    public const array ALLOWED_IMAGE_MIME_TYPES = [
        'image/gif' => 'gif',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function sanitizeProjectData(mixed $projectData): mixed
    {
        if (is_string($projectData)) {
            $decodedProjectData = self::decodeProjectData($projectData);

            if ($decodedProjectData !== null) {
                return self::encodeProjectData(self::sanitizeProjectData($decodedProjectData));
            }

            return self::sanitizeString($projectData);
        }

        if (is_array($projectData)) {
            $sanitizedProjectData = [];

            foreach ($projectData as $key => $value) {
                $sanitizedProjectData[$key] = self::sanitizeProjectData($value);
            }

            return $sanitizedProjectData;
        }

        return $projectData;
    }

    public static function extensionForMime(string $mimeType): ?string
    {
        return self::ALLOWED_IMAGE_MIME_TYPES[$mimeType] ?? null;
    }

    private static function decodeProjectData(string $projectData): mixed
    {
        try {
            return json_decode($projectData, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }
    }

    private static function encodeProjectData(mixed $projectData): string
    {
        try {
            return json_encode($projectData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (JsonException) {
            return '{}';
        }
    }

    private static function sanitizeString(string $value): string
    {
        if ($value === '' || ! preg_match('/<|javascript\s*:|vbscript\s*:|data:text\/html|on[a-z0-9_-]+\s*=|@import|expression\s*\(|behavior\s*:/i', $value)) {
            return $value;
        }

        $sanitizedValue = preg_replace(
            [
                '/<\s*(script|iframe|object|embed|link|meta)\b[^>]*>.*?<\s*\/\s*\1\s*>/is',
                '/<\s*(script|iframe|object|embed|link|meta)\b[^>]*\/?\s*>/is',
                '/\son[a-z0-9_-]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i',
                '/\ssrcdoc\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i',
                '/\s(?:href|src|xlink:href|action|formaction|poster)\s*=\s*(["\'])\s*(?:javascript|vbscript|data:text\/html)[^"\']*\1/i',
                '/\s(?:href|src|xlink:href|action|formaction|poster)\s*=\s*(?:javascript|vbscript|data:text\/html)[^\s>]*/i',
                '/@import[^;]+;?/i',
                '/expression\s*\([^)]*\)/i',
                '/behavior\s*:[^;]+;?/i',
                '/url\s*\(\s*(["\'])?\s*(?:javascript|vbscript|data:text\/html)[^)]*\)/i',
            ],
            [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'url()',
            ],
            $value,
        );

        if (! is_string($sanitizedValue)) {
            return $value;
        }

        return str_ireplace(['javascript:', 'vbscript:'], '', $sanitizedValue);
    }
}
