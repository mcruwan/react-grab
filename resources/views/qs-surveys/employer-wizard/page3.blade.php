@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Industry & Organization')
@section('page-description', 'Your industry sector and organisation details')

@section('page-content')
<div class="space-y-6">
    @foreach($pageData['fields'] as $key => $field)
        <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
             data-copy-label="{{ $field['label'] }}"
             data-copy-value="{{ is_array($field['value'] ?? null) ? implode(', ', $field['value']) : ($field['value'] ?? '') }}">
            <div class="flex items-start justify-between mb-2">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ $field['label'] }}
                    @if($field['required'] ?? false)
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                @if(!empty($field['value']))
                    @if(is_array($field['value']))
                        <button onclick="copyField('{{ addslashes(implode(', ', $field['value'])) }}', this)" 
                                class="copy-btn px-3 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                            Copy All
                        </button>
                    @else
                        <button onclick="copyField('{{ addslashes($field['value']) }}', this)" 
                                class="copy-btn px-3 py-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    @endif
                @endif
            </div>
            
            @if(isset($field['is_array']) && $field['is_array'] && is_array($field['value'] ?? null))
                {{-- Multi-select display --}}
                <div class="flex flex-wrap gap-2">
                    @forelse($field['value'] as $item)
                        <span class="copyable-item inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-200 rounded-full text-sm cursor-pointer hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors"
                              onclick="copyField('{{ addslashes($item) }}', this)">
                            {{ $item }}
                            <svg class="copy-icon w-3 h-3 ml-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg class="check-icon w-3 h-3 ml-1 text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                    @empty
                        <span class="text-gray-400 dark:text-gray-500 italic">No selections</span>
                    @endforelse
                </div>
            @else
                <p class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ $field['value'] ?? '—' }}
                </p>
            @endif

            {{-- Show available options --}}
            @if(isset($field['options']) && !empty($field['options']))
                <details class="mt-3">
                    <summary class="text-xs text-gray-500 dark:text-gray-400 cursor-pointer hover:text-gray-700 dark:hover:text-gray-300">
                        View all {{ count($field['options']) }} options
                    </summary>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($field['options'] as $optKey => $optLabel)
                            <span class="copyable-item px-2 py-0.5 text-xs bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors"
                                  onclick="copyField('{{ addslashes($optLabel) }}', this)">
                                {{ $optLabel }}
                            </span>
                        @endforeach
                    </div>
                </details>
            @endif
        </div>
    @endforeach
</div>

<div class="mt-6 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Multi-Select Fields</h4>
            <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                Click on individual items to copy them one at a time, or use "Copy All" to copy all selected values.
            </p>
        </div>
    </div>
</div>
@endsection
