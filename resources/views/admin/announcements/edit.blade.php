<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Announcement') }}
            </h2>
            <a href="{{ route('admin.announcements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Title -->
                            <div class="md:col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $announcement->title) }}" required
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="Enter announcement title">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Content -->
                            <div class="md:col-span-2">
                                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                                <textarea name="content" id="content" rows="8" required
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                          placeholder="Enter announcement content">{{ old('content', $announcement->content) }}</textarea>
                                @error('content')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Priority -->
                            <div>
                                <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                                <select name="priority" id="priority" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="low" {{ old('priority', $announcement->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="normal" {{ old('priority', $announcement->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="high" {{ old('priority', $announcement->priority) == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="urgent" {{ old('priority', $announcement->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                @error('priority')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Target Audience -->
                            <div>
                                <label for="target_audience" class="block text-sm font-medium text-gray-700 mb-1">Target Audience *</label>
                                <select name="target_audience" id="target_audience" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="all" {{ old('target_audience', $announcement->target_audience) == 'all' ? 'selected' : '' }}>Everyone</option>
                                    <option value="admins" {{ old('target_audience', $announcement->target_audience) == 'admins' ? 'selected' : '' }}>Admins Only</option>
                                    <option value="teachers" {{ old('target_audience', $announcement->target_audience) == 'teachers' ? 'selected' : '' }}>Teachers Only</option>
                                    <option value="students" {{ old('target_audience', $announcement->target_audience) == 'students' ? 'selected' : '' }}>Students Only</option>
                                    <option value="parents" {{ old('target_audience', $announcement->target_audience) == 'parents' ? 'selected' : '' }}>Parents Only</option>
                                </select>
                                @error('target_audience')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- School (Super Admin Only) -->
                            @if($schools->count() > 0)
                            <div>
                                <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School</label>
                                <select name="school_id" id="school_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Global (All Schools)</option>
                                    @foreach($schools as $s)
                                        <option value="{{ $s->id }}" {{ old('school_id', $announcement->school_id) == $s->id ? 'selected' : '' }}>
                                            {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Leave empty to make this a global announcement.</p>
                                @error('school_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            @elseif($school)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">School</label>
                                <input type="text" value="{{ $school->name }}" disabled
                                       class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                <input type="hidden" name="school_id" value="{{ $school->id }}">
                            </div>
                            @endif
                            
                            <!-- Expires At -->
                            <div>
                                <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">Expires At</label>
                                <input type="date" name="expires_at" id="expires_at" 
                                       value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                <p class="mt-1 text-xs text-gray-500">Leave empty for no expiration.</p>
                                @error('expires_at')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Options -->
                            <div class="md:col-span-2">
                                <div class="flex items-center gap-6">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="is_published" value="1" 
                                               {{ old('is_published', $announcement->is_published) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Published</span>
                                    </label>
                                    
                                    <label class="flex items-center">
                                        <input type="checkbox" name="is_pinned" value="1" 
                                               {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-yellow-600 shadow-sm focus:border-yellow-500 focus:ring-yellow-500">
                                        <span class="ml-2 text-sm text-gray-700">Pinned</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Current Status Info -->
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Current Status</h4>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p>Created: {{ $announcement->created_at->format('M d, Y \a\t H:i') }}</p>
                                @if($announcement->published_at)
                                    <p>Published: {{ $announcement->published_at->format('M d, Y \a\t H:i') }}</p>
                                @endif
                                <p>Last Updated: {{ $announcement->updated_at->format('M d, Y \a\t H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('admin.announcements.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Announcement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
