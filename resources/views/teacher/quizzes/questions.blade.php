@extends('layouts.lms')

@section('title', 'Manage Questions - ' . $quiz->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manage Questions</h1>
                <p class="text-gray-600">{{ $quiz->title }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if(!$quiz->is_published)
                <button type="button" onclick="document.getElementById('addQuestionModal').classList.remove('hidden')"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Question
                </button>
            @else
                <span class="text-sm text-yellow-600 bg-yellow-50 px-3 py-2 rounded-lg">
                    Quiz is published - questions are locked
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Quiz Info -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex flex-wrap items-center gap-4 text-sm">
            <span class="text-gray-600">Type: <span class="font-medium capitalize">{{ $quiz->type }}</span></span>
            <span class="text-gray-400">|</span>
            <span class="text-gray-600">Total Marks: <span class="font-medium">{{ $quiz->total_marks }}</span></span>
            <span class="text-gray-400">|</span>
            <span class="text-gray-600">Questions: <span class="font-medium">{{ $quiz->questions->count() }}</span></span>
            <span class="text-gray-400">|</span>
            <span class="text-gray-600">Question Marks Sum: <span class="font-medium">{{ $quiz->questions->sum('marks') }}</span></span>
        </div>
    </div>

    <!-- Questions List -->
    <div class="space-y-4">
        @forelse($quiz->questions ?? [] as $index => $question)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-start gap-4">
                    <span class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-indigo-100 text-indigo-700 font-semibold rounded-lg">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-grow">
                                <p class="text-gray-900 font-medium">{{ $question->question_text }}</p>
                                <div class="flex items-center gap-3 mt-2 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                        {{ str_replace('_', ' ', $question->type) }}
                                    </span>
                                    <span class="text-gray-500">{{ $question->marks }} marks</span>
                                </div>
                            </div>
                            @if(!$quiz->is_published)
                                <div class="flex items-center gap-2">
                                    <button type="button" 
                                            onclick="editQuestion({{ json_encode($question) }})"
                                            class="text-yellow-600 hover:text-yellow-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('teacher.quizzes.questions.destroy', [$quiz, $question]) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this question?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        @if($question->type === 'multiple_choice' && $question->options)
                            <div class="mt-4 space-y-2">
                                @foreach($question->options as $optIndex => $option)
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 flex items-center justify-center text-xs rounded {{ $option === $question->correct_answer ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ chr(65 + $optIndex) }}
                                        </span>
                                        <span class="{{ $option === $question->correct_answer ? 'text-green-700 font-medium' : 'text-gray-600' }}">
                                            {{ $option }}
                                        </span>
                                        @if($option === $question->correct_answer)
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @elseif($question->type === 'true_false')
                            <div class="mt-4 text-sm">
                                <span class="text-gray-600">Correct answer: </span>
                                <span class="font-medium {{ $question->correct_answer === 'true' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ucfirst($question->correct_answer) }}
                                </span>
                            </div>
                        @elseif($question->type === 'short_answer')
                            <div class="mt-4 text-sm">
                                <span class="text-gray-600">Expected answer: </span>
                                <span class="font-medium text-green-600">{{ $question->correct_answer }}</span>
                            </div>
                        @endif

                        @if($question->explanation)
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm">
                                <span class="font-medium text-blue-700">Explanation:</span>
                                <p class="text-blue-600 mt-1">{{ $question->explanation }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No questions yet</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by adding your first question.</p>
                @if(!$quiz->is_published)
                    <div class="mt-6">
                        <button type="button" onclick="document.getElementById('addQuestionModal').classList.remove('hidden')"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Question
                        </button>
                    </div>
                @endif
            </div>
        @endforelse
    </div>
</div>

<!-- Add Question Modal -->
<div id="addQuestionModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="document.getElementById('addQuestionModal').classList.add('hidden')"></div>
        
        <div class="inline-block w-full max-w-2xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <form action="{{ route('teacher.quizzes.questions.store', $quiz) }}" method="POST">
                @csrf
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Add Question</h3>
                </div>
                
                <div class="px-6 py-4 space-y-4 max-h-[60vh] overflow-y-auto">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question Type *</label>
                        <select name="type" id="addQuestionType" required onchange="toggleOptions('add')"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="true_false">True / False</option>
                            <option value="short_answer">Short Answer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question *</label>
                        <textarea name="question_text" rows="3" required
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Enter your question..."></textarea>
                    </div>

                    <div id="addOptionsContainer">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Options *</label>
                        <div class="space-y-2">
                            <input type="text" name="options[]" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option A">
                            <input type="text" name="options[]" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option B">
                            <input type="text" name="options[]" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option C">
                            <input type="text" name="options[]" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option D">
                        </div>
                    </div>

                    <div id="addTrueFalseContainer" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer *</label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="correct_answer" value="true" class="mr-2 text-indigo-600">
                                True
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="correct_answer" value="false" class="mr-2 text-indigo-600">
                                False
                            </label>
                        </div>
                    </div>

                    <div id="addCorrectAnswerContainer">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer *</label>
                        <input type="text" name="correct_answer" id="addCorrectAnswer"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Enter the correct answer">
                        <p class="mt-1 text-xs text-gray-500">For multiple choice, enter the exact text of the correct option</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Marks *</label>
                        <input type="number" name="marks" value="1" min="1" required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Explanation (Optional)</label>
                        <textarea name="explanation" rows="2"
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Explain why this is the correct answer..."></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('addQuestionModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div id="editQuestionModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="document.getElementById('editQuestionModal').classList.add('hidden')"></div>
        
        <div class="inline-block w-full max-w-2xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <form id="editQuestionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Edit Question</h3>
                </div>
                
                <div class="px-6 py-4 space-y-4 max-h-[60vh] overflow-y-auto">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question Type *</label>
                        <select name="type" id="editQuestionType" required onchange="toggleOptions('edit')"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="true_false">True / False</option>
                            <option value="short_answer">Short Answer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question *</label>
                        <textarea name="question_text" id="editQuestionText" rows="3" required
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Enter your question..."></textarea>
                    </div>

                    <div id="editOptionsContainer">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Options *</label>
                        <div class="space-y-2">
                            <input type="text" name="options[]" id="editOption0" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option A">
                            <input type="text" name="options[]" id="editOption1" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option B">
                            <input type="text" name="options[]" id="editOption2" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option C">
                            <input type="text" name="options[]" id="editOption3" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Option D">
                        </div>
                    </div>

                    <div id="editTrueFalseContainer" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer *</label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="correct_answer" id="editTrueRadio" value="true" class="mr-2 text-indigo-600">
                                True
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="correct_answer" id="editFalseRadio" value="false" class="mr-2 text-indigo-600">
                                False
                            </label>
                        </div>
                    </div>

                    <div id="editCorrectAnswerContainer">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer *</label>
                        <input type="text" name="correct_answer" id="editCorrectAnswer"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Enter the correct answer">
                        <p class="mt-1 text-xs text-gray-500">For multiple choice, enter the exact text of the correct option</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Marks *</label>
                        <input type="number" name="marks" id="editMarks" value="1" min="1" required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Explanation (Optional)</label>
                        <textarea name="explanation" id="editExplanation" rows="2"
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Explain why this is the correct answer..."></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('editQuestionModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleOptions(prefix) {
        const type = document.getElementById(prefix + 'QuestionType').value;
        const optionsContainer = document.getElementById(prefix + 'OptionsContainer');
        const trueFalseContainer = document.getElementById(prefix + 'TrueFalseContainer');
        const correctAnswerContainer = document.getElementById(prefix + 'CorrectAnswerContainer');
        
        if (type === 'multiple_choice') {
            optionsContainer.classList.remove('hidden');
            trueFalseContainer.classList.add('hidden');
            correctAnswerContainer.classList.remove('hidden');
        } else if (type === 'true_false') {
            optionsContainer.classList.add('hidden');
            trueFalseContainer.classList.remove('hidden');
            correctAnswerContainer.classList.add('hidden');
        } else {
            optionsContainer.classList.add('hidden');
            trueFalseContainer.classList.add('hidden');
            correctAnswerContainer.classList.remove('hidden');
        }
    }

    function editQuestion(question) {
        const form = document.getElementById('editQuestionForm');
        form.action = '{{ route("teacher.quizzes.questions.update", [$quiz, ""]) }}/' + question.id;
        
        document.getElementById('editQuestionType').value = question.type;
        document.getElementById('editQuestionText').value = question.question_text;
        document.getElementById('editMarks').value = question.marks;
        document.getElementById('editExplanation').value = question.explanation || '';
        
        if (question.type === 'multiple_choice' && question.options) {
            for (let i = 0; i < 4; i++) {
                const input = document.getElementById('editOption' + i);
                if (input) {
                    input.value = question.options[i] || '';
                }
            }
            document.getElementById('editCorrectAnswer').value = question.correct_answer;
        } else if (question.type === 'true_false') {
            if (question.correct_answer === 'true') {
                document.getElementById('editTrueRadio').checked = true;
            } else {
                document.getElementById('editFalseRadio').checked = true;
            }
        } else {
            document.getElementById('editCorrectAnswer').value = question.correct_answer;
        }
        
        toggleOptions('edit');
        document.getElementById('editQuestionModal').classList.remove('hidden');
    }

    // Initialize form on load
    document.addEventListener('DOMContentLoaded', function() {
        toggleOptions('add');
    });
</script>
@endpush
@endsection
