<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\School;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\Subject;
use App\Models\ClassStudent;
use App\Models\ClassSubject;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class ClassController extends Controller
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
     * Check if current user can access the given class.
     */
    private function canAccessClass(SchoolClass $class): bool
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            return true;
        }
        
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $schoolId = $this->getSchoolForUser()?->id;
            return $class->school_id === $schoolId;
        }
        
        return false;
    }

    /**
     * Display a listing of classes.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            // Super admin sees all classes grouped by school
            $schools = School::with(['classes' => function($query) use ($request) {
                $query->withCount(['classStudents' => fn($q) => $q->active()]);
                
                if ($request->filled('level')) {
                    $query->where('level', $request->level);
                }
                if ($request->filled('stream')) {
                    $query->where('stream', $request->stream);
                }
                
                $query->orderBy('level')->orderBy('name');
            }])->active()->get();
            
            $levels = [
                SchoolClass::LEVEL_FORM_1,
                SchoolClass::LEVEL_FORM_2,
                SchoolClass::LEVEL_FORM_3,
            ];
            $streams = SchoolClass::STREAMS;
            
            return view('admin.classes.index', compact('schools', 'levels', 'streams'));
        } else {
            // School admin sees only their school's classes
            $school = $this->getSchoolForUser();
            if (!$school) {
                abort(403, 'You are not associated with any school.');
            }
            
            $query = $school->classes()->withCount(['classStudents' => fn($q) => $q->active()]);
            
            if ($request->filled('level')) {
                $query->where('level', $request->level);
            }
            if ($request->filled('stream')) {
                $query->where('stream', $request->stream);
            }
            
            $classes = $query->orderBy('level')
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString();
            
            $levels = [
                SchoolClass::LEVEL_FORM_1,
                SchoolClass::LEVEL_FORM_2,
                SchoolClass::LEVEL_FORM_3,
            ];
            $streams = SchoolClass::STREAMS;
            
            return view('admin.classes.index', compact('school', 'classes', 'levels', 'streams'));
        }
    }

    /**
     * Show the form for creating a new class.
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
        
        $levels = [
            SchoolClass::LEVEL_FORM_1,
            SchoolClass::LEVEL_FORM_2,
            SchoolClass::LEVEL_FORM_3,
        ];
        $streams = SchoolClass::STREAMS;
        
        return view('admin.classes.create', compact('schools', 'levels', 'streams'));
    }

    /**
     * Store a newly created class.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:Form 1,Form 2,Form 3'],
            'stream' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'room' => ['nullable', 'string', 'max:50'],
        ]);

        // Verify school access for school admins
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $allowedSchoolId = $this->getSchoolForUser()?->id;
            if ((int)$validated['school_id'] !== $allowedSchoolId) {
                abort(403, 'You can only create classes for your own school.');
            }
        }

        $school = School::findOrFail($validated['school_id']);

        $school->classes()->create([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'stream' => $validated['stream'],
            'capacity' => $validated['capacity'],
            'room' => $validated['room'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class created successfully.');
    }

    /**
     * Display the specified class.
     */
    public function show(SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to view this class.');
        }

        $class->load([
            'school',
            'classStudents' => fn($q) => $q->active()->with('student.user'),
            'classSubjects' => fn($q) => $q->with(['subject', 'teacher.user']),
        ]);

        return view('admin.classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to edit this class.');
        }

        $class->load('school');
        
        $levels = [
            SchoolClass::LEVEL_FORM_1,
            SchoolClass::LEVEL_FORM_2,
            SchoolClass::LEVEL_FORM_3,
        ];
        $streams = SchoolClass::STREAMS;

        return view('admin.classes.edit', compact('class', 'levels', 'streams'));
    }

    /**
     * Update the specified class.
     */
    public function update(Request $request, SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to update this class.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:Form 1,Form 2,Form 3'],
            'stream' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'room' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $class->update([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'stream' => $validated['stream'],
            'capacity' => $validated['capacity'],
            'room' => $validated['room'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    /**
     * Remove the specified class.
     */
    public function destroy(SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to delete this class.');
        }

        // Check for active enrollments
        if ($class->classStudents()->active()->exists()) {
            return back()->with('error', 'Cannot delete class with enrolled students.');
        }

        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }

    /**
     * Display students in a class.
     */
    public function students(SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to view this class.');
        }

        $class->load([
            'school',
            'classStudents' => fn($q) => $q->active()->with('student.user'),
        ]);

        // Get available students not in this class
        $enrolledStudentIds = $class->classStudents()->active()->pluck('student_id');
        $availableStudents = StudentProfile::where('school_id', $class->school_id)
            ->whereNotIn('id', $enrolledStudentIds)
            ->with('user')
            ->get();

        return view('admin.classes.students', compact('class', 'availableStudents'));
    }

    /**
     * Assign students to a class.
     */
    public function assignStudents(Request $request, SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to modify this class.');
        }

        $validated = $request->validate([
            'student_ids' => ['required', 'array'],
            'student_ids.*' => ['exists:student_profiles,id'],
        ]);

        // Get current academic year for this school
        $academicYear = AcademicYear::where('school_id', $class->school_id)
            ->where('is_current', true)
            ->first();

        if (!$academicYear) {
            return back()->with('error', 'No current academic year set for this school.');
        }

        foreach ($validated['student_ids'] as $studentId) {
            ClassStudent::firstOrCreate([
                'class_id' => $class->id,
                'student_id' => $studentId,
                'academic_year_id' => $academicYear->id,
            ], [
                'enrolled_at' => now(),
                'status' => 'active',
            ]);
        }

        return back()->with('success', 'Students assigned successfully.');
    }

    /**
     * Remove a student from a class.
     */
    public function removeStudent(SchoolClass $class, StudentProfile $student)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to modify this class.');
        }

        ClassStudent::where('class_id', $class->id)
            ->where('student_id', $student->id)
            ->delete();

        return back()->with('success', 'Student removed from class.');
    }

    /**
     * Display subjects for a class.
     */
    public function subjects(SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to view this class.');
        }

        $class->load([
            'school',
            'classSubjects' => fn($q) => $q->with(['subject', 'teacher']),
        ]);

        // Get available subjects
        $assignedSubjectIds = $class->classSubjects()->pluck('subject_id');
        $availableSubjects = Subject::whereNotIn('id', $assignedSubjectIds)->get();

        // Get available teachers
        $teachers = $class->school->teachers()->with('user')->get();

        return view('admin.classes.subjects', compact('class', 'availableSubjects', 'teachers'));
    }

    /**
     * Assign subjects to a class.
     */
    public function assignSubjects(Request $request, SchoolClass $class)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to modify this class.');
        }

        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
        ]);

        // Get current academic year
        $academicYear = AcademicYear::where('school_id', $class->school_id)
            ->where('is_current', true)
            ->first();

        if (!$academicYear) {
            return back()->with('error', 'No current academic year set for this school.');
        }

        ClassSubject::updateOrCreate([
            'class_id' => $class->id,
            'subject_id' => $validated['subject_id'],
            'academic_year_id' => $academicYear->id,
        ], [
            'teacher_id' => $validated['teacher_id'] ?? null,
        ]);

        return back()->with('success', 'Subject assigned successfully.');
    }

    /**
     * Remove a subject from a class.
     */
    public function removeSubject(SchoolClass $class, ClassSubject $classSubject)
    {
        if (!$this->canAccessClass($class)) {
            abort(403, 'You do not have permission to modify this class.');
        }

        $classSubject->delete();

        return back()->with('success', 'Subject removed from class.');
    }
}
