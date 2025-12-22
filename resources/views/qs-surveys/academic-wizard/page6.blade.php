@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Influence Factors')
@section('page-description', 'Rate factors that influenced your university nominations')

@section('page-content')
<div class="space-y-6">
    <!-- Scale Info -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Rating Scale</h3>
        <div class="flex items-center justify-between text-sm">
            <span class="flex items-center">
                <span class="w-8 h-8 flex items-center justify-center bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-full mr-2">1</span>
                No Influence
            </span>
            <span class="text-gray-400">→</span>
            <span class="flex items-center">
                <span class="w-8 h-8 flex items-center justify-center bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-full mr-2">5</span>
                Strong Influence
                        </span>
                    </div>
    </div>

    <!-- Factors List -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-4">Factors to Rate (13 total):</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($pageData['factors'] as $key => $factor)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <span class="w-6 h-6 flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full text-xs font-bold mr-3">{{ $loop->iteration }}</span>
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $factor }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Rating Guide -->
    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg">
        <h4 class="text-sm font-medium text-indigo-800 dark:text-indigo-200 mb-3">How to Rate in the QS Survey</h4>
        <div class="space-y-2 text-sm text-indigo-700 dark:text-indigo-300">
            <p>For each factor, select a number from 1 to 5:</p>
            <div class="grid grid-cols-5 gap-2 text-center">
                @foreach($pageData['scale'] as $rating)
                    <div class="p-2 bg-white dark:bg-gray-800 rounded border border-indigo-200 dark:border-indigo-700">
                        {{ $rating }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Note -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Note from QS</h4>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                    {{ $pageData['note'] ?? '"This question will not be considered in rankings analysis" - This is for QS\'s internal research purposes only.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
