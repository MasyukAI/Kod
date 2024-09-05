<?php

Schedule::command('cloudflare:reload')->daily();

Schedule::exec('bash '.base_path('script/download-ip2location-bin.sh'))->monthlyOn(1, '05:30');
