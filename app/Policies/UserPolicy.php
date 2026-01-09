<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can view the user list.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can view a specific user.
     */
    public function view(User $user, User $model): bool
    {
        // Admin can view any user
        if ($user->role === 'admin') {
            return true;
        }

        // User can view their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine if the user can create a user.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a user.
     */
    public function update(User $user, User $model): bool
    {
        // Admin can update any user
        if ($user->role === 'admin') {
            return true;
        }

        // Users can only update their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine if the user can delete a user.
     */
    public function delete(User $user, User $model): bool
    {
        // Only admin can delete users
        if ($user->role === 'admin') {
            // Admin cannot delete themselves
            return $user->id !== $model->id;
        }

        return false;
    }

    /**
     * Determine if the user can restore a user.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can permanently delete a user.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->role === 'admin' && $user->id !== $model->id;
    }

    /**
     * Determine if the user can manage other users (admins and teachers).
     */
    public function manage(User $user): bool
    {
        return $user->role === 'admin';
    }
}
