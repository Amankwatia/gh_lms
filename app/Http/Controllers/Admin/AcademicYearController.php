<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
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
     * Display a listing of academic years.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            // Super admin sees all academic years grouped by school
            $schools = School::with(['academicYears' => function($query) {
                $query->with('terms')->orderBy('start_date', 'desc');
            }])->active()->get();
            
            return view('admin.academic-years.index', compact('schools'));
        } else {
            // School admin sees only their school's academic years
            $school = $this->getSchoolForUser();
            if (!$school) {
                abort(403, 'You are not associated with any school.');
            }
            
            $academicYears = $school->academicYears()
                ->with('terms')
                ->orderBy('start_date', 'desc')
                ->paginate(10);
            
            return view('admin.academic-years.index', compact('school', 'academicYears'));
        }
    }

    /**
     * Show the form for creating a new academic year.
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
        
        return view('admin.academic-years.create', compact('schools'));
    }

    /**
     * Store a newly created academic year with terms.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_current' => ['boolean'],
            'terms' => ['required', 'array', 'min:1', 'max:3'],
            'terms.*.name' => ['required', 'string', 'max:50'],
            'terms.*.start_date' => ['required', 'date'],
            'terms.*.end_date' => ['required', 'date'],
        ]);

        // Verify school access for school admins
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $allowedSchoolId = $this->getSchoolForUser()?->id;
            if ((int)$validated['school_id'] !== $allowedSchoolId) {
                abort(403, 'You can only create academic years for your own school.');
            }
        }

        $school = School::findOrFail($validated['school_id']);

        // Create academic year
        $academicYear = $school->academicYears()->create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_current' => $request->boolean('is_current'),
        ]);

        // If marked as current, unmark others
        if ($request->boolean('is_current')) {
            $academicYear->setAsCurrent();
        }

        // Create terms
        foreach ($validated['terms'] as $index => $termData) {
            $academicYear->terms()->create([
                'name' => $termData['name'],
                'start_date' => $termData['start_date'],
                'end_date' => $termData['end_date'],
                'is_current' => $index === 0 && $request->boolean('is_current'),
            ]);
        }

        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Academic year created successfully.');
    }

    /**
     * Display the specified academic year.
     */
    public function show(AcademicYear $academicYear)
    {
        // Verify access
        if (!$this->canAccessAcademicYear($academicYear)) {
            abort(403, 'You do not have permission to view this academic year.');
        }

        $academicYear->load(['terms', 'school']);

        return view('admin.academic-years.show', compact('academicYear'));
    }

    /**
     * Show the form for editing the specified academic year.
     */
    public function edit(AcademicYear $academicYear)
    {
        // Verify access
        if (!$this->canAccessAcademicYear($academicYear)) {
            abort(403, 'You do not have permission to edit this academic year.');
        }

        $academicYear->load(['terms', 'school']);

        return view('admin.academic-years.edit', compact('academicYear'));
    }

    /**
     * Update the specified academic year.
     */
    public function update(Request $request, AcademicYear $academicYear)
    {
        // Verify access
        if (!$this->canAccessAcademicYear($academicYear)) {
            abort(403, 'You do not have permission to update this academic year.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_current' => ['boolean'],
        ]);

        $academicYear->update([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        if ($request->boolean('is_current')) {
            $academicYear->setAsCurrent();
        }

        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Academic year updated successfully.');
    }

    /**
     * Remove the specified academic year.
     */
    public function destroy(AcademicYear $academicYear)
    {
        // Verify access
        if (!$this->canAccessAcademicYear($academicYear)) {
            abort(403, 'You do not have permission to delete this academic year.');
        }

        // Check for dependencies
        if ($academicYear->classSubjects()->exists() || $academicYear->classStudents()->exists()) {
            return back()->with('error', 'Cannot delete academic year with existing class assignments or enrollments.');
        }

        $academicYear->delete();

        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Academic year deleted successfully.');
    }

    /**
     * Set an academic year as current.
     */
    public function setCurrent(AcademicYear $academicYear)
    {
        // Verify access
        if (!$this->canAccessAcademicYear($academicYear)) {
            abort(403, 'You do not have permission to modify this academic year.');
        }

        $academicYear->setAsCurrent();

        return back()->with('success', 'Academic year set as current.');
    }

    /**
     * Set a term as current.
     */
    public function setCurrentTerm(Term $term)
    {
        // Verify access via the term's academic year
        if (!$this->canAccessAcademicYear($term->academicYear)) {
            abort(403, 'You do not have permission to modify this term.');
        }

        $term->setAsCurrent();

        return back()->with('success', 'Term set as current.');
    }

    /**
     * Check if current user can access the given academic year.
     */
    private function canAccessAcademicYear(AcademicYear $academicYear): bool
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_SUPER_ADMIN) {
            return true;
        }
        
        if ($user->role === User::ROLE_SCHOOL_ADMIN) {
            $schoolId = $this->getSchoolForUser()?->id;
            return $academicYear->school_id === $schoolId;
        }
        
        return false;
    }
}
