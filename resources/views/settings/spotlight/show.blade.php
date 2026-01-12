@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <a href="{{ route('settings.spotlight.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm mb-2 inline-flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Spotlights
                    </a>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Spotlight Analytics</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Detailed performance data for {{ $spotlight->university->name }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="refreshSpotlightStats()" id="refresh-btn"
                        class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                    <a href="{{ route('settings.spotlight.edit', $spotlight) }}" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                </div>
            </div>

            <!-- University Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center text-white font-bold text-xl mr-4">
                            {{ strtoupper(substr($spotlight->university->name, 0, 2)) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $spotlight->university->name }}</h2>
                            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $spotlight->university->country }}
                                @if($spotlight->university->qs_world_ranking)
                                    &bull; QS World Ranking #{{ $spotlight->university->qs_world_ranking }}
                                @endif
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                Survey: {{ $spotlight->survey->name }} ({{ $spotlight->survey->year }})
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($spotlight->status === 'active')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                Active
                            </span>
                        @elseif($spotlight->status === 'paused')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                Paused
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                Completed
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Subject Tags -->
                @if($spotlight->university->subjects->count() > 0)
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subject Areas ({{ $spotlight->university->subjects->count() }})</h4>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $subjectsByCategory = $spotlight->university->subjects->groupBy(fn($s) => $s->category->name ?? 'Other');
                                    @endphp
                                    @foreach($subjectsByCategory as $categoryName => $subjects)
                                        @foreach($subjects as $subject)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium 
                                                @if($subject->pivot->strength === 'strong')
                                                    bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400
                                                @else
                                                    bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300
                                                @endif"
                                                title="{{ $categoryName }} • {{ ucfirst($subject->pivot->strength ?? 'tagged') }} • {{ ucfirst($subject->pivot->source ?? 'unknown') }} source">
                                                {{ $subject->name }}
                                                @if($subject->pivot->strength === 'strong')
                                                    <svg class="w-3 h-3 ml-1 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </span>
                                        @endforeach
                                    @endforeach
                                </div>
                                @if($spotlight->university->subjects->where('pivot.strength', 'strong')->count() > 0)
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                        <span class="inline-flex items-center">
                                            <svg class="w-3 h-3 mr-1 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            = Strong subject area
                                        </span>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            No subject tags assigned to this university
                        </div>
                    </div>
                @endif
            </div>

            <!-- Main Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Progress</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mt-1" id="stat-progress">{{ $stats['completion_percentage'] }}%</div>
                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mt-2">
                        <div class="h-2 rounded-full bg-blue-500" style="width: {{ min(100, $stats['completion_percentage']) }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span id="stat-current">{{ $stats['total_exposures'] }}</span> / <span id="stat-target">{{ $stats['target_exposures'] }}</span> exposures
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Remaining</div>
                    <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-1" id="stat-remaining">{{ $stats['remaining'] }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">exposures to target</div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Daily Rate</div>
                    <div class="text-3xl font-bold text-purple-600 dark:text-purple-400 mt-1" id="stat-rate">{{ $stats['daily_rate'] }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">exposures per day</div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">ETA</div>
                    @if($stats['estimated_completion'])
                        <div class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1" id="stat-eta">{{ $stats['estimated_completion'] }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">estimated completion</div>
                    @else
                        <div class="text-xl font-bold text-gray-400 dark:text-gray-500 mt-1">{{ $spotlight->status === 'completed' ? 'Done' : 'No data' }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $spotlight->status === 'completed' ? 'Target reached' : 'awaiting first exposure' }}</div>
                    @endif
                </div>
            </div>

            <!-- Breakdown Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Domestic vs International -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Distribution</h3>
                    <div class="flex items-center justify-center space-x-8">
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mx-auto">
                                <span class="text-2xl font-bold text-green-600 dark:text-green-400" id="stat-domestic">{{ $stats['domestic_count'] }}</span>
                            </div>
                            <div class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300">Domestic</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $stats['total_exposures'] > 0 ? round(($stats['domestic_count'] / $stats['total_exposures']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                        <div class="text-4xl text-gray-300 dark:text-gray-600">vs</div>
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mx-auto">
                                <span class="text-2xl font-bold text-blue-600 dark:text-blue-400" id="stat-international">{{ $stats['international_count'] }}</span>
                            </div>
                            <div class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300">International</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $stats['total_exposures'] > 0 ? round(($stats['international_count'] / $stats['total_exposures']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daily Trend -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Last 7 Days</h3>
                    <div class="flex items-end justify-between h-32 space-x-2">
                        @php
                            $maxDaily = max(array_values($stats['daily_breakdown'])) ?: 1;
                        @endphp
                        @foreach($stats['daily_breakdown'] as $date => $count)
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-100 dark:bg-blue-900/30 rounded-t relative" 
                                     style="height: {{ ($count / $maxDaily) * 100 }}%"
                                     title="{{ $date }}: {{ $count }} exposures">
                                    @if($count > 0)
                                        <span class="absolute -top-5 left-1/2 -translate-x-1/2 text-xs font-medium text-gray-600 dark:text-gray-400">{{ $count }}</span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ \Carbon\Carbon::parse($date)->format('D') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-center">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Today: <strong class="text-gray-900 dark:text-white" id="stat-today">{{ $stats['exposures_today'] }}</strong> exposures</span>
                    </div>
                </div>
            </div>

            <!-- Recent Exposures Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Recent Exposures</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Last 20 academics who saw this spotlight</p>
                </div>
                
                @if($recentExposures->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Academic</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Shown As</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($recentExposures as $exposure)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            @if($exposure->participant)
                                                <div class="font-medium text-gray-900 dark:text-white">
                                                    {{ $exposure->participant->given_name }} {{ $exposure->participant->family_name }}
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $exposure->participant->country ? (academic_options('countries')[$exposure->participant->country] ?? $exposure->participant->country) : 'N/A' }}</div>
                                            @else
                                                <span class="text-gray-400">Participant not found</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            @if($exposure->participant && $exposure->participant->university)
                                                {{ Str::limit($exposure->participant->university->name, 30) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if($exposure->shown_as === 'domestic')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                    Domestic
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                                    International
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm text-gray-500 dark:text-gray-400">
                                            {{ $exposure->created_at->format('M d, H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400">No exposures yet</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500">Exposures will appear here when academics view this spotlight</p>
                    </div>
                @endif
            </div>

            <!-- Last Updated -->
            <div class="mt-4 text-right text-xs text-gray-500 dark:text-gray-400">
                <span id="last-updated">Last updated: just now</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let lastUpdateTime = new Date();

    function refreshSpotlightStats() {
        const btn = document.getElementById('refresh-btn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Refreshing...';
        
        fetch(`{{ route('settings.spotlight.stats', $spotlight) }}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('stat-progress').textContent = data.stats.completion_percentage + '%';
                document.getElementById('stat-current').textContent = data.stats.total_exposures;
                document.getElementById('stat-remaining').textContent = data.stats.remaining;
                document.getElementById('stat-rate').textContent = data.stats.daily_rate;
                document.getElementById('stat-domestic').textContent = data.stats.domestic_count;
                document.getElementById('stat-international').textContent = data.stats.international_count;
                document.getElementById('stat-today').textContent = data.stats.exposures_today;
                
                if (data.stats.estimated_completion) {
                    document.getElementById('stat-eta').textContent = data.stats.estimated_completion;
                }
                
                lastUpdateTime = new Date();
                document.getElementById('last-updated').textContent = 'Last updated: ' + data.updated_at;
            }
        })
        .catch(console.error)
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>Refresh';
        });
    }

    // Auto-refresh every 30 seconds
    setInterval(refreshSpotlightStats, 30000);
</script>
@endpush
@endsection


