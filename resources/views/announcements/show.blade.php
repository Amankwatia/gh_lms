@extends('layouts.lms')

@section('title', $announcement->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <div class="flex items-center gap-4">
        <a href="{{ route('announcements.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-lg font-medium text-gray-600">Back to Announcements</h1>
    </div>

    <!-- Announcement Content -->
    <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-200 {{ $announcement->is_pinned ? 'bg-yellow-50' : '' }}">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                @if($announcement->is_pinned)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a.75.75 0 01.75.75v5.59l1.95-2.1a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0L6.2 7.26a.75.75 0 111.1-1.02l1.95 2.1V2.75A.75.75 0 0110 2z"/>
                    </svg>
                    Pinned
                </span>
                @endif
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    @if($announcement->type == 'urgent') bg-red-100 text-red-800
                    @elseif($announcement->type == 'event') bg-purple-100 text-purple-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($announcement->type) }}
                </span>
                @if($announcement->school)
                <span class="text-sm text-gray-500">{{ $announcement->school->name }}</span>
                @else
                <span class="text-sm text-indigo-600 font-medium">System-wide Announcement</span>
                @endif
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900">{{ $announcement->title }}</h1>
            
            <div class="flex flex-wrap items-center gap-4 mt-4 text-sm text-gray-500">
                <div class="flex items-center">
                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center mr-2">
                        <span class="text-indigo-600 font-medium text-xs">
                            {{ strtoupper(substr($announcement->user->first_name ?? 'A', 0, 1) . substr($announcement->user->last_name ?? 'D', 0, 1)) }}
                        </span>
                    </div>
                    <span>{{ $announcement->user->full_name ?? 'Admin' }}</span>
                </div>
                <span>•</span>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $announcement->published_at?->format('F d, Y') ?? $announcement->created_at->format('F d, Y') }}
                </div>
                <span>•</span>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $announcement->published_at?->format('h:i A') ?? $announcement->created_at->format('h:i A') }}
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="prose prose-indigo max-w-none">
                {!! nl2br(e($announcement->content)) !!}
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">
                    Target audience: <span class="font-medium capitalize">{{ $announcement->audience }}</span>
                </span>
                <div class="flex items-center gap-2">
                    <button onclick="window.print()" class="inline-flex items-center px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-200 rounded-lg transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Announcements -->
    @if(isset($relatedAnnouncements) && $relatedAnnouncements->isNotEmpty())
    <div class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-900">Related Announcements</h2>
        @foreach($relatedAnnouncements as $related)
        <a href="{{ route('announcements.show', $related) }}" class="block bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                    @if($related->type == 'urgent') bg-red-100 text-red-800
                    @elseif($related->type == 'event') bg-purple-100 text-purple-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($related->type) }}
                </span>
                <span class="text-xs text-gray-500">{{ $related->published_at?->diffForHumans() ?? $related->created_at->diffForHumans() }}</span>
            </div>
            <h3 class="font-medium text-gray-900">{{ $related->title }}</h3>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
