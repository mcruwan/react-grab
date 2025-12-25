@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Welcome & Demographics')
@section('page-description', 'Personal information for the QS Global Employer Survey')

@section('page-content')
<!-- Welcome Message -->
<div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <p class="text-gray-700 dark:text-gray-300 mb-3">
        Thank you for taking part in the annual QS Global Employer Survey. Each year over 20,000 employers take part in the largest survey of its kind. Forming part of the <span class="text-blue-600 dark:text-blue-400 font-semibold">QS World University Rankings®</span>, your views are crucial to the future of universities and graduates.
    </p>
    <p class="text-gray-700 dark:text-gray-300 mb-3">
        In this edition, we have a special section dedicated to skills development with the aim of helping universities and employers in bridging the skills gaps.
    </p>
    <p class="text-gray-700 dark:text-gray-300">
        We thank you in advance for taking the time to share your views.
    </p>
</div>

<!-- Demographics Section Header -->
<div class="mb-4">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Demographics</h3>
    <p class="text-sm text-gray-500 dark:text-gray-400 italic mt-1">
        Personal information will not be shared with third parties and your responses will only ever be used in de-identifiable form.
    </p>
</div>

<!-- Fields -->
<div class="space-y-4">
    @foreach($pageData['fields'] as $key => $field)
        @if(!isset($field['show']) || $field['show'])
            <div class="data-field flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
                 data-copy-label="{{ $field['label'] }}"
                 data-copy-value="{{ $field['value'] ?? '' }}">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                        {{ $field['label'] }}
                    </label>
                    <p class="text-lg font-medium text-gray-900 dark:text-white">
                        {{ $field['value'] ?? '—' }}
                    </p>
                    @if(isset($field['help_text']))
                        <p class="text-xs text-gray-500 dark:text-gray-400 italic mt-1">{{ $field['help_text'] }}</p>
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
        @endif
    @endforeach
</div>

<div class="mt-6 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">QS Survey Note</h4>
            <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                Copy each field value and paste it into the corresponding field in the QS Employer Survey.
            </p>
        </div>
    </div>
</div>
@endsection
