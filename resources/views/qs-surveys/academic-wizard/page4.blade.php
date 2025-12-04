@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Broad Subject Voting - Part 1')
@section('page-description', 'Nominate universities for academic excellence in your broad subject categories')

@section('page-content')
<div class="space-y-6">
    <!-- Instructions -->
    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
        <h3 class="font-medium text-indigo-800 dark:text-indigo-200 mb-3">Voting Instructions</h3>
        <ul class="space-y-2 text-sm text-indigo-700 dark:text-indigo-300">
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-indigo-200 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-bold mr-3 mt-0.5">1</span>
                <span><strong>Domestic Institutions:</strong> {{ $pageData['instructions']['domestic'] }} ({{ $pageData['country'] }})</span>
            </li>
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-indigo-200 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-bold mr-3 mt-0.5">2</span>
                <span><strong>International Institutions:</strong> {{ $pageData['instructions']['international'] }}</span>
            </li>
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-indigo-200 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-bold mr-3 mt-0.5">3</span>
                <span><strong>Other Commended:</strong> {{ $pageData['instructions']['other'] }}</span>
            </li>
        </ul>
    </div>

    <!-- Broad Categories to Vote For -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Categories You're Voting For:</h3>
        <div class="space-y-2">
            @foreach($pageData['broad_categories'] as $key => $label)
                <div class="flex items-center p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important Notes</h4>
                <ul class="text-sm text-amber-700 dark:text-amber-300 mt-1 space-y-1">
                    <li>• Your own institution will NOT appear in the selection</li>
                    <li>• This section is OPTIONAL - you can skip if needed</li>
                    <li>• You'll vote for each broad category separately</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

