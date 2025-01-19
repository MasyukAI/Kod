<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

final class KodPathGenerator implements PathGenerator
{
    private const SYSTEM_QR_LOGOS = 'system-qr-logos';
    private const HUB_LOGOS_LIGHT = 'hub-logos-light';
    private const HUB_LOGOS_DARK = 'hub-logos-dark';

    /*
     * Get the path for the given media, relative to the root storage path.
     */
    public function getPath(Media $media): string
    {
        return $this->getBasePath($media).'/';
    }

    /*
     * Get the path for responsive images of the given media, relative to the root storage path.
     */

    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media).'/conversions/';
    }

    /*
     * Get a unique base path for the given media.
     */

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getBasePath($media).'/responsive-images/';
    }

    /*
     * Get the path for conversions of the given media, relative to the root storage path.
     */

    private function getBasePath(Media $media): string
    {
        return match ($media->collection_name) {
            self::SYSTEM_QR_LOGOS => 'images/system-qr-logos',
            self::HUB_LOGOS_LIGHT, self::HUB_LOGOS_DARK => $this->getHubLogoPath($media),
            default => $this->getDefaultPath($media),
        };
    }

    private function getHubLogoPath(Media $media): string
    {
        $basePath = $media->collection_name;
        $country = $media->custom_properties['country'] ?? null;

        if ($country) {
            $basePath .= "/{$country}";
        }

        $basePath .= $this->getFileNameSubPath($media->file_name);

        return $basePath;
    }

    private function getFileNameSubPath(string $fileName): string
    {
        $isKodFile = Str::startsWith($fileName, 'kod') || Str::endsWith($fileName, 'kod');
        
        if ($isKodFile) {
            $position = Str::startsWith($fileName, 'kod') ? 3 : 0;
            return '/kod/' . Str::lower(Str::substr($fileName, $position, 1));
        }

        return '/' . Str::lower(Str::substr($fileName, 0, 1));
    }

    private function getDefaultPath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');

        return $prefix !== '' 
            ? $prefix . '/' . $media->getKey() 
            : $media->getKey();
    }
}
