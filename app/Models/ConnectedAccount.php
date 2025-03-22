<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Wallo\FilamentCompanies\ConnectedAccount as SocialiteConnectedAccount;
use Wallo\FilamentCompanies\Events\ConnectedAccountCreated;
use Wallo\FilamentCompanies\Events\ConnectedAccountDeleted;
use Wallo\FilamentCompanies\Events\ConnectedAccountUpdated;

final class ConnectedAccount extends SocialiteConnectedAccount implements AuditableContract
{
    use Auditable;
    use HasTimestamps;
    use HasUlids;

    /**
     * The event map for the model.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => ConnectedAccountCreated::class,
        'updated' => ConnectedAccountUpdated::class,
        'deleted' => ConnectedAccountDeleted::class,
    ];
}
