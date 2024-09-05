<?php

Schedule::command('cloudflare:reload')->daily();

Schedule::exec('bash '.base_path('scripts/download-ip2location-bin.sh'))->everyFourMinutes();
