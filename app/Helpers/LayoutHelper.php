<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class LayoutHelper
{
    /**
     * Get the appropriate layout based on the authenticated user's role
     */
    public static function getLayout()
    {
        if (!Auth::check()) {
            return 'layouts.app';
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return 'layouts.admin';
        }

        if ($user->isTeacher()) {
            return 'layouts.teacher';
        }

        if ($user->isStudent()) {
            return 'layouts.student';
        }

        return 'layouts.app';
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin()
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * Check if user is teacher
     */
    public static function isTeacher()
    {
        return Auth::check() && Auth::user()->isTeacher();
    }

    /**
     * Check if user is student
     */
    public static function isStudent()
    {
        return Auth::check() && Auth::user()->isStudent();
    }
}
