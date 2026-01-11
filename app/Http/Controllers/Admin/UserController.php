<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\AuditLog;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Get the school ID for the current admin user.
     */
    private function getAdminSchoolId(): ?int
    {
        $user = auth()->user();
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            return $user->teacherProfile?->school_id;
        }
        return null;
    }

    /**
     * Check if the current user can manage the given user.
     */
    private function canManageUser(User $targetUser): bool
    {
        $currentUser = auth()->user();
        
        // Super admins can manage anyone
        if ($currentUser->role === User::ROLE_SUPER_ADMIN) {
            return true;
        }
        
        // School admins can only manage users in their school
        if ($currentUser->role === User::ROLE_SCHOOL_ADMIN) {
            $schoolId = $this->getAdminSchoolId();
            if (!$schoolId) {
                return false;
            }
            
            // Check if target user belongs to this school
            $targetSchoolId = $targetUser->teacherProfile?->school_id 
                ?? $targetUser->studentProfile?->school_id;
            
            return $targetSchoolId === $schoolId;
        }
        
        return false;
    }

    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = User::query();

        // School admins can only see users in their school
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $schoolId = $user->teacherProfile?->school_id;
            
            if ($schoolId) {
                $query->where(function ($q) use ($schoolId) {
                    // Get users with student profiles in this school
                    $q->whereHas('studentProfile', fn($sq) => $sq->where('school_id', $schoolId))
                      // Or users with teacher profiles in this school
                      ->orWhereHas('teacherProfile', fn($tq) => $tq->where('school_id', $schoolId));
                });
            }
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $currentUser = auth()->user();
        
        // School admins can only create users for their school
        if ($currentUser->role === User::ROLE_SCHOOL_ADMIN) {
            $schools = School::where('id', $this->getAdminSchoolId())->get();
            $roles = [
                User::ROLE_TEACHER => 'Teacher',
                User::ROLE_STUDENT => 'Student',
            ];
        } else {
            $schools = School::active()->get();
            $roles = [
                User::ROLE_SCHOOL_ADMIN => 'School Admin',
                User::ROLE_TEACHER => 'Teacher',
                User::ROLE_STUDENT => 'Student',
                User::ROLE_PARENT => 'Parent',
            ];
        }

        return view('admin.users.create', compact('schools', 'roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $currentUser = auth()->user();
        $isSchoolAdmin = $currentUser->role === User::ROLE_SCHOOL_ADMIN;
        
        // Restrict roles for school admins
        $allowedRoles = $isSchoolAdmin 
            ? 'teacher,student' 
            : 'super_admin,school_admin,teacher,student,parent';
        
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', "in:{$allowedRoles}"],
            'school_id' => ['required_unless:role,super_admin,parent', 'nullable', 'exists:schools,id'],
            'is_active' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        // School admins can only create users for their own school
        if ($isSchoolAdmin) {
            $adminSchoolId = $this->getAdminSchoolId();
            if (empty($validated['school_id']) || (int)$validated['school_id'] !== $adminSchoolId) {
                abort(403, 'You can only create users for your own school.');
            }
        }

        // Create user
        $user = User::create([
            'uuid' => Str::uuid(),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $request->has('is_active'),
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->fileUploadService->uploadAvatar($request->file('avatar'));
            $user->update(['avatar' => $avatarPath]);
        }

        // Create role-specific profile
        if (in_array($validated['role'], [User::ROLE_TEACHER, User::ROLE_SCHOOL_ADMIN]) && !empty($validated['school_id'])) {
            TeacherProfile::create([
                'user_id' => $user->id,
                'school_id' => $validated['school_id'],
            ]);
        } elseif ($validated['role'] === User::ROLE_STUDENT && !empty($validated['school_id'])) {
            StudentProfile::create([
                'user_id' => $user->id,
                'school_id' => $validated['school_id'],
            ]);
        }

        // Log the action
        AuditLog::log(AuditLog::ACTION_CREATE, auth()->id(), User::class, $user->id);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        // Check authorization
        if (!$this->canManageUser($user)) {
            abort(403, 'You do not have permission to view this user.');
        }

        $user->load(['studentProfile.school', 'teacherProfile.school']);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        // Check authorization
        if (!$this->canManageUser($user)) {
            abort(403, 'You do not have permission to edit this user.');
        }

        $currentUser = auth()->user();
        
        // School admins can only see their school
        if ($currentUser->role === User::ROLE_SCHOOL_ADMIN) {
            $schools = School::where('id', $this->getAdminSchoolId())->get();
            $roles = [
                User::ROLE_TEACHER => 'Teacher',
                User::ROLE_STUDENT => 'Student',
            ];
        } else {
            $schools = School::active()->get();
            $roles = [
                User::ROLE_SCHOOL_ADMIN => 'School Admin',
                User::ROLE_TEACHER => 'Teacher',
                User::ROLE_STUDENT => 'Student',
                User::ROLE_PARENT => 'Parent',
            ];
        }

        $user->load(['studentProfile', 'teacherProfile']);

        return view('admin.users.edit', compact('user', 'schools', 'roles'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        // Check authorization
        if (!$this->canManageUser($user)) {
            abort(403, 'You do not have permission to update this user.');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', Password::defaults()],
            'is_active' => ['boolean'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $updateData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                $this->fileUploadService->deleteFile($user->avatar, 'public');
            }
            $updateData['avatar'] = $this->fileUploadService->uploadAvatar($request->file('avatar'));
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Check authorization
        if (!$this->canManageUser($user)) {
            abort(403, 'You do not have permission to delete this user.');
        }

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting super admin
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Cannot delete super admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user)
    {
        // Check authorization
        if (!$this->canManageUser($user)) {
            abort(403, 'You do not have permission to modify this user.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$status} successfully.");
    }
}
