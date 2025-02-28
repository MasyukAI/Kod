<?php

declare(strict_types=1);

use Spatie\DeletedModels\Models\DeletedModel;

Schedule::command('cloudflare:reload')->daily();

//Schedule::exec('bash '.base_path('script/download-ip2location-bin.sh'))->monthlyOn(1, '05:30');

Schedule::command('model:prune', [
    '--model' => [DeletedModel::class],
])->daily();
