@extends('layouts.lms')

@section('title', 'Manage Students - ' . $class->name)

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
                <h1 class="text-2xl font-bold text-gray-900">Manage Students</h1>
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
        <!-- Current Students -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Current Students ({{ $class->classStudents->count() }}/{{ $class->capacity }})
                </h3>
            </div>
            
            @if($class->classStudents->count() > 0)
                <div class="divide-y divide-gray-200 max-h-[500px] overflow-y-auto">
                    @foreach($class->classStudents as $enrollment)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium mr-3">
                                    {{ substr($enrollment->student->user->first_name ?? '', 0, 1) }}{{ substr($enrollment->student->user->last_name ?? '', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">
                                        {{ $enrollment->student->user->full_name ?? 'Unknown Student' }}
                                    </p>
                                    <p class="text-sm text-gray-500">{{ $enrollment->student->student_id ?? '' }}</p>
                                </div>
                            </div>
                            <form action="{{ route('admin.classes.remove-student', [$class, $enrollment->student]) }}" method="POST"
                                  onsubmit="return confirm('Remove this student from the class?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    No students enrolled in this class.
                </div>
            @endif
        </div>

        <!-- Add Students -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Available Students</h3>
            </div>
            
            @if($availableStudents->count() > 0)
                <form action="{{ route('admin.classes.assign-students', $class) }}" method="POST">
                    @csrf
                    <div class="divide-y divide-gray-200 max-h-[400px] overflow-y-auto">
                        @foreach($availableStudents as $student)
                            <label class="px-6 py-4 flex items-center hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-4">
                                <div class="flex items-center flex-1">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-medium mr-3">
                                        {{ substr($student->user->first_name ?? '', 0, 1) }}{{ substr($student->user->last_name ?? '', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ $student->user->full_name ?? 'Unknown Student' }}
                                        </p>
                                        <p class="text-sm text-gray-500">{{ $student->student_id ?? '' }}</p>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200">
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                            Add Selected Students
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 text-center text-gray-500">
                    No available students to add. All students are already enrolled or there are no students in this school.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
