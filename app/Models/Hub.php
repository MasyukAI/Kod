<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\DB;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class Hub extends Pivot implements Sortable
{
    use SortableTrait;

    public $timestamps = false;

    protected $table = 'hubs';

    public function save(array $options = [])
    {
        if ($this->exists) {
            return $this->updateExistingPivot();
        } else {
            return $this->insertNewPivot();
        }
    }

    protected function updateExistingPivot()
    {
        return DB::table($this->table)
            ->where('kod_id', $this->kod_id)
            ->where('sub_id', $this->sub_id)
            ->update(['order_column' => $this->order_column]);
    }

    protected function insertNewPivot()
    {
        return DB::table($this->table)->insert([
            'kod_id' => $this->kod_id,
            'sub_id' => $this->sub_id,
            'order_column' => $this->order_column,
        ]);
    }
}
