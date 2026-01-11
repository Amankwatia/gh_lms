@extends('layouts.lms')

@section('title', 'Announcements')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Announcements</h1>
            <p class="text-gray-600">Stay updated with the latest news and information</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-2">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('announcements.index') }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('type') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                All
            </a>
            <a href="{{ route('announcements.index', ['type' => 'general']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('type') == 'general' ? 'bg-gray-200 text-gray-800' : 'text-gray-600 hover:bg-gray-100' }}">
                General
            </a>
            <a href="{{ route('announcements.index', ['type' => 'urgent']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('type') == 'urgent' ? 'bg-red-100 text-red-700' : 'text-gray-600 hover:bg-gray-100' }}">
                Urgent
            </a>
            <a href="{{ route('announcements.index', ['type' => 'event']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium {{ request('type') == 'event' ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                Events
            </a>
        </div>
    </div>

    <!-- Pinned Announcements -->
    @php
        $pinnedAnnouncements = $announcements->where('is_pinned', true);
        $regularAnnouncements = $announcements->where('is_pinned', false);
    @endphp

    @if($pinnedAnnouncements->isNotEmpty())
    <div class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 2a.75.75 0 01.75.75v5.59l1.95-2.1a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0L6.2 7.26a.75.75 0 111.1-1.02l1.95 2.1V2.75A.75.75 0 0110 2z"/>
                <path d="M5.273 4.5a1.25 1.25 0 00-1.205.918l-1.523 5.52c-.006.02-.01.041-.015.062H6a1 1 0 01.894.553l.448.894a1 1 0 00.894.553h3.528a1 1 0 00.894-.553l.448-.894A1 1 0 0114 11.5h3.47a1.318 1.318 0 00-.015-.062l-1.523-5.52a1.25 1.25 0 00-1.205-.918H5.273z"/>
            </svg>
            Pinned
        </h2>
        @foreach($pinnedAnnouncements as $announcement)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($announcement->type == 'urgent') bg-red-100 text-red-800
                            @elseif($announcement->type == 'event') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($announcement->type) }}
                        </span>
                        @if($announcement->school)
                        <span class="text-xs text-gray-500">{{ $announcement->school->name }}</span>
                        @else
                        <span class="text-xs text-indigo-600 font-medium">System-wide</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                    <p class="mt-2 text-gray-600">{{ Str::limit($announcement->content, 200) }}</p>
                    <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                        <span>By {{ $announcement->user->full_name ?? 'Admin' }}</span>
                        <span>•</span>
                        <span>{{ $announcement->published_at?->diffForHumans() ?? $announcement->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            @if(strlen($announcement->content) > 200)
            <div class="mt-4">
                <a href="{{ route('announcements.show', $announcement) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    Read more →
                </a>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <!-- Regular Announcements -->
    <div class="space-y-4">
        @if($pinnedAnnouncements->isNotEmpty())
        <h2 class="text-lg font-semibold text-gray-900">Recent Announcements</h2>
        @endif

        @forelse($regularAnnouncements as $announcement)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($announcement->type == 'urgent') bg-red-100 text-red-800
                            @elseif($announcement->type == 'event') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($announcement->type) }}
                        </span>
                        @if($announcement->school)
                        <span class="text-xs text-gray-500">{{ $announcement->school->name }}</span>
                        @else
                        <span class="text-xs text-indigo-600 font-medium">System-wide</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                    <p class="mt-2 text-gray-600">{{ Str::limit($announcement->content, 200) }}</p>
                    <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                        <span>By {{ $announcement->user->full_name ?? 'Admin' }}</span>
                        <span>•</span>
                        <span>{{ $announcement->published_at?->diffForHumans() ?? $announcement->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            @if(strlen($announcement->content) > 200)
            <div class="mt-4">
                <a href="{{ route('announcements.show', $announcement) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    Read more →
                </a>
            </div>
            @endif
        </div>
        @empty
        @if($pinnedAnnouncements->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
            <p class="mt-4 text-gray-600">No announcements yet</p>
            <p class="text-sm text-gray-500">Check back later for updates and news.</p>
        </div>
        @endif
        @endforelse
    </div>

    <!-- Pagination -->
    @if($announcements->hasPages())
    <div class="mt-6">
        {{ $announcements->links() }}
    </div>
    @endif
</div>
@endsection
