<?php

namespace App\Http\Middleware;

use App\Contracts\WorkspaceResolverInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CapabilityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $capability
     */
    public function handle(Request $request, Closure $next, string $capability): Response
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        if (!$user->hasCapability($capability)) {
            abort(403, "You do not have the required '{$capability}' capability to access this workspace.");
        }

        // Set the active workspace state for the UI
        app(WorkspaceResolverInterface::class)->setActiveWorkspace($capability);

        return $next($request);
    }
}
