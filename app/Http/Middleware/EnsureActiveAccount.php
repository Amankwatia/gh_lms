<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureActiveAccount - Checks if the user's account is active
 * Optimized with caching to reduce database queries
 */
class EnsureActiveAccount
{
    /**
     * Cache TTL for active status (2 minutes - shorter for security)
     */
    private const CACHE_TTL = 120;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Early return if no user
        if (!$user) {
            return $next($request);
        }

        // Check cached active status
        if (!$this->isUserActive($user)) {
            return $this->handleInactiveUser($request);
        }

        return $next($request);
    }

    /**
     * Check if user is active with caching.
     */
    private function isUserActive($user): bool
    {
        return Cache::remember(
            "user_active_{$user->id}",
            self::CACHE_TTL,
            fn() => (bool) $user->is_active
        );
    }

    /**
     * Handle inactive user logout and redirect.
     */
    private function handleInactiveUser(Request $request): Response
    {
        $userId = $request->user()->id;
        
        // Clear all user caches
        self::clearUserCache($userId);
        
        // Logout and invalidate session
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your account has been deactivated.'
            ], 403);
        }

        return redirect()->route('login')
            ->withErrors(['email' => 'Your account has been deactivated. Please contact the administrator.']);
    }

    /**
     * Clear all caches for a user (call after status changes).
     */
    public static function clearUserCache(int $userId): void
    {
        Cache::forget("user_active_{$userId}");
        Cache::forget("user_role_{$userId}");
    }
}
