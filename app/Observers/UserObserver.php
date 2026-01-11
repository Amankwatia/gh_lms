<?php

namespace App\Observers;

use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\RoleMiddleware;
use App\Models\User;

/**
 * UserObserver - Handles cache invalidation when user data changes
 */
class UserObserver
{
    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // Clear caches if role or active status changed
        if ($user->isDirty(['role', 'is_active'])) {
            $this->clearUserCaches($user->id);
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $this->clearUserCaches($user->id);
    }

    /**
     * Clear all middleware caches for a user.
     */
    private function clearUserCaches(int $userId): void
    {
        RoleMiddleware::clearRoleCache($userId);
        EnsureActiveAccount::clearUserCache($userId);
    }
}
