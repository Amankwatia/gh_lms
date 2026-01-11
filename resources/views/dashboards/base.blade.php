@extends('layouts.lms')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome back, {{ Auth::user()->first_name }}!</h2>
                <p class="mt-1 text-green-100">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="hidden md:block">
                <svg class="w-24 h-24 text-green-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($stats as $stat)
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full {{ $stat['bg_color'] ?? 'bg-green-100' }}">
                    {!! $stat['icon'] !!}
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
            </div>
            <div class="p-6">
                @if(count($recentActivity) > 0)
                    <div class="space-y-4">
                        @foreach($recentActivity as $activity)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full {{ $activity['color'] ?? 'bg-gray-100' }} flex items-center justify-center">
                                    {!! $activity['icon'] ?? '<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>' !!}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-800">{{ $activity['message'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No recent activity</p>
                @endif
            </div>
        </div>

        <!-- Announcements -->
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Latest Announcements</h3>
                <a href="{{ route('announcements.index') }}" class="text-sm text-green-600 hover:text-green-800">View all</a>
            </div>
            <div class="p-6">
                @if(count($announcements) > 0)
                    <div class="space-y-4">
                        @foreach($announcements as $announcement)
                        <div class="border-l-4 {{ $announcement->priority === 'urgent' ? 'border-red-500' : ($announcement->priority === 'high' ? 'border-yellow-500' : 'border-green-500') }} pl-4">
                            <h4 class="font-medium text-gray-800">{{ $announcement->title }}</h4>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit(strip_tags($announcement->content), 100) }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $announcement->published_at?->diffForHumans() }}</p>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No announcements</p>
                @endif
            </div>
        </div>
    </div>

    @if(isset($quickActions) && count($quickActions) > 0)
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($quickActions as $action)
                <a href="{{ $action['url'] }}" class="flex flex-col items-center p-4 rounded-lg border border-gray-200 hover:border-green-500 hover:bg-green-50 transition-colors">
                    <div class="p-3 rounded-full {{ $action['bg_color'] ?? 'bg-green-100' }} mb-2">
                        {!! $action['icon'] !!}
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">{{ $action['label'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
