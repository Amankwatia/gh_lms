@extends('layouts.lms')

@section('title', 'Edit Quiz')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Quiz</h1>
            <p class="text-gray-600">{{ $quiz->title }}</p>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('teacher.quizzes.update', $quiz) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="class_subject_id" class="block text-sm font-medium text-gray-700 mb-1">Class & Subject *</label>
                            <select name="class_subject_id" id="class_subject_id" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('class_subject_id') border-red-500 @enderror">
                                <option value="">Select Class & Subject</option>
                                @foreach($classSubjects ?? [] as $cs)
                                    <option value="{{ $cs->id }}" {{ old('class_subject_id', $quiz->class_subject_id) == $cs->id ? 'selected' : '' }}>
                                        {{ $cs->schoolClass->name ?? 'N/A' }} - {{ $cs->subject->name ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_subject_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $quiz->title) }}" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror"
                                   placeholder="e.g., Chapter 5 Quiz">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror"
                                      placeholder="Instructions or description for students...">{{ old('description', $quiz->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                                <select name="type" id="type" required
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="quiz" {{ old('type', $quiz->type) == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                    <option value="test" {{ old('type', $quiz->type) == 'test' ? 'selected' : '' }}>Test</option>
                                    <option value="exam" {{ old('type', $quiz->type) == 'exam' ? 'selected' : '' }}>Exam</option>
                                </select>
                            </div>
                            <div>
                                <label for="total_marks" class="block text-sm font-medium text-gray-700 mb-1">Total Marks *</label>
                                <input type="number" name="total_marks" id="total_marks" value="{{ old('total_marks', $quiz->total_marks) }}" required min="1"
                                       class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timing -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Timing & Duration</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="duration_minutes" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                            <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $quiz->duration_minutes) }}" required min="1"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="mt-1 text-sm text-gray-500">How long students have to complete the quiz</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="available_from" class="block text-sm font-medium text-gray-700 mb-1">Available From</label>
                                <input type="datetime-local" name="available_from" id="available_from" 
                                       value="{{ old('available_from', $quiz->available_from ? $quiz->available_from->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="available_until" class="block text-sm font-medium text-gray-700 mb-1">Available Until</label>
                                <input type="datetime-local" name="available_until" id="available_until" 
                                       value="{{ old('available_until', $quiz->available_until ? $quiz->available_until->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Settings -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Settings</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="max_attempts" class="block text-sm font-medium text-gray-700 mb-1">Max Attempts</label>
                            <input type="number" name="max_attempts" id="max_attempts" value="{{ old('max_attempts', $quiz->max_attempts) }}" min="1"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="mt-1 text-sm text-gray-500">Number of times student can attempt</p>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="hidden" name="shuffle_questions" value="0">
                                <input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions', $quiz->shuffle_questions) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Shuffle questions</span>
                            </label>

                            <label class="flex items-center">
                                <input type="hidden" name="shuffle_answers" value="0">
                                <input type="checkbox" name="shuffle_answers" value="1" {{ old('shuffle_answers', $quiz->shuffle_answers) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Shuffle answers</span>
                            </label>

                            <label class="flex items-center">
                                <input type="hidden" name="show_results" value="0">
                                <input type="checkbox" name="show_results" value="1" {{ old('show_results', $quiz->show_results) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Show results to student</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Publish -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Publish</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $quiz->is_published) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Published</span>
                        </label>
                        <p class="text-sm text-gray-500">Uncheck to save as draft</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col gap-3">
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition">
                        Update Quiz
                    </button>
                    <a href="{{ route('teacher.quizzes.show', $quiz) }}" 
                       class="w-full px-4 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
