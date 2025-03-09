<?php

declare(strict_types=1);

namespace App\Services;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

final class QrPathGenerator implements PathGenerator
{
    private const string SYSTEM_QR_LOGOS = 'qr-logos';
    private const string KOD_QR_LOGOS = 'kod-qr-logos';
    private const string HUB_QR_LOGOS = 'hub-qr-logos';

    public function getPath(Media $media): string
    {
        return $this->getBasePath($media).'/';
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media).'/conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getBasePath($media).'/responsive-images/';
    }

    private function getBasePath(Media $media): string
    {
        return match ($media->collection_name) {
            self::SYSTEM_QR_LOGOS => 'ui/qr-logos',
            self::KOD_QR_LOGOS => "kods/{$media->model_id}/kod-qr-logos",
            self::HUB_QR_LOGOS => "kods/{$media->model_id}/hub-qr-logos",
            default => $this->getDefaultPath($media),
        };
    }

    private function getDefaultPath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');
        return $prefix !== '' ? $prefix.'/'.$media->getKey() : $media->getKey();
    }
}
