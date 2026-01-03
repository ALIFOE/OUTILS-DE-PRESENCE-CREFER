<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Course;

class CoursePolicy
{
    /**
     * Determine if the user can view the course list.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view courses
        return true;
    }

    /**
     * Determine if the user can view a course.
     */
    public function view(User $user, Course $course): bool
    {
        // All authenticated users can view a course
        return true;
    }

    /**
     * Determine if the user can create a course.
     */
    public function create(User $user): bool
    {
        // Only admin can create courses
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a course.
     */
    public function update(User $user, Course $course): bool
    {
        // Admin can update any course
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can update courses they're assigned to
        if ($user->role === 'teacher') {
            // Check if teacher teaches this course
            return $course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can delete a course.
     */
    public function delete(User $user, Course $course): bool
    {
        // Only admin can delete courses
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can restore a course.
     */
    public function restore(User $user, Course $course): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can permanently delete a course.
     */
    public function forceDelete(User $user, Course $course): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can manage course sessions.
     */
    public function manageSessions(User $user, Course $course): bool
    {
        // Admin can manage sessions
        if ($user->role === 'admin') {
            return true;
        }

        // Teachers can manage their courses' sessions
        if ($user->role === 'teacher') {
            return $course->teachers()->where('user_id', $user->id)->exists();
        }

        return false;
    }
}
