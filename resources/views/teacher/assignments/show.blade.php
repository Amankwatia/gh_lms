@extends('layouts.lms')

@section('title', $assignment->title)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.assignments.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1>
                <p class="text-gray-600">
                    {{ $assignment->classSubject->schoolClass->name ?? 'N/A' }} - 
                    {{ $assignment->classSubject->subject->name ?? 'N/A' }}
                </p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('teacher.assignments.edit', $assignment) }}" 
               class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                Edit
            </a>
            <form action="{{ route('teacher.assignments.destroy', $assignment) }}" method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete this assignment?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Assignment Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Assignment Details</h3>
                
                <div class="space-y-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Type</span>
                        <p class="text-gray-900 capitalize">{{ $assignment->type }}</p>
                    </div>
                    
                    <div>
                        <span class="text-sm font-medium text-gray-500">Instructions</span>
                        <div class="mt-1 text-gray-900 prose max-w-none">
                            {!! nl2br(e($assignment->description ?? 'No instructions provided.')) !!}
                        </div>
                    </div>

                    @if($assignment->attachment_path)
                    <div>
                        <span class="text-sm font-medium text-gray-500">Attachment</span>
                        <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank"
                           class="mt-1 inline-flex items-center text-indigo-600 hover:text-indigo-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download Attachment
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Submissions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">
                        Submissions ({{ $assignment->submissions->count() }} / {{ $classStudents->count() }})
                    </h3>
                </div>
                
                <div class="divide-y divide-gray-200">
                    @forelse($classStudents as $classStudent)
                        @php
                            $submission = $assignment->submissions->firstWhere('student_id', $classStudent->student_id);
                        @endphp
                        <div class="px-6 py-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-indigo-600 font-medium">
                                            {{ strtoupper(substr($classStudent->student->user->first_name ?? 'S', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ $classStudent->student->user->full_name ?? 'Unknown Student' }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $classStudent->student->student_id ?? '' }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                    @if($submission)
                                        @if($submission->submitted_at)
                                            <div class="text-right">
                                                <span class="text-sm text-gray-500">Submitted</span>
                                                <p class="text-sm text-gray-700">{{ $submission->submitted_at->format('M d, Y H:i') }}</p>
                                            </div>
                                            
                                            @if($submission->marks_obtained !== null)
                                                <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                                    {{ $submission->marks_obtained }}/{{ $assignment->total_marks }}
                                                </span>
                                            @else
                                                <form action="{{ route('teacher.assignments.grade', [$assignment, $submission]) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    <input type="number" name="marks" min="0" max="{{ $assignment->total_marks }}" 
                                                           placeholder="Marks" required
                                                           class="w-20 px-2 py-1 text-sm border border-gray-300 rounded-lg">
                                                    <button type="submit" class="px-3 py-1 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                                        Grade
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">
                                                In Progress
                                            </span>
                                        @endif
                                    @else
                                        <span class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded-full">
                                            Not Submitted
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            No students enrolled in this class.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Status</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Status</span>
                        @if($assignment->is_published)
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Published</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">Draft</span>
                        @endif
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Total Marks</span>
                        <span class="font-medium text-gray-900">{{ $assignment->total_marks }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Due Date</span>
                        <span class="font-medium {{ $assignment->due_date->isPast() ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $assignment->due_date->format('M d, Y H:i') }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Late Submissions</span>
                        <span class="font-medium text-gray-900">{{ $assignment->allow_late ? 'Allowed' : 'Not Allowed' }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Created</span>
                        <span class="text-gray-700">{{ $assignment->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Statistics</h3>
                
                @php
                    $submitted = $assignment->submissions->whereNotNull('submitted_at')->count();
                    $graded = $assignment->submissions->whereNotNull('marks_obtained')->count();
                    $totalStudents = $classStudents->count();
                    $avgMarks = $assignment->submissions->whereNotNull('marks_obtained')->avg('marks_obtained');
                @endphp
                
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Submitted</span>
                            <span class="font-medium">{{ $submitted }}/{{ $totalStudents }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $totalStudents > 0 ? ($submitted/$totalStudents)*100 : 0 }}%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Graded</span>
                            <span class="font-medium">{{ $graded }}/{{ $submitted }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $submitted > 0 ? ($graded/$submitted)*100 : 0 }}%"></div>
                        </div>
                    </div>
                    
                    @if($avgMarks)
                    <div class="pt-2 border-t border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Average Score</span>
                            <span class="font-medium text-gray-900">{{ number_format($avgMarks, 1) }}/{{ $assignment->total_marks }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
