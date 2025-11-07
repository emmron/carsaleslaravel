<?php

namespace App\Policies;

use App\Models\TelegramGroup;
use App\Models\User;

class TelegramGroupPolicy
{
    /**
     * Determine if the user can view any groups.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the group.
     */
    public function view(?User $user, TelegramGroup $group): bool
    {
        return true;
    }

    /**
     * Determine if the user can create groups.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the group.
     */
    public function update(User $user, TelegramGroup $group): bool
    {
        return $user->id === $group->user_id || $user->isAdmin();
    }

    /**
     * Determine if the user can delete the group.
     */
    public function delete(User $user, TelegramGroup $group): bool
    {
        return $user->id === $group->user_id || $user->isAdmin();
    }

    /**
     * Determine if the user can restore the group.
     */
    public function restore(User $user, TelegramGroup $group): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can permanently delete the group.
     */
    public function forceDelete(User $user, TelegramGroup $group): bool
    {
        return $user->isAdmin();
    }
}
