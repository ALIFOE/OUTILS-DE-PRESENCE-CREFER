<?php

namespace App\Policies;

use App\Models\User;

/**
 * Generic Policy for models that follow standard admin/teacher/student access control.
 * This policy can be used for most models like Classroom, Cycle, Hour, StudentEvent, etc.
 */
class GeneralPolicy
{
    /**
     * Determine if the user can view the resource list.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view lists
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine if the user can view a resource.
     */
    public function view(User $user, $model): bool
    {
        // Admin and teachers can view resources
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine if the user can create a resource.
     */
    public function create(User $user): bool
    {
        // Only admin can create resources
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a resource.
     */
    public function update(User $user, $model): bool
    {
        // Only admin can update resources
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete a resource.
     */
    public function delete(User $user, $model): bool
    {
        // Only admin can delete resources
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can restore a resource.
     */
    public function restore(User $user, $model): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can permanently delete a resource.
     */
    public function forceDelete(User $user, $model): bool
    {
        return $user->role === 'admin';
    }
}
