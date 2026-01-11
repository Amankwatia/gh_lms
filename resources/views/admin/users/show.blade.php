@extends('layouts.lms')

@section('title', 'User Details - ' . $user->full_name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->full_name }}</h1>
                <p class="text-gray-600">User profile and details</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            @if($user->id !== auth()->id())
            <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 {{ $user->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white font-medium rounded-lg transition">
                    @if($user->is_active)
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                        Deactivate
                    @else
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Activate
                    @endif
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-indigo-100 mx-auto">
                        <span class="text-3xl font-bold text-indigo-600">
                            {{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}
                        </span>
                    </div>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">{{ $user->full_name }}</h3>
                    <p class="text-gray-500">{{ $user->email }}</p>
                    
                    <div class="mt-4 flex items-center justify-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($user->role == 'super_admin') bg-purple-100 text-purple-800
                            @elseif($user->role == 'school_admin') bg-blue-100 text-blue-800
                            @elseif($user->role == 'teacher') bg-green-100 text-green-800
                            @elseif($user->role == 'student') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucwords(str_replace('_', ' ', $user->role)) }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-200 pt-6 space-y-4">
                    @if($user->phone)
                    <div class="flex items-center text-sm">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="text-gray-600">{{ $user->phone }}</span>
                    </div>
                    @endif
                    
                    @if($user->school)
                    <div class="flex items-center text-sm">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="text-gray-600">{{ $user->school->name }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-sm">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-gray-600">Joined {{ $user->created_at->format('M d, Y') }}</span>
                    </div>

                    @if($user->last_login_at)
                    <div class="flex items-center text-sm">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-gray-600">Last login {{ $user->last_login_at->diffForHumans() }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Role-specific Information -->
            @if($user->role === 'teacher' && $user->teacherProfile)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Teacher Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Staff ID</label>
                        <p class="mt-1 text-gray-900">{{ $user->teacherProfile->staff_id ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Department</label>
                        <p class="mt-1 text-gray-900">{{ $user->teacherProfile->department ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Specialization</label>
                        <p class="mt-1 text-gray-900">{{ $user->teacherProfile->specialization ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Qualification</label>
                        <p class="mt-1 text-gray-900">{{ $user->teacherProfile->qualification ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Employment Date</label>
                        <p class="mt-1 text-gray-900">{{ $user->teacherProfile->employment_date?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($user->role === 'student' && $user->studentProfile)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Student ID</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->student_id ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Class</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->classRoom?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Date of Birth</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->date_of_birth?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Gender</label>
                        <p class="mt-1 text-gray-900">{{ ucfirst($user->studentProfile->gender ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Admission Date</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->admission_date?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Guardian Name</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->guardian_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Guardian Phone</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->guardian_phone ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500">Address</label>
                        <p class="mt-1 text-gray-900">{{ $user->studentProfile->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($user->role === 'parent')
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Children</h3>
                @if($user->children && $user->children->count() > 0)
                <div class="space-y-3">
                    @foreach($user->children as $child)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                <span class="text-yellow-600 font-medium text-sm">
                                    {{ strtoupper(substr($child->first_name, 0, 1) . substr($child->last_name, 0, 1)) }}
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $child->full_name }}</p>
                                <p class="text-sm text-gray-500">{{ $child->studentProfile?->classRoom?->name ?? 'No class assigned' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.users.show', $child) }}" class="text-indigo-600 hover:text-indigo-800">
                            View Profile
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-sm">No children linked to this account.</p>
                @endif
            </div>
            @endif

            <!-- Activity / Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Activity</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $user->created_at->diffInDays(now()) }}</p>
                        <p class="text-sm text-gray-500">Days Active</p>
                    </div>
                    @if($user->role === 'teacher')
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $user->teacherClasses?->count() ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Classes</p>
                    </div>
                    @endif
                    @if($user->role === 'student')
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $user->assignmentSubmissions?->count() ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Submissions</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $user->quizAttempts?->count() ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Quiz Attempts</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
