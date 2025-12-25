@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Hiring Decision Levels')
@section('page-description', 'Critical branching point - determines what appears on Pages 8-9')

@section('page-content')
<div class="space-y-6">
    {{-- Critical Branching Point Notice --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Critical Branching Point</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    Selections here determine what appears on Pages 8-9. MBA selection shows Graduate Business Programs page.
                </p>
            </div>
        </div>
    </div>

    {{-- Question --}}
    <div class="data-field">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
            {{ $pageData['question'] }}
        </label>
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
            <p class="text-gray-500 dark:text-gray-400 italic mb-4">No hiring decision levels selected</p>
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

    {{-- Conditional Logic Explanation --}}
    <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Conditional Logic Impact</h4>
                <ul class="text-sm text-blue-700 dark:text-blue-300 mt-2 space-y-2">
                    <li><strong>If MBA selected:</strong> Page 8 shows Graduate Business Programs, Page 9 shows Regional Experience</li>
                    <li><strong>If Non-MBA only:</strong> Page 8 shows Regional Experience, Page 9 is skipped</li>
                    <li><strong>If "Not Involved":</strong> Pages 8-9 both skipped, goes to Page 10</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Current Selection Status --}}
    @if(!empty($pageData['current_values']))
        <div class="p-4 {{ $pageData['has_mba_selected'] ? 'bg-purple-50 dark:bg-purple-900/20 border-purple-200 dark:border-purple-800' : ($pageData['has_not_involved'] ? 'bg-gray-50 dark:bg-gray-700/50 border-gray-200 dark:border-gray-600' : 'bg-teal-50 dark:bg-teal-900/20 border-teal-200 dark:border-teal-800') }} border rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 {{ $pageData['has_mba_selected'] ? 'text-purple-500' : ($pageData['has_not_involved'] ? 'text-gray-500' : 'text-teal-500') }} mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="{{ $pageData['has_mba_selected'] ? 'text-purple-800 dark:text-purple-200' : ($pageData['has_not_involved'] ? 'text-gray-700 dark:text-gray-300' : 'text-teal-800 dark:text-teal-200') }} font-medium">
                    @if($pageData['has_not_involved'])
                        Not involved in hiring → Pages 8-9 will be skipped
                    @elseif($pageData['has_mba_selected'])
                        MBA track selected → Will see Graduate Business Programs (Page 8) and Regional Experience (Page 9)
                    @else
                        Non-MBA track → Will see Regional Experience on Page 8, Page 9 skipped
                    @endif
                </span>
</div>
                                </div>
    @endif
                                </div>
@endsection
