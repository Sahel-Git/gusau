<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized access.');
        }

        $user = Auth::user();

        if ($user->role !== $role) {
            // Modern vendors have role 'user' and capability 'business'.
            // Allow them to access legacy 'vendor' routes to trigger redirects.
            if ($role === 'vendor' && $user->capabilities()->where('name', \App\Constants\CapabilityName::BUSINESS)->exists()) {
                return $next($request);
            }

            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
