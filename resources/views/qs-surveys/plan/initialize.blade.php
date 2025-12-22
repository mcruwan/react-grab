@extends('layouts.app')

@section('title', 'Initialize Plan - ' . $qsSurvey->name)

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Initialize Plan</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Create a targeting plan for <span class="font-medium text-gray-900 dark:text-white">{{ $qsSurvey->name }}</span> ({{ $qsSurvey->year }})
                    </p>
                </div>

                <!-- Survey Info Card -->
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-purple-900 dark:text-purple-100">{{ $qsSurvey->name }}</h3>
                            <p class="text-sm text-purple-700 dark:text-purple-300">
                                {{ ucfirst($qsSurvey->type) }} Survey &bull; {{ $qsSurvey->year }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Initialize Form -->
                <form action="{{ route('qs-surveys.plan.initialize', $qsSurvey) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    @csrf
                    
                    <div class="p-6 space-y-6">
                        <!-- Plan Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Plan Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ old('name', $qsSurvey->name . ' - Plan') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                   placeholder="e.g., Academic Survey 2025 - Plan">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Description <span class="text-gray-400 font-normal">(optional)</span>
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3"
                                      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                      placeholder="Describe the goals and scope of this plan...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Copy From Existing Plan -->
                        @if($existingPlans->isNotEmpty())
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <h3 class="text-sm font-medium text-gray-900 dark:text-white">Copy From Existing Plan</h3>
                                </div>
                                
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                    Optionally copy regions, countries, universities, and quotas from an existing plan as a starting point.
                                </p>
                                
                                <div>
                                    <label for="copy_from_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Source Plan <span class="text-gray-400 font-normal">(optional)</span>
                                    </label>
                                    <select name="copy_from_id" 
                                            id="copy_from_id"
                                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">Start fresh (no copy)</option>
                                        @foreach($existingPlans as $plan)
                                            <option value="{{ $plan->id }}" {{ old('copy_from_id') == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->name }} ({{ $plan->survey?->year ?? 'N/A' }} - {{ ucfirst($plan->survey?->type ?? 'N/A') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('copy_from_id')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Notes <span class="text-gray-400 font-normal">(optional)</span>
                            </label>
                            <textarea name="notes" 
                                      id="notes" 
                                      rows="3"
                                      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                      placeholder="Internal notes about this plan...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-lg flex items-center justify-between">
                        <a href="{{ route('qs-surveys.show', $qsSurvey) }}" 
                           class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            Initialize Plan
                        </button>
                    </div>
                </form>

                <!-- What's Next Info -->
                <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <h4 class="font-medium text-blue-900 dark:text-blue-100 mb-2">What happens next?</h4>
                    <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 mt-0.5">1.</span>
                            <span>Add target countries and regions with quotas</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 mt-0.5">2.</span>
                            <span>Search and add universities from your database</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 mt-0.5">3.</span>
                            <span>Track progress automatically as participants are added to the survey</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
