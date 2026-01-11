<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Question;
use App\Models\Quiz;
use App\Services\QuizService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    protected QuizService $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->quizService = $quizService;
    }

    /**
     * Display a listing of quizzes for the teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $query = Quiz::whereIn('class_subject_id', $classSubjectIds)
            ->with(['classSubject.schoolClass', 'classSubject.subject'])
            ->withCount('questions');

        if ($request->filled('class_subject')) {
            $query->where('class_subject_id', $request->class_subject);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $quizzes = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.quizzes.index', compact('quizzes', 'classSubjects'));
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create(Request $request)
    {
        $teacher = $request->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.quizzes.create', compact('classSubjects'));
    }

    /**
     * Store a newly created quiz.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:quiz,test,exam'],
            'total_marks' => ['required', 'numeric', 'min:1', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'available_from' => ['required', 'date'],
            'available_until' => ['required', 'date', 'after:available_from'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:10'],
            'shuffle_questions' => ['boolean'],
            'shuffle_answers' => ['boolean'],
            'show_results' => ['boolean'],
        ]);

        // Verify teacher owns this class subject
        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $quiz = Quiz::create([
            'class_subject_id' => $validated['class_subject_id'],
            'teacher_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'total_marks' => $validated['total_marks'],
            'duration_minutes' => $validated['duration_minutes'],
            'available_from' => $validated['available_from'],
            'available_until' => $validated['available_until'],
            'max_attempts' => $validated['max_attempts'],
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_answers' => $request->boolean('shuffle_answers'),
            'show_results' => $request->boolean('show_results'),
            'is_published' => false,
        ]);

        return redirect()->route('teacher.quizzes.questions', $quiz)
            ->with('success', 'Quiz created. Now add questions.');
    }

    /**
     * Display the specified quiz.
     */
    public function show(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $quiz->load([
            'classSubject.schoolClass',
            'classSubject.subject',
            'questions',
            'attempts.student.user',
        ]);

        $statistics = $this->quizService->getQuizStatistics($quiz);

        return view('teacher.quizzes.show', compact('quiz', 'statistics'));
    }

    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $teacher = request()->user();
        $classSubjects = $teacher->teachingClasses()
            ->currentYear()
            ->with(['schoolClass', 'subject'])
            ->get();

        return view('teacher.quizzes.edit', compact('quiz', 'classSubjects'));
    }

    /**
     * Update the specified quiz.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:quiz,test,exam'],
            'total_marks' => ['required', 'numeric', 'min:1', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'available_from' => ['required', 'date'],
            'available_until' => ['required', 'date', 'after:available_from'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:10'],
            'shuffle_questions' => ['boolean'],
            'shuffle_answers' => ['boolean'],
            'show_results' => ['boolean'],
        ]);

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'total_marks' => $validated['total_marks'],
            'duration_minutes' => $validated['duration_minutes'],
            'available_from' => $validated['available_from'],
            'available_until' => $validated['available_until'],
            'max_attempts' => $validated['max_attempts'],
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_answers' => $request->boolean('shuffle_answers'),
            'show_results' => $request->boolean('show_results'),
        ]);

        return redirect()->route('teacher.quizzes.show', $quiz)
            ->with('success', 'Quiz updated successfully.');
    }

    /**
     * Remove the specified quiz.
     */
    public function destroy(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Cannot delete quiz with attempts.');
        }

        $quiz->questions()->delete();
        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }

    /**
     * Publish the quiz.
     */
    public function publish(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        if ($quiz->questions()->count() === 0) {
            return back()->with('error', 'Cannot publish quiz without questions.');
        }

        $quiz->update(['is_published' => true]);

        return back()->with('success', 'Quiz published successfully.');
    }

    /**
     * Unpublish the quiz.
     */
    public function unpublish(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Cannot unpublish quiz with attempts.');
        }

        $quiz->update(['is_published' => false]);

        return back()->with('success', 'Quiz unpublished successfully.');
    }

    /**
     * Manage questions for the quiz.
     */
    public function questions(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $quiz->load('questions');

        return view('teacher.quizzes.questions', compact('quiz'));
    }

    /**
     * Store a new question.
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        if ($quiz->is_published) {
            return back()->with('error', 'Cannot add questions to published quiz.');
        }

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'type' => ['required', 'in:multiple_choice,true_false,short_answer'],
            'options' => ['required_if:type,multiple_choice', 'array'],
            'options.*' => ['required_if:type,multiple_choice', 'string'],
            'correct_answer' => ['required', 'string'],
            'marks' => ['required', 'numeric', 'min:1'],
            'explanation' => ['nullable', 'string'],
        ]);

        $order = $quiz->questions()->max('order') + 1;

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
            'type' => $validated['type'],
            'options' => $validated['type'] === 'multiple_choice' ? $validated['options'] : null,
            'correct_answer' => $validated['correct_answer'],
            'marks' => $validated['marks'],
            'explanation' => $validated['explanation'],
            'order' => $order,
        ]);

        return back()->with('success', 'Question added successfully.');
    }

    /**
     * Update a question.
     */
    public function updateQuestion(Request $request, Quiz $quiz, Question $question)
    {
        $this->authorizeTeacher($quiz);

        if ($question->quiz_id !== $quiz->id) {
            abort(404);
        }

        if ($quiz->is_published) {
            return back()->with('error', 'Cannot edit questions of published quiz.');
        }

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'type' => ['required', 'in:multiple_choice,true_false,short_answer'],
            'options' => ['required_if:type,multiple_choice', 'array'],
            'options.*' => ['required_if:type,multiple_choice', 'string'],
            'correct_answer' => ['required', 'string'],
            'marks' => ['required', 'numeric', 'min:1'],
            'explanation' => ['nullable', 'string'],
        ]);

        $question->update([
            'question_text' => $validated['question_text'],
            'type' => $validated['type'],
            'options' => $validated['type'] === 'multiple_choice' ? $validated['options'] : null,
            'correct_answer' => $validated['correct_answer'],
            'marks' => $validated['marks'],
            'explanation' => $validated['explanation'],
        ]);

        return back()->with('success', 'Question updated successfully.');
    }

    /**
     * Delete a question.
     */
    public function destroyQuestion(Quiz $quiz, Question $question)
    {
        $this->authorizeTeacher($quiz);

        if ($question->quiz_id !== $quiz->id) {
            abort(404);
        }

        if ($quiz->is_published) {
            return back()->with('error', 'Cannot delete questions from published quiz.');
        }

        $question->delete();

        return back()->with('success', 'Question deleted successfully.');
    }

    /**
     * View quiz results.
     */
    public function results(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $quiz->load([
            'attempts' => fn($q) => $q->orderBy('created_at', 'desc'),
            'attempts.student.user',
        ]);

        $statistics = $this->quizService->getQuizStatistics($quiz);

        return view('teacher.quizzes.results', compact('quiz', 'statistics'));
    }

    /**
     * Authorize that the current teacher owns this quiz.
     */
    protected function authorizeTeacher(Quiz $quiz): void
    {
        if ($quiz->teacher_id !== request()->user()->id) {
            abort(403, 'You do not have permission to access this quiz.');
        }
    }
}
