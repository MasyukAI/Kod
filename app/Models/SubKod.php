<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Parental\HasParent;

class SubKod extends Kod
{
    use HasFactory;
    use HasParent;

    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }
}
