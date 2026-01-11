@extends('layouts.lms')

@section('title', isset($school) ? 'Edit School' : 'Create School')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.schools.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ isset($school) ? 'Edit School' : 'Create School' }}</h1>
            <p class="text-gray-600">{{ isset($school) ? 'Update school information' : 'Add a new school to the system' }}</p>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ isset($school) ? route('admin.schools.update', $school) : route('admin.schools.store') }}" 
          method="POST" 
          class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @if(isset($school))
            @method('PUT')
        @endif

        <!-- Basic Information -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">School Name *</label>
                    <input type="text" name="name" id="name" 
                           value="{{ old('name', $school->name ?? '') }}" required
                           placeholder="e.g., Achimota School"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">School Code *</label>
                    <input type="text" name="code" id="code" 
                           value="{{ old('code', $school->code ?? '') }}" required
                           placeholder="e.g., ACHIMOTA"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">School Type</label>
                    <select name="type" id="type"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Type</option>
                        <option value="public" {{ old('type', $school->type ?? '') == 'public' ? 'selected' : '' }}>Public</option>
                        <option value="private" {{ old('type', $school->type ?? '') == 'private' ? 'selected' : '' }}>Private</option>
                        <option value="mission" {{ old('type', $school->type ?? '') == 'mission' ? 'selected' : '' }}>Mission</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Location</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="region" class="block text-sm font-medium text-gray-700 mb-1">Region *</label>
                    <select name="region" id="region" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('region') border-red-500 @enderror">
                        <option value="">Select Region</option>
                        @foreach(['Greater Accra', 'Ashanti', 'Central', 'Western', 'Eastern', 'Northern', 'Volta', 'Upper East', 'Upper West', 'Bono', 'Bono East', 'Ahafo', 'Western North', 'Oti', 'North East', 'Savannah'] as $region)
                            <option value="{{ $region }}" {{ old('region', $school->region ?? '') == $region ? 'selected' : '' }}>{{ $region }}</option>
                        @endforeach
                    </select>
                    @error('region')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="district" class="block text-sm font-medium text-gray-700 mb-1">District</label>
                    <input type="text" name="district" id="district" 
                           value="{{ old('district', $school->district ?? '') }}"
                           placeholder="e.g., Accra Metropolitan"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea name="address" id="address" rows="2"
                              placeholder="Full school address"
                              class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('address', $school->address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" id="phone" 
                           value="{{ old('phone', $school->phone ?? '') }}"
                           placeholder="e.g., 0302 123456"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" 
                           value="{{ old('email', $school->email ?? '') }}"
                           placeholder="e.g., info@school.edu.gh"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="website" class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                    <input type="url" name="website" id="website" 
                           value="{{ old('website', $school->website ?? '') }}"
                           placeholder="e.g., https://www.school.edu.gh"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Settings</h3>
            <div class="space-y-4">
                <div>
                    <label for="motto" class="block text-sm font-medium text-gray-700 mb-1">School Motto</label>
                    <input type="text" name="motto" id="motto" 
                           value="{{ old('motto', $school->motto ?? '') }}"
                           placeholder="e.g., We Build for the Future"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $school->is_active ?? true) ? 'checked' : '' }}
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        School is active
                    </label>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="border-t border-gray-200 pt-6 flex items-center justify-end gap-4">
            <a href="{{ route('admin.schools.index') }}" 
               class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                {{ isset($school) ? 'Update School' : 'Create School' }}
            </button>
        </div>
    </form>
</div>
@endsection
