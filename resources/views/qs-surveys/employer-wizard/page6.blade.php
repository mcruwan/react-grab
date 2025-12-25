@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Organisation Size')
@section('page-description', 'Information about your organisation size')

@section('page-content')
<div class="space-y-6">
    {{-- Question --}}
    <div class="data-field">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
            {{ $pageData['question'] }}
                </label>
        
        {{-- Current Value Display --}}
        @if($pageData['current_value'])
            <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg mb-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-emerald-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-emerald-800 dark:text-emerald-200 font-medium">
                        {{ $pageData['current_label'] }}
                    </span>
                </div>
                <button onclick="copyField('{{ addslashes($pageData['current_label']) }}', this)" 
                            class="copy-btn px-3 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                    Copy
                    </button>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">
                Select this option in QS Survey: <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{{ $pageData['current_value'] }}</code>
            </p>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic mb-4">No organisation size selected</p>
                @endif
            </div>
            
    {{-- All Options --}}
    <div class="mt-6">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
            All Available Options ({{ count($pageData['options']) }}):
        </h4>
        <div class="space-y-2">
            @foreach($pageData['options'] as $slug => $label)
                <div class="copyable-item flex items-center justify-between p-3 rounded-lg cursor-pointer transition-colors
                    {{ $pageData['current_value'] === $slug 
                        ? 'bg-emerald-100 dark:bg-emerald-900/30 border-2 border-emerald-400' 
                        : 'bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700' }}"
                    onclick="copyField('{{ addslashes($label) }}', this)">
                    <div class="flex items-center">
                        <div class="w-5 h-5 rounded-full border-2 mr-3 flex items-center justify-center
                            {{ $pageData['current_value'] === $slug 
                                ? 'border-emerald-500 bg-emerald-500' 
                                : 'border-gray-300 dark:border-gray-500' }}">
                            @if($pageData['current_value'] === $slug)
                                <div class="w-2 h-2 rounded-full bg-white"></div>
                            @endif
                        </div>
                        <span class="{{ $pageData['current_value'] === $slug 
                            ? 'text-emerald-800 dark:text-emerald-200 font-medium' 
                            : 'text-gray-700 dark:text-gray-300' }}">
                            {{ $label }}
                        </span>
                    </div>
                    <svg class="copy-icon w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </div>
                        @endforeach
        </div>
    </div>
</div>

<div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Organisation Size</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                Select the option that best represents the total number of employees in your organisation globally.
            </p>
        </div>
    </div>
</div>
@endsection
