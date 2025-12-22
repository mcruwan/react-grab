@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Education Level Focus')
@section('page-description', 'Tell us about your education level focus')

@section('page-content')
<div class="space-y-6">
    <!-- Question Info -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-2">
            {{ $pageData['question'] }}
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            This question adapts based on your job classification.
        </p>
    </div>

    <!-- Current Selection -->
    @if($pageData['current_value'])
    <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <span class="text-sm text-green-700 dark:text-green-300">Your current selection:</span>
                <span class="font-medium text-green-800 dark:text-green-200 ml-2">{{ $pageData['current_label'] }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Options -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-4">Available Options:</h4>
        <div class="space-y-2">
            @foreach($pageData['options'] as $key => $label)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg {{ $pageData['current_value'] === $key ? 'ring-2 ring-green-500' : '' }}">
                    <div class="w-4 h-4 border-2 {{ $pageData['current_value'] === $key ? 'bg-green-500 border-green-500' : 'border-gray-300 dark:border-gray-600' }} rounded-full mr-3 flex items-center justify-center">
                        @if($pageData['current_value'] === $key)
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </div>
                    <span class="text-gray-700 dark:text-gray-300">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Conditional Flow Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important: Conditional Flow</h4>
                <div class="text-sm text-amber-700 dark:text-amber-300 mt-1 space-y-1">
                    <p><strong>If "Masters" or "All"</strong> → The next page will ask about Business Schools</p>
                    <p><strong>If other options</strong> → You'll skip Business Schools and go to Social Engagement</p>
                </div>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-2">
                    {{ $pageData['note'] ?? '' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
