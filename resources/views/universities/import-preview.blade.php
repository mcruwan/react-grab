@extends('layouts.app')

@section('title', 'Preview Import - Universities')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Preview Import</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Review the data before importing into the database
                </p>
            </div>
            <a href="{{ route('universities.import.csv') }}" 
               class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Cancel & Upload New File
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 dark:bg-green-900/30 rounded-lg p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Valid Rows</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $validRows }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-100 dark:bg-red-900/30 rounded-lg p-3">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Errors</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $invalidRows }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Duplicates</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $duplicates }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-900/30 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Rows</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ count($previewData) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Import Mode Info -->
    <div class="mb-6 space-y-4">
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                        Import Mode: <span class="font-bold">{{ $importMode === 'skip' ? 'Skip Duplicates' : 'Update Existing' }}</span>
                    </p>
                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                        @if($importMode === 'skip')
                            Universities that already exist will be skipped and left unchanged.
                        @else
                            Universities that already exist will be updated with the new data from CSV.
                        @endif
                    </p>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Error Messages -->
    @if(!empty($errors))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <h3 class="text-sm font-semibold text-red-900 dark:text-red-300 mb-2">Validation Errors:</h3>
            <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-400 space-y-1 max-h-40 overflow-y-auto">
                @foreach(array_slice($errors, 0, 20) as $error)
                    <li>{{ $error }}</li>
                @endforeach
                @if(count($errors) > 20)
                    <li class="font-medium">... and {{ count($errors) - 20 }} more errors</li>
                @endif
            </ul>
        </div>
    @endif

    <!-- Preview Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Data Preview</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Showing {{ $previewData->firstItem() }} to {{ $previewData->lastItem() }} of {{ $previewData->total() }} rows
                        <span class="ml-2 text-xs font-medium text-blue-600 dark:text-blue-400">← Scroll horizontally to view all fields →</span>
                    </p>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-medium">Total:</span> {{ $totalRows }} rows
                </div>
            </div>
        </div>
        
        <!-- Top Scrollbar -->
        <div class="overflow-x-auto scrollbar-custom bg-gray-100 dark:bg-gray-900" id="top-scrollbar" style="max-width: 100%; height: 20px;">
            <div style="width: 5000px; height: 1px;"></div>
        </div>
        
        <div class="overflow-x-auto scrollbar-custom" id="table-container" style="max-width: 100%;">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" style="min-width: 5000px;">
                <thead class="bg-gray-50 dark:bg-gray-900 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider sticky left-0 bg-gray-50 dark:bg-gray-900 z-10">Line</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Import</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">City</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Est. Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Website</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Students</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Faculty</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Research</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20" title="Previous Year Rank">QS Prev</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Score</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Region</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Size</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20">QS Focus</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Academic Reputation Score">QS AR</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Academic Reputation Rank">QS AR#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Employer Reputation Score">QS ER</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Employer Reputation Rank">QS ER#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Faculty Student Ratio Score">QS FSR</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Faculty Student Ratio Rank">QS FSR#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Citations Per Faculty Score">QS CPF</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Citations Per Faculty Rank">QS CPF#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Faculty Ratio Score">QS IFR</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Faculty Ratio Rank">QS IFR#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Student Ratio Score">QS ISR</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Student Ratio Rank">QS ISR#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Research Network Score">QS IRN</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="International Research Network Rank">QS IRN#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Employment Outcomes Score">QS EO</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Employment Outcomes Rank">QS EO#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Sustainability Score">QS Sus</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-100 dark:bg-blue-900/30" title="Sustainability Rank">QS Sus#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-200 dark:bg-blue-900/40" title="International Student Diversity Score (NEW 2026)">QS ISD</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-blue-200 dark:bg-blue-900/40" title="International Student Diversity Rank (NEW 2026)">QS ISD#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-purple-50 dark:bg-purple-900/20">THE Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-purple-50 dark:bg-purple-900/20">THE Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-green-50 dark:bg-green-900/20">ARWU Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider bg-green-50 dark:bg-green-900/20">ARWU Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Issues</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($previewData as $row)
                        <tr class="{{ $row['status'] === 'error' ? 'bg-red-50 dark:bg-red-900/10' : ($row['status'] === 'skip' ? 'bg-gray-50 dark:bg-gray-900/50' : ($row['status'] === 'update' ? 'bg-yellow-50 dark:bg-yellow-900/10' : '')) }}">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white font-medium sticky left-0 {{ $row['status'] === 'error' ? 'bg-red-50 dark:bg-red-900/10' : ($row['status'] === 'skip' ? 'bg-gray-50 dark:bg-gray-900/50' : ($row['status'] === 'update' ? 'bg-yellow-50 dark:bg-yellow-900/10' : 'bg-white dark:bg-gray-800')) }}">{{ $row['line'] }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($row['status'] === 'valid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        New
                                    </span>
                                @elseif($row['status'] === 'update')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                        </svg>
                                        Update
                                    </span>
                                @elseif($row['status'] === 'skip')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-400">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        Skip
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        Error
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis;">{{ $row['name'] ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $row['country'] ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $row['city'] ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $row['established_year'] ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                @if($row['type'])
                                    <span class="capitalize">{{ str_replace('_', ' ', $row['type']) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                @if($row['university_status'])
                                    <span class="capitalize px-2 py-1 rounded text-xs {{ $row['university_status'] === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-400' }}">
                                        {{ $row['university_status'] }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                @if($row['website_url'])
                                    <a href="{{ $row['website_url'] }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">
                                        {{ $row['website_url'] }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $row['total_students'] ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $row['total_faculty'] ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                @if($row['research_output'])
                                    <span class="capitalize">{{ str_replace('_', ' ', $row['research_output']) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                {{ $row['qs_year'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                @if($row['qs_world_ranking'])
                                    <span class="text-blue-600 dark:text-blue-400">#{{ $row['qs_world_ranking'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                @if($row['qs_previous_rank'])
                                    <span class="text-gray-600 dark:text-gray-400">#{{ $row['qs_previous_rank'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                {{ $row['qs_overall_score'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                {{ $row['qs_region'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                {{ $row['qs_size'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-50/50 dark:bg-blue-900/10">
                                {{ $row['qs_focus'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_academic_reputation'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_academic_reputation_rank'] ? '#'.$row['qs_academic_reputation_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_employer_reputation'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_employer_reputation_rank'] ? '#'.$row['qs_employer_reputation_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_faculty_student_ratio'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_faculty_student_ratio_rank'] ? '#'.$row['qs_faculty_student_ratio_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_citations_per_faculty'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_citations_per_faculty_rank'] ? '#'.$row['qs_citations_per_faculty_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_faculty_ratio'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_faculty_ratio_rank'] ? '#'.$row['qs_international_faculty_ratio_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_student_ratio'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_student_ratio_rank'] ? '#'.$row['qs_international_student_ratio_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_research_network'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_international_research_network_rank'] ? '#'.$row['qs_international_research_network_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_employment_outcomes'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_employment_outcomes_rank'] ? '#'.$row['qs_employment_outcomes_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_sustainability'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-100/50 dark:bg-blue-900/20">
                                {{ $row['qs_sustainability_rank'] ? '#'.$row['qs_sustainability_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white bg-blue-200/50 dark:bg-blue-900/30">
                                {{ $row['qs_isd_score'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 bg-blue-200/50 dark:bg-blue-900/30">
                                {{ $row['qs_isd_rank'] ? '#'.$row['qs_isd_rank'] : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-purple-50/50 dark:bg-purple-900/10">
                                {{ $row['the_year'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white bg-purple-50/50 dark:bg-purple-900/10">
                                @if($row['the_world_ranking'])
                                    <span class="text-purple-600 dark:text-purple-400">#{{ $row['the_world_ranking'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white bg-green-50/50 dark:bg-green-900/10">
                                {{ $row['arwu_year'] ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white bg-green-50/50 dark:bg-green-900/10">
                                @if($row['arwu_world_ranking'])
                                    <span class="text-green-600 dark:text-green-400">#{{ $row['arwu_world_ranking'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-red-600 dark:text-red-400">
                                @if(!empty($row['errors']))
                                    {{ implode(', ', $row['errors']) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($previewData->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    @if ($previewData->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 cursor-default rounded-md">
                            Previous
                        </span>
                    @else
                        <a href="{{ $previewData->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                            Previous
                        </a>
                    @endif

                    @if ($previewData->hasMorePages())
                        <a href="{{ $previewData->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                            Next
                        </a>
                    @else
                        <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 cursor-default rounded-md">
                            Next
                        </span>
                    @endif
                </div>

                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Showing
                            <span class="font-medium">{{ $previewData->firstItem() }}</span>
                            to
                            <span class="font-medium">{{ $previewData->lastItem() }}</span>
                            of
                            <span class="font-medium">{{ $previewData->total() }}</span>
                            rows
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            {{-- Previous Page Link --}}
                            @if ($previewData->onFirstPage())
                                <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 cursor-default">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $previewData->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @endif

                            {{-- Pagination Elements --}}
                            @php
                                $currentPage = $previewData->currentPage();
                                $lastPage = $previewData->lastPage();
                                $start = max(1, $currentPage - 2);
                                $end = min($lastPage, $currentPage + 2);
                            @endphp

                            {{-- First Page --}}
                            @if($start > 1)
                                <a href="{{ $previewData->url(1) }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    1
                                </a>
                                @if($start > 2)
                                    <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        ...
                                    </span>
                                @endif
                            @endif

                            {{-- Middle Pages --}}
                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $currentPage)
                                    <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-blue-50 dark:bg-blue-900/30 text-sm font-medium text-blue-600 dark:text-blue-400">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $previewData->url($page) }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            {{-- Last Page --}}
                            @if($end < $lastPage)
                                @if($end < $lastPage - 1)
                                    <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        ...
                                    </span>
                                @endif
                                <a href="{{ $previewData->url($lastPage) }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    {{ $lastPage }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($previewData->hasMorePages())
                                <a href="{{ $previewData->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @else
                                <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 cursor-default">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            @endif
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Confirm Import Section -->
    <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Ready to Import?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    @if($invalidRows > 0)
                        <span class="text-red-600 dark:text-red-400 font-medium">Warning:</span> There are {{ $invalidRows }} rows with errors. These rows will be skipped during import.
                    @else
                        All rows have been validated successfully. You can proceed with the import.
                    @endif
                </p>
                <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1 mb-4">
                    <li><strong>{{ $validRows }}</strong> universities will be {{ $importMode === 'skip' ? 'created' : 'created or updated' }}</li>
                    @if($duplicates > 0 && $importMode === 'skip')
                        <li><strong>{{ $duplicates }}</strong> duplicates will be skipped</li>
                    @endif
                    @if($invalidRows > 0)
                        <li><strong>{{ $invalidRows }}</strong> rows with errors will be skipped</li>
                    @endif
                </ul>
            </div>
            <div class="flex gap-3 ml-6">
                <a href="{{ route('universities.import.csv') }}" 
                   class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </a>
                <form action="{{ route('universities.import.csv.confirm') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="temp_file" value="{{ $tempFileName }}">
                    <input type="hidden" name="import_mode" value="{{ $importMode }}">
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm"
                            {{ $validRows === 0 ? 'disabled' : '' }}>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Confirm & Import {{ $validRows }} {{ $validRows === 1 ? 'University' : 'Universities' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom scrollbar styling */
.scrollbar-custom::-webkit-scrollbar {
    height: 12px;
}

.scrollbar-custom::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.dark .scrollbar-custom::-webkit-scrollbar-track {
    background: #374151;
}

.scrollbar-custom::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.scrollbar-custom::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.dark .scrollbar-custom::-webkit-scrollbar-thumb {
    background: #6b7280;
}

.dark .scrollbar-custom::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>

<script>
// Sync top and bottom scrollbars
document.addEventListener('DOMContentLoaded', function() {
    const topScrollbar = document.getElementById('top-scrollbar');
    const tableContainer = document.getElementById('table-container');
    
    if (topScrollbar && tableContainer) {
        // When top scrollbar scrolls, scroll the table
        topScrollbar.addEventListener('scroll', function() {
            if (!this.isSyncing) {
                tableContainer.isSyncing = true;
                tableContainer.scrollLeft = this.scrollLeft;
                tableContainer.isSyncing = false;
            }
        });
        
        // When table scrolls, scroll the top scrollbar
        tableContainer.addEventListener('scroll', function() {
            if (!this.isSyncing) {
                topScrollbar.isSyncing = true;
                topScrollbar.scrollLeft = this.scrollLeft;
                topScrollbar.isSyncing = false;
            }
        });
    }
});
</script>
@endsection

