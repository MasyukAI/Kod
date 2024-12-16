<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\UserResource\Pages;

use App\Filament\Hq\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
