@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Social Engagement')
@section('page-description', 'Rate your university on social engagement factors')

@section('page-content')
<div class="space-y-6">
    <!-- University Info -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
        <p class="text-sm text-blue-700 dark:text-blue-300">
            Please indicate to what extent you agree with the following statements about 
            <strong>{{ $pageData['university_name'] ?? 'your university' }}</strong>
        </p>
        <p class="text-xs text-blue-600 dark:text-blue-400 mt-2">
            You may skip this question if you prefer not to comment.
        </p>
    </div>

    <!-- Rating Scale -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-3">Rating Scale:</h4>
        <div class="flex items-center justify-between text-sm">
            @foreach($pageData['scale'] as $index => $label)
                <div class="text-center">
                    <div class="w-8 h-8 flex items-center justify-center bg-{{ $index < 2 ? 'red' : ($index == 2 ? 'gray' : 'green') }}-100 dark:bg-{{ $index < 2 ? 'red' : ($index == 2 ? 'gray' : 'green') }}-900/30 text-{{ $index < 2 ? 'red' : ($index == 2 ? 'gray' : 'green') }}-700 dark:text-{{ $index < 2 ? 'red' : ($index == 2 ? 'gray' : 'green') }}-300 rounded-full mx-auto mb-1 text-xs font-bold">
                        {{ $index + 1 }}
                    </div>
                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Statements -->
    <div class="space-y-3">
        <h4 class="font-medium text-gray-900 dark:text-white">Statements to Rate:</h4>
        @foreach($pageData['statements'] as $key => $statement)
            <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
                <div class="flex items-start">
                    <div class="w-8 h-8 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-full text-sm font-bold mr-3 mt-0.5">
                        {{ $loop->iteration }}
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 flex-1">{{ $statement }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Purpose</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    These responses contribute to QS Sustainability Rankings and help QS understand university commitment to social responsibility.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

