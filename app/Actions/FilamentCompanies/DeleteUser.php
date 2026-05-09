<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;
use Wallo\FilamentCompanies\Contracts\DeletesCompanies;
use Wallo\FilamentCompanies\Contracts\DeletesUsers;

final readonly class DeleteUser implements DeletesUsers
{
    /**
     * Create a new action instance.
     */
    public function __construct(
        /**
         * The company deleter implementation.
         */
        private DeletesCompanies $deletesCompanies
    ) {}

    /**
     * Delete the given user.
     *
     * @throws Throwable
     */
    public function delete(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $this->deleteCompanies($user);
            $user->deleteProfilePhoto();
            $user->connectedAccounts->each(static fn ($account) => $account->delete());
            $user->tokens->each(static fn ($token) => $token->delete());
            $user->delete();
        });
    }

    /**
     * Delete the companies and company associations attached to the user.
     */
    private function deleteCompanies(User $user): void
    {
        $user->companies()->detach();

        $user->ownedCompanies->each(function ($company): void {
            if ($company instanceof Company) {
                $this->deletesCompanies->delete($company);
            }
        });
    }
}
