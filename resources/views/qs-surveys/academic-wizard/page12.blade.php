@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Page 12: Survey Completion')
@section('page-description', 'Complete the main survey or explore optional sections')

@section('page-content')
<div class="space-y-6">
    <!-- Thank You Message -->
    <div class="text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800">
        <div class="w-14 h-14 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-green-800 dark:text-green-200 mb-2">Thank You!</h3>
        <p class="text-green-700 dark:text-green-300">
            You have completed the main part of the survey.
        </p>
    </div>

    <!-- Optional Sections Intro -->
    <div class="text-gray-700 dark:text-gray-300 text-base leading-relaxed">
        If you can spare a few more minutes of your time, your expertise will be greatly appreciated in the following topics:
    </div>

    <!-- Options -->
    <div class="space-y-3">
        <!-- Primary Action - Submit (SELECTED - highlighted in green) -->
        <div class="p-4 bg-emerald-500 dark:bg-emerald-600 text-white rounded-lg text-center font-semibold ring-4 ring-emerald-200 dark:ring-emerald-900 shadow-lg">
            Submit answers and finalize survey
        </div>
        
        <!-- Optional Sections -->
        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-gray-500 dark:text-gray-400">
            Your experience as a student
            <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-600 px-2 py-0.5 rounded">Optional</span>
        </div>
        
        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-gray-500 dark:text-gray-400">
            Your view on global students' flow
            <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-600 px-2 py-0.5 rounded">Optional</span>
        </div>
        
        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-gray-500 dark:text-gray-400">
            Online learning
            <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-600 px-2 py-0.5 rounded">Optional</span>
        </div>
    </div>

    <!-- Info Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Guidance</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    In the QS Survey, click <strong>"Submit answers and finalize survey"</strong> to proceed to the contact preferences page. The optional sections are not required for the main rankings contribution.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

