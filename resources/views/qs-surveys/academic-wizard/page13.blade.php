@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Page 13: Contact Preferences')
@section('page-description', 'Your preferences for future contact from QS')

@section('page-content')
<div class="space-y-6">
    <!-- Introduction -->
    <div class="text-gray-700 dark:text-gray-300 text-base leading-relaxed">
        Your details will not be passed to any third parties without your consent. Please tick the boxes below if you wish to be contacted by us:
    </div>

    <!-- Preference Options (Hardcoded - first one selected) -->
        <div class="space-y-3">
        <!-- Option 1 - SELECTED (highlighted in green) -->
        <div class="flex items-center p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border-2 border-emerald-500 ring-2 ring-emerald-200 dark:ring-emerald-900">
            <div class="w-6 h-6 bg-emerald-500 border-2 border-emerald-500 rounded mr-4 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
            </div>
            <span class="text-emerald-800 dark:text-emerald-200 font-medium">Yes, I would like to receive further insights from QS</span>
                    </div>

        <!-- Option 2 - Not selected -->
        <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
            <div class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded mr-4 flex-shrink-0"></div>
            <span class="text-gray-600 dark:text-gray-400">Yes, I would like to be contacted for further research</span>
                </div>

        <!-- Option 3 - Not selected -->
        <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
            <div class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded mr-4 flex-shrink-0"></div>
            <span class="text-gray-600 dark:text-gray-400">Yes, I would like to participate in future editions of the academic survey</span>
        </div>
    </div>

    <!-- Privacy Note -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Privacy Notice</h4>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                    Your details will not be passed to any third parties without your consent.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
