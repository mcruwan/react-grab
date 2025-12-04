@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Survey Complete')
@section('page-description', 'Review and complete your QS Academic Survey')

@section('page-content')
<div class="space-y-6">
    <!-- Completion Message -->
    <div class="text-center p-8 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800">
        <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-green-800 dark:text-green-200 mb-2">Thank You!</h3>
        <p class="text-green-700 dark:text-green-300">
            You have reviewed all the data needed for the main part of the QS Academic Survey.
        </p>
    </div>

    <!-- Optional Sections -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-3">
            Optional Sections in QS Survey
        </h4>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
            The QS Survey has optional additional sections. You may complete them if you have time:
        </p>
        <div class="space-y-2">
            @foreach($pageData['optional_sections'] as $key => $title)
                <div class="flex items-center p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded mr-3"></div>
                    <span class="text-gray-700 dark:text-gray-300">{{ $title }}</span>
                    <span class="ml-auto text-xs text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Optional</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Summary Card -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-4">Survey Summary</h4>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Academic:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $academic->full_name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Institution:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $academic->university?->name ?? 'Not specified' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Broad Categories:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">
                    {{ is_array($academic->broad_subject_categories) ? count($academic->broad_subject_categories) : 0 }}
                </dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Specific Subjects:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">
                    {{ ($academic->specific_subject_1 ? 1 : 0) + ($academic->specific_subject_2 ? 1 : 0) }}
                </dd>
            </div>
        </dl>
    </div>

    <!-- Next Steps -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Next Steps</h4>
                <ol class="text-sm text-blue-700 dark:text-blue-300 mt-1 list-decimal list-inside space-y-1">
                    <li>Open the QS Survey URL for this academic</li>
                    <li>Use the data from each page to fill in the corresponding fields</li>
                    <li>Submit the survey in the QS system</li>
                    <li>Click "Mark as Complete" below to update the status in SS_Data</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

