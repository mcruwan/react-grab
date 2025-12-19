@extends('layouts.app')

@section('title', $qsSurvey->name . ' - Email Statistics')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-7xl">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Email Statistics</h1>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Email provider statistics for {{ $qsSurvey->name }}
                    </p>
                </div>

                <!-- Single Full-Width Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Email Provider Statistics</h2>
                        
                        <!-- Main Summary Section -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Total Emails</dt>
                                <dd class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['total_emails']) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Free Email Providers</dt>
                                <dd class="text-3xl font-bold text-orange-600 dark:text-orange-400">{{ number_format($stats['free_email_count']) }}</dd>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $stats['total_emails'] > 0 ? number_format(($stats['free_email_count'] / $stats['total_emails']) * 100, 1) : 0 }}% of total
                                </p>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">University Emails</dt>
                                <dd class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['university_email_count']) }}</dd>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $stats['total_emails'] > 0 ? number_format(($stats['university_email_count'] / $stats['total_emails']) * 100, 1) : 0 }}% of total
                                </p>
                            </div>
                        </div>

                        <!-- Free Email Provider Breakdown -->
                        @if(count($stats['provider_stats']) > 0)
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 uppercase tracking-wide">Free Email Providers Breakdown</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                                @foreach($stats['provider_stats'] as $domain => $count)
                                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                    <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">{{ $domain }}</dt>
                                    <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ number_format($count) }}</dd>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="text-center py-8">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No free email providers found in this survey.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
