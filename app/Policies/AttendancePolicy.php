<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;

class AttendancePolicy
{
    /**
     * Determine if the user can view the attendance list.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view attendance
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine if the user can view an attendance record.
     */
    public function view(User $user, Attendance $attendance): bool
    {
        // Admin can view any attendance
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can view attendance for their courses
        if ($user->role === 'teacher') {
            return $attendance->course->teachers()->where('user_id', $user->id)->exists();
        }

        // Students can view their own attendance
        if ($user->role === 'student') {
            return $attendance->profile_id === $user->profile->id ?? false;
        }

        return false;
    }

    /**
     * Determine if the user can create an attendance record.
     */
    public function create(User $user): bool
    {
        // Admin and teachers can create attendance
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine if the user can update an attendance record.
     */
    public function update(User $user, Attendance $attendance): bool
    {
        // Admin can update any attendance
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can update attendance for their courses
        if ($user->role === 'teacher') {
            return $attendance->course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can delete an attendance record.
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        // Admin can delete any attendance
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can delete attendance for their courses
        if ($user->role === 'teacher') {
            return $attendance->course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }
}
