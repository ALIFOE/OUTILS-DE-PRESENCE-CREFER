<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ClassSession;

class ClassSessionPolicy
{
    /**
     * Determine if the user can view the session list.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view sessions
        return true;
    }

    /**
     * Determine if the user can view a session.
     */
    public function view(User $user, ClassSession $session): bool
    {
        // All authenticated users can view a session
        return true;
    }

    /**
     * Determine if the user can create a session.
     */
    public function create(User $user): bool
    {
        // Admin can create sessions
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can create sessions for their courses
        return $user->role === 'teacher';
    }

    /**
     * Determine if the user can update a session.
     */
    public function update(User $user, ClassSession $session): bool
    {
        // Admin can update any session
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can update their own sessions
        if ($user->role === 'teacher') {
            return $session->course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can delete a session.
     */
    public function delete(User $user, ClassSession $session): bool
    {
        // Admin can delete any session
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can delete their own sessions
        if ($user->role === 'teacher') {
            return $session->course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can manage attendance for a session.
     */
    public function manageAttendance(User $user, ClassSession $session): bool
    {
        // Admin can manage attendance
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can manage attendance for their courses
        if ($user->role === 'teacher') {
            return $session->course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }
}
