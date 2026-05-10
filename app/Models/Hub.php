<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

final class Hub extends Pivot implements Sortable
{
    use HasUuids;
    use SortableTrait;

    protected $table = 'hubs';

    public function buildSortQuery(): Builder
    {
        return self::query()->where('kod_id', $this->kod_id);
    }
}
