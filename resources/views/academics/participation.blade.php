@extends('layouts.app')

@section('title', 'Participation - ' . $academic->full_name)

@section('content')
<div class="flex min-h-screen">
    <!-- Left Sidebar Navigation -->
    @include('academics.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-7xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Participation</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">QS surveys this academic has participated in</p>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Participations</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <div class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['pending'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pending</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['in_progress'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">In Progress</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $stats['completed'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Completed</div>
                    </div>
                </div>

                <!-- Participations List -->
                @if($academic->qsSurveyParticipations && $academic->qsSurveyParticipations->count() > 0)
                    <div class="space-y-4">
                        @foreach($academic->qsSurveyParticipations as $participation)
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                                <div class="p-6">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <!-- Survey Name and Type -->
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                                    @if($participation->survey)
                                                        {{ $participation->survey->name }}
                                                    @else
                                                        Survey (ID: {{ $participation->qs_survey_id }})
                                                    @endif
                                                </h3>
                                                @if($participation->survey)
                                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs rounded-full">
                                                        {{ $participation->survey->year }}
                                                    </span>
                                                    <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 text-xs rounded-full capitalize">
                                                        {{ $participation->survey->type }}
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Status Badge -->
                                            <div class="mb-3">
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                                    {{ $participation->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300' : '' }}
                                                    {{ $participation->status === 'in_progress' ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300' : '' }}
                                                    {{ $participation->status === 'completed' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : '' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                                                </span>
                                            </div>

                                            <!-- Progress Bar (for in_progress status) -->
                                            @if($participation->status === 'in_progress')
                                                <div class="mb-4">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Progress</span>
                                                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ $participation->progress_percentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                                        <div class="bg-blue-600 dark:bg-blue-500 h-2 rounded-full transition-all duration-300" style="width: {{ $participation->progress_percentage }}%"></div>
                                                    </div>
                                                    @if($participation->current_page)
                                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                            Page {{ $participation->current_page }} of {{ $participation::ACADEMIC_TOTAL_PAGES }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @endif

                                            <!-- Dates Information -->
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                                @if($participation->url_received_at)
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">URL Received</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                                            {{ $participation->url_received_at->format('M d, Y') }}
                                                        </dd>
                                                    </div>
                                                @endif
                                                @if($participation->started_at)
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Started</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                                            {{ $participation->started_at->format('M d, Y g:i A') }}
                                                        </dd>
                                                    </div>
                                                @endif
                                                @if($participation->completed_at)
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Completed</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                                            {{ $participation->completed_at->format('M d, Y g:i A') }}
                                                        </dd>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Survey URLs -->
                                            @if($participation->surveyUrls && $participation->surveyUrls->count() > 0)
                                                <div class="mb-4">
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Survey URLs</dt>
                                                    <div class="space-y-2">
                                                        @foreach($participation->surveyUrls as $surveyUrl)
                                                            <div class="flex items-center gap-2 p-2 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                                <span class="px-2 py-0.5 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-xs rounded">
                                                                    Seq {{ $surveyUrl->sequence }}
                                                                </span>
                                                                <span class="px-2 py-0.5 text-xs rounded
                                                                    {{ $surveyUrl->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300' : '' }}
                                                                    {{ $surveyUrl->status === 'expired' ? 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300' : '' }}
                                                                    {{ $surveyUrl->status === 'used' ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300' : '' }}">
                                                                    {{ ucfirst($surveyUrl->status) }}
                                                                </span>
                                                                <a href="{{ $surveyUrl->url }}" target="_blank" 
                                                                   class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 truncate max-w-md">
                                                                    {{ Str::limit($surveyUrl->url, 50) }}
                                                                </a>
                                                                @if($surveyUrl->sent_at)
                                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                                        Sent {{ $surveyUrl->sent_at->format('M d, Y') }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @elseif($participation->unique_survey_url)
                                                <div class="mb-4">
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Survey URL</dt>
                                                    <a href="{{ $participation->unique_survey_url }}" target="_blank" 
                                                       class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 break-all">
                                                        {{ $participation->unique_survey_url }}
                                                    </a>
                                                </div>
                                            @endif

                                            <!-- Notes -->
                                            @if($participation->notes)
                                                <div class="mb-4">
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Notes</dt>
                                                    <dd class="text-sm text-gray-700 dark:text-gray-300">{{ $participation->notes }}</dd>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="ml-4 flex flex-col gap-2">
                                            @if($participation->survey)
                                                <a href="{{ route('qs-surveys.show', $participation->survey) }}" 
                                                   class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-xs font-medium rounded-lg transition-colors">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    View Survey
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Survey Participations</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This academic hasn't participated in any QS surveys yet.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection











































