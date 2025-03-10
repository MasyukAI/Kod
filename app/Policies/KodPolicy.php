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
        return true;

        if ($user->hasRole('super') || $user->hasRole('admin')) {
            return true;
        }

        // While in development, allow users to create up to 10 kods
        return $user->kods()->count() < 3;

        //        return $user->kods()->count() < 2;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Kod $kod): bool
    {
        if ($user->hasRole('super') || $user->hasRole('admin')) {
            return true;
        }

        return $kod->owned();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Kod $kod): bool
    {
        return $user->can('delete_kod');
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
        return $user->can('delete_any_kod');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Kod $kod): bool
    {
        return $user->can('force_delete_kod');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_kod');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Kod $kod): bool
    {
        return $user->can('restore_kod');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_kod');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Kod $kod): bool
    {
        return $user->can('replicate_kod');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return true;
    }
}
