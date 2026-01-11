@extends('layouts.lms')

@section('title', 'My Assignments')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">My Assignments</h1>
        <p class="text-gray-600">View and submit your class assignments</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">Pending</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['submitted'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">Submitted</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['graded'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">Graded</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 p-3 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['overdue'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">Overdue</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-2">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('student.assignments.index') }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                All
            </a>
            <a href="{{ route('student.assignments.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'text-gray-600 hover:bg-gray-100' }}">
                Pending
            </a>
            <a href="{{ route('student.assignments.index', ['status' => 'submitted']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'submitted' ? 'bg-green-100 text-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
                Submitted
            </a>
            <a href="{{ route('student.assignments.index', ['status' => 'graded']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'graded' ? 'bg-blue-100 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                Graded
            </a>
        </div>
    </div>

    <!-- Assignments List -->
    <div class="space-y-4">
        @forelse($assignments ?? [] as $assignment)
        @php
            $submission = $assignment->submissions->first();
            $isSubmitted = $submission !== null;
            $isGraded = $submission && $submission->marks_obtained !== null;
            $isOverdue = $assignment->due_date && $assignment->due_date->isPast() && !$isSubmitted;
        @endphp
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 p-2 rounded-lg
                            @if($isGraded) bg-blue-100
                            @elseif($isSubmitted) bg-green-100
                            @elseif($isOverdue) bg-red-100
                            @else bg-yellow-100 @endif">
                            <svg class="w-6 h-6 
                                @if($isGraded) text-blue-600
                                @elseif($isSubmitted) text-green-600
                                @elseif($isOverdue) text-red-600
                                @else text-yellow-600 @endif" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $assignment->title }}</h3>
                            <div class="flex flex-wrap items-center gap-2 mt-1 text-sm text-gray-500">
                                <span>{{ $assignment->subject->name ?? 'Unknown Subject' }}</span>
                                <span>•</span>
                                <span>{{ $assignment->total_marks }} marks</span>
                                @if($assignment->type)
                                <span>•</span>
                                <span class="capitalize">{{ $assignment->type }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <p class="mt-3 text-gray-600 text-sm line-clamp-2">{{ Str::limit($assignment->description, 150) }}</p>
                    
                    <div class="flex flex-wrap items-center gap-4 mt-4">
                        @if($assignment->due_date)
                        <div class="flex items-center text-sm {{ $isOverdue ? 'text-red-600' : 'text-gray-500' }}">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Due: {{ $assignment->due_date->format('M d, Y h:i A') }}
                            @if($isOverdue)
                            <span class="ml-1 text-red-600 font-medium">(Overdue)</span>
                            @endif
                        </div>
                        @endif
                        
                        @if($isGraded)
                        <div class="flex items-center text-sm text-blue-600">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Score: {{ $submission->marks_obtained }}/{{ $assignment->total_marks }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if($isGraded)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        Graded
                    </span>
                    @elseif($isSubmitted)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        Submitted
                    </span>
                    @elseif($isOverdue)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        Overdue
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        Pending
                    </span>
                    @endif
                    
                    <a href="{{ route('student.assignments.show', $assignment) }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition">
                        @if($isSubmitted)
                        View
                        @else
                        Submit
                        @endif
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="mt-4 text-gray-600">No assignments found</p>
            <p class="text-sm text-gray-500">Check back later for new assignments from your teachers.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($assignments) && $assignments->hasPages())
    <div class="mt-6">
        {{ $assignments->links() }}
    </div>
    @endif
</div>
@endsection
