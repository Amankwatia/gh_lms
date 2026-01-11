<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ClassSubject;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Display a listing of assignments for the teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->pluck('id');

        $query = Assignment::whereIn('class_subject_id', $classSubjectIds)
            ->with(['classSubject.schoolClass', 'classSubject.subject'])
            ->withCount('submissions');

        // Filter by class subject (combined class + subject)
        if ($request->filled('class_subject_id')) {
            $query->where('class_subject_id', $request->class_subject_id);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'draft') {
                $query->where('is_published', false);
            } elseif ($request->status === 'published') {
                $query->where('is_published', true)->where('due_date', '>', now());
            } elseif ($request->status === 'closed') {
                $query->where('is_published', true)->where('due_date', '<=', now());
            }
        }

        $assignments = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.assignments.index', compact('assignments', 'classSubjects'));
    }

    /**
     * Show the form for creating a new assignment.
     */
    public function create(Request $request)
    {
        $teacher = $request->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.assignments.create', compact('classSubjects'));
    }

    /**
     * Store a newly created assignment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:homework,classwork,project'],
            'total_marks' => ['required', 'numeric', 'min:1', 'max:100'],
            'due_date' => ['required', 'date', 'after:now'],
            'allow_late' => ['boolean'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'is_published' => ['boolean'],
        ]);

        // Verify teacher owns this class subject
        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $this->fileUploadService->uploadAssignmentFile($request->file('attachment'));
        }

        Assignment::create([
            'class_subject_id' => $validated['class_subject_id'],
            'teacher_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'total_marks' => $validated['total_marks'],
            'due_date' => $validated['due_date'],
            'allow_late' => $request->boolean('allow_late'),
            'attachment_path' => $attachmentPath,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    /**
     * Display the specified assignment with submissions.
     */
    public function show(Assignment $assignment)
    {
        $this->authorizeTeacher($assignment);

        $assignment->load([
            'classSubject.schoolClass',
            'classSubject.subject',
            'submissions.student.user',
        ]);

        // Get all students in the class
        $classStudents = $assignment->classSubject->schoolClass
            ->classStudents()
            ->active()
            ->currentYear()
            ->with('student.user')
            ->get();

        return view('teacher.assignments.show', compact('assignment', 'classStudents'));
    }

    /**
     * Show the form for editing the specified assignment.
     */
    public function edit(Assignment $assignment)
    {
        $this->authorizeTeacher($assignment);

        $teacher = request()->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.assignments.edit', compact('assignment', 'classSubjects'));
    }

    /**
     * Update the specified assignment.
     */
    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeTeacher($assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:homework,classwork,project'],
            'total_marks' => ['required', 'numeric', 'min:1', 'max:100'],
            'due_date' => ['required', 'date'],
            'allow_late' => ['boolean'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'is_published' => ['boolean'],
        ]);

        $updateData = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'total_marks' => $validated['total_marks'],
            'due_date' => $validated['due_date'],
            'allow_late' => $request->boolean('allow_late'),
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('attachment')) {
            if ($assignment->attachment_path) {
                $this->fileUploadService->deleteFile($assignment->attachment_path);
            }
            $updateData['attachment_path'] = $this->fileUploadService->uploadAssignmentFile($request->file('attachment'));
        }

        $assignment->update($updateData);

        return redirect()->route('teacher.assignments.show', $assignment)
            ->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified assignment.
     */
    public function destroy(Assignment $assignment)
    {
        $this->authorizeTeacher($assignment);

        if ($assignment->submissions()->whereNotNull('submitted_at')->exists()) {
            return back()->with('error', 'Cannot delete assignment with submissions.');
        }

        if ($assignment->attachment_path) {
            $this->fileUploadService->deleteFile($assignment->attachment_path);
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }

    /**
     * Grade a submission.
     */
    public function gradeSubmission(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        $this->authorizeTeacher($assignment);

        $validated = $request->validate([
            'marks_obtained' => ['required', 'numeric', 'min:0', 'max:' . $assignment->total_marks],
            'feedback' => ['nullable', 'string'],
        ]);

        $submission->grade(
            $validated['marks_obtained'],
            $validated['feedback'],
            $request->user()->id
        );

        return back()->with('success', 'Submission graded successfully.');
    }

    /**
     * Authorize that the current teacher owns this assignment.
     */
    protected function authorizeTeacher(Assignment $assignment): void
    {
        if ($assignment->teacher_id !== request()->user()->id) {
            abort(403, 'You do not have permission to access this assignment.');
        }
    }
}
