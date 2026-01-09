<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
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

        // Check if user is student (only student, not admin)
        if ($request->user()->role !== 'student') {
            abort(403, 'Non autorisé. Accès étudiant requis.');
        }

        return $next($request);
    }
}
