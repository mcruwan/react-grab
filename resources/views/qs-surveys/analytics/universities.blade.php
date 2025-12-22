@extends('layouts.app')

@section('title', $qsSurvey->name . ' - University Analytics')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-6xl">
                <!-- Header -->
                <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">University Analytics</h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Breakdown of participating universities for {{ $qsSurvey->name }}
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <form action="{{ route('qs-surveys.analytics.universities', $qsSurvey) }}" method="GET" class="flex items-center gap-2">
                            <label for="country" class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Filter Country:</label>
                            <div class="relative">
                                <select 
                                    name="country" 
                                    id="country" 
                                    onchange="this.form.submit()"
                                    class="appearance-none block w-full pl-3 pr-10 py-2 text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-w-[180px] cursor-pointer"
                                >
                                    <option value="">All Countries</option>
                                    @foreach($countries as $c)
                                        <option value="{{ $c }}" {{ $country == $c ? 'selected' : '' }}>
                                            {{ academic_options('countries')[$c] ?? $c }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500 dark:text-gray-400">
                                    <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                                    </svg>
                                </div>
                            </div>
                        </form>
                        
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300">
                            {{ $universityStats->count() }} Universities
                        </span>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4 text-center">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                            {{ $country ? 'Universities in ' . $country : 'Total Universities' }}
                        </dt>
                        <dd class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $universityStats->count() }}</dd>
                        <p class="text-[10px] text-gray-500">Participating in Survey</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4 text-center">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Average Participants / Uni</dt>
                        <dd class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ $universityStats->count() > 0 ? round($universityStats->sum('participant_count') / $universityStats->count(), 1) : 0 }}
                        </dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4 text-center">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Most Active Uni</dt>
                        @php
                            $mostActive = $universityStats->first();
                        @endphp
                        <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ $mostActive ? Str::limit($mostActive->name, 20) : 'N/A' }}</dd>
                        <p class="text-[10px] text-gray-500">{{ $mostActive ? $mostActive->participant_count : 0 }} Participants</p>
                    </div>
                </div>

                <!-- University Table -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Location</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Participants</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status Breakdown</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($universityStats as $stat)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900 dark:text-white">{{ $stat->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $stat->city }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-700 dark:text-gray-300">{{ $stat->country }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-[10px] font-medium rounded-full 
                                                {{ $stat->type === 'public' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : '' }}
                                                {{ $stat->type === 'private' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300' : '' }}
                                                {{ !$stat->type || $stat->type === 'unknown' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $stat->type ?: 'unknown')) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $stat->participant_count }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden flex">
                                                    @php
                                                        $compPerc = ($stat->completed_count / $stat->participant_count) * 100;
                                                        $progPerc = ($stat->in_progress_count / $stat->participant_count) * 100;
                                                        $pendPerc = ($stat->pending_count / $stat->participant_count) * 100;
                                                    @endphp
                                                    <div class="h-full bg-green-500" style="width: {{ $compPerc }}%" title="Completed: {{ $stat->completed_count }}"></div>
                                                    <div class="h-full bg-blue-500" style="width: {{ $progPerc }}%" title="In Progress: {{ $stat->in_progress_count }}"></div>
                                                    <div class="h-full bg-gray-300 dark:bg-gray-500" style="width: {{ $pendPerc }}%" title="Pending: {{ $stat->pending_count }}"></div>
                                                </div>
                                                <div class="flex flex-col text-[10px]">
                                                    <span class="text-green-600 dark:text-green-400">{{ $stat->completed_count }} C</span>
                                                    <span class="text-blue-600 dark:text-blue-400">{{ $stat->in_progress_count }} P</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 italic">
                                            No university data available for this survey.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
