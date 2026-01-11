@extends('layouts.lms')

@section('title', isset($assignment) ? 'Edit Assignment' : 'Create Assignment')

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
            <h1 class="text-2xl font-bold text-gray-900">{{ isset($assignment) ? 'Edit Assignment' : 'Create Assignment' }}</h1>
            <p class="text-gray-600">{{ isset($assignment) ? 'Update assignment details' : 'Create a new assignment for your class' }}</p>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ isset($assignment) ? route('teacher.assignments.update', $assignment) : route('teacher.assignments.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if(isset($assignment))
            @method('PUT')
        @endif

        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Assignment Title *</label>
                    <input type="text" name="title" id="title" 
                           value="{{ old('title', $assignment->title ?? '') }}" required
                           placeholder="e.g., Essay on Climate Change"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="class_room_id" class="block text-sm font-medium text-gray-700 mb-1">Class *</label>
                    <select name="class_room_id" id="class_room_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('class_room_id') border-red-500 @enderror">
                        <option value="">Select Class</option>
                        @foreach($classes ?? [] as $class)
                            <option value="{{ $class->id }}" {{ old('class_room_id', $assignment->class_room_id ?? '') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_room_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Subject *</label>
                    <select name="subject_id" id="subject_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('subject_id') border-red-500 @enderror">
                        <option value="">Select Subject</option>
                        @foreach($subjects ?? [] as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id', $assignment->subject_id ?? '') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Instructions *</label>
                    <textarea name="description" id="description" rows="5" required
                              placeholder="Provide detailed instructions for students..."
                              class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $assignment->description ?? '') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Grading & Deadline -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Grading & Deadline</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="total_marks" class="block text-sm font-medium text-gray-700 mb-1">Total Marks *</label>
                    <input type="number" name="total_marks" id="total_marks" 
                           value="{{ old('total_marks', $assignment->total_marks ?? 100) }}" required min="1"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('total_marks') border-red-500 @enderror">
                    @error('total_marks')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                    <input type="datetime-local" name="due_date" id="due_date" 
                           value="{{ old('due_date', isset($assignment) && $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '') }}"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Assignment Type</label>
                    <select name="type" id="type"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="homework" {{ old('type', $assignment->type ?? '') == 'homework' ? 'selected' : '' }}>Homework</option>
                        <option value="classwork" {{ old('type', $assignment->type ?? '') == 'classwork' ? 'selected' : '' }}>Classwork</option>
                        <option value="project" {{ old('type', $assignment->type ?? '') == 'project' ? 'selected' : '' }}>Project</option>
                        <option value="essay" {{ old('type', $assignment->type ?? '') == 'essay' ? 'selected' : '' }}>Essay</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Attachments -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Attachments</h3>
            <div>
                <label for="attachments" class="block text-sm font-medium text-gray-700 mb-1">Upload Files</label>
                <input type="file" name="attachments[]" id="attachments" multiple
                       class="w-full rounded-lg border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-sm text-gray-500">Upload PDFs, documents, or images. Maximum 10MB per file.</p>
            </div>

            @if(isset($assignment) && $assignment->attachments)
            <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Current Attachments</h4>
                <div class="space-y-2">
                    @foreach(json_decode($assignment->attachments) ?? [] as $attachment)
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">{{ basename($attachment) }}</span>
                        <a href="{{ Storage::url($attachment) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                            Download
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Publishing Options -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Publishing Options</h3>
            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" name="is_published" id="is_published" value="1" 
                           {{ old('is_published', $assignment->is_published ?? false) ? 'checked' : '' }}
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="is_published" class="ml-2 block text-sm text-gray-900">
                        Publish immediately
                    </label>
                </div>
                <p class="text-sm text-gray-500">
                    When published, students will be able to see and submit this assignment.
                </p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('teacher.assignments.index') }}" 
               class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                {{ isset($assignment) ? 'Update Assignment' : 'Create Assignment' }}
            </button>
        </div>
    </form>
</div>
@endsection
