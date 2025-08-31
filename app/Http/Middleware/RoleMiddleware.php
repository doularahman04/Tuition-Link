<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        if ($role === 'student' && !$user->isStudent()) {
            abort(403, 'Access denied. Students only.');
        }
        
        if ($role === 'tutor' && !$user->isTutor()) {
            abort(403, 'Access denied. Tutors only.');
        }
        
        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Access denied. Administrators only.');
        }

        return $next($request);
    }
}
