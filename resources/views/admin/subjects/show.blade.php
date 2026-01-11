@extends('layouts.lms')

@section('title', $subject->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.subjects.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $subject->name }}</h1>
                <p class="text-gray-600">{{ $subject->code }}</p>
            </div>
        </div>
        <a href="{{ route('admin.subjects.edit', $subject) }}" 
           class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subject Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Subject Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Subject Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $subject->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Code</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-sm font-medium bg-gray-100 text-gray-800">
                                {{ $subject->code }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Type</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $subject->is_elective ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $subject->is_elective ? 'Elective' : 'Core' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Credit Hours</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $subject->credit_hours }} hours</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $subject->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $subject->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Scope</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($subject->school_id)
                                School-specific
                            @else
                                Global (All Schools)
                            @endif
                        </dd>
                    </div>
                    @if($subject->description)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $subject->description }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Assigned to Classes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Assigned to Classes ({{ $subject->classSubjects->count() }})</h3>
                
                @if($subject->classSubjects->count() > 0)
                    <div class="space-y-3">
                        @foreach($subject->classSubjects as $classSubject)
                            <div class="p-4 bg-gray-50 rounded-lg flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $classSubject->schoolClass->name ?? 'Unknown Class' }}</p>
                                    <p class="text-sm text-gray-500">{{ $classSubject->schoolClass->level ?? '' }}</p>
                                </div>
                                <div class="text-right">
                                    @if($classSubject->teacher)
                                        <p class="text-sm text-gray-600">{{ $classSubject->teacher->user->full_name ?? 'Unknown Teacher' }}</p>
                                        <p class="text-xs text-gray-500">Teacher</p>
                                    @else
                                        <span class="text-sm text-yellow-600">No teacher assigned</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">This subject is not assigned to any classes.</p>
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
                        <span class="text-sm font-medium text-gray-700">Classes</span>
                        <span class="text-lg font-bold text-blue-600">{{ $subject->classSubjects->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Credit Hours</span>
                        <span class="text-lg font-bold text-green-600">{{ $subject->credit_hours }}</span>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
                <h3 class="text-lg font-semibold text-red-600 mb-4">Danger Zone</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Deleting this subject will remove it from all classes. This action cannot be undone.
                </p>
                <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this subject? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                        Delete Subject
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
