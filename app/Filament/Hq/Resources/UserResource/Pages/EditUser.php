<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\UserResource\Pages;

use App\Filament\Hq\Resources\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    #[Override]
    protected function getActions(): array
    {
        if (! class_exists('STS\\FilamentImpersonate\\Pages\\Actions\\Impersonate')) {
            return [];
        }

        $impersonateAction = 'STS\\FilamentImpersonate\\Pages\\Actions\\Impersonate';

        return [
            call_user_func([$impersonateAction, 'make'])->record($this->getRecord()),
        ];
    }
}
