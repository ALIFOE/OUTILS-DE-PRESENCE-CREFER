<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Profile;

class ProfilePolicy
{
    /**
     * Determine if the user can view the profile list.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view all profiles
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine if the user can view a profile.
     */
    public function view(User $user, Profile $profile): bool
    {
        // Admin can view any profile
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can view profiles (all students)
        if ($user->role === 'teacher') {
            return true;
        }

        // Students can only view their own profile
        if ($user->role === 'student') {
            // Check if the user owns this profile
            return $user->id === $profile->user_id;
        }

        return false;
    }

    /**
     * Determine if the user can create a profile.
     */
    public function create(User $user): bool
    {
        // Only admin can create profiles
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a profile.
     */
    public function update(User $user, Profile $profile): bool
    {
        // Admin can update any profile
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can update profiles (except their own profile operations)
        if ($user->role === 'teacher') {
            return true;
        }

        // Students can only update their own profile
        if ($user->role === 'student') {
            return $user->id === $profile->user_id;
        }

        return false;
    }

    /**
     * Determine if the user can delete a profile.
     */
    public function delete(User $user, Profile $profile): bool
    {
        // Only admin can delete profiles
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can restore a profile.
     */
    public function restore(User $user, Profile $profile): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can permanently delete a profile.
     */
    public function forceDelete(User $user, Profile $profile): bool
    {
        return $user->role === 'admin';
    }
}
