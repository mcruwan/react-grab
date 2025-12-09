@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-7 h-7 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                        </svg>
                        Legacy Data Import
                    </h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Import last year's survey data into the current structure</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('settings.legacy-data.template') }}" class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-600 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Template
                    </a>
                    <a href="{{ route('settings.legacy-data.upload') }}" class="px-4 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Upload CSV
                    </a>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('import_errors') && count(session('import_errors')) > 0)
                <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded-lg">
                    <p class="font-medium mb-2">Import Errors:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-400">Total Records</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-400">Pending</div>
                    <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ $stats['pending'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-green-600 dark:text-green-400">Imported</div>
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['imported'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-yellow-600 dark:text-yellow-400">Skipped</div>
                    <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['skipped'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-red-600 dark:text-red-400">Errors</div>
                    <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['errors'] }}</div>
                </div>
            </div>

            <!-- Filters -->
            <form method="GET" action="{{ route('settings.legacy-data.index') }}" class="mb-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="imported" {{ request('status') == 'imported' ? 'selected' : '' }}>Imported</option>
                            <option value="skipped" {{ request('status') == 'skipped' ? 'selected' : '' }}>Skipped</option>
                            <option value="error" {{ request('status') == 'error' ? 'selected' : '' }}>Error</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University</label>
                        <input type="text" name="university" value="{{ request('university') }}" placeholder="Search university..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Email, name..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 font-medium">
                            Apply Filters
                        </button>
                        <a href="{{ route('settings.legacy-data.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Scroll Hint -->
            <div class="mb-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg px-4 py-3 flex items-center">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm text-blue-800 dark:text-blue-300">
                    <strong>Tip:</strong> Scroll horizontally to view all 24 data fields. Checkbox and Actions columns stay fixed.
                </span>
            </div>

            <!-- Bulk Actions Form -->
            <form id="bulkActionForm" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                @csrf
                
                <!-- Bulk Action Bar -->
                <div class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="selectAll" class="text-sm font-medium text-gray-700 dark:text-gray-300">Select All</label>
                        <span id="selectedCount" class="text-sm text-gray-600 dark:text-gray-400">0 selected</span>
                    </div>
                    <div class="flex space-x-2">
                        <button type="button" onclick="submitBulkAction('preview')" class="px-3 py-1.5 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 text-sm font-medium disabled:opacity-50" disabled id="previewBtn">
                            Preview Selected
                        </button>
                        <button type="button" onclick="submitBulkAction('delete')" class="px-3 py-1.5 bg-red-600 dark:bg-red-500 text-white rounded-lg hover:bg-red-700 dark:hover:bg-red-600 text-sm font-medium disabled:opacity-50" disabled id="deleteBtn">
                            Delete Selected
                        </button>
                    </div>
                </div>

                <!-- Records Table -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-max">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="sticky left-0 z-10 bg-gray-50 dark:bg-gray-900/50 px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12"></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">University</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Country</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Given Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Family Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Gender</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Title</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Job Title</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Job Classification</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Department</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Years in Academia</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Broad Subject Categories</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Specific Subject 1</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Specific Subject 2</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Specialized In</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Regional Knowledge</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Research</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Teaching</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Administration</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Other</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Social Engagement</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Influenced Decision</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Signup Facility</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">URL</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                                <th class="sticky right-0 z-10 bg-gray-50 dark:bg-gray-900/50 px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($records as $record)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                    <td class="sticky left-0 z-10 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900/50 px-4 py-3">
                                        <input type="checkbox" name="record_ids[]" value="{{ $record->id }}" class="record-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ $record->import_status !== 'pending' ? 'disabled' : '' }}>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->email ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->university_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->country ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->given_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->family_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->gender ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->title ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->job_title ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->job_classification ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->department ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->years_in_academia ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->broad_subject_categories }}">{{ $record->broad_subject_categories ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->specific_subject_1 ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->specific_subject_2 ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->specialized_in }}">{{ $record->specialized_in ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $record->regional_knowledge ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                        @if($record->research === true)
                                            <span class="text-green-600 dark:text-green-400">✓</span>
                                        @elseif($record->research === false)
                                            <span class="text-gray-400">✗</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                        @if($record->teaching === true)
                                            <span class="text-green-600 dark:text-green-400">✓</span>
                                        @elseif($record->teaching === false)
                                            <span class="text-gray-400">✗</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                        @if($record->administration === true)
                                            <span class="text-green-600 dark:text-green-400">✓</span>
                                        @elseif($record->administration === false)
                                            <span class="text-gray-400">✗</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                        @if($record->other === true)
                                            <span class="text-green-600 dark:text-green-400">✓</span>
                                        @elseif($record->other === false)
                                            <span class="text-gray-400">✗</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->social_engagement }}">{{ $record->social_engagement ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->influenced_decision }}">{{ $record->influenced_decision ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->signup_facility_other }}">{{ $record->signup_facility_other ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="{{ $record->url }}">
                                        @if($record->url)
                                            <a href="{{ $record->url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">{{ Str::limit($record->url, 30) }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            {{ $record->import_status === 'pending' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}
                                            {{ $record->import_status === 'imported' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : '' }}
                                            {{ $record->import_status === 'skipped' ? 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300' : '' }}
                                            {{ $record->import_status === 'error' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : '' }}">
                                            {{ ucfirst($record->import_status) }}
                                        </span>
                                        @if($record->import_notes)
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-xs truncate" title="{{ $record->import_notes }}">
                                                {{ $record->import_notes }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="sticky right-0 z-10 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900/50 px-4 py-3 text-sm whitespace-nowrap">
                                        <div class="flex space-x-2">
                                            <button type="button" onclick="openEditModal({{ $record->id }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            @if($record->import_status === 'imported' && $record->academic)
                                                <a href="{{ route('academics.show', $record->academic->id) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300" title="View Academic">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </a>
                                            @endif
                                            <button type="button" onclick="deleteRecord({{ $record->id }})" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="27" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        No legacy records found. Upload a CSV file to get started.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($records->hasPages())
                    <div class="bg-gray-50 dark:bg-gray-900/50 px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                        {{ $records->links() }}
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const recordCheckboxes = document.querySelectorAll('.record-checkbox:not([disabled])');
    const selectedCount = document.getElementById('selectedCount');
    const previewBtn = document.getElementById('previewBtn');
    const deleteBtn = document.getElementById('deleteBtn');

    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.record-checkbox:checked').length;
        selectedCount.textContent = `${checkedCount} selected`;
        previewBtn.disabled = checkedCount === 0;
        deleteBtn.disabled = checkedCount === 0;
    }

    selectAllCheckbox.addEventListener('change', function() {
        recordCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    recordCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    window.submitBulkAction = function(action) {
        const form = document.getElementById('bulkActionForm');
        if (action === 'preview') {
            form.action = "{{ route('settings.legacy-data.preview') }}";
            form.method = "POST";
        } else if (action === 'delete') {
            if (!confirm('Are you sure you want to delete the selected records?')) {
                return;
            }
            form.action = "{{ route('settings.legacy-data.bulk-destroy') }}";
            form.method = "POST";
        }
        form.submit();
    };

    window.deleteRecord = function(recordId) {
        if (!confirm('Are you sure you want to delete this record?')) {
            return;
        }

        // Create a temporary form to submit the delete request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ url('settings/legacy-data') }}/" + recordId;

        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);

        // Add DELETE method
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        // Append to body and submit
        document.body.appendChild(form);
        form.submit();
    };

    window.openEditModal = function(recordId) {
        // Set form action
        document.getElementById('editForm').action = `{{ url('settings/legacy-data') }}/${recordId}`;
        
        // Fetch record data
        fetch(`{{ url('settings/legacy-data') }}/${recordId}/edit`)
            .then(response => response.json())
            .then(data => {
                // Populate form fields
                document.getElementById('edit_record_id').value = data.id;
                document.getElementById('edit_email').value = data.email || '';
                document.getElementById('edit_given_name').value = data.given_name || '';
                document.getElementById('edit_family_name').value = data.family_name || '';
                document.getElementById('edit_gender').value = data.gender || '';
                document.getElementById('edit_title').value = data.title || '';
                document.getElementById('edit_job_title').value = data.job_title || '';
                document.getElementById('edit_job_classification').value = data.job_classification || '';
                document.getElementById('edit_department').value = data.department || '';
                document.getElementById('edit_university_name').value = data.university_name || '';
                document.getElementById('edit_country').value = data.country || '';
                document.getElementById('edit_years_in_academia').value = data.years_in_academia || '';
                document.getElementById('edit_broad_subject_categories').value = data.broad_subject_categories || '';
                document.getElementById('edit_specific_subject_1').value = data.specific_subject_1 || '';
                document.getElementById('edit_specific_subject_2').value = data.specific_subject_2 || '';
                document.getElementById('edit_specialized_in').value = data.specialized_in || '';
                document.getElementById('edit_regional_knowledge').value = data.regional_knowledge || '';
                // Handle boolean fields
                if (data.research === true || data.research === 1) {
                    document.getElementById('edit_research').checked = true;
                } else if (data.research === false || data.research === 0) {
                    document.getElementById('edit_research_false').checked = true;
                } else {
                    document.getElementById('edit_research_null').checked = true;
                }

                if (data.teaching === true || data.teaching === 1) {
                    document.getElementById('edit_teaching').checked = true;
                } else if (data.teaching === false || data.teaching === 0) {
                    document.getElementById('edit_teaching_false').checked = true;
                } else {
                    document.getElementById('edit_teaching_null').checked = true;
                }

                if (data.administration === true || data.administration === 1) {
                    document.getElementById('edit_administration').checked = true;
                } else if (data.administration === false || data.administration === 0) {
                    document.getElementById('edit_administration_false').checked = true;
                } else {
                    document.getElementById('edit_administration_null').checked = true;
                }

                if (data.other === true || data.other === 1) {
                    document.getElementById('edit_other').checked = true;
                } else if (data.other === false || data.other === 0) {
                    document.getElementById('edit_other_false').checked = true;
                } else {
                    document.getElementById('edit_other_null').checked = true;
                }
                document.getElementById('edit_social_engagement').value = data.social_engagement || '';
                document.getElementById('edit_influenced_decision').value = data.influenced_decision || '';
                document.getElementById('edit_signup_facility_other').value = data.signup_facility_other || '';
                document.getElementById('edit_url').value = data.url || '';

                // Show modal
                document.getElementById('editModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading record data');
            });
    };

    window.closeEditModal = function() {
        document.getElementById('editModal').classList.add('hidden');
    };

    // Close modal on outside click
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
});
</script>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Legacy Data Record</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_record_id" name="id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto pr-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" id="edit_email" name="email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Given Name</label>
                    <input type="text" id="edit_given_name" name="given_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Family Name</label>
                    <input type="text" id="edit_family_name" name="family_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</label>
                    <input type="text" id="edit_gender" name="gender" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                    <input type="text" id="edit_title" name="title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Title</label>
                    <input type="text" id="edit_job_title" name="job_title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Classification</label>
                    <input type="text" id="edit_job_classification" name="job_classification" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                    <input type="text" id="edit_department" name="department" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University Name</label>
                    <input type="text" id="edit_university_name" name="university_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                    <input type="text" id="edit_country" name="country" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years in Academia</label>
                    <input type="number" id="edit_years_in_academia" name="years_in_academia" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Broad Subject Categories</label>
                    <input type="text" id="edit_broad_subject_categories" name="broad_subject_categories" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Specific Subject 1</label>
                    <input type="text" id="edit_specific_subject_1" name="specific_subject_1" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Specific Subject 2</label>
                    <input type="text" id="edit_specific_subject_2" name="specific_subject_2" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Specialized In</label>
                    <input type="text" id="edit_specialized_in" name="specialized_in" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Regional Knowledge</label>
                    <input type="text" id="edit_regional_knowledge" name="regional_knowledge" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Research</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" id="edit_research_null" name="research" value="" class="mr-2">
                            <span class="text-sm">Null</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_research_false" name="research" value="0" class="mr-2">
                            <span class="text-sm">False</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_research" name="research" value="1" class="mr-2">
                            <span class="text-sm">True</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Teaching</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" id="edit_teaching_null" name="teaching" value="" class="mr-2">
                            <span class="text-sm">Null</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_teaching_false" name="teaching" value="0" class="mr-2">
                            <span class="text-sm">False</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_teaching" name="teaching" value="1" class="mr-2">
                            <span class="text-sm">True</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Administration</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" id="edit_administration_null" name="administration" value="" class="mr-2">
                            <span class="text-sm">Null</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_administration_false" name="administration" value="0" class="mr-2">
                            <span class="text-sm">False</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_administration" name="administration" value="1" class="mr-2">
                            <span class="text-sm">True</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Other</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" id="edit_other_null" name="other" value="" class="mr-2">
                            <span class="text-sm">Null</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_other_false" name="other" value="0" class="mr-2">
                            <span class="text-sm">False</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" id="edit_other" name="other" value="1" class="mr-2">
                            <span class="text-sm">True</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Social Engagement</label>
                    <input type="text" id="edit_social_engagement" name="social_engagement" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Influenced Decision</label>
                    <input type="text" id="edit_influenced_decision" name="influenced_decision" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Signup Facility Other</label>
                    <input type="text" id="edit_signup_facility_other" name="signup_facility_other" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL</label>
                    <input type="text" id="edit_url" name="url" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

