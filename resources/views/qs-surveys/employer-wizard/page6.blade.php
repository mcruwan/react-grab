@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Hiring Functions')
@section('page-description', 'Business functions and roles you hire for')

@section('page-content')
<div class="space-y-6">
    @foreach($pageData['fields'] as $key => $field)
        <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
             data-copy-label="{{ $field['label'] }}"
             data-copy-value="{{ is_array($field['value'] ?? null) ? implode(', ', $field['value']) : ($field['value'] ?? '') }}">
            <div class="flex items-start justify-between mb-3">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ $field['label'] }}
                    @if($field['required'] ?? false)
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                @if(!empty($field['value']) && is_array($field['value']))
                    <button onclick="copyField('{{ addslashes(implode(', ', $field['value'])) }}', this)" 
                            class="copy-btn px-3 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        Copy All
                    </button>
                @endif
            </div>
            
            @if(isset($field['is_array']) && $field['is_array'] && is_array($field['value'] ?? null))
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @forelse($field['value'] as $item)
                        <span class="copyable-item inline-flex items-center justify-between px-3 py-2 bg-teal-100 dark:bg-teal-900/30 text-teal-800 dark:text-teal-200 rounded-lg text-sm cursor-pointer hover:bg-teal-200 dark:hover:bg-teal-900/50 transition-colors"
                              onclick="copyField('{{ addslashes($item) }}', this)">
                            <span class="truncate">{{ $item }}</span>
                            <svg class="copy-icon w-4 h-4 ml-2 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg class="check-icon w-4 h-4 ml-2 text-green-500 flex-shrink-0 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                    @empty
                        <span class="col-span-full text-gray-400 dark:text-gray-500 italic">No functions selected</span>
                    @endforelse
                </div>
            @else
                <p class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ $field['value'] ?? '—' }}
                </p>
            @endif

            {{-- Show available options --}}
            @if(isset($field['options']) && !empty($field['options']))
                <details class="mt-4">
                    <summary class="text-xs text-gray-500 dark:text-gray-400 cursor-pointer hover:text-gray-700 dark:hover:text-gray-300">
                        View all {{ count($field['options']) }} function options
                    </summary>
                    <div class="mt-2 grid grid-cols-2 gap-1">
                        @foreach($field['options'] as $optKey => $optLabel)
                            <span class="copyable-item px-2 py-1 text-xs bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors"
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

<div class="mt-6 p-4 bg-teal-50 dark:bg-teal-900/20 border border-teal-200 dark:border-teal-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-teal-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
            <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-teal-800 dark:text-teal-200">Business Functions</h4>
            <p class="text-sm text-teal-700 dark:text-teal-300 mt-1">
                Select all business functions where you are involved in hiring decisions. You can select multiple options in the QS survey.
            </p>
        </div>
    </div>
</div>
@endsection
