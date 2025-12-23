@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Additional Preferences')
@section('page-description', 'International experience value and occupational categories')

@section('page-content')
<div class="space-y-6">
    {{-- International Experience Question --}}
    <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
            {{ $pageData['fields']['values_international_experience']['label'] ?? 'Do you value international study experience?' }}
            @if($pageData['fields']['values_international_experience']['required'] ?? false)
                <span class="text-red-500">*</span>
            @endif
        </label>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
            {{ $pageData['fields']['values_international_experience']['description'] ?? '' }}
        </p>
        <div class="flex gap-4">
            <button type="button" 
                    onclick="copyField('Yes', this)"
                    class="copy-btn px-6 py-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition-colors font-medium">
                Yes
            </button>
            <button type="button" 
                    onclick="copyField('No', this)"
                    class="copy-btn px-6 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors font-medium">
                No
            </button>
        </div>
    </div>

    {{-- Occupational Categories --}}
    @if(isset($pageData['fields']['occupational_categories']))
        @php $field = $pageData['fields']['occupational_categories']; @endphp
        <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
             data-copy-label="{{ $field['label'] }}"
             data-copy-value="{{ is_array($field['value'] ?? null) ? implode(', ', $field['value']) : ($field['value'] ?? '') }}">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                        {{ $field['label'] }}
                        @if($field['required'] ?? false)
                            <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Conditional: Only appears in QS survey if you selected "Yes" for international experience
                    </p>
                </div>
                @if(!empty($field['value']) && is_array($field['value']))
                    <button onclick="copyField('{{ addslashes(implode(', ', $field['value'])) }}', this)" 
                            class="copy-btn px-3 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        Copy All
                    </button>
                @endif
            </div>
            
            @if(isset($field['is_array']) && $field['is_array'] && is_array($field['value'] ?? null))
                <div class="flex flex-wrap gap-2 mb-4">
                    @forelse($field['value'] as $item)
                        <span class="copyable-item inline-flex items-center px-3 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-200 rounded-full text-sm cursor-pointer hover:bg-indigo-200 dark:hover:bg-indigo-900/50 transition-colors"
                              onclick="copyField('{{ addslashes($item) }}', this)">
                            {{ $item }}
                            <svg class="copy-icon w-3 h-3 ml-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg class="check-icon w-3 h-3 ml-1 text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                    @empty
                        <span class="text-gray-400 dark:text-gray-500 italic">No categories selected</span>
                    @endforelse
                </div>
            @endif

            {{-- All occupational categories --}}
            @if(isset($field['options']) && !empty($field['options']))
                <details class="mt-3">
                    <summary class="text-xs text-gray-500 dark:text-gray-400 cursor-pointer hover:text-gray-700 dark:hover:text-gray-300">
                        View all {{ count($field['options']) }} occupational categories
                    </summary>
                    <div class="mt-2 grid grid-cols-2 gap-1 max-h-60 overflow-y-auto">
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
    @endif
</div>

<div class="mt-6 p-4 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-indigo-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-indigo-800 dark:text-indigo-200">Conditional Questions</h4>
            <p class="text-sm text-indigo-700 dark:text-indigo-300 mt-1">
                In the QS survey, the occupational categories section (Pages 20-24) only appears if you select "Yes" for valuing international study experience.
            </p>
        </div>
    </div>
</div>
@endsection
