<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Display a listing of learning materials for the student.
     */
    public function index(Request $request)
    {
        $student = $request->user()->studentProfile;
        $classIds = $student->currentClasses()->pluck('class_id');

        $query = LearningMaterial::whereHas('classSubject.schoolClass', function ($q) use ($classIds) {
            $q->whereIn('id', $classIds);
        })
            ->where('is_published', true)
            ->with(['classSubject.schoolClass', 'classSubject.subject', 'teacher.user']);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by subject
        if ($request->filled('subject')) {
            $query->whereHas('classSubject', function ($q) use ($request) {
                $q->where('subject_id', $request->subject);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Get subjects for filter
        $subjects = $student->currentClasses()
            ->with('schoolClass.classSubjects.subject')
            ->get()
            ->pluck('schoolClass.classSubjects')
            ->flatten()
            ->pluck('subject')
            ->unique('id')
            ->values();

        return view('student.materials.index', compact('materials', 'subjects'));
    }

    /**
     * Display the specified learning material.
     */
    public function show(LearningMaterial $material)
    {
        $student = request()->user()->studentProfile;

        $this->authorizeStudent($material, $student);

        $material->load(['classSubject.subject', 'teacher.user']);
        $material->incrementViews();

        return view('student.materials.show', compact('material'));
    }

    /**
     * Download the material file.
     */
    public function download(LearningMaterial $material)
    {
        $student = request()->user()->studentProfile;

        $this->authorizeStudent($material, $student);

        if (!$material->file_path || !$material->is_downloadable) {
            abort(404);
        }

        $material->incrementDownloads();

        return $this->fileUploadService->download($material->file_path, $material->title);
    }

    /**
     * Stream video/audio content.
     */
    public function stream(LearningMaterial $material)
    {
        $student = request()->user()->studentProfile;

        $this->authorizeStudent($material, $student);

        if (!$material->file_path || !in_array($material->type, ['video', 'audio'])) {
            abort(404);
        }

        return $this->fileUploadService->stream($material->file_path);
    }

    /**
     * Authorize that the student is enrolled in the material's class.
     */
    protected function authorizeStudent(LearningMaterial $material, $student): void
    {
        $classIds = $student->currentClasses()->pluck('class_id');
        $materialClassId = $material->classSubject->class_id;

        if (!$classIds->contains($materialClassId)) {
            abort(403, 'You are not enrolled in this class.');
        }

        if (!$material->is_published) {
            abort(404);
        }
    }
}
