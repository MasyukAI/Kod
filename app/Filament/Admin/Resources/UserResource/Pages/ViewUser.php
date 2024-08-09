<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use STS\FilamentImpersonate\Pages\Actions\Impersonate;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    /*
    protected function getActions(): array
    {
        $user = Filament::auth()->user();
        if ($user === null) {
            throw new UnauthorizedException();
        }

        /*if (ImpersonateLink::allowed($user, $this->record)) {
            return array_merge([
                Action::make('impersonate')
                    ->button()
                    ->action(function () {
                        ImpersonateLink::impersonate($this->record);
                    }),
            ], parent::getActions());
        }

        return parent::getActions();
    }*/

    protected function getHeaderActions(): array
    {
        return [
            Impersonate::make()->record($this->getRecord()),
            Actions\EditAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['password'])) {
                        unset($data['password']);
                    }

                    return $data;
                }),
        ];
    }
}
