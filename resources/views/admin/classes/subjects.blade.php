@extends('layouts.lms')

@section('title', 'Manage Subjects - ' . $class->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.classes.show', $class) }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manage Subjects</h1>
                <p class="text-gray-600">{{ $class->name }} - {{ $class->school->name }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Current Subjects -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Assigned Subjects ({{ $class->classSubjects->count() }})
                </h3>
            </div>
            
            @if($class->classSubjects->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($class->classSubjects as $classSubject)
                        <div class="px-6 py-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $classSubject->subject->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $classSubject->subject->code }}</p>
                                    @if($classSubject->teacher)
                                        <p class="text-sm text-blue-600 mt-1">
                                            Teacher: {{ $classSubject->teacher->full_name ?? $classSubject->teacher->name ?? 'Unknown' }}
                                        </p>
                                    @else
                                        <p class="text-sm text-yellow-600 mt-1">No teacher assigned</p>
                                    @endif
                                </div>
                                <form action="{{ route('admin.classes.remove-subject', [$class, $classSubject]) }}" method="POST"
                                      onsubmit="return confirm('Remove this subject from the class?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    No subjects assigned to this class.
                </div>
            @endif
        </div>

        <!-- Add Subject -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Add Subject</h3>
            </div>
            
            @if($availableSubjects->count() > 0)
                <form action="{{ route('admin.classes.assign-subjects', $class) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Subject *</label>
                        <select name="subject_id" id="subject_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Subject</option>
                            @foreach($availableSubjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="teacher_id" class="block text-sm font-medium text-gray-700 mb-1">Teacher (Optional)</label>
                        <select name="teacher_id" id="teacher_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">No Teacher Assigned</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->user_id }}">{{ $teacher->user->full_name ?? 'Unknown Teacher' }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        Add Subject
                    </button>
                </form>
            @else
                <div class="p-6 text-center text-gray-500">
                    All available subjects have been assigned to this class.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
