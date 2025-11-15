@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center space-x-2 text-sm mb-2">
                <a href="{{ route('settings.dropdown-data') }}" class="text-gray-500 hover:text-gray-700">Dropdown Data</a>
                <span class="text-gray-400">/</span>
                <a href="{{ route('settings.options.index', $type) }}" class="text-blue-600 hover:text-blue-700 font-medium">{{ $label }}</a>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Edit {{ Str::singular($label) }}</h1>
        </div>

        <!-- Form -->
        <form action="{{ route('settings.options.update', [$type, $option->id]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $option->name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">This is the internal value used in the database</p>
                </div>

                <!-- Display Name (for subjects only) -->
                @if($type === 'subjects')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Display Name
                        </label>
                        <input type="text" name="display_name" value="{{ old('display_name', $option->display_name ?? '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('display_name') border-red-500 @enderror">
                        @error('display_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Optional: How this subject should be displayed to users</p>
                    </div>
                @endif

                <!-- Parent (for regions) -->
                @if($type === 'regions')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Parent Region
                        </label>
                        <select name="parent_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <option value="">None (Main Region)</option>
                            @foreach($parentOptions as $parentOption)
                                @if($parentOption->id !== $option->id)
                                    <option value="{{ $parentOption->id }}" {{ old('parent_id', $option->parent_id) == $parentOption->id ? 'selected' : '' }}>
                                        {{ $parentOption->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Leave empty for main regions, or select a parent for sub-regions</p>
                    </div>
                @endif

                <!-- Category (for subjects) -->
                @if($type === 'subjects')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Subject Category
                        </label>
                        <select name="subject_category_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <option value="">None</option>
                            @foreach($parentOptions as $parentOption)
                                <option value="{{ $parentOption->id }}" {{ old('subject_category_id', $option->subject_category_id ?? '') == $parentOption->id ? 'selected' : '' }}>
                                    {{ $parentOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Select the broad category this subject belongs to</p>
                    </div>
                @endif

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="3" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('description') border-red-500 @enderror">{{ old('description', $option->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Optional additional information</p>
                </div>

                <!-- Sort Order -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sort Order <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $option->sort_order) }}" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('sort_order') border-red-500 @enderror">
                    @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Lower numbers appear first in dropdown lists</p>
                </div>

                <!-- Is Active -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $option->is_active) ? 'checked' : '' }}
                            class="border-gray-300 text-blue-600 focus:ring-blue-500 rounded">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                    <p class="mt-1 text-xs text-gray-500 ml-6">Only active options are shown in dropdowns</p>
                </div>

                <!-- Metadata -->
                <div class="pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4 text-xs text-gray-500">
                        <div>
                            <span class="font-medium">Created:</span> {{ $option->created_at->format('M d, Y H:i') }}
                        </div>
                        <div>
                            <span class="font-medium">Updated:</span> {{ $option->updated_at->format('M d, Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex items-center justify-end space-x-3">
                <a href="{{ route('settings.options.index', $type) }}" 
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                    Cancel
                </a>
                <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Update {{ $label }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

