<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Display a listing of schools.
     */
    public function index(Request $request)
    {
        $query = School::withCount(['students', 'teachers', 'classes']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        $schools = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $regions = School::REGIONS;

        return view('admin.schools.index', compact('schools', 'regions'));
    }

    /**
     * Show the form for creating a new school.
     */
    public function create()
    {
        $regions = School::REGIONS;

        return view('admin.schools.create', compact('regions'));
    }

    /**
     * Store a newly created school.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:schools'],
            'address' => ['nullable', 'string'],
            'region' => ['required', 'in:' . implode(',', School::REGIONS)],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $school = School::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'address' => $validated['address'],
            'region' => $validated['region'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'motto' => $validated['motto'],
            'is_active' => true,
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $this->fileUploadService->uploadSchoolLogo($request->file('logo'));
            $school->update(['logo' => $logoPath]);
        }

        return redirect()->route('admin.schools.index')
            ->with('success', 'School created successfully.');
    }

    /**
     * Display the specified school.
     */
    public function show(School $school)
    {
        $school->load(['academicYears.terms', 'classes', 'subjects']);
        
        $stats = [
            'students' => $school->students()->count(),
            'teachers' => $school->teachers()->count(),
            'classes' => $school->classes()->active()->count(),
            'subjects' => $school->subjects()->active()->count(),
        ];

        return view('admin.schools.show', compact('school', 'stats'));
    }

    /**
     * Show the form for editing the specified school.
     */
    public function edit(School $school)
    {
        $regions = School::REGIONS;

        return view('admin.schools.edit', compact('school', 'regions'));
    }

    /**
     * Update the specified school.
     */
    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:schools,code,' . $school->id],
            'address' => ['nullable', 'string'],
            'region' => ['required', 'in:' . implode(',', School::REGIONS)],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $school->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'address' => $validated['address'],
            'region' => $validated['region'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'motto' => $validated['motto'],
            'is_active' => $request->boolean('is_active'),
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($school->logo) {
                $this->fileUploadService->deleteFile($school->logo, 'public');
            }
            $logoPath = $this->fileUploadService->uploadSchoolLogo($request->file('logo'));
            $school->update(['logo' => $logoPath]);
        }

        return redirect()->route('admin.schools.index')
            ->with('success', 'School updated successfully.');
    }

    /**
     * Remove the specified school.
     */
    public function destroy(School $school)
    {
        // Check for dependencies
        if ($school->students()->exists() || $school->teachers()->exists()) {
            return back()->with('error', 'Cannot delete school with existing students or teachers.');
        }

        $school->delete();

        return redirect()->route('admin.schools.index')
            ->with('success', 'School deleted successfully.');
    }
}
