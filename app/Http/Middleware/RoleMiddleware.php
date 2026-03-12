<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role->name;

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Redirect based on role
        if ($userRole === 'ADMIN') {
            return redirect()->route('admin.dashboard');
        } elseif ($userRole === 'IT_SUPPORT') {
            return redirect()->route('support.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
}
