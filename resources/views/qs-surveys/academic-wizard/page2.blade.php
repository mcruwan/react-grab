@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Knowledge Specification')
@section('page-description', 'Your regional area of knowledge and broad subject categories')

@section('page-content')
<div class="space-y-6">
    <!-- Regional Knowledge -->
    <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
         data-copy-label="Regional Knowledge"
         data-copy-value="{{ $pageData['fields']['regional_knowledge']['value'] }}">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                    Regional Knowledge <span class="text-red-500">*</span>
                </label>
                <p class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ $pageData['fields']['regional_knowledge']['value'] }}
                </p>
            </div>
            <button onclick="copyField('{{ addslashes($pageData['fields']['regional_knowledge']['value']) }}', this)" 
                    class="copy-btn ml-4 px-3 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Broad Subject Categories -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">
            Broad Subject Categories <span class="text-red-500">*</span>
            <span class="ml-2 text-xs text-amber-600 dark:text-amber-400">(Max 2 in QS Survey)</span>
        </label>
        
        <div class="space-y-2">
            @foreach($pageData['fields']['broad_subject_categories']['items'] as $category)
                <div class="data-field flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600"
                     data-copy-label="Broad Subject Category"
                     data-copy-value="{{ $category }}">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $category }}</span>
                    </div>
                    <button onclick="copyField('{{ addslashes($category) }}', this)" 
                            class="copy-btn px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors text-sm">
                        Copy
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Tip</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                In the QS Survey, select "All regions" if you want your response to count for all regional rankings. The broad subject categories you select will determine which specific subjects are shown on the next page.
            </p>
        </div>
    </div>
</div>
@endsection

