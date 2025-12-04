@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Specific Subject Voting')
@section('page-description', 'Nominate institutions for excellence in your specific subject areas')

@section('page-content')
<div class="space-y-6">
    <!-- Instructions -->
    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
        <h3 class="font-medium text-indigo-800 dark:text-indigo-200 mb-2">{{ $pageData['instructions'] }}</h3>
        <p class="text-sm text-indigo-700 dark:text-indigo-300">
            This voting contributes to QS World University Rankings by Subject.
        </p>
    </div>

    <!-- Subjects to Vote For -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Subjects You're Voting For:</h3>
        <div class="space-y-3">
            @foreach($pageData['specific_subjects'] as $key => $label)
                <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $label }}</span>
                        </div>
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm rounded-full">
                            Up to 10 institutions
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Why Two Levels -->
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200">Why Two Levels of Voting?</h4>
                <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                    <strong>Broad Category Voting</strong> (previous pages) powers QS Faculty Area Rankings.<br>
                    <strong>Specific Subject Voting</strong> (this page) powers QS Subject Rankings for 60+ individual subjects.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

