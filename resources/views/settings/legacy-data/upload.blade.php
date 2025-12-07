@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    Upload Legacy Survey Data
                </h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Upload a CSV file containing last year's survey data</p>
            </div>

            <!-- Error Messages -->
            @if(session('error'))
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Upload Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                        <form action="{{ route('settings.legacy-data.process-upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    CSV File
                                </label>
                                <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-blue-500 dark:hover:border-blue-400 transition-colors">
                                    <input type="file" name="csv_file" id="csv_file" accept=".csv,.txt" required class="hidden" onchange="updateFileName(this)">
                                    <label for="csv_file" class="cursor-pointer">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                            <span class="font-medium text-blue-600 dark:text-blue-400">Click to upload</span> or drag and drop
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
                                            CSV or TXT file (Max 10MB)
                                        </p>
                                    </label>
                                    <p id="file-name" class="mt-2 text-sm text-gray-700 dark:text-gray-300 hidden"></p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <a href="{{ route('settings.legacy-data.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 font-medium">
                                    Cancel
                                </a>
                                <button type="submit" class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    Upload & Process
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Instructions Sidebar -->
                <div class="space-y-6">
                    <!-- CSV Format Instructions -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                        <h3 class="font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            CSV Format
                        </h3>
                        <div class="text-sm text-gray-600 dark:text-gray-400 space-y-2">
                            <p>Your CSV file must include the following columns in this exact order:</p>
                            <ol class="list-decimal list-inside space-y-1 text-xs">
                                <li>Email</li>
                                <li>Given Name</li>
                                <li>Family Name</li>
                                <li>Gender</li>
                                <li>Title</li>
                                <li>Job Title</li>
                                <li>Job Classification</li>
                                <li>Department</li>
                                <li>University - Institution</li>
                                <li>Country</li>
                                <li>Number of years in academia</li>
                                <li>Broad Subject Categories</li>
                                <li>Specific Subjects 1</li>
                                <li>Specific Subjects 2</li>
                                <li>Specialized In</li>
                                <li>Regional Knowledge</li>
                                <li>Research</li>
                                <li>Teaching</li>
                                <li>Administration</li>
                                <li>Other</li>
                                <li>Social Engagement</li>
                                <li>influenced your decision</li>
                                <li>Where did you hear about the Signup facility - OTHER</li>
                                <li>URL</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Download Template -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800 p-6">
                        <h3 class="font-medium text-blue-900 dark:text-blue-300 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Need a Template?
                        </h3>
                        <p class="text-sm text-blue-800 dark:text-blue-300 mb-4">
                            Download our CSV template with all the required columns.
                        </p>
                        <a href="{{ route('settings.legacy-data.template') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 text-sm font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Download Template
                        </a>
                    </div>

                    <!-- Important Notes -->
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800 p-6">
                        <h3 class="font-medium text-yellow-900 dark:text-yellow-300 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Important Notes
                        </h3>
                        <ul class="text-sm text-yellow-800 dark:text-yellow-300 space-y-2 list-disc list-inside">
                            <li>The first row must be the header row</li>
                            <li>All data will be imported as "pending" status</li>
                            <li>You can review and import records individually after upload</li>
                            <li>Duplicate emails will be detected during import</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileName = input.files[0]?.name;
    const fileNameElement = document.getElementById('file-name');
    if (fileName) {
        fileNameElement.textContent = `Selected: ${fileName}`;
        fileNameElement.classList.remove('hidden');
    } else {
        fileNameElement.classList.add('hidden');
    }
}
</script>
@endsection

