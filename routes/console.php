<?php

declare(strict_types=1);

use Spatie\DeletedModels\Models\DeletedModel;

Schedule::command('cloudflare:reload')->daily();

Schedule::command('ip2location:download')->monthlyOn(1, '05:30');

// Schedule::command('model:prune', [
//    '--model' => [DeletedModel::class],
// ])->daily();
