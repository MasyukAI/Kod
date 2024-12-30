<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

final class Media extends \Spatie\MediaLibrary\MediaCollections\Models\Media
{
    use HasUlids;
}
