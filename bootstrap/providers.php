<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AppPanelProvider;
use App\Providers\Filament\DirectoryPanelProvider;
use App\Providers\Filament\HqPanelProvider;
use App\Providers\FilamentCompaniesServiceProvider;
use App\Providers\HorizonServiceProvider;
use SocialiteProviders\Manager\ServiceProvider;

return [
    AppServiceProvider::class,
    FilamentCompaniesServiceProvider::class,
    AppPanelProvider::class,
    DirectoryPanelProvider::class,
    HqPanelProvider::class,
    HorizonServiceProvider::class,
    ServiceProvider::class,
];
