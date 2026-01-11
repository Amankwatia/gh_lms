<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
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
     * Display a listing of quizzes for the student.
     */
    public function index(Request $request)
    {
        $student = $request->user()->studentProfile;
        $classIds = $student->currentClasses()->pluck('class_id');

        $query = Quiz::whereHas('classSubject.schoolClass', function ($q) use ($classIds) {
            $q->whereIn('id', $classIds);
        })
            ->where('is_published', true)
            ->with(['classSubject.schoolClass', 'classSubject.subject'])
            ->withCount(['questions', 'attempts as my_attempts_count' => function ($q) use ($student) {
                $q->where('student_id', $student->id)->where('status', 'completed');
            }]);

        // Filter by availability
        if ($request->input('status') === 'available') {
            $query->available();
        } elseif ($request->input('status') === 'completed') {
            $query->whereHas('attempts', function ($q) use ($student) {
                $q->where('student_id', $student->id)->where('status', 'completed');
            });
        } elseif ($request->input('status') === 'upcoming') {
            $query->where('available_from', '>', now());
        }

        $quizzes = $query->orderBy('available_from', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('student.quizzes.index', compact('quizzes'));
    }

    /**
     * Display the specified quiz details.
     */
    public function show(Quiz $quiz)
    {
        $student = request()->user()->studentProfile;

        $this->authorizeStudent($quiz, $student);

        $quiz->load(['classSubject.subject', 'teacher.user']);
        $quiz->loadCount('questions');

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $canAttempt = $quiz->isAvailable() &&
            $attempts->where('status', 'completed')->count() < $quiz->max_attempts;

        $inProgressAttempt = $attempts->where('status', 'in_progress')->first();

        return view('student.quizzes.show', compact('quiz', 'attempts', 'canAttempt', 'inProgressAttempt'));
    }

    /**
     * Start a new quiz attempt.
     */
    public function start(Quiz $quiz)
    {
        $student = request()->user()->studentProfile;

        $this->authorizeStudent($quiz, $student);

        if (!$quiz->isAvailable()) {
            return back()->with('error', 'This quiz is not currently available.');
        }

        // Check max attempts
        $completedAttempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', 'completed')
            ->count();

        if ($completedAttempts >= $quiz->max_attempts) {
            return back()->with('error', 'You have reached the maximum number of attempts for this quiz.');
        }

        // Check for in-progress attempt
        $inProgressAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if ($inProgressAttempt) {
            return redirect()->route('student.quizzes.attempt', [$quiz, $inProgressAttempt]);
        }

        // Start new attempt
        $attempt = $this->quizService->startAttempt($quiz, $student->id);

        return redirect()->route('student.quizzes.attempt', [$quiz, $attempt]);
    }

    /**
     * Display the quiz attempt page.
     */
    public function attempt(Quiz $quiz, QuizAttempt $attempt)
    {
        $student = request()->user()->studentProfile;

        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403);
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('student.quizzes.result', [$quiz, $attempt]);
        }

        // Check if time expired
        if ($attempt->isTimeExpired()) {
            $this->quizService->autoSubmitExpiredAttempt($attempt);
            return redirect()->route('student.quizzes.result', [$quiz, $attempt])
                ->with('warning', 'Your time has expired. The quiz has been automatically submitted.');
        }

        $quiz->load('questions');
        $attempt->load('responses');

        // Shuffle questions if enabled
        $questions = $quiz->questions;
        if ($quiz->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        $timeRemaining = $attempt->getTimeRemaining();

        return view('student.quizzes.attempt', compact('quiz', 'attempt', 'questions', 'timeRemaining'));
    }

    /**
     * Save answer for a question.
     */
    public function saveAnswer(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $student = request()->user()->studentProfile;

        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403);
        }

        if ($attempt->status !== 'in_progress') {
            return response()->json(['error' => 'Quiz already submitted.'], 400);
        }

        if ($attempt->isTimeExpired()) {
            return response()->json(['error' => 'Time expired.'], 400);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'answer' => ['nullable', 'string'],
        ]);

        $question = Question::findOrFail($validated['question_id']);

        if ($question->quiz_id !== $quiz->id) {
            abort(400);
        }

        $this->quizService->saveResponse($attempt, $question->id, $validated['answer']);

        return response()->json(['success' => true]);
    }

    /**
     * Submit the quiz attempt.
     */
    public function submit(Quiz $quiz, QuizAttempt $attempt)
    {
        $student = request()->user()->studentProfile;

        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403);
        }

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('student.quizzes.result', [$quiz, $attempt]);
        }

        $this->quizService->submitAttempt($attempt);

        return redirect()->route('student.quizzes.result', [$quiz, $attempt])
            ->with('success', 'Quiz submitted successfully.');
    }

    /**
     * Display quiz results.
     */
    public function result(Quiz $quiz, QuizAttempt $attempt)
    {
        $student = request()->user()->studentProfile;

        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403);
        }

        if ($attempt->status !== 'completed') {
            return redirect()->route('student.quizzes.attempt', [$quiz, $attempt]);
        }

        $showResults = $quiz->show_results;
        $attempt->load('responses.question');

        return view('student.quizzes.result', compact('quiz', 'attempt', 'showResults'));
    }

    /**
     * Authorize that the student is enrolled in the quiz's class.
     */
    protected function authorizeStudent(Quiz $quiz, $student): void
    {
        $classIds = $student->currentClasses()->pluck('class_id');
        $quizClassId = $quiz->classSubject->class_id;

        if (!$classIds->contains($quizClassId)) {
            abort(403, 'You are not enrolled in this class.');
        }

        if (!$quiz->is_published) {
            abort(404);
        }
    }
}
