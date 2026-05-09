<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Action;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

final class ActionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Action $action): bool
    {
        return (bool) $action->kod?->owned();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Action $action): bool
    {
        return (bool) $action->kod?->owned();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Action $action): bool
    {
        return (bool) $action->kod?->owned();
    }
}
