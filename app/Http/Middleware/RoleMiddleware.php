<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware - Restricts access based on user roles
 * Optimized with caching and early returns
 */
class RoleMiddleware
{
    /**
     * Cache TTL for role checks (5 minutes)
     */
    private const CACHE_TTL = 300;

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Allowed roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Early return if not authenticated
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('login'));
        }

        // Use cached role check for better performance
        $userRole = $this->getCachedRole($user);

        // Check if user's role is in allowed roles using isset for O(1) lookup
        $allowedRoles = array_flip($roles);
        
        if (!isset($allowedRoles[$userRole])) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Forbidden.'], 403)
                : abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }

    /**
     * Get cached user role to avoid repeated DB queries.
     */
    private function getCachedRole($user): string
    {
        return Cache::remember(
            "user_role_{$user->id}",
            self::CACHE_TTL,
            fn() => $user->role
        );
    }

    /**
     * Clear role cache for a user (call after role changes).
     */
    public static function clearRoleCache(int $userId): void
    {
        Cache::forget("user_role_{$userId}");
    }
}
