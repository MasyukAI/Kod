<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

final class ActionType extends Model implements Sortable
{
    use HasFactory;
    use SortableTrait;

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }
}
