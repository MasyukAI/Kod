<?php

declare(strict_types=1);

namespace App\Services;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

final class KodPathGenerator implements PathGenerator
{
    private const string SYSTEM_QR_LOGOS = 'qr-logos';

    private const string HUB_LOGOS_LIGHT = 'hub-logos-light';

    private const string HUB_LOGOS_DARK = 'hub-logos-dark';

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
            self::SYSTEM_QR_LOGOS => 'ui/qr-logos',
            self::HUB_LOGOS_LIGHT, self::HUB_LOGOS_DARK => $this->getHubLogoPath($media),
            default => $this->getDefaultPath($media),
        };
    }

    private function getHubLogoPath(Media $media): string
    {
        $kodId = $media->model_id;

        return "kods/{$kodId}/hub-logos";
    }

    private function getDefaultPath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');

        return $prefix !== '' ? $prefix.'/'.$media->getKey() : $media->getKey();
    }
}
