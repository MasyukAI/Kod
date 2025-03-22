<?php

declare(strict_types=1);

namespace App\Auth\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Override;

final class CachedEloquentUserProvider extends EloquentUserProvider
{
    #[Override]
    public function retrieveById($identifier)
    {
        return cache()->remember(
            'user_'.$identifier,
            now()->addHours(2),
            fn () => parent::retrieveById($identifier)
        );
    }
}
