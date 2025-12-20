@extends('layouts.app')

@section('title', $qsSurvey->name . ' - Overview')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-6xl">
                <!-- Survey Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->name }}</h1>
                    <div class="mt-2 flex items-center gap-3">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $qsSurvey->type === 'academic' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300' }}">
                            {{ ucfirst($qsSurvey->type) }}
                        </span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $qsSurvey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                            {{ $qsSurvey->status === 'draft' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : '' }}
                            {{ $qsSurvey->status === 'closed' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}">
                            {{ ucfirst($qsSurvey->status) }}
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $qsSurvey->year }}</span>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Participants</dt>
                        <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->participations->count() }}</dd>
                        @if($academicCount > 0 || $employerCount > 0)
                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0.5">
                                @if($academicCount > 0)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                                        {{ $academicCount }} Academics
                                    </span>
                                @endif
                                @if($employerCount > 0)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                        {{ $employerCount }} Employers
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Unique Universities</dt>
                        <dd class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $uniqueUniversitiesCount }}</dd>
                        @if($universityTypeBreakdown->count() > 0)
                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0.5">
                                @foreach($universityTypeBreakdown as $type)
                                    <span class="text-[10px] text-gray-500 dark:text-gray-400">
                                        {{ ucfirst(str_replace('_', ' ', $type->type ?: 'unknown')) }}: {{ $type->count }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @if($uniqueEmployersCount > 0)
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Unique Employers</dt>
                            <dd class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $uniqueEmployersCount }}</dd>
                        </div>
                    @endif
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completed</dt>
                        <dd class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $qsSurvey->participations->where('status', 'completed')->count() }}</dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">In Progress</dt>
                        <dd class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $qsSurvey->participations->where('status', 'in_progress')->count() }}</dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completion Rate</dt>
                        <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->completion_rate }}%</dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">With Survey URL</dt>
                        <dd class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $qsSurvey->participations->filter(fn($p) => $p->surveyUrls->count() > 0)->count() }}</dd>
                    </div>
                </div>

                <!-- Description -->
                @if($qsSurvey->description)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h2>
                        <p class="text-gray-600 dark:text-gray-400">{{ $qsSurvey->description }}</p>
                    </div>
                @endif

                <!-- Survey Dates -->
                @if($qsSurvey->start_date || $qsSurvey->end_date)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Survey Period</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($qsSurvey->start_date)
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Start Date</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($qsSurvey->start_date)->format('M d, Y') }}</dd>
                                </div>
                            @endif
                            @if($qsSurvey->end_date)
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">End Date</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($qsSurvey->end_date)->format('M d, Y') }}</dd>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection




















