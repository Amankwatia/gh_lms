<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Get the school for the current user.
     */
    private function getSchoolForUser(): ?School
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            return $user->teacherProfile?->school;
        }
        
        return null;
    }

    /**
     * Display a listing of subjects.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            // Super admin sees all subjects - global subjects only
            $query = Subject::whereNull('school_id');
            
            if ($request->filled('type')) {
                if ($request->type === 'core') {
                    $query->core();
                } else {
                    $query->elective();
                }
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            }

            $subjects = $query->orderBy('name')->paginate(20)->withQueryString();
            
            return view('admin.subjects.index', compact('subjects'));
        } else {
            // School admin sees their school's subjects
            $school = $this->getSchoolForUser();
            if (!$school) {
                abort(403, 'You are not associated with any school.');
            }
            
            $query = Subject::where(function($q) use ($school) {
                $q->whereNull('school_id')
                  ->orWhere('school_id', $school->id);
            });
            
            if ($request->filled('type')) {
                if ($request->type === 'core') {
                    $query->core();
                } else {
                    $query->elective();
                }
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            }

            $subjects = $query->orderBy('name')->paginate(20)->withQueryString();
            
            return view('admin.subjects.index', compact('school', 'subjects'));
        }
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create()
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            $schools = School::active()->get();
        } else {
            $school = $this->getSchoolForUser();
            if (!$school) {
                abort(403, 'You are not associated with any school.');
            }
            $schools = collect([$school]);
        }
        
        $coreSubjects = Subject::CORE_SUBJECTS ?? [];

        return view('admin.subjects.create', compact('schools', 'coreSubjects'));
    }

    /**
     * Store a newly created subject.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'school_id' => ['nullable', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'credit_hours' => ['required', 'integer', 'min:1', 'max:10'],
            'is_elective' => ['boolean'],
        ]);

        // Verify school access for school admins
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $allowedSchoolId = $this->getSchoolForUser()?->id;
            if (!empty($validated['school_id']) && (int)$validated['school_id'] !== $allowedSchoolId) {
                abort(403, 'You can only create subjects for your own school.');
            }
            $validated['school_id'] = $allowedSchoolId;
        }

        Subject::create([
            'school_id' => $validated['school_id'] ?? null,
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'credit_hours' => $validated['credit_hours'],
            'is_elective' => $request->boolean('is_elective'),
            'is_active' => true,
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    /**
     * Display the specified subject.
     */
    public function show(Subject $subject)
    {
        if (!$this->canAccessSubject($subject)) {
            abort(403, 'You do not have permission to view this subject.');
        }

        $subject->load(['classSubjects.schoolClass', 'classSubjects.teacher.user']);

        return view('admin.subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified subject.
     */
    public function edit(Subject $subject)
    {
        if (!$this->canAccessSubject($subject)) {
            abort(403, 'You do not have permission to edit this subject.');
        }

        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Update the specified subject.
     */
    public function update(Request $request, Subject $subject)
    {
        if (!$this->canAccessSubject($subject)) {
            abort(403, 'You do not have permission to update this subject.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'credit_hours' => ['required', 'integer', 'min:1', 'max:10'],
            'is_elective' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $subject->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'credit_hours' => $validated['credit_hours'],
            'is_elective' => $request->boolean('is_elective'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified subject.
     */
    public function destroy(Subject $subject)
    {
        if (!$this->canAccessSubject($subject)) {
            abort(403, 'You do not have permission to delete this subject.');
        }

        // Check for dependencies
        if ($subject->classSubjects()->exists()) {
            return back()->with('error', 'Cannot delete subject assigned to classes.');
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    /**
     * Seed core subjects (global).
     */
    public function seedCoreSubjects()
    {
        $user = auth()->user();
        
        if ($user->role !== User::ROLE_SUPER_ADMIN) {
            abort(403, 'Only super admins can seed core subjects.');
        }

        $coreSubjects = [
            ['name' => 'English Language', 'code' => 'ENG', 'credit_hours' => 5, 'is_elective' => false],
            ['name' => 'Mathematics (Core)', 'code' => 'MATH', 'credit_hours' => 5, 'is_elective' => false],
            ['name' => 'Integrated Science', 'code' => 'SCI', 'credit_hours' => 4, 'is_elective' => false],
            ['name' => 'Social Studies', 'code' => 'SOC', 'credit_hours' => 4, 'is_elective' => false],
        ];

        foreach ($coreSubjects as $subjectData) {
            Subject::firstOrCreate(
                ['code' => $subjectData['code'], 'school_id' => null],
                array_merge($subjectData, ['is_active' => true])
            );
        }

        return back()->with('success', 'Core subjects added successfully.');
    }

    /**
     * Check if current user can access the given subject.
     */
    private function canAccessSubject(Subject $subject): bool
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            return true;
        }
        
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            // School admins can access global subjects and their school's subjects
            if ($subject->school_id === null) {
                return true;
            }
            $schoolId = $this->getSchoolForUser()?->id;
            return $subject->school_id === $schoolId;
        }
        
        return false;
    }
}
