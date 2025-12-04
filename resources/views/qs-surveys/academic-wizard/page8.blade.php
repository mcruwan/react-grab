@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Business Schools')
@section('page-description', 'Nominate business schools for academic excellence (conditional)')

@section('page-content')
<div class="space-y-6">
    @if($pageData['show_business_schools'])
        <!-- Instructions -->
        <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
            <h3 class="font-medium text-indigo-800 dark:text-indigo-200 mb-2">{{ $pageData['instructions'] }}</h3>
            <p class="text-sm text-indigo-700 dark:text-indigo-300">
                This page appears because you selected business-related subjects. Your votes contribute to QS Business School Rankings.
            </p>
        </div>

        <!-- Question -->
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
            <h3 class="font-medium text-gray-900 dark:text-white mb-2">
                Please identify up to 10 business schools that demonstrate academic excellence in your field(s) of expertise
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Type to search and select from the autocomplete suggestions.
            </p>
        </div>

        <!-- QS Business Rankings Info -->
        <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
            <div class="flex">
                <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200">QS Business Rankings</h4>
                    <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                        Your nominations contribute to:
                    </p>
                    <ul class="text-sm text-purple-700 dark:text-purple-300 mt-1 list-disc list-inside">
                        <li>QS Global MBA Rankings</li>
                        <li>QS Business Masters Rankings</li>
                        <li>QS Executive MBA Rankings</li>
                    </ul>
                </div>
            </div>
        </div>
    @else
        <!-- Not Applicable -->
        <div class="p-6 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 text-center">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="font-medium text-gray-900 dark:text-white mb-2">This Page Doesn't Apply to You</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                The Business Schools question only appears if you selected business-related specific subjects. You can proceed to the next page.
            </p>
        </div>
    @endif
</div>
@endsection

