@extends('layouts.lms')

@section('title', $quiz->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.quizzes.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $quiz->title }}</h1>
                <p class="text-gray-600">
                    {{ $quiz->classSubject->schoolClass->name ?? 'N/A' }} - {{ $quiz->classSubject->subject->name ?? 'N/A' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('teacher.quizzes.questions', $quiz) }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Manage Questions
            </a>
            <a href="{{ route('teacher.quizzes.edit', $quiz) }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Quiz Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quiz Details</h2>
                
                @if($quiz->description)
                    <div class="mb-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-1">Description</h3>
                        <p class="text-gray-600">{{ $quiz->description }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Type</h3>
                        <p class="text-gray-900 capitalize">{{ $quiz->type }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Total Marks</h3>
                        <p class="text-gray-900">{{ $quiz->total_marks }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Duration</h3>
                        <p class="text-gray-900">{{ $quiz->duration_minutes }} minutes</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Max Attempts</h3>
                        <p class="text-gray-900">{{ $quiz->max_attempts }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-200">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Available From</h3>
                        <p class="text-gray-900">{{ $quiz->available_from ? $quiz->available_from->format('M d, Y g:i A') : 'No restriction' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Available Until</h3>
                        <p class="text-gray-900">{{ $quiz->available_until ? $quiz->available_until->format('M d, Y g:i A') : 'No restriction' }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-200">
                    @if($quiz->shuffle_questions)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Shuffle Questions
                        </span>
                    @endif
                    @if($quiz->shuffle_answers)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Shuffle Answers
                        </span>
                    @endif
                    @if($quiz->show_results)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Show Results
                        </span>
                    @endif
                </div>
            </div>

            <!-- Questions Summary -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Questions ({{ $quiz->questions->count() }})</h2>
                    <a href="{{ route('teacher.quizzes.questions', $quiz) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        Manage Questions →
                    </a>
                </div>

                @if($quiz->questions && $quiz->questions->count() > 0)
                    <div class="space-y-3">
                        @foreach($quiz->questions as $index => $question)
                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                                <span class="flex-shrink-0 w-6 h-6 flex items-center justify-center bg-indigo-100 text-indigo-700 text-sm font-medium rounded">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-grow">
                                    <p class="text-sm text-gray-900">{{ Str::limit($question->question, 100) }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $question->type) }}</span>
                                        <span class="text-xs text-gray-400">•</span>
                                        <span class="text-xs text-gray-500">{{ $question->marks }} marks</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No questions yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Add questions to your quiz.</p>
                        <div class="mt-4">
                            <a href="{{ route('teacher.quizzes.questions', $quiz) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Add Questions
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Attempts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Student Attempts</h2>
                
                @if($quiz->attempts && $quiz->attempts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Started</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($quiz->attempts as $attempt)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $attempt->student->user->name ?? 'Unknown' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $attempt->started_at ? $attempt->started_at->format('M d, g:i A') : 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $attempt->completed_at ? $attempt->completed_at->format('M d, g:i A') : 'In progress' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($attempt->score !== null)
                                            <span class="text-sm font-medium {{ $attempt->score >= $quiz->total_marks * 0.5 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $attempt->score }} / {{ $quiz->total_marks }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-500">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center py-8 text-gray-500">No attempts yet</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Status</h2>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Status</span>
                        @if($quiz->is_published)
                            @if($quiz->available_until && $quiz->available_until->isPast())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Closed
                                </span>
                            @elseif($quiz->available_from && $quiz->available_from->isFuture())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Scheduled
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                Draft
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Questions</span>
                        <span class="font-medium">{{ $quiz->questions->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Attempts</span>
                        <span class="font-medium">{{ $quiz->attempts ? $quiz->attempts->count() : 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            @if($quiz->attempts && $quiz->attempts->whereNotNull('score')->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h2>
                
                @php
                    $completed = $quiz->attempts->whereNotNull('score');
                    $avgScore = $completed->avg('score');
                    $highScore = $completed->max('score');
                    $lowScore = $completed->min('score');
                @endphp
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Average Score</span>
                        <span class="font-medium">{{ number_format($avgScore, 1) }} / {{ $quiz->total_marks }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Highest Score</span>
                        <span class="font-medium text-green-600">{{ $highScore }} / {{ $quiz->total_marks }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Lowest Score</span>
                        <span class="font-medium text-red-600">{{ $lowScore }} / {{ $quiz->total_marks }}</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                
                <div class="space-y-2">
                    <a href="{{ route('teacher.quizzes.edit', $quiz) }}" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-yellow-100 text-yellow-700 font-medium rounded-lg hover:bg-yellow-200 transition">
                        Edit Quiz
                    </a>
                    <a href="{{ route('teacher.quizzes.questions', $quiz) }}" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-green-100 text-green-700 font-medium rounded-lg hover:bg-green-200 transition">
                        Manage Questions
                    </a>
                    <form action="{{ route('teacher.quizzes.destroy', $quiz) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this quiz? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition">
                            Delete Quiz
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
