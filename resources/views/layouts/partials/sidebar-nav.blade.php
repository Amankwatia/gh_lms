{{-- Sidebar Navigation Based on User Role --}}
@php
    $user = Auth::user();
@endphp

{{-- Dashboard (All Users) --}}
<a href="{{ route('dashboard') }}" 
   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>

{{-- Super Admin & School Admin Navigation --}}
@if($user->hasRole('super_admin') || $user->hasRole('school_admin'))
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider">Administration</p>
    </div>

    @if($user->hasRole('super_admin'))
    <a href="{{ route('admin.schools.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.schools.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        Schools
    </a>
    @endif

    <a href="{{ route('admin.users.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
        </svg>
        Users
    </a>

    <a href="{{ route('admin.academic-years.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.academic-years.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        Academic Years
    </a>

    <a href="{{ route('admin.classes.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.classes.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
        </svg>
        Classes
    </a>

    <a href="{{ route('admin.subjects.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.subjects.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
        Subjects
    </a>

    <a href="{{ route('admin.announcements.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
        </svg>
        Announcements
    </a>
@endif

{{-- Teacher Navigation --}}
@if($user->hasRole('teacher'))
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider">Teaching</p>
    </div>

    <a href="{{ route('teacher.assignments.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher.assignments.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Assignments
    </a>

    <a href="{{ route('teacher.quizzes.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher.quizzes.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        Quizzes & Tests
    </a>

    <a href="{{ route('teacher.materials.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher.materials.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Learning Materials
    </a>

    <a href="{{ route('teacher.attendance.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher.attendance.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
        </svg>
        Attendance
    </a>

    <a href="{{ route('teacher.grades.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher.grades.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
        Grades
    </a>
@endif

{{-- Student Navigation --}}
@if($user->hasRole('student'))
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider">Learning</p>
    </div>

    <a href="{{ route('student.assignments.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('student.assignments.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        My Assignments
    </a>

    <a href="{{ route('student.quizzes.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('student.quizzes.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        Quizzes & Tests
    </a>

    <a href="{{ route('student.materials.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('student.materials.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Learning Materials
    </a>

    <a href="{{ route('student.grades.index') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('student.grades.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
        My Grades
    </a>
@endif

{{-- Parent Navigation --}}
@if($user->hasRole('parent'))
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider">My Children</p>
    </div>

    <a href="{{ route('parent.dashboard') }}" 
       class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('parent.dashboard') || request()->routeIs('parent.child*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Children Overview
    </a>
@endif

{{-- Announcements (All Users) --}}
<div class="pt-4">
    <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider">Communication</p>
</div>

<a href="{{ route('announcements.index') }}" 
   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('announcements.*') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
    </svg>
    Announcements
</a>
