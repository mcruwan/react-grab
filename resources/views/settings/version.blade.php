@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Version History</h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Track all changes and improvements to SS Data Management System
                    </p>
                </div>

                <!-- Current Version Card -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-700 dark:to-blue-800 rounded-lg border border-blue-700 dark:border-blue-600 shadow-lg p-8 mb-8 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h2 class="text-3xl font-bold">Version {{ config('version.current') }}</h2>
                            </div>
                            <p class="text-blue-100 text-lg">Current Version - Released {{ \Carbon\Carbon::parse(config('version.release_date'))->format('F j, Y') }}</p>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-6 py-3 text-center">
                            <div class="text-sm text-blue-100">Last Updated</div>
                            <div class="text-xl font-bold">{{ \Carbon\Carbon::parse(config('version.release_date'))->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>

                <!-- Version History Timeline -->
                <div class="space-y-6">
                    @foreach(config('version.history') as $release)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <!-- Release Header -->
                        <div class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $release['type'] === 'major' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400' : '' }}
                                        {{ $release['type'] === 'minor' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' : '' }}
                                        {{ $release['type'] === 'patch' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : '' }}">
                                        {{ ucfirst($release['type']) }} Release
                                    </span>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                        v{{ $release['version'] }} - {{ $release['title'] }}
                                    </h3>
                                </div>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($release['release_date'])->format('M j, Y') }}
                                </span>
                            </div>
                            @if($release['description'])
                            <p class="mt-2 text-gray-600 dark:text-gray-400">{{ $release['description'] }}</p>
                            @endif
                        </div>

                        <!-- Release Details -->
                        <div class="p-6 space-y-6">
                            @if(!empty($release['features']))
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    New Features
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($release['features'] as $feature)
                                    <li class="flex items-start gap-3 text-gray-700 dark:text-gray-300">
                                        <span class="text-green-600 dark:text-green-400 mt-0.5">●</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if(!empty($release['improvements']))
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                                    </svg>
                                    Improvements
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($release['improvements'] as $improvement)
                                    <li class="flex items-start gap-3 text-gray-700 dark:text-gray-300">
                                        <span class="text-blue-600 dark:text-blue-400 mt-0.5">●</span>
                                        <span>{{ $improvement }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if(!empty($release['fixes']))
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    Bug Fixes
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($release['fixes'] as $fix)
                                    <li class="flex items-start gap-3 text-gray-700 dark:text-gray-300">
                                        <span class="text-red-600 dark:text-red-400 mt-0.5">●</span>
                                        <span>{{ $fix }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Footer Info -->
                <div class="mt-8 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <strong>Note:</strong> This changelog follows <a href="https://semver.org/" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">Semantic Versioning</a>. 
                        Major releases may include breaking changes, minor releases add functionality, and patch releases fix bugs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection









































