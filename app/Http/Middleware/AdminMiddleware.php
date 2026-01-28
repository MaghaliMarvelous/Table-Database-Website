<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check() || Auth::user() === null) {
            return redirect()->route('login');
        }

        // Verify user still has admin role
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            // Force logout if user doesn't have proper role
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        }

        return $next($request);
    }
}
