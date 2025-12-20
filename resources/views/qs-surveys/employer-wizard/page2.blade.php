@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Education')
@section('page-description', 'Your educational background and qualifications')

@section('page-content')
<div class="space-y-4">
    @foreach($pageData['fields'] as $key => $field)
        <div class="data-field flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
             data-copy-label="{{ $field['label'] }}"
             data-copy-value="{{ $field['value'] ?? '' }}">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                    {{ $field['label'] }}
                    @if($field['required'] ?? false)
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                <p class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ $field['value'] ?? '—' }}
                </p>
                @if(isset($field['options']) && !empty($field['options']))
                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        <span class="font-medium">Options:</span>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach($field['options'] as $optKey => $optLabel)
                                <span class="copyable-item px-2 py-0.5 bg-gray-200 dark:bg-gray-600 rounded cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors"
                                      onclick="copyField('{{ addslashes($optLabel) }}', this)">
                                    {{ $optLabel }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            @if($field['value'])
                <button onclick="copyField('{{ addslashes($field['value']) }}', this)" 
                        class="copy-btn ml-4 px-3 py-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
            @endif
        </div>
    @endforeach
</div>

<div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Education Details</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                The Masters Graduation Timing field is conditional - it only appears in the QS survey if you have a Masters degree.
            </p>
        </div>
    </div>
</div>
@endsection
