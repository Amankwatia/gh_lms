@extends('layouts.lms')

@section('title', $class->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.classes.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $class->name }}</h1>
                <p class="text-gray-600">{{ $class->school->name }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.classes.students', $class) }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                </svg>
                Manage Students
            </a>
            <a href="{{ route('admin.classes.subjects', $class) }}" 
               class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Manage Subjects
            </a>
            <a href="{{ route('admin.classes.edit', $class) }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Class Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Class Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Class Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">School</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->school->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Level</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->level }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stream</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->stream ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Room</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->room ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Capacity</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $class->capacity }} students</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $class->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Students List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Students ({{ $class->classStudents->count() }})</h3>
                    <a href="{{ route('admin.classes.students', $class) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Manage Students →
                    </a>
                </div>
                
                @if($class->classStudents->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($class->classStudents->take(5) as $enrollment)
                            <div class="py-3 flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-sm font-medium mr-3">
                                        {{ substr($enrollment->student->user->first_name ?? '', 0, 1) }}{{ substr($enrollment->student->user->last_name ?? '', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $enrollment->student->user->full_name ?? 'Unknown Student' }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $enrollment->student->student_id ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($class->classStudents->count() > 5)
                        <p class="mt-4 text-sm text-gray-500 text-center">
                            And {{ $class->classStudents->count() - 5 }} more students...
                        </p>
                    @endif
                @else
                    <p class="text-gray-500 text-center py-4">No students enrolled in this class.</p>
                @endif
            </div>

            <!-- Subjects List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Subjects ({{ $class->classSubjects->count() }})</h3>
                    <a href="{{ route('admin.classes.subjects', $class) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Manage Subjects →
                    </a>
                </div>
                
                @if($class->classSubjects->count() > 0)
                    <div class="space-y-3">
                        @foreach($class->classSubjects as $classSubject)
                            <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $classSubject->subject->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $classSubject->subject->code }}</p>
                                </div>
                                <div class="text-right">
                                    @if($classSubject->teacher)
                                        <p class="text-sm text-gray-600">{{ $classSubject->teacher->user->full_name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-gray-500">Teacher</p>
                                    @else
                                        <span class="text-sm text-yellow-600">No teacher assigned</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No subjects assigned to this class.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Students</span>
                        <span class="text-lg font-bold text-blue-600">{{ $class->classStudents->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Subjects</span>
                        <span class="text-lg font-bold text-purple-600">{{ $class->classSubjects->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Capacity</span>
                        <span class="text-lg font-bold text-green-600">{{ $class->capacity }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Available</span>
                        <span class="text-lg font-bold text-yellow-600">{{ max(0, $class->capacity - $class->classStudents->count()) }}</span>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
                <h3 class="text-lg font-semibold text-red-600 mb-4">Danger Zone</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Deleting this class will remove all student enrollments and subject assignments. This action cannot be undone.
                </p>
                <form action="{{ route('admin.classes.destroy', $class) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this class? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                        Delete Class
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
