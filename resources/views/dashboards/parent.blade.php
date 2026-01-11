@extends('layouts.lms')

@section('title', 'Parent Dashboard')
@section('page-title', 'My Children')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome, {{ Auth::user()->first_name }}!</h2>
                <p class="mt-1 text-blue-200">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="hidden md:block">
                <svg class="w-20 h-20 text-blue-300 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Children Cards -->
    @if(isset($childrenSummary) && count($childrenSummary) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($childrenSummary as $child)
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <!-- Child Header -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center">
                            <span class="text-green-600 font-bold text-xl">{{ strtoupper(substr($child['student']->user->first_name ?? 'S', 0, 1)) }}</span>
                        </div>
                        <div class="ml-3 text-white">
                            <h3 class="font-bold text-lg">{{ $child['student']->user->full_name ?? 'Student' }}</h3>
                            <p class="text-sm text-green-100">{{ $child['class']->name ?? 'Class N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="p-4">
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($child['attendance_rate'], 0) }}%</p>
                            <p class="text-xs text-gray-500">Attendance</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ $child['average_grade'] ? number_format($child['average_grade'], 0) . '%' : 'N/A' }}</p>
                            <p class="text-xs text-gray-500">Average</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ $child['pending_assignments'] }}</p>
                            <p class="text-xs text-gray-500">Pending</p>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="space-y-2">
                        <a href="{{ route('parent.child', $child['student']) }}" 
                           class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <span class="text-sm text-gray-700">View Details</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="{{ route('parent.child.grades', $child['student']) }}" 
                           class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <span class="text-sm text-gray-700">View Grades</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="{{ route('parent.child.attendance', $child['student']) }}" 
                           class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <span class="text-sm text-gray-700">View Attendance</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-800 mb-2">No Children Linked</h3>
            <p class="text-gray-500">Contact the school administrator to link your children to your account.</p>
        </div>
    @endif

    <!-- Announcements -->
    <div class="bg-white rounded-xl shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">School Announcements</h3>
            <a href="{{ route('announcements.index') }}" class="text-sm text-green-600 hover:text-green-800">View all</a>
        </div>
        <div class="p-6">
            @if(isset($announcements) && count($announcements) > 0)
                <div class="space-y-4">
                    @foreach($announcements as $announcement)
                    <div class="border-l-4 {{ $announcement->priority === 'urgent' ? 'border-red-500' : ($announcement->priority === 'high' ? 'border-yellow-500' : 'border-green-500') }} pl-4">
                        <h4 class="font-medium text-gray-800">{{ $announcement->title }}</h4>
                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit(strip_tags($announcement->content), 150) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $announcement->published_at?->diffForHumans() }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No announcements</p>
            @endif
        </div>
    </div>
</div>
@endsection
