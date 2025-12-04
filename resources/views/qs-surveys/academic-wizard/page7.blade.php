@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Education Level Focus')
@section('page-description', 'Tell us about your education level focus')

@section('page-content')
<div class="space-y-6">
    <!-- Question Info -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-2">
            In your role as <span class="text-blue-600 dark:text-blue-400">{{ config('academic_options.job_classifications')[$academic->job_classification] ?? $academic->job_classification }}</span>, what level of education are you primarily focused on?
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            This is a conditional question that adapts based on your job classification.
        </p>
    </div>

    <!-- Options -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-4">Available Options:</h4>
        <div class="space-y-2">
            @php
                $options = [
                    'Undergraduate',
                    'Masters',
                    'Doctoral Degree (PhD, DBA)',
                    'Executive or Continuing Education',
                    'All',
                    'Other',
                ];
            @endphp
            
            @foreach($options as $option)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="w-4 h-4 border-2 border-gray-300 dark:border-gray-600 rounded-full mr-3"></div>
                    <span class="text-gray-700 dark:text-gray-300">{{ $option }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Conditional Flow Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important: Conditional Flow</h4>
                <div class="text-sm text-amber-700 dark:text-amber-300 mt-1 space-y-1">
                    <p><strong>If you select "Masters" or "All"</strong> → You'll be asked about Business Schools</p>
                    <p><strong>If you select other options</strong> → You'll go directly to Social Engagement</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

