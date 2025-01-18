<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

final class KodPathGenerator implements PathGenerator
{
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
        if ($media->collection_name === 'system-qr-logos') {
            return 'images/system-qr-logos';
        }

        if ($media->collection_name === 'hub-logos-light') {
            $country = $media->custom_properties['country'] ?? null;

            $basePath = $media->collection_name;

            if ($media->custom_properties['country']) {
                $basePath .= '/'.$country;
            }

            if (Str::startsWith($media->file_name, 'kod') || Str::endsWith($media->file_name, 'kod')) {
                $position = Str::startsWith($media->file_name, 'kod') ? 3 : 0;
                $basePath .= '/kod/'.Str::lower(Str::substr($media->file_name, $position, 1));
            } else {
                $basePath .= '/'.Str::lower(Str::substr($media->file_name, 0, 1));
            }

            return $basePath;
        }

        if ($media->collection_name === 'hub-logos-dark') {
            $country = $media->custom_properties['country'] ?? null;

            $basePath = $media->collection_name;

            if ($media->custom_properties['country']) {
                $basePath .= '/'.$country;
            }

            if (Str::startsWith($media->file_name, 'kod') || Str::endsWith($media->file_name, 'kod')) {
                $position = Str::startsWith($media->file_name, 'kod') ? 3 : 0;
                $basePath .= '/kod/'.Str::lower(Str::substr($media->file_name, $position, 1));
            } else {
                $basePath .= '/'.Str::lower(Str::substr($media->file_name, 0, 1));
            }

            return $basePath;
        }

        $prefix = config('media-library.prefix', '');

        if ($prefix !== '') {
            return $prefix.'/'.$media->getKey();
        }

        return $media->getKey();
    }
}
