<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return redirect('login');
        }

        // Check if user is admin or teacher
        if (!in_array($request->user()->role, ['admin', 'teacher'])) {
            abort(403, 'Unauthorized. Teacher access required.');
        }

        return $next($request);
    }
}
