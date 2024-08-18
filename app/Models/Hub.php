<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class Hub extends Pivot implements Sortable
{
    use SortableTrait;

    public $timestamps = false;

    protected $table = 'hubs';

    public function buildSortQuery(): Builder
    {
        return static::query()->where('kod_id', $this->kod_id);
    }
}
