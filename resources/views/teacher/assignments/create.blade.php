@extends('layouts.lms')

@section('title', 'Create Assignment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('teacher.assignments.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Create Assignment</h1>
            <p class="text-gray-600">Create a new assignment for your class</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('teacher.assignments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Assignment Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           placeholder="e.g., Essay on Climate Change"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label for="class_subject_id" class="block text-sm font-medium text-gray-700 mb-1">Class & Subject *</label>
                    <select name="class_subject_id" id="class_subject_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Class & Subject</option>
                        @foreach($classSubjects as $cs)
                            <option value="{{ $cs->id }}" {{ old('class_subject_id') == $cs->id ? 'selected' : '' }}>
                                {{ $cs->schoolClass->name ?? 'N/A' }} - {{ $cs->subject->name ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Instructions</label>
                    <textarea name="description" id="description" rows="5"
                              placeholder="Provide detailed instructions for students..."
                              class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Grading & Deadline -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Grading & Deadline</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Assignment Type *</label>
                    <select name="type" id="type" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="homework" {{ old('type') == 'homework' ? 'selected' : '' }}>Homework</option>
                        <option value="classwork" {{ old('type') == 'classwork' ? 'selected' : '' }}>Classwork</option>
                        <option value="project" {{ old('type') == 'project' ? 'selected' : '' }}>Project</option>
                    </select>
                </div>

                <div>
                    <label for="total_marks" class="block text-sm font-medium text-gray-700 mb-1">Total Marks *</label>
                    <input type="number" name="total_marks" id="total_marks" 
                           value="{{ old('total_marks', 100) }}" required min="1" max="100"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date *</label>
                    <input type="datetime-local" name="due_date" id="due_date" 
                           value="{{ old('due_date') }}" required
                           min="{{ now()->format('Y-m-d\TH:i') }}"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="md:col-span-3">
                    <label class="flex items-center">
                        <input type="checkbox" name="allow_late" value="1" {{ old('allow_late') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Allow late submissions</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Attachments -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Attachments (Optional)</h3>
            <div>
                <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1">Upload File</label>
                <input type="file" name="attachment" id="attachment"
                       class="w-full rounded-lg border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-sm text-gray-500">Upload PDF, DOC, or image files. Maximum 10MB.</p>
            </div>
        </div>

        <!-- Publishing Options -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Publishing Options</h3>
            <div class="space-y-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Publish immediately</span>
                </label>
                <p class="text-sm text-gray-500">If unchecked, the assignment will be saved as a draft.</p>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('teacher.assignments.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Create Assignment
            </button>
        </div>
    </form>
</div>
@endsection
