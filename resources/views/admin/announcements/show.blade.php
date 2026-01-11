<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Announcement Details') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Status Badges -->
                    <div class="flex items-center gap-2 mb-4">
                        @if($announcement->is_pinned)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                📌 Pinned
                            </span>
                        @endif
                        
                        @if($announcement->is_published)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                ✓ Published
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                Draft
                            </span>
                        @endif
                        
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            {{ $announcement->priority == 'urgent' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $announcement->priority == 'high' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $announcement->priority == 'normal' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $announcement->priority == 'low' ? 'bg-gray-100 text-gray-600' : '' }}">
                            {{ ucfirst($announcement->priority) }} Priority
                        </span>
                        
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                            Target: {{ ucfirst($announcement->target_audience) }}
                        </span>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $announcement->title }}</h1>
                    
                    <!-- Metadata -->
                    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-6 pb-6 border-b">
                        <div>
                            <span class="font-medium">School:</span>
                            {{ $announcement->school ? $announcement->school->name : 'Global (All Schools)' }}
                        </div>
                        <div>
                            <span class="font-medium">Author:</span>
                            {{ $announcement->author->name ?? 'Unknown' }}
                        </div>
                        <div>
                            <span class="font-medium">Created:</span>
                            {{ $announcement->created_at->format('M d, Y \a\t H:i') }}
                        </div>
                        @if($announcement->published_at)
                        <div>
                            <span class="font-medium">Published:</span>
                            {{ $announcement->published_at->format('M d, Y \a\t H:i') }}
                        </div>
                        @endif
                        @if($announcement->expires_at)
                        <div class="{{ $announcement->expires_at->isPast() ? 'text-red-600' : '' }}">
                            <span class="font-medium">Expires:</span>
                            {{ $announcement->expires_at->format('M d, Y') }}
                            @if($announcement->expires_at->isPast())
                                (Expired)
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Content -->
                    <div class="prose max-w-none mb-6">
                        {!! nl2br(e($announcement->content)) !!}
                    </div>
                    
                    <!-- Actions -->
                    <div class="mt-6 pt-6 border-t flex flex-wrap gap-3">
                        @if($announcement->is_published)
                            <form action="{{ route('admin.announcements.unpublish', $announcement) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Unpublish
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.announcements.publish', $announcement) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Publish Now
                                </button>
                            </form>
                        @endif
                        
                        @if($announcement->is_pinned)
                            <form action="{{ route('admin.announcements.unpin', $announcement) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                    Unpin
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.announcements.pin', $announcement) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                    Pin
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
