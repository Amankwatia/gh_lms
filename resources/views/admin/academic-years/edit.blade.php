@extends('layouts.lms')

@section('title', 'Edit ' . $academicYear->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.academic-years.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Academic Year</h1>
            <p class="text-gray-600">{{ $academicYear->school->name }}</p>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.academic-years.update', $academicYear) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Academic Year Details</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Academic Year Name *</label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $academicYear->name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- School (Read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">School</label>
                    <input type="text" value="{{ $academicYear->school->name }}" disabled
                           class="w-full px-4 py-2 border border-gray-200 bg-gray-50 rounded-lg text-gray-600">
                </div>

                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                    <input type="date" name="start_date" id="start_date" required
                           value="{{ old('start_date', $academicYear->start_date->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                    <input type="date" name="end_date" id="end_date" required
                           value="{{ old('end_date', $academicYear->end_date->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Current -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_current" value="1" {{ old('is_current', $academicYear->is_current) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Set as current academic year</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Terms Section (View Only) -->
        @if($academicYear->terms->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Terms</h3>
                <p class="text-sm text-gray-600 mb-4">Terms can be modified individually from the academic year detail page.</p>
                
                <div class="space-y-3">
                    @foreach($academicYear->terms as $term)
                        <div class="flex items-center justify-between p-4 {{ $term->is_current ? 'bg-blue-50 border border-blue-200' : 'bg-gray-50' }} rounded-lg">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-gray-900">{{ $term->name }}</span>
                                    @if($term->is_current)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            Current
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600">
                                    {{ $term->start_date->format('M d, Y') }} - {{ $term->end_date->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.academic-years.index') }}" 
               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Update Academic Year
            </button>
        </div>
    </form>
</div>
@endsection
