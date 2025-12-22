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

    <!-- Available Sub-Specializations (QS Survey Dynamic Questions) -->
    @if(!empty($pageData['available_sub_specializations']))
        <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
            <div class="flex items-start mb-4">
                <svg class="w-5 h-5 text-purple-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-purple-800 dark:text-purple-200">
                        QS Survey Will Ask Additional Sub-Specialization Questions
                    </h3>
                    <p class="text-xs text-purple-600 dark:text-purple-400 mt-1">
                        When you select certain subjects in QS Survey, additional checkboxes will appear. Select the ones that apply to you.
                    </p>
                </div>
            </div>
            
            @foreach($pageData['available_sub_specializations'] as $subjectKey => $data)
                <div class="mb-6 last:mb-0 p-4 bg-white dark:bg-gray-800 rounded-lg border border-purple-200 dark:border-purple-700">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200">
                            <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            "{{ $data['subject_label'] }}" Sub-Specializations
                        </h4>
                        <span class="text-xs text-purple-500 dark:text-purple-400">{{ count($data['options']) }} options</span>
                    </div>
                    
                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-3 italic">
                        QS Survey: "Please select which of the {{ $data['subject_label'] }} fields you are specialized in:"
                    </p>
                    
                    <div class="flex flex-wrap gap-2">
                        @foreach($data['options'] as $optionKey => $optionLabel)
                            @php
                                $isSelected = isset($pageData['selected_sub_specializations'][$subjectKey]) && 
                                              in_array($optionLabel, $pageData['selected_sub_specializations'][$subjectKey]);
                            @endphp
                            <span class="copyable-item inline-flex items-center px-3 py-1.5 text-sm rounded-full cursor-pointer transition-all duration-200
                                {{ $isSelected 
                                    ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 border-2 border-green-400 dark:border-green-600 font-medium' 
                                    : 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-700 hover:bg-purple-200 dark:hover:bg-purple-900/50' }}"
                                  onclick="copyField('{{ addslashes($optionLabel) }}', this)"
                                  title="{{ $isSelected ? 'Already selected in your profile - click to copy' : 'Click to copy' }}">
                                @if($isSelected)
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                                {{ $optionLabel }}
                                <svg class="copy-icon w-3 h-3 ml-1.5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <svg class="check-icon w-3 h-3 ml-1.5 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        @endforeach
                    </div>
                    
                    @if(isset($pageData['selected_sub_specializations'][$subjectKey]) && count($pageData['selected_sub_specializations'][$subjectKey]) > 0)
                        <div class="mt-3 pt-3 border-t border-purple-200 dark:border-purple-700">
                            <p class="text-xs text-green-700 dark:text-green-300">
                                <svg class="w-3.5 h-3.5 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Your saved selections: {{ implode(', ', $pageData['selected_sub_specializations'][$subjectKey]) }}
                            </p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- No Sub-Specializations Notice (for subjects without them) -->
    @if(empty($pageData['available_sub_specializations']) && !empty($pageData['fields']['specific_subjects']['items']))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
            <div class="flex">
                <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-green-800 dark:text-green-200">No Additional Questions</h4>
                    <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                        Your selected subjects do not have additional sub-specialization questions in the QS Survey. You can proceed to the next page after selecting your subjects.
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="mt-6 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important: QS Survey Behavior</h4>
            <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                @if(!empty($pageData['available_sub_specializations']))
                    When you select <strong>{{ implode('</strong> or <strong>', array_column($pageData['available_sub_specializations'], 'subject_label')) }}</strong> in the QS Survey, additional sub-specialization checkboxes will appear on the same page. Select all that apply to you before proceeding.
                @else
                    When you select a specific subject in the QS Survey, additional sub-specialization checkboxes may appear for certain subjects (Art & Design, Computer Science, Drama/Dance, Business). Make sure to select your sub-specializations if prompted.
                @endif
            </p>
        </div>
    </div>
</div>
@endsection

