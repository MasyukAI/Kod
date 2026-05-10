<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;
use Spatie\DeletedModels\Models\DeletedModel;

Schedule::command('cloudflare:reload')->daily();

Schedule::command('ip2location:download')->monthlyOn(1, '05:30');

// Schedule::command('model:prune', [
//    '--model' => [DeletedModel::class],
// ])->daily();

// Update expiry for non-premium and non-test kods
Schedule::command('kods:update-expiry')->daily();

Schedule::command('backup:clean')->daily()->at('01:00');
Schedule::command('backup:run --only-db')->hourly();
