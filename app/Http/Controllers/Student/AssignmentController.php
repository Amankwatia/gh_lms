<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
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
     * Display a listing of assignments for the student.
     */
    public function index(Request $request)
    {
        $student = $request->user()->studentProfile;
        $classIds = $student->currentClasses()->pluck('class_id');

        $query = Assignment::whereHas('classSubject.schoolClass', function ($q) use ($classIds) {
            $q->whereIn('id', $classIds);
        })
            ->where('is_published', true)
            ->with(['classSubject.schoolClass', 'classSubject.subject', 'submissions' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            }]);

        // Filter by status
        if ($request->input('status') === 'pending') {
            $query->whereDoesntHave('submissions', function ($q) use ($student) {
                $q->where('student_id', $student->id)->whereNotNull('submitted_at');
            })->where('due_date', '>', now());
        } elseif ($request->input('status') === 'submitted') {
            $query->whereHas('submissions', function ($q) use ($student) {
                $q->where('student_id', $student->id)->whereNotNull('submitted_at');
            });
        } elseif ($request->input('status') === 'overdue') {
            $query->whereDoesntHave('submissions', function ($q) use ($student) {
                $q->where('student_id', $student->id)->whereNotNull('submitted_at');
            })->where('due_date', '<', now());
        }

        $assignments = $query->orderBy('due_date', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('student.assignments.index', compact('assignments'));
    }

    /**
     * Display the specified assignment.
     */
    public function show(Assignment $assignment)
    {
        $student = request()->user()->studentProfile;

        // Check if student is in this class
        $this->authorizeStudent($assignment, $student);

        $assignment->load(['classSubject.subject', 'teacher.user']);

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }

    /**
     * Submit an assignment.
     */
    public function submit(Request $request, Assignment $assignment)
    {
        $student = $request->user()->studentProfile;

        $this->authorizeStudent($assignment, $student);

        // Check if already submitted
        $existingSubmission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->first();

        if ($existingSubmission) {
            return back()->with('error', 'You have already submitted this assignment.');
        }

        // Check if overdue and late submissions not allowed
        if ($assignment->isOverdue() && !$assignment->allow_late) {
            return back()->with('error', 'This assignment is overdue and late submissions are not allowed.');
        }

        $validated = $request->validate([
            'content' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
        ]);

        if (empty($validated['content']) && !$request->hasFile('attachment')) {
            return back()->with('error', 'Please provide content or upload a file.');
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $this->fileUploadService->uploadSubmission($request->file('attachment'));
        }

        // Create or update submission
        $submission = AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'content' => $validated['content'],
                'attachment_path' => $attachmentPath,
                'submitted_at' => now(),
                'is_late' => $assignment->isOverdue(),
            ]
        );

        return redirect()->route('student.assignments.show', $assignment)
            ->with('success', 'Assignment submitted successfully.');
    }

    /**
     * Download assignment attachment.
     */
    public function downloadAssignment(Assignment $assignment)
    {
        $student = request()->user()->studentProfile;
        $this->authorizeStudent($assignment, $student);

        if (!$assignment->attachment_path) {
            abort(404);
        }

        return $this->fileUploadService->download($assignment->attachment_path, $assignment->title);
    }

    /**
     * Download submission attachment.
     */
    public function downloadSubmission(AssignmentSubmission $submission)
    {
        $student = request()->user()->studentProfile;

        if ($submission->student_id !== $student->id) {
            abort(403);
        }

        if (!$submission->attachment_path) {
            abort(404);
        }

        return $this->fileUploadService->download($submission->attachment_path, 'submission');
    }

    /**
     * Authorize that the student is enrolled in the assignment's class.
     */
    protected function authorizeStudent(Assignment $assignment, $student): void
    {
        $classIds = $student->currentClasses()->pluck('class_id');
        $assignmentClassId = $assignment->classSubject->class_id;

        if (!$classIds->contains($assignmentClassId)) {
            abort(403, 'You are not enrolled in this class.');
        }

        if (!$assignment->is_published) {
            abort(404);
        }
    }
}
