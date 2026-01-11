<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements for the user.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Announcement::query()
            ->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });

        // Filter by target audience based on user role
        $query->where(function ($q) use ($user) {
            $q->where('target_audience', 'all');

            if ($user->hasRole('super_admin') || $user->hasRole('school_admin')) {
                $q->orWhere('target_audience', 'admins');
            }

            if ($user->hasRole('teacher')) {
                $q->orWhere('target_audience', 'teachers');
            }

            if ($user->hasRole('student')) {
                $q->orWhere('target_audience', 'students');
            }

            if ($user->hasRole('parent')) {
                $q->orWhere('target_audience', 'parents');
            }
        });

        // Filter by school if user belongs to one
        if ($user->school_id) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('school_id')
                    ->orWhere('school_id', $user->school_id);
            });
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $announcements = $query->with('author')
            ->orderByDesc('is_pinned')
            ->orderByDesc('priority')
            ->orderByDesc('published_at')
            ->paginate(15)
            ->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Display the specified announcement.
     */
    public function show(Announcement $announcement)
    {
        $user = request()->user();

        // Check if user can view this announcement
        if (!$this->canViewAnnouncement($user, $announcement)) {
            abort(404);
        }

        $announcement->load('author');

        return view('announcements.show', compact('announcement'));
    }

    /**
     * Get latest announcements for dashboard widget.
     */
    public function latest(Request $request)
    {
        $user = $request->user();

        $query = Announcement::query()
            ->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });

        // Apply same filters as index
        $query->where(function ($q) use ($user) {
            $q->where('target_audience', 'all');

            if ($user->hasRole('super_admin') || $user->hasRole('school_admin')) {
                $q->orWhere('target_audience', 'admins');
            }
            if ($user->hasRole('teacher')) {
                $q->orWhere('target_audience', 'teachers');
            }
            if ($user->hasRole('student')) {
                $q->orWhere('target_audience', 'students');
            }
            if ($user->hasRole('parent')) {
                $q->orWhere('target_audience', 'parents');
            }
        });

        if ($user->school_id) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('school_id')
                    ->orWhere('school_id', $user->school_id);
            });
        }

        $announcements = $query->with('author')
            ->orderByDesc('is_pinned')
            ->orderByDesc('priority')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return response()->json($announcements);
    }

    /**
     * Check if user can view the announcement.
     */
    protected function canViewAnnouncement($user, Announcement $announcement): bool
    {
        if (!$announcement->is_published) {
            return false;
        }

        if ($announcement->expires_at && $announcement->expires_at < now()) {
            return false;
        }

        // Check target audience
        $audience = $announcement->target_audience;
        if ($audience !== 'all') {
            $roleMap = [
                'admins' => ['super_admin', 'school_admin'],
                'teachers' => ['teacher'],
                'students' => ['student'],
                'parents' => ['parent'],
            ];

            if (!isset($roleMap[$audience])) {
                return false;
            }

            $hasRole = false;
            foreach ($roleMap[$audience] as $role) {
                if ($user->hasRole($role)) {
                    $hasRole = true;
                    break;
                }
            }

            if (!$hasRole) {
                return false;
            }
        }

        // Check school
        if ($announcement->school_id && $user->school_id !== $announcement->school_id) {
            return false;
        }

        return true;
    }
}
