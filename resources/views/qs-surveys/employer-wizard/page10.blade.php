@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Survey Completion')
@section('page-description', 'Contact preferences and survey completion')

@section('page-content')
<div class="space-y-6">
    {{-- Survey Summary --}}
    <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-200 dark:border-emerald-800 p-6">
        <div class="flex items-center mb-4">
            <svg class="w-8 h-8 text-emerald-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-emerald-800 dark:text-emerald-200">Almost Complete!</h3>
                <p class="text-sm text-emerald-700 dark:text-emerald-300">You have reviewed all pages of the QS Employer Survey.</p>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
            <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $contact->full_name }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Contact</div>
            </div>
            <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $employer->name ?? '—' }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Organisation</div>
            </div>
            <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $currentPage }}/{{ $totalPages }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Pages Viewed</div>
            </div>
            <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    @if($participation->started_at)
                        {{ $participation->started_at->diffForHumans(null, true) }}
                    @else
                        —
                    @endif
                </div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Duration</div>
            </div>
        </div>
    </div>

    {{-- Contact Preferences --}}
    @if(isset($pageData['fields']['contact_preferences']))
        @php $field = $pageData['fields']['contact_preferences']; @endphp
        <div class="data-field p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
                {{ $field['label'] }}
            </label>
            
            @if(isset($field['is_array']) && $field['is_array'] && is_array($field['value'] ?? null))
                <div class="flex flex-wrap gap-2">
                    @forelse($field['value'] as $item)
                        <span class="copyable-item inline-flex items-center px-3 py-1 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-full text-sm cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors"
                              onclick="copyField('{{ addslashes($item) }}', this)">
                            {{ $item }}
                        </span>
                    @empty
                        <span class="text-gray-400 dark:text-gray-500 italic">No preferences set</span>
                    @endforelse
                </div>
            @else
                <p class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ $field['value'] ?? '—' }}
                </p>
            @endif

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                In the QS survey, you can select preferences for receiving further information about QS events, rankings, and services.
            </p>
        </div>
    @endif

    {{-- QS Contact Preferences Options --}}
    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-200 mb-3">QS Survey Contact Options</h4>
        <div class="space-y-2">
            @php
                $contactOptions = [
                    'QS World University Rankings',
                    'QS Business School Rankings',
                    'QS Employer Resources and Reports',
                    'QS Events and Webinars',
                    'QS Recruitment Solutions',
                ];
            @endphp
            @foreach($contactOptions as $option)
                <div class="flex items-center justify-between p-2 bg-white dark:bg-gray-800 rounded">
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $option }}</span>
                    <button onclick="copyField('{{ addslashes($option) }}', this)" 
                            class="copy-btn px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Final Instructions --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Before Completing</h4>
                <ul class="text-sm text-amber-700 dark:text-amber-300 mt-1 list-disc list-inside space-y-1">
                    <li>Ensure all required fields in the QS survey are completed</li>
                    <li>Review your university nominations on Page 7</li>
                    <li>Submit the actual QS survey before marking complete here</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Completion Message --}}
    <div class="text-center py-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">
            Click "Mark as Complete" below to record that this survey has been completed.
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-500">
            This will update the participation status and record the completion time.
        </p>
    </div>
</div>
@endsection
