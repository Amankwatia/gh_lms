<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Get the school for the current user based on their role.
     */
    private function getSchoolForUser()
    {
        $user = Auth::user();
        
        if ($user->hasRole('super_admin')) {
            return null; // Super admin can see all
        }
        
        // School admin or teacher - get school from their profile
        if ($user->teacherProfile && $user->teacherProfile->school_id) {
            return School::find($user->teacherProfile->school_id);
        }
        
        return null;
    }

    /**
     * Check if user can access an announcement.
     */
    private function canAccessAnnouncement(Announcement $announcement): bool
    {
        $user = Auth::user();
        
        if ($user->hasRole('super_admin')) {
            return true;
        }
        
        // School admins can access their school's announcements and global ones
        if ($user->teacherProfile && $user->teacherProfile->school_id) {
            return $announcement->school_id === null || 
                   $announcement->school_id === $user->teacherProfile->school_id;
        }
        
        return false;
    }

    /**
     * Display a listing of announcements.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $school = $this->getSchoolForUser();
        
        $query = Announcement::with(['school', 'author']);
        
        // Filter by school access
        if (!$user->hasRole('super_admin')) {
            if ($school) {
                $query->where(function($q) use ($school) {
                    $q->whereNull('school_id')
                      ->orWhere('school_id', $school->id);
                });
            } else {
                $query->whereNull('school_id');
            }
        }
        
        // Apply filters
        if ($request->filled('school_id') && $user->hasRole('super_admin')) {
            $query->where('school_id', $request->school_id);
        }
        
        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            } elseif ($request->status === 'pinned') {
                $query->where('is_pinned', true);
            }
        }
        
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        
        if ($request->filled('target_audience')) {
            $query->where('target_audience', $request->target_audience);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $announcements = $query->orderBy('is_pinned', 'desc')
                               ->orderBy('created_at', 'desc')
                               ->paginate(15)
                               ->withQueryString();
        
        // Get schools for filter dropdown (super admin only)
        $schools = $user->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        
        return view('admin.announcements.index', compact('announcements', 'schools', 'school'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        $user = Auth::user();
        $school = $this->getSchoolForUser();
        
        // Get schools for dropdown (super admin only)
        $schools = $user->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        
        return view('admin.announcements.create', compact('schools', 'school'));
    }

    /**
     * Store a newly created announcement.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $school = $this->getSchoolForUser();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|in:all,admins,teachers,students,parents',
            'school_id' => 'nullable|exists:schools,id',
            'is_published' => 'boolean',
            'is_pinned' => 'boolean',
            'expires_at' => 'nullable|date|after:today',
        ]);
        
        // Handle school_id based on role
        if (!$user->hasRole('super_admin')) {
            // Non-super admins can only create for their school
            $validated['school_id'] = $school ? $school->id : null;
        }
        
        $validated['author_id'] = $user->id;
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_pinned'] = $request->boolean('is_pinned');
        
        if ($validated['is_published']) {
            $validated['published_at'] = now();
        }
        
        Announcement::create($validated);
        
        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    /**
     * Display the specified announcement.
     */
    public function show(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->load(['school', 'author']);
        
        return view('admin.announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $user = Auth::user();
        $school = $this->getSchoolForUser();
        $schools = $user->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        
        return view('admin.announcements.edit', compact('announcement', 'schools', 'school'));
    }

    /**
     * Update the specified announcement.
     */
    public function update(Request $request, Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $user = Auth::user();
        $school = $this->getSchoolForUser();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|in:all,admins,teachers,students,parents',
            'school_id' => 'nullable|exists:schools,id',
            'is_published' => 'boolean',
            'is_pinned' => 'boolean',
            'expires_at' => 'nullable|date|after:today',
        ]);
        
        // Handle school_id based on role
        if (!$user->hasRole('super_admin')) {
            $validated['school_id'] = $school ? $school->id : null;
        }
        
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_pinned'] = $request->boolean('is_pinned');
        
        // Set published_at if being published for the first time
        if ($validated['is_published'] && !$announcement->is_published) {
            $validated['published_at'] = now();
        }
        
        $announcement->update($validated);
        
        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Remove the specified announcement.
     */
    public function destroy(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->delete();
        
        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    /**
     * Publish an announcement.
     */
    public function publish(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Announcement published successfully.');
    }

    /**
     * Unpublish an announcement.
     */
    public function unpublish(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->update([
            'is_published' => false,
        ]);
        
        return redirect()->back()->with('success', 'Announcement unpublished successfully.');
    }

    /**
     * Pin an announcement.
     */
    public function pin(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->update(['is_pinned' => true]);
        
        return redirect()->back()->with('success', 'Announcement pinned successfully.');
    }

    /**
     * Unpin an announcement.
     */
    public function unpin(Announcement $announcement)
    {
        if (!$this->canAccessAnnouncement($announcement)) {
            abort(403, 'You do not have access to this announcement.');
        }
        
        $announcement->update(['is_pinned' => false]);
        
        return redirect()->back()->with('success', 'Announcement unpinned successfully.');
    }
}
