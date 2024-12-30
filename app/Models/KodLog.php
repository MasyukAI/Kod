<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

final class KodLog extends Model
{
    use HasUlids;

    /** @use HasFactory<\Database\Factories\KodAccessFactory> */
    //    use HasFactory;

    protected $casts = [
        'location_data' => 'array',
        'accessed_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    public function kod()
    {
        return $this->belongsTo(Kod::class);
    }

    public function totalAccesses()
    {
        return $this->accessLogs()->count();
    }

    public function accessesOverTime()
    {
        return $this->accessLogs()
            ->selectRaw('DATE(accessed_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function accessMethodsDistribution()
    {
        return $this->accessLogs()
            ->select('access_method', DB::raw('COUNT(*) as count'))
            ->groupBy('access_method')
            ->get();
    }

    //    public function session()
    //    {
    //        return $this->belongsTo(KodAccessSession::class, 'session_id');
    //    }

    //    public function topAffiliates()
    //    {
    //        return $this->accessLogs()
    //            ->select('affiliate_id', DB::raw('COUNT(*) as count'))
    //            ->whereNotNull('affiliate_id')
    //            ->groupBy('affiliate_id')
    //            ->orderByDesc('count')
    //            ->with('affiliate')
    //            ->get();
    //    }

    // $totalValidAccesses = $kod->accessLogs()->where('is_valid', true)->count();

    // $totalInvalidAttempts = $kod->accessLogs()->where('is_valid', false)->count();dd

    //    public function affiliate()
    //    {
    //        return $this->belongsTo(Affiliate::class);
    //    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
