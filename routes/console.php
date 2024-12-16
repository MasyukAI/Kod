<?php

declare(strict_types=1);

Schedule::command('cloudflare:reload')->daily();

Schedule::exec('bash '.base_path('script/download-ip2location-bin.sh'))->monthlyOn(1, '05:30');
