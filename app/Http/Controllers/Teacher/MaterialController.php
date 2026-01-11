<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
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
     * Display a listing of learning materials for the teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $query = LearningMaterial::whereIn('class_subject_id', $classSubjectIds)
            ->with(['classSubject.schoolClass', 'classSubject.subject']);

        if ($request->filled('class_subject')) {
            $query->where('class_subject_id', $request->class_subject);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.materials.index', compact('materials', 'classSubjects'));
    }

    /**
     * Show the form for creating a new learning material.
     */
    public function create(Request $request)
    {
        $teacher = $request->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.materials.create', compact('classSubjects'));
    }

    /**
     * Store a newly created learning material.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:note,video,document,link,audio'],
            'file' => ['required_unless:type,link', 'file', 'max:10240'],
            'external_url' => ['required_if:type,link', 'nullable', 'url'],
            'is_downloadable' => ['boolean'],
            'is_published' => ['boolean'],
        ]);

        // Verify teacher owns this class subject
        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $filePath = null;
        $fileSize = null;
        $mimeType = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $this->fileUploadService->uploadMaterial($file);
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();
        }

        LearningMaterial::create([
            'class_subject_id' => $validated['class_subject_id'],
            'teacher_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'external_url' => $validated['external_url'] ?? null,
            'is_downloadable' => $request->boolean('is_downloadable'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('teacher.materials.index')
            ->with('success', 'Learning material uploaded successfully.');
    }

    /**
     * Display the specified learning material.
     */
    public function show(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        $material->load([
            'classSubject.schoolClass',
            'classSubject.subject',
        ]);

        return view('teacher.materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified learning material.
     */
    public function edit(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        $teacher = request()->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.materials.edit', compact('material', 'classSubjects'));
    }

    /**
     * Update the specified learning material.
     */
    public function update(Request $request, LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:note,video,document,link,audio'],
            'file' => ['nullable', 'file', 'max:10240'],
            'external_url' => ['required_if:type,link', 'nullable', 'url'],
            'is_downloadable' => ['boolean'],
            'is_published' => ['boolean'],
        ]);

        $updateData = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'external_url' => $validated['external_url'] ?? null,
            'is_downloadable' => $request->boolean('is_downloadable'),
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('file')) {
            // Delete old file
            if ($material->file_path) {
                $this->fileUploadService->deleteFile($material->file_path);
            }

            $file = $request->file('file');
            $updateData['file_path'] = $this->fileUploadService->uploadMaterial($file);
            $updateData['file_size'] = $file->getSize();
            $updateData['mime_type'] = $file->getMimeType();
        }

        $material->update($updateData);

        return redirect()->route('teacher.materials.show', $material)
            ->with('success', 'Learning material updated successfully.');
    }

    /**
     * Remove the specified learning material.
     */
    public function destroy(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        if ($material->file_path) {
            $this->fileUploadService->deleteFile($material->file_path);
        }

        $material->delete();

        return redirect()->route('teacher.materials.index')
            ->with('success', 'Learning material deleted successfully.');
    }

    /**
     * Download the material file.
     */
    public function download(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        if (!$material->file_path || !$material->is_downloadable) {
            abort(404);
        }

        $material->incrementDownloads();

        return $this->fileUploadService->download($material->file_path, $material->title);
    }

    /**
     * Publish the material.
     */
    public function publish(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        $material->update(['is_published' => true]);

        return back()->with('success', 'Material published successfully.');
    }

    /**
     * Unpublish the material.
     */
    public function unpublish(LearningMaterial $material)
    {
        $this->authorizeTeacher($material);

        $material->update(['is_published' => false]);

        return back()->with('success', 'Material unpublished successfully.');
    }

    /**
     * Authorize that the current teacher owns this material.
     */
    protected function authorizeTeacher(LearningMaterial $material): void
    {
        if ($material->teacher_id !== request()->user()->id) {
            abort(403, 'You do not have permission to access this material.');
        }
    }
}
