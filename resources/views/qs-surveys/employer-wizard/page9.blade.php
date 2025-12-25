@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Regional Experience')
@section('page-description', 'Regions you recruit from (MBA Path - Page 9)')

@section('page-content')
<div class="space-y-6">
    {{-- MBA Path Notice --}}
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200">MBA Path - Regional Experience</h4>
                <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                    {{ $pageData['mba_path_note'] ?? 'This page appears because you selected MBA/Graduate Business School on Page 7.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Section Header --}}
    <div class="data-field">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $pageData['section_header'] }}</h3>
    </div>

    {{-- Question --}}
    <div class="data-field">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
            {{ $pageData['question'] }}
            @if($pageData['required'] ?? false)
                <span class="text-red-500">*</span>
            @endif
        </label>
        <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-4">
            {{ $pageData['help_text'] }}
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200">
                Multiple Selection (Checkboxes)
            </span>
        </p>

        {{-- Current Selections Display --}}
        @if(!empty($pageData['current_values']))
            <div class="p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg mb-4">
                <div class="flex items-start justify-between">
                <div>
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200 mb-2">Currently Selected:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($pageData['current_labels'] as $label)
                                <li class="text-sm text-emerald-700 dark:text-emerald-300">{{ $label }}</li>
                            @endforeach
                        </ul>
                </div>
                    <button onclick="copyField('{{ addslashes(implode(', ', $pageData['current_labels'])) }}', this)" 
                            class="copy-btn px-3 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        Copy All
                    </button>
                </div>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic mb-4">No regions selected</p>
                @endif
            </div>
            
    {{-- All Options --}}
    <div class="mt-6">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
            All Available Options ({{ count($pageData['options']) }}):
        </h4>
        <div class="space-y-2">
            @foreach($pageData['options'] as $slug => $label)
                @php
                    $isSelected = in_array($slug, $pageData['current_values'] ?? []);
                @endphp
                <div class="copyable-item flex items-center justify-between p-3 rounded-lg cursor-pointer transition-colors
                    {{ $isSelected 
                        ? 'bg-emerald-100 dark:bg-emerald-900/30 border-2 border-emerald-400' 
                        : 'bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700' }}"
                    onclick="copyField('{{ addslashes($label) }}', this)">
                    <div class="flex items-center">
                        <div class="w-5 h-5 rounded border-2 mr-3 flex items-center justify-center
                            {{ $isSelected 
                                ? 'border-emerald-500 bg-emerald-500' 
                                : 'border-gray-300 dark:border-gray-500' }}">
                            @if($isSelected)
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            @endif
                        </div>
                        <span class="{{ $isSelected 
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
            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Regional Experience</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                The regions you select will determine which international universities are shown for nomination on later pages.
            </p>
        </div>
    </div>
</div>
@endsection
