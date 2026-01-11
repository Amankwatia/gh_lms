@extends('layouts.lms')

@section('title', 'Teacher Dashboard')
@section('page-title', 'Teacher Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome, {{ Auth::user()->first_name }}!</h2>
                <p class="mt-1 text-purple-200">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-sm text-purple-200">Teaching</p>
                <p class="text-lg font-semibold">{{ $stats['classes'] ?? 0 }} Classes</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- My Classes -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">My Classes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['classes'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Students</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['students'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Submissions -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Pending Grading</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_submissions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Materials Uploaded -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Materials</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['materials'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- My Classes -->
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">My Classes</h3>
            </div>
            <div class="p-6">
                @if(isset($classes) && count($classes) > 0)
                    <div class="space-y-3">
                        @foreach($classes as $classSubject)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-800">{{ $classSubject->schoolClass->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $classSubject->subject->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $classSubject->schoolClass->classStudents->count() ?? 0 }} students</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('teacher.attendance.index', ['class_subject_id' => $classSubject->id]) }}" 
                                   class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full hover:bg-green-200">
                                    Attendance
                                </a>
                                <a href="{{ route('teacher.grades.index', ['class_subject_id' => $classSubject->id]) }}" 
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full hover:bg-blue-200">
                                    Grades
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No classes assigned</p>
                @endif
            </div>
        </div>

        <!-- Recent Submissions -->
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Recent Submissions</h3>
                <a href="{{ route('teacher.assignments.index') }}" class="text-sm text-green-600 hover:text-green-800">View all</a>
            </div>
            <div class="p-6">
                @if(isset($recentSubmissions) && count($recentSubmissions) > 0)
                    <div class="space-y-4">
                        @foreach($recentSubmissions as $submission)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $submission->student->user->full_name ?? 'Unknown' }}</p>
                                <p class="text-sm text-gray-500">{{ $submission->assignment->title ?? 'Assignment' }}</p>
                            </div>
                            <div class="text-right">
                                @if($submission->marks_obtained !== null)
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                        Graded: {{ $submission->marks_obtained }}/{{ $submission->assignment->total_marks }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                        Pending
                                    </span>
                                @endif
                                <p class="text-xs text-gray-400 mt-1">{{ $submission->submitted_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No recent submissions</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('teacher.assignments.create') }}" class="flex flex-col items-center p-4 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="p-3 rounded-full bg-purple-100 mb-2">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">New Assignment</span>
                </a>

                <a href="{{ route('teacher.quizzes.create') }}" class="flex flex-col items-center p-4 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="p-3 rounded-full bg-blue-100 mb-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">New Quiz</span>
                </a>

                <a href="{{ route('teacher.materials.create') }}" class="flex flex-col items-center p-4 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="p-3 rounded-full bg-green-100 mb-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Upload Material</span>
                </a>

                <a href="{{ route('teacher.attendance.index') }}" class="flex flex-col items-center p-4 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="p-3 rounded-full bg-yellow-100 mb-2">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Take Attendance</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
