@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Specific Subjects')
@section('page-description', 'Your specific subject areas of expertise (up to 2)')

@section('page-content')
<div class="space-y-6">
    <!-- Specific Subjects -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">
            Specific Subjects <span class="text-red-500">*</span>
            <span class="ml-2 text-xs text-amber-600 dark:text-amber-400">(Max 2 in QS Survey)</span>
        </label>
        
        <div class="space-y-3">
            @foreach($pageData['fields']['specific_subjects']['items'] as $subject)
                <div class="data-field p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600"
                     data-copy-label="Specific Subject"
                     data-copy-value="{{ $subject }}">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $subject }}</span>
                        </div>
                        <button onclick="copyField('{{ addslashes($subject) }}', this)" 
                                class="copy-btn px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors text-sm">
                            Copy
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sub-Specializations -->
    @if(!empty($pageData['sub_specializations']))
        <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
            <h3 class="text-sm font-medium text-purple-800 dark:text-purple-200 mb-3">
                Sub-Specializations
                <span class="ml-2 text-xs font-normal text-purple-600 dark:text-purple-400">(Select in QS Survey after choosing subjects)</span>
            </h3>
            
            @foreach($pageData['sub_specializations'] as $subject => $specs)
                @if(count($specs) > 0)
                    <div class="mb-4 last:mb-0">
                        <p class="text-xs font-medium text-purple-700 dark:text-purple-300 mb-2">
                            {{ academic_options('specific_subjects')[$subject] ?? $subject }}:
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($specs as $spec)
                                <span class="copyable-item inline-flex items-center px-3 py-1 bg-white dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-sm rounded-full border border-purple-200 dark:border-purple-700 cursor-pointer hover:bg-purple-100 dark:hover:bg-purple-900/50 transition-colors"
                                      onclick="copyField('{{ addslashes($spec) }}', this)">
                                    {{ $spec }}
                                    <svg class="copy-icon w-3 h-3 ml-1.5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <svg class="check-icon w-3 h-3 ml-1.5 hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>

<div class="mt-6 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important</h4>
            <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                When you select a specific subject in the QS Survey, additional sub-specialization checkboxes will appear. Make sure to select your sub-specializations before proceeding.
            </p>
        </div>
    </div>
</div>
@endsection

