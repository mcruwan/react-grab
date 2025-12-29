@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-4xl">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">System Updates</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        View the latest system updates and new features released
                    </p>
                </div>

                <!-- Error State -->
                @if($error)
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-red-600 dark:text-red-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-red-900 dark:text-red-300">Unable to Load Updates</h3>
                            <p class="mt-1 text-sm text-red-700 dark:text-red-400">
                                {{ $error }}
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <!-- Info Box with Branch and Latest Update -->
                <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start">
                            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <div>
                                <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-300">System Status</h3>
                                <div class="mt-2 space-y-1 text-sm text-blue-700 dark:text-blue-400">
                                    <div class="flex items-center">
                                        <span class="text-blue-600 dark:text-blue-400 mr-2">📍</span>
                                        <span class="font-medium">Current Branch:</span>
                                        <span class="ml-2 px-2 py-0.5 bg-blue-100 dark:bg-blue-800 rounded font-mono text-xs">{{ $branch ?? 'Unknown' }}</span>
                                    </div>
                                    @if(count($commits) > 0)
                                    <div class="flex items-center">
                                        <span class="text-blue-600 dark:text-blue-400 mr-2">🕒</span>
                                        <span class="font-medium">Last Update:</span>
                                        <span class="ml-2">{{ \Carbon\Carbon::parse($commits[0]['timestamp'])->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-blue-600 dark:text-blue-400 mr-2">📝</span>
                                        <span>Showing last {{ count($commits) }} updates</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commits List -->
                @if(count($commits) > 0)
                <div class="space-y-3">
                    @foreach($commits as $commit)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                        <!-- Commit Message (Title) -->
                        <div class="mb-2">
                            <p class="text-base font-semibold text-gray-900 dark:text-white break-words">
                                {{ $commit['message'] }}
                            </p>
                        </div>

                        <!-- Commit Body/Description -->
                        @if(!empty($commit['body']))
                        <div class="mb-3 mt-2 pl-3 border-l-2 border-gray-300 dark:border-gray-600">
                            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap break-words">{{ $commit['body'] }}</p>
                        </div>
                        @endif

                        <!-- Commit Meta Information -->
                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600 dark:text-gray-400 {{ !empty($commit['body']) ? 'mt-3' : 'mt-3' }}">
                            <div class="flex items-center gap-1">
                                <span class="text-gray-500 dark:text-gray-400">👤</span>
                                <span>{{ $commit['author'] }}</span>
                            </div>
                            <span class="text-gray-400 dark:text-gray-600">•</span>
                            <div class="flex items-center gap-1">
                                <span class="text-gray-500 dark:text-gray-400">🕐</span>
                                <span title="{{ $commit['date'] }}">
                                    {{ \Carbon\Carbon::parse($commit['timestamp'])->diffForHumans() }}
                                </span>
                            </div>
                            <span class="text-gray-400 dark:text-gray-600">•</span>
                            <div class="flex items-center gap-1">
                                <span class="font-mono text-xs bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded text-gray-700 dark:text-gray-300">
                                    {{ $commit['hash'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Empty State -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Updates Found</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        No commits available in the current branch.
                    </p>
                </div>
                @endif
                @endif

                <!-- Help Section -->
                <div class="mt-8 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">About System Updates</h3>
                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1 list-disc list-inside">
                        <li>Shows the latest commits from your Git repository</li>
                        <li>Displays branch name, author, date, and commit message</li>
                        <li>Updates automatically when the page is refreshed</li>
                        <li>Displayed in reverse chronological order (newest first)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

