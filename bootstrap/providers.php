<?php

declare(strict_types=1);

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\FilamentCompaniesServiceProvider::class,
    App\Providers\Filament\AppPanelProvider::class,
    App\Providers\Filament\DirectoryPanelProvider::class,
    App\Providers\Filament\HqPanelProvider::class,
    App\Providers\HorizonServiceProvider::class,
    SocialiteProviders\Manager\ServiceProvider::class,
];
