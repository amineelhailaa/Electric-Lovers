<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('role:admin') or ->middleware('role:admin,operator')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Redirect to the user's appropriate dashboard
            return redirect()->route($this->getDashboardRoute($request->user()));
        }

        if (!$request->user()->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => __('auth.account_deactivated'),
            ]);
        }

        return $next($request);
    }

    private function getDashboardRoute(?object $user): string
    {
        if (!$user) {
            return 'login';
        }

        return match ($user->role) {
            'admin' => 'admin.dashboard',
            'operator' => 'operator.dashboard',
            'client' => 'client.dashboard',
            default => 'login',
        };
    }
}
