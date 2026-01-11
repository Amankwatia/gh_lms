<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Announcements') }}
                @if(isset($school) && $school)
                    <span class="text-sm font-normal text-gray-500">- {{ $school->name }}</span>
                @endif
            </h2>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Create Announcement
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Quick Create Button -->
            <div class="mb-6 flex justify-end">
                <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    + New Announcement
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.announcements.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Search...">
                        </div>
                        
                        @if($schools->count() > 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">School</label>
                            <select name="school_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Schools</option>
                                @foreach($schools as $s)
                                    <option value="{{ $s->id }}" {{ request('school_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Status</option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="pinned" {{ request('status') == 'pinned' ? 'selected' : '' }}>Pinned</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                            <select name="priority" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Priorities</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Target</label>
                            <select name="target_audience" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Targets</option>
                                <option value="all" {{ request('target_audience') == 'all' ? 'selected' : '' }}>Everyone</option>
                                <option value="admins" {{ request('target_audience') == 'admins' ? 'selected' : '' }}>Admins</option>
                                <option value="teachers" {{ request('target_audience') == 'teachers' ? 'selected' : '' }}>Teachers</option>
                                <option value="students" {{ request('target_audience') == 'students' ? 'selected' : '' }}>Students</option>
                                <option value="parents" {{ request('target_audience') == 'parents' ? 'selected' : '' }}>Parents</option>
                            </select>
                        </div>
                        
                        <div class="flex items-end gap-2">
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('admin.announcements.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Announcements List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($announcements->count() > 0)
                        <div class="space-y-4">
                            @foreach($announcements as $announcement)
                                <div class="border rounded-lg p-4 {{ $announcement->is_pinned ? 'bg-yellow-50 border-yellow-300' : 'bg-white' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                @if($announcement->is_pinned)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        📌 Pinned
                                                    </span>
                                                @endif
                                                
                                                @if($announcement->is_published)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                        Published
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                        Draft
                                                    </span>
                                                @endif
                                                
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                    {{ $announcement->priority == 'urgent' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $announcement->priority == 'high' ? 'bg-orange-100 text-orange-800' : '' }}
                                                    {{ $announcement->priority == 'normal' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $announcement->priority == 'low' ? 'bg-gray-100 text-gray-600' : '' }}">
                                                    {{ ucfirst($announcement->priority) }}
                                                </span>
                                                
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                                    {{ ucfirst($announcement->target_audience) }}
                                                </span>
                                            </div>
                                            
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                <a href="{{ route('admin.announcements.show', $announcement) }}" class="hover:text-blue-600">
                                                    {{ $announcement->title }}
                                                </a>
                                            </h3>
                                            
                                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($announcement->content, 200) }}</p>
                                            
                                            <div class="mt-2 text-xs text-gray-500">
                                                @if($announcement->school)
                                                    <span>{{ $announcement->school->name }}</span> •
                                                @else
                                                    <span>Global</span> •
                                                @endif
                                                <span>By {{ $announcement->author->name ?? 'Unknown' }}</span> •
                                                <span>{{ $announcement->created_at->diffForHumans() }}</span>
                                                @if($announcement->expires_at)
                                                    • <span class="{{ $announcement->expires_at->isPast() ? 'text-red-500' : '' }}">
                                                        Expires: {{ $announcement->expires_at->format('M d, Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 ml-4">
                                            <a href="{{ route('admin.announcements.show', $announcement) }}" 
                                               class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                            <a href="{{ route('admin.announcements.edit', $announcement) }}" 
                                               class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            
                                            @if($announcement->is_published)
                                                <form action="{{ route('admin.announcements.unpublish', $announcement) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm">Unpublish</button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.announcements.publish', $announcement) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 text-sm">Publish</button>
                                                </form>
                                            @endif
                                            
                                            @if($announcement->is_pinned)
                                                <form action="{{ route('admin.announcements.unpin', $announcement) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900 text-sm">Unpin</button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.announcements.pin', $announcement) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900 text-sm">Pin</button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6">
                            {{ $announcements->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No announcements</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new announcement.</p>
                            <div class="mt-6">
                                <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Create Announcement
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
