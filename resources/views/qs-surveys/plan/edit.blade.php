@extends('layouts.app')

@section('title', 'Edit Plan - ' . $plan->name)

@section('content')
@php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
@endphp

<div class="flex h-full overflow-hidden min-h-0">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6">
            <div class="max-w-2xl">
                {{-- Header --}}
                <div class="mb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('qs-surveys.plan.show', $qsSurvey) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Plan</h1>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('qs-surveys.plan.update', $qsSurvey) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <div class="p-6 space-y-6">
                            {{-- Survey Info (Read-only) --}}
                            <div class="grid grid-cols-2 gap-4 p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                                <div>
                                    <div class="text-xs text-purple-600 dark:text-purple-400 mb-1">Survey</div>
                                    <div class="font-medium text-purple-900 dark:text-purple-100">{{ $qsSurvey->name }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-purple-600 dark:text-purple-400 mb-1">Year / Type</div>
                                    <div class="font-medium text-purple-900 dark:text-purple-100">{{ $qsSurvey->year }} / {{ ucfirst($qsSurvey->type) }}</div>
                                </div>
                            </div>

                            {{-- Name --}}
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Plan Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $plan->name) }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-transparent transition-colors" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                                <select name="status" id="status" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-transparent transition-colors" required>
                                    <option value="draft" {{ old('status', $plan->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="active" {{ old('status', $plan->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="completed" {{ old('status', $plan->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                                <textarea name="description" id="description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-transparent transition-colors resize-none">{{ old('description', $plan->description) }}</textarea>
                            </div>

                            {{-- Notes --}}
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                                <textarea name="notes" id="notes" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-transparent transition-colors resize-none">{{ old('notes', $plan->notes) }}</textarea>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/30 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <button type="button" onclick="if(confirm('Are you sure you want to delete this plan? This action cannot be undone.')) document.getElementById('delete-form').submit();" class="text-sm text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                                Delete Plan
                            </button>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('qs-surveys.plan.show', $qsSurvey) }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">
                                    Cancel
                                </a>
                                <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- Delete Form --}}
                <form id="delete-form" action="{{ route('qs-surveys.plan.destroy', $qsSurvey) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
