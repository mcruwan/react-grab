@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0" x-data="importPreview()">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Breadcrumb -->
            <div class="mb-4">
                <a href="{{ route('settings.legacy-data.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    ← Back to Legacy Data
                </a>
            </div>

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-7 h-7 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Import Preview
                </h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Review and configure the import for {{ count($recordsWithMatches) }} selected record(s)</p>
            </div>

            <!-- Import Form -->
            <form action="{{ route('settings.legacy-data.import') }}" method="POST">
                @csrf

                <!-- Records -->
                <div class="space-y-6 mb-6">
                    @foreach($recordsWithMatches as $index => $item)
                        @php
                            $record = $item['record'];
                            $similarUniversities = $item['similar_universities'];
                            $duplicateAcademic = $item['duplicate_academic'];
                        @endphp

                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <!-- Record Header -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $record->full_name }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $record->email ?? 'No email' }}</p>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <label class="flex items-center space-x-2">
                                            <input type="radio" name="imports[{{ $index }}][action]" value="import" x-model="records[{{ $index }}].action" checked class="text-blue-600 focus:ring-blue-500">
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Import</span>
                                        </label>
                                        <label class="flex items-center space-x-2">
                                            <input type="radio" name="imports[{{ $index }}][action]" value="skip" x-model="records[{{ $index }}].action" class="text-yellow-600 focus:ring-yellow-500">
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Skip</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Record Details -->
                            <div class="p-6" x-show="records[{{ $index }}].action === 'import'">
                                <input type="hidden" name="imports[{{ $index }}][record_id]" value="{{ $record->id }}">

                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <!-- Left Column: Legacy Data -->
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Legacy Data</h4>
                                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 space-y-2 text-sm">
                                            <div><span class="text-gray-600 dark:text-gray-400">University:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->university_name ?? '-' }}</span></div>
                                            <div><span class="text-gray-600 dark:text-gray-400">Country:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->country ?? '-' }}</span></div>
                                            <div><span class="text-gray-600 dark:text-gray-400">Department:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->department ?? '-' }}</span></div>
                                            <div><span class="text-gray-600 dark:text-gray-400">Job Title:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->job_title ?? '-' }}</span></div>
                                            <div><span class="text-gray-600 dark:text-gray-400">Years in Academia:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->years_in_academia ?? '-' }}</span></div>
                                            @if($record->broad_subject_categories)
                                                <div><span class="text-gray-600 dark:text-gray-400">Subjects:</span> <span class="font-medium text-gray-900 dark:text-white">{{ $record->broad_subject_categories }}</span></div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Right Column: University Matching -->
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">University Matching</h4>

                                        @if($duplicateAcademic)
                                            <!-- Duplicate Warning -->
                                            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-4">
                                                <div class="flex items-start">
                                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                    </svg>
                                                    <div>
                                                        <p class="text-sm font-medium text-red-800 dark:text-red-300">Duplicate Email Detected</p>
                                                        <p class="text-xs text-red-700 dark:text-red-400 mt-1">
                                                            This email already exists for: <strong>{{ $duplicateAcademic->full_name }}</strong>
                                                            <a href="{{ route('academics.show', $duplicateAcademic->id) }}" target="_blank" class="underline ml-1">View Academic →</a>
                                                        </p>
                                                        <p class="text-xs text-red-700 dark:text-red-400 mt-1">
                                                            Import will be skipped automatically to avoid duplicates.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if($similarUniversities->count() > 0)
                                            <!-- Similar Universities Found -->
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Select Existing University
                                                </label>
                                                <select name="imports[{{ $index }}][university_id]" x-model="records[{{ $index }}].university_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                                                    <option value="">-- Create New University --</option>
                                                    @foreach($similarUniversities as $university)
                                                        <option value="{{ $university->id }}">{{ $university->name }} ({{ $university->country }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @else
                                            <!-- No Similar Universities -->
                                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-4">
                                                <div class="flex items-start">
                                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <div>
                                                        <p class="text-sm font-medium text-blue-800 dark:text-blue-300">No Similar Universities Found</p>
                                                        <p class="text-xs text-blue-700 dark:text-blue-400 mt-1">A new university will be created: <strong>{{ $record->university_name }}</strong></p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Custom University Name (optional) -->
                                        <div x-show="!records[{{ $index }}].university_id || records[{{ $index }}].university_id === ''">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                University Name (Optional - leave blank to use: "{{ $record->university_name }}")
                                            </label>
                                            <input type="text" name="imports[{{ $index }}][university_name]" x-model="records[{{ $index }}].university_name" placeholder="{{ $record->university_name }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                    <a href="{{ route('settings.legacy-data.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        Process Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function importPreview() {
    return {
        records: [
            @foreach($recordsWithMatches as $index => $item)
                {
                    action: 'import',
                    university_id: '',
                    university_name: ''
                }{{ $loop->last ? '' : ',' }}
            @endforeach
        ]
    };
}
</script>
@endsection

