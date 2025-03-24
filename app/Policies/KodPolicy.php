<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Kod;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

final class KodPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Kod $kod): bool
    {
        return $kod->owned();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasAnyRole(['system', 'super'])) {
            return true;
        }

        $regularKodsCount = $user->kods()
            ->where('is_test', false)
            ->where('is_premium', false)
            ->count();

        if ($regularKodsCount >= 2) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Kod $kod): bool
    {
        return $kod->owned();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Kod $kod): bool
    {
        return false;
    }

    public function deleteHubLogo(User $user, Kod $kod): bool
    {
        return $kod->owned();
    }

    public function deleteQrLogo(User $user, Kod $kod): bool
    {
        return $kod->owned();
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Kod $kod): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Kod $kod): bool
    {
        return false;
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Kod $kod): bool
    {
        return false;
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return true;
    }
}
