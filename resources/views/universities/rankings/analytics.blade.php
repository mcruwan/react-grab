@extends('layouts.app')

@section('title', $university->name . ' - QS Rankings Analytics')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div class="flex items-start">
                @if($university->logo_url)
                    <img src="{{ $university->logo_url }}" alt="{{ $university->name }}" class="h-20 w-20 rounded object-cover mr-4">
                @else
                    <div class="h-20 w-20 rounded bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-4">
                        <span class="text-blue-600 dark:text-blue-400 font-bold text-2xl">{{ substr($university->name, 0, 2) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $university->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">QS Rankings Analytics Dashboard</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('universities.rankings.index', $university) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Rankings
                </a>
            </div>
        </div>
    </div>

    @if(!$analytics['hasData'])
        <!-- No Data State -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No QS Ranking Data Available</h3>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Add QS ranking data to see analytics and improvement recommendations.</p>
            <div class="mt-6">
                <a href="{{ route('universities.rankings.create', $university) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add QS Ranking Data
                </a>
            </div>
        </div>
    @else
        <!-- Layout Container with Navigation -->
        <div class="flex gap-6 relative">
            <!-- Left Navigation Sidebar -->
            <nav class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-4" style="height: calc(100vh - 2rem);">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden flex flex-col h-full">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Navigation</h3>
                        </div>
                        <div class="overflow-y-auto p-4 custom-scrollbar" style="flex: 1; min-height: 0;">
                        <ul class="space-y-1 text-sm">
                            <li><a href="#executive-summary" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Executive Summary</a></li>
                            <li><a href="#ranking-progression" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Ranking Progression</a></li>
                            <li><a href="#performance-by-lens" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Performance by Lens</a></li>
                            <li><a href="#metric-analysis" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Metric Analysis</a></li>
                            <li><a href="#strengths-weaknesses" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Strengths & Weaknesses</a></li>
                            <li><a href="#improvement-priorities" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Improvement Priorities</a></li>
                            <li><a href="#recommendations" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Recommendations</a></li>
                            <li><a href="#year-over-year" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Year-over-Year</a></li>
                            <li class="pt-2 mt-2 border-t border-gray-200 dark:border-gray-700">
                                <a href="#reputation-analytics" class="nav-link block px-3 py-2 rounded-md text-purple-700 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-colors font-medium">Reputation Analytics</a>
                                <ul class="ml-3 mt-1 space-y-1">
                                    <li><a href="#reputation-overview" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Overview</a></li>
                                    <li><a href="#vote-strategy" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Vote Strategy</a></li>
                                    <li><a href="#regional-strategy" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Regional Strategy</a></li>
                                    <li><a href="#vote-impact" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Vote Impact</a></li>
                                    <li><a href="#vote-decay" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Vote Decay</a></li>
                                    <li><a href="#trajectory" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Trajectory</a></li>
                                    <li><a href="#benchmarks" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Benchmarks</a></li>
                                    <li><a href="#faculty-coverage" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Faculty Coverage</a></li>
                                    <li><a href="#reputation-recommendations" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Action Plan</a></li>
                                </ul>
                            </li>
                            <li class="pt-2 mt-2 border-t border-gray-200 dark:border-gray-700">
                                <a href="#targeting-outreach" class="nav-link block px-3 py-2 rounded-md text-indigo-700 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors font-medium">Targeting & Outreach</a>
                                <ul class="ml-3 mt-1 space-y-1">
                                    <li><a href="#hub-planner" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">QS Hub Planner</a></li>
                                    <li><a href="#country-matrix" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Country Matrix</a></li>
                                    <li><a href="#vote-weighting-rules" class="nav-link block px-3 py-1.5 rounded-md text-yellow-600 dark:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors text-xs font-medium">⚡ Vote Rules</a></li>
                                    <li><a href="#academic-criteria" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Academic Criteria</a></li>
                                    <li><a href="#employer-criteria" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Employer Criteria</a></li>
                                    <li><a href="#conference-guide" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Conferences</a></li>
                                    <li><a href="#action-checklist" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Checklist</a></li>
                                </ul>
                            </li>
                            <li class="pt-2 mt-2 border-t border-gray-200 dark:border-gray-700">
                                <a href="#survey-process" class="nav-link block px-3 py-2 rounded-md text-cyan-700 dark:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/20 transition-colors font-medium">Survey & Other Indicators</a>
                                <ul class="ml-3 mt-1 space-y-1">
                                    <li><a href="#survey-questions" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Survey Questions</a></li>
                                    <li><a href="#score-calculation" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Score Calculation</a></li>
                                    <li><a href="#citations-improvement" class="nav-link block px-3 py-1.5 rounded-md text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors text-xs font-medium">Citations (20%)</a></li>
                                    <li><a href="#other-indicators" class="nav-link block px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-xs">Other Indicators</a></li>
                                </ul>
                            </li>
                            <li class="pt-2 mt-2 border-t border-gray-200 dark:border-gray-700">
                                <a href="#methodology" class="nav-link block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">Methodology Reference</a>
                            </li>
                        </ul>
                        </div><!-- End scrollable wrapper -->
                    </div><!-- End nav card -->
                </div><!-- End sticky wrapper -->
            </nav>

            <!-- Main Content -->
            <div class="flex-1 min-w-0">
        <!-- Section 1: Executive Summary -->
        <div id="executive-summary" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Executive Summary</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- World Ranking Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">World Ranking</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">
                                @if($analytics['summary']['worldRanking'])
                                    #{{ $analytics['summary']['worldRanking'] }}
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </p>
                        </div>
                        @if($analytics['summary']['worldRankChange'] !== null)
                            <div class="flex items-center {{ $analytics['summary']['worldRankChange'] > 0 ? 'text-green-600 dark:text-green-400' : ($analytics['summary']['worldRankChange'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500') }}">
                                @if($analytics['summary']['worldRankChange'] > 0)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                    <span class="text-sm font-medium ml-1">+{{ $analytics['summary']['worldRankChange'] }}</span>
                                @elseif($analytics['summary']['worldRankChange'] < 0)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                    </svg>
                                    <span class="text-sm font-medium ml-1">{{ $analytics['summary']['worldRankChange'] }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $analytics['summary']['year'] }} Edition</p>
                </div>

                <!-- Overall Score Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Overall Score</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">
                                @if($analytics['summary']['overallScore'])
                                    {{ number_format($analytics['summary']['overallScore'], 1) }}
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </p>
                        </div>
                        @if($analytics['summary']['scoreChange'] !== null)
                            <div class="flex items-center {{ $analytics['summary']['scoreChange'] > 0 ? 'text-green-600 dark:text-green-400' : ($analytics['summary']['scoreChange'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500') }}">
                                @if($analytics['summary']['scoreChange'] > 0)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                    <span class="text-sm font-medium ml-1">+{{ number_format($analytics['summary']['scoreChange'], 1) }}</span>
                                @elseif($analytics['summary']['scoreChange'] < 0)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                    </svg>
                                    <span class="text-sm font-medium ml-1">{{ number_format($analytics['summary']['scoreChange'], 1) }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="mt-2">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $analytics['summary']['overallScore'] >= 80 ? 'bg-green-500' : ($analytics['summary']['overallScore'] >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                 style="width: {{ $analytics['summary']['overallScore'] ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Years of Data Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Historical Data</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $analytics['summary']['yearsOfData'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Years of QS ranking data</p>
                </div>

                <!-- Quick Win Opportunity Card -->
                @if($analytics['summary']['quickWin'])
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-lg border border-blue-200 dark:border-blue-800 shadow-sm p-6">
                    <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Quick Win Opportunity</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ $analytics['summary']['quickWin']['label'] }}</p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-2">
                        Score: {{ $analytics['summary']['quickWin']['currentScore'] }}/100 ({{ $analytics['summary']['quickWin']['weight'] }}% weight)
                    </p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">
                        +5 pts = +{{ $analytics['summary']['quickWin']['potentialGain'] }} overall
                    </p>
                </div>
                @else
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Quick Win</p>
                    <p class="text-lg text-gray-400 dark:text-gray-500 mt-1">No metric data</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Section 2: Ranking Progression Charts -->
        @if(count($analytics['progression']) > 1)
        <div id="ranking-progression" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Ranking Progression</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- World Ranking Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">World Ranking Over Time</h3>
                    <div class="h-64">
                        <canvas id="worldRankingChart"></canvas>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">Lower position = better ranking</p>
                </div>

                <!-- Overall Score Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Overall Score Trend</h3>
                    <div class="h-64">
                        <canvas id="overallScoreChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Section 3: Performance by Lens -->
        <div id="performance-by-lens" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Performance by QS Lens</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">QS groups indicators into 5 performance lenses. Focus on high-weight lenses for maximum impact.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($analytics['lensPerformance'] as $lensKey => $lens)
                @php
                    $colorClasses = [
                        'blue' => 'border-blue-500 bg-blue-50 dark:bg-blue-900/20',
                        'green' => 'border-green-500 bg-green-50 dark:bg-green-900/20',
                        'purple' => 'border-purple-500 bg-purple-50 dark:bg-purple-900/20',
                        'orange' => 'border-orange-500 bg-orange-50 dark:bg-orange-900/20',
                        'teal' => 'border-teal-500 bg-teal-50 dark:bg-teal-900/20',
                    ];
                    $textColors = [
                        'blue' => 'text-blue-700 dark:text-blue-300',
                        'green' => 'text-green-700 dark:text-green-300',
                        'purple' => 'text-purple-700 dark:text-purple-300',
                        'orange' => 'text-orange-700 dark:text-orange-300',
                        'teal' => 'text-teal-700 dark:text-teal-300',
                    ];
                @endphp
                <div class="rounded-lg border-l-4 {{ $colorClasses[$lens['color']] ?? 'border-gray-500 bg-gray-50 dark:bg-gray-900/20' }} p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">{{ $lens['name'] }}</h3>
                            <span class="text-xs font-medium {{ $textColors[$lens['color']] ?? 'text-gray-600' }}">{{ $lens['weight'] }}% of total</span>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold {{ $lens['score'] !== null ? ($lens['score'] >= 80 ? 'text-green-600' : ($lens['score'] >= 60 ? 'text-yellow-600' : 'text-red-600')) : 'text-gray-400' }}">
                                {{ $lens['score'] !== null ? number_format($lens['score'], 1) : 'N/A' }}
                            </span>
                        </div>
                    </div>
                    <div class="space-y-1 mt-3">
                        @foreach($lens['metrics'] as $metric)
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-600 dark:text-gray-400">{{ $metric['label'] }} ({{ $metric['weight'] }}%)</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $metric['score'] !== null ? number_format($metric['score'], 1) : 'N/A' }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Section 4: Individual Metric Details -->
        <div id="metric-analysis" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Individual Metric Analysis</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($analytics['metricDetails'] as $metricKey => $metric)
                @php
                    $performanceColors = [
                        'excellent' => 'bg-green-100 dark:bg-green-900/30 border-green-200 dark:border-green-800',
                        'good' => 'bg-yellow-100 dark:bg-yellow-900/30 border-yellow-200 dark:border-yellow-800',
                        'average' => 'bg-orange-100 dark:bg-orange-900/30 border-orange-200 dark:border-orange-800',
                        'needs_improvement' => 'bg-red-100 dark:bg-red-900/30 border-red-200 dark:border-red-800',
                        'unknown' => 'bg-gray-100 dark:bg-gray-900/30 border-gray-200 dark:border-gray-700',
                    ];
                @endphp
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white text-sm">{{ $metric['label'] }}</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Weight: {{ $metric['weight'] }}%</span>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded {{ $performanceColors[$metric['performanceLevel']] ?? $performanceColors['unknown'] }}">
                            {{ ucfirst(str_replace('_', ' ', $metric['performanceLevel'])) }}
                        </span>
                    </div>
                    
                    <div class="flex items-end gap-4 mt-3">
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $metric['score'] !== null ? number_format($metric['score'], 1) : 'N/A' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Score</p>
                        </div>
                        @if($metric['rank'])
                        <div>
                            <p class="text-lg font-semibold text-gray-700 dark:text-gray-300">#{{ $metric['rank'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Rank</p>
                        </div>
                        @endif
                        @if($metric['yoyChange'] !== null)
                        <div class="ml-auto">
                            <p class="text-sm font-medium {{ $metric['yoyChange'] > 0 ? 'text-green-600 dark:text-green-400' : ($metric['yoyChange'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500') }}">
                                {{ $metric['yoyChange'] > 0 ? '+' : '' }}{{ number_format($metric['yoyChange'], 1) }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">YoY</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($metric['score'] !== null)
                    <div class="mt-3">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $metric['score'] >= 80 ? 'bg-green-500' : ($metric['score'] >= 60 ? 'bg-yellow-500' : ($metric['score'] >= 40 ? 'bg-orange-500' : 'bg-red-500')) }}" 
                                 style="width: {{ $metric['score'] }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Gap to 100: {{ $metric['gap'] }} points</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <!-- Section 5: Strengths & Weaknesses -->
        <div id="strengths-weaknesses" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Strengths & Weaknesses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Strengths -->
                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800 p-6">
                    <h3 class="text-lg font-semibold text-green-800 dark:text-green-200 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Top Strengths
                    </h3>
                    @if(!empty($analytics['strengthsWeaknesses']['strengths']))
                        <div class="space-y-3">
                            @foreach($analytics['strengthsWeaknesses']['strengths'] as $index => $strength)
                            <div class="flex justify-between items-center bg-white dark:bg-gray-800 rounded-lg p-3">
                                <div class="flex items-center">
                                    <span class="text-green-600 dark:text-green-400 font-bold mr-3">{{ $index + 1 }}</span>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $strength['label'] }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $strength['weight'] }}% weight</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-green-600 dark:text-green-400">{{ number_format($strength['score'], 1) }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">No metric data available</p>
                    @endif
                </div>

                <!-- Weaknesses -->
                <div class="bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800 p-6">
                    <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Areas for Improvement
                    </h3>
                    @if(!empty($analytics['strengthsWeaknesses']['weaknesses']))
                        <div class="space-y-3">
                            @foreach($analytics['strengthsWeaknesses']['weaknesses'] as $index => $weakness)
                            <div class="flex justify-between items-center bg-white dark:bg-gray-800 rounded-lg p-3">
                                <div class="flex items-center">
                                    <span class="text-red-600 dark:text-red-400 font-bold mr-3">{{ $index + 1 }}</span>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $weakness['label'] }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $weakness['weight'] }}% weight</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-red-600 dark:text-red-400">{{ number_format($weakness['score'], 1) }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">No metric data available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section 6: Improvement Priorities -->
        @if(!empty($analytics['improvementPriorities']))
        <div id="improvement-priorities" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Improvement Priority Matrix</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Ranked by potential impact: Priority = (100 - Score) × Weight</p>
            
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Priority</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Metric</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Score</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Gap</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Weight</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Impact Level</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Max Potential</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($analytics['improvementPriorities'] as $index => $priority)
                        @php
                            $impactColors = [
                                'critical' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                'high' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300',
                                'medium' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                'low' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            ];
                        @endphp
                        <tr class="{{ $index === 0 ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $index === 0 ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }} text-xs font-bold">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-medium text-gray-900 dark:text-white">{{ $priority['label'] }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <span class="text-gray-900 dark:text-white">{{ number_format($priority['score'], 1) }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <span class="text-red-600 dark:text-red-400">{{ $priority['gap'] }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <span class="text-gray-700 dark:text-gray-300">{{ $priority['weight'] * 100 }}%</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <span class="px-2 py-1 text-xs font-medium rounded {{ $impactColors[$priority['impactLevel']] ?? $impactColors['low'] }}">
                                    {{ ucfirst($priority['impactLevel']) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <span class="font-semibold text-green-600 dark:text-green-400">+{{ $priority['potentialImpact'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Section 7: Strategic Recommendations -->
        @if(!empty($analytics['recommendations']))
        <div id="recommendations" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Strategic Recommendations</h2>
            <div class="space-y-4">
                @foreach($analytics['recommendations'] as $recommendation)
                @php
                    $typeIcons = [
                        'critical' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>',
                        'opportunity' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>',
                        'strategic' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>',
                        'maintain' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                    ];
                    $typeColors = [
                        'critical' => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300',
                        'opportunity' => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300',
                        'strategic' => 'bg-purple-50 dark:bg-purple-900/20 border-purple-200 dark:border-purple-800 text-purple-700 dark:text-purple-300',
                        'maintain' => 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300',
                    ];
                @endphp
                <div class="rounded-lg border p-4 {{ $typeColors[$recommendation['type']] ?? 'bg-gray-50 border-gray-200' }}">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            {!! $typeIcons[$recommendation['type']] ?? '' !!}
                        </div>
                        <div>
                            <h3 class="font-semibold">{{ $recommendation['title'] }}</h3>
                            <p class="text-sm mt-1 opacity-90">{{ $recommendation['description'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Section 8: Year-over-Year Comparison -->
        @if(!empty($analytics['yearComparison']))
        <div id="year-over-year" class="mb-8 scroll-mt-20">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Year-over-Year Comparison</h2>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Metric</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Weight</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $analytics['yearComparison'][0]['previousYear'] ?? 'Previous' }}</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $analytics['yearComparison'][0]['latestYear'] ?? 'Latest' }}</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Change</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Trend</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($analytics['yearComparison'] as $row)
                        <tr class="{{ in_array($row['metric'], ['world_ranking', 'overall_score']) ? 'bg-gray-50 dark:bg-gray-900/50 font-medium' : '' }}">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-900 dark:text-white">{{ $row['label'] }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                {{ $row['weight'] !== null ? $row['weight'] . '%' : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-gray-700 dark:text-gray-300">
                                @if($row['metric'] === 'world_ranking')
                                    {{ $row['previousValue'] ? '#' . $row['previousValue'] : '-' }}
                                @else
                                    {{ $row['previousValue'] !== null ? number_format($row['previousValue'], 1) : '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-gray-900 dark:text-white font-medium">
                                @if($row['metric'] === 'world_ranking')
                                    {{ $row['latestValue'] ? '#' . $row['latestValue'] : '-' }}
                                @else
                                    {{ $row['latestValue'] !== null ? number_format($row['latestValue'], 1) : '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($row['change'] !== null)
                                    <span class="{{ $row['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : ($row['trend'] === 'down' ? 'text-red-600 dark:text-red-400' : 'text-gray-500') }}">
                                        {{ $row['change'] > 0 ? '+' : '' }}{{ $row['metric'] === 'world_ranking' ? $row['change'] : number_format($row['change'], 1) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($row['trend'] === 'up')
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                @elseif($row['trend'] === 'down')
                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                                    </svg>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- ============================================== --}}
        {{-- ADVANCED REPUTATION ANALYTICS SECTION --}}
        {{-- ============================================== --}}
        @if(!empty($reputationAnalytics) && ($reputationAnalytics['hasReputationData'] ?? false))
        
        <div id="reputation-analytics" class="my-12 border-t-4 border-purple-500 dark:border-purple-600 pt-8 scroll-mt-20">
            <div class="flex items-center mb-6">
                <div class="bg-purple-600 dark:bg-purple-500 rounded-lg p-3 mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Advanced Reputation Analytics</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Deep-dive analysis into Academic & Employer Reputation (45% of total ranking)</p>
                </div>
            </div>

            {{-- Reputation Summary Cards --}}
            @if($reputationAnalytics['summary'])
            <div id="reputation-overview" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Reputation Impact Overview</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Academic Reputation Card --}}
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 rounded-xl border border-blue-200 dark:border-blue-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-400">Academic Reputation</span>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-blue-600 text-white">30%</span>
                        </div>
                        <div class="text-4xl font-bold text-gray-900 dark:text-white mb-1">
                            {{ $reputationAnalytics['summary']['academicReputation']['score'] !== null ? number_format($reputationAnalytics['summary']['academicReputation']['score'], 1) : 'N/A' }}
                        </div>
                        @if($reputationAnalytics['summary']['academicReputation']['tier'])
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-{{ $reputationAnalytics['summary']['academicReputation']['tier']['color'] }}-100 text-{{ $reputationAnalytics['summary']['academicReputation']['tier']['color'] }}-800 dark:bg-{{ $reputationAnalytics['summary']['academicReputation']['tier']['color'] }}-900/30 dark:text-{{ $reputationAnalytics['summary']['academicReputation']['tier']['color'] }}-300">
                            {{ $reputationAnalytics['summary']['academicReputation']['tier']['label'] }}
                        </span>
                        @endif
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            Contributes {{ $reputationAnalytics['summary']['academicReputation']['contribution'] ?? 0 }} pts to overall
                        </p>
                    </div>

                    {{-- Employer Reputation Card --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 rounded-xl border border-green-200 dark:border-green-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-green-600 dark:text-green-400">Employer Reputation</span>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-600 text-white">15%</span>
                        </div>
                        <div class="text-4xl font-bold text-gray-900 dark:text-white mb-1">
                            {{ $reputationAnalytics['summary']['employerReputation']['score'] !== null ? number_format($reputationAnalytics['summary']['employerReputation']['score'], 1) : 'N/A' }}
                        </div>
                        @if($reputationAnalytics['summary']['employerReputation']['tier'])
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-{{ $reputationAnalytics['summary']['employerReputation']['tier']['color'] }}-100 text-{{ $reputationAnalytics['summary']['employerReputation']['tier']['color'] }}-800 dark:bg-{{ $reputationAnalytics['summary']['employerReputation']['tier']['color'] }}-900/30 dark:text-{{ $reputationAnalytics['summary']['employerReputation']['tier']['color'] }}-300">
                            {{ $reputationAnalytics['summary']['employerReputation']['tier']['label'] }}
                        </span>
                        @endif
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            Contributes {{ $reputationAnalytics['summary']['employerReputation']['contribution'] ?? 0 }} pts to overall
                        </p>
                    </div>

                    {{-- Combined Reputation Impact --}}
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/30 dark:to-pink-900/30 rounded-xl border border-purple-200 dark:border-purple-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-purple-600 dark:text-purple-400">Combined Impact</span>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-purple-600 text-white">45%</span>
                        </div>
                        <div class="text-4xl font-bold text-gray-900 dark:text-white mb-1">
                            {{ $reputationAnalytics['summary']['combined']['contribution'] ?? 'N/A' }}
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-2">
                            <div class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-green-500" 
                                 style="width: {{ (($reputationAnalytics['summary']['combined']['contribution'] ?? 0) / 45) * 100 }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            of 45 maximum reputation points
                        </p>
                    </div>

                    {{-- Gap Analysis --}}
                    <div class="bg-gradient-to-br from-orange-50 to-amber-50 dark:from-orange-900/30 dark:to-amber-900/30 rounded-xl border border-orange-200 dark:border-orange-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-orange-600 dark:text-orange-400">Growth Potential</span>
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="text-4xl font-bold text-orange-600 dark:text-orange-400 mb-1">
                            +{{ $reputationAnalytics['summary']['gapToMax'] ?? 0 }}
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-300">
                            Points available from reputation improvement
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Max achievable: 45 points (AR: 30 + ER: 15)
                        </p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Domestic vs International Strategy --}}
            @if($reputationAnalytics['domesticInternationalAnalysis'])
            <div id="vote-strategy" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Domestic vs International Vote Strategy</h3>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700">
                        {{-- Academic Reputation Strategy --}}
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Academic Reputation</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">International votes = 5.67× more valuable</p>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    <span>Domestic ({{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['domesticWeight'] }}%)</span>
                                    <span>International ({{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['internationalWeight'] }}%)</span>
                                </div>
                                <div class="w-full h-4 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden flex">
                                    <div class="h-full bg-gray-400 dark:bg-gray-500" style="width: {{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['domesticWeight'] }}%"></div>
                                    <div class="h-full bg-blue-500" style="width: {{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['internationalWeight'] }}%"></div>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 mb-4">
                                <p class="text-sm font-medium text-blue-800 dark:text-blue-200">{{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['strategy'] }}</p>
                                <p class="text-xs text-blue-600 dark:text-blue-300 mt-1">{{ $reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['insight'] }}</p>
                            </div>
                            
                            <div>
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Key Actions:</p>
                                <ul class="space-y-1">
                                    @foreach($reputationAnalytics['domesticInternationalAnalysis']['academicReputation']['tactics'] as $tactic)
                                    <li class="text-xs text-gray-600 dark:text-gray-400 flex items-start">
                                        <svg class="w-3 h-3 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $tactic }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Employer Reputation Strategy --}}
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Employer Reputation</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Equal domestic & international weight</p>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    <span>Domestic ({{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['domesticWeight'] }}%)</span>
                                    <span>International ({{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['internationalWeight'] }}%)</span>
                                </div>
                                <div class="w-full h-4 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden flex">
                                    <div class="h-full bg-green-400" style="width: {{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['domesticWeight'] }}%"></div>
                                    <div class="h-full bg-green-600" style="width: {{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['internationalWeight'] }}%"></div>
                                </div>
                            </div>
                            
                            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3 mb-4">
                                <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['strategy'] }}</p>
                                <p class="text-xs text-green-600 dark:text-green-300 mt-1">{{ $reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['insight'] }}</p>
                            </div>
                            
                            <div>
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Key Actions:</p>
                                <ul class="space-y-1">
                                    @foreach($reputationAnalytics['domesticInternationalAnalysis']['employerReputation']['tactics'] as $tactic)
                                    <li class="text-xs text-gray-600 dark:text-gray-400 flex items-start">
                                        <svg class="w-3 h-3 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $tactic }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Combined Strategy Summary --}}
                    <div class="bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Strategic Recommendation</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $reputationAnalytics['domesticInternationalAnalysis']['combinedStrategy']['summary'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">{{ $reputationAnalytics['domesticInternationalAnalysis']['combinedStrategy']['rationale'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Regional Strategy --}}
            @if(!empty($reputationAnalytics['regionalStrategy']['strategies']))
            <div id="regional-strategy" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Regional Engagement Strategy</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    University Location: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $reputationAnalytics['regionalStrategy']['universityCountry'] }}</span>
                    | Home Region: <span class="font-medium text-gray-700 dark:text-gray-300">{{ ucwords(str_replace('_', ' ', $reputationAnalytics['regionalStrategy']['homeRegion'] ?? 'Unknown')) }}</span>
                </p>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    @foreach($reputationAnalytics['regionalStrategy']['strategies'] as $strategy)
                    @php
                        $priorityColors = [
                            'high' => 'border-green-500 bg-green-50 dark:bg-green-900/20',
                            'medium' => 'border-yellow-500 bg-yellow-50 dark:bg-yellow-900/20',
                            'low' => 'border-gray-400 bg-gray-50 dark:bg-gray-900/20',
                        ];
                        $priorityBadgeColors = [
                            'high' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
                            'medium' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300',
                            'low' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                        ];
                    @endphp
                    <div class="rounded-xl border-l-4 {{ $priorityColors[$strategy['priority']] }} p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-gray-900 dark:text-white flex items-center">
                                {{ $strategy['name'] }}
                                @if($strategy['isHomeRegion'])
                                <span class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">Home</span>
                                @endif
                            </h4>
                            <span class="px-2 py-1 text-xs font-medium rounded {{ $priorityBadgeColors[$strategy['priority']] }}">
                                {{ ucfirst($strategy['priority']) }} Priority
                            </span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-3">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            ~{{ $strategy['estimatedRespondentShare'] }}% of global academic respondents
                        </div>
                        
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">{{ $strategy['rationale'] }}</p>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-3 mt-3">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Sub-Regions:</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice($strategy['subRegions'], 0, 4) as $subRegion)
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">{{ $subRegion }}</span>
                                @endforeach
                                @if(count($strategy['subRegions']) > 4)
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-500">+{{ count($strategy['subRegions']) - 4 }} more</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-3 mt-3">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Recommended Actions:</p>
                            <ul class="space-y-1">
                                @foreach(array_slice($strategy['recommendedActions'], 0, 3) as $action)
                                <li class="text-xs text-gray-600 dark:text-gray-400 flex items-start">
                                    <span class="text-green-500 mr-1">•</span>
                                    {{ $action }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4 border border-purple-200 dark:border-purple-800">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-purple-800 dark:text-purple-200">{{ $reputationAnalytics['regionalStrategy']['globalInsight'] }}</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Vote Impact Simulator --}}
            @if(!empty($reputationAnalytics['voteImpactSimulator']))
            <div id="vote-impact" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Vote Impact Simulator</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Estimate the impact of score improvements on your overall ranking</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Academic Reputation Simulations --}}
                    @if(!empty($reputationAnalytics['voteImpactSimulator']['academic_reputation']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <div class="bg-blue-600 dark:bg-blue-700 px-4 py-3">
                            <h4 class="font-semibold text-white">Academic Reputation Improvement Scenarios</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Target</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">New Score</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Overall Impact</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Feasibility</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($reputationAnalytics['voteImpactSimulator']['academic_reputation'] as $sim)
                                    <tr>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                            +{{ $sim['targetIncrease'] }} pts
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center text-sm text-gray-700 dark:text-gray-300">
                                            {{ $sim['newScore'] }}
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center">
                                            <span class="text-sm font-semibold text-green-600 dark:text-green-400">+{{ $sim['overallImpact'] }}</span>
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center">
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-{{ $sim['feasibility']['color'] }}-100 text-{{ $sim['feasibility']['color'] }}-800 dark:bg-{{ $sim['feasibility']['color'] }}-900/30 dark:text-{{ $sim['feasibility']['color'] }}-300">
                                                {{ $sim['feasibility']['timeframe'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900/50 px-4 py-2 text-xs text-gray-500 dark:text-gray-400">
                            Focus: 85% international votes | International votes 5.67× more valuable
                        </div>
                    </div>
                    @endif

                    {{-- Employer Reputation Simulations --}}
                    @if(!empty($reputationAnalytics['voteImpactSimulator']['employer_reputation']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <div class="bg-green-600 dark:bg-green-700 px-4 py-3">
                            <h4 class="font-semibold text-white">Employer Reputation Improvement Scenarios</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Target</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">New Score</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Overall Impact</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Feasibility</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($reputationAnalytics['voteImpactSimulator']['employer_reputation'] as $sim)
                                    <tr>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                            +{{ $sim['targetIncrease'] }} pts
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center text-sm text-gray-700 dark:text-gray-300">
                                            {{ $sim['newScore'] }}
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center">
                                            <span class="text-sm font-semibold text-green-600 dark:text-green-400">+{{ $sim['overallImpact'] }}</span>
                                        </td>
                                        <td class="px-3 py-2 whitespace-nowrap text-center">
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-{{ $sim['feasibility']['color'] }}-100 text-{{ $sim['feasibility']['color'] }}-800 dark:bg-{{ $sim['feasibility']['color'] }}-900/30 dark:text-{{ $sim['feasibility']['color'] }}-300">
                                                {{ $sim['feasibility']['timeframe'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900/50 px-4 py-2 text-xs text-gray-500 dark:text-gray-400">
                            Focus: 50% domestic + 50% international | Equal vote value
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Combined Scenarios --}}
                @if(!empty($reputationAnalytics['voteImpactSimulator']['combined_scenarios']))
                <div class="mt-4 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-4">Strategic Improvement Scenarios</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($reputationAnalytics['voteImpactSimulator']['combined_scenarios'] as $scenario)
                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                            <h5 class="font-medium text-gray-900 dark:text-white text-sm mb-2">{{ $scenario['name'] }}</h5>
                            <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400 mb-2">
                                <span>AR: +{{ $scenario['arIncrease'] }}</span>
                                <span>ER: +{{ $scenario['erIncrease'] }}</span>
                            </div>
                            <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                                +{{ $scenario['totalImpact'] }}
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $scenario['description'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- Vote Decay Projection --}}
            @if(!empty($reputationAnalytics['voteDecayProjection']['projections']))
            <div id="vote-decay" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Vote Decay & Freshness Analysis</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">QS survey votes decay over time - understanding this helps plan continuous engagement</p>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Assessment Year</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year 1 (100%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year 2 (100%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year 3 (100%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year 4 (50%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year 5 (25%)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($reputationAnalytics['voteDecayProjection']['projections'] as $index => $projection)
                                <tr class="{{ $index === 0 ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="font-semibold text-gray-900 dark:text-white">{{ $projection['projectionYear'] }}</span>
                                        @if($index === 0)
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">Current</span>
                                        @endif
                                    </td>
                                    @foreach($projection['yearlyBreakdown'] as $breakdown)
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm {{ $breakdown['status'] === 'full_weight' ? 'text-green-600 dark:text-green-400 font-medium' : ($breakdown['status'] === 'half_weight' ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400') }}">
                                            {{ $breakdown['dataYear'] }}
                                        </span>
                                        <br>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">({{ $breakdown['weight'] }}%)</span>
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-amber-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $reputationAnalytics['voteDecayProjection']['keyInsight'] }}</p>
                            </div>
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $reputationAnalytics['voteDecayProjection']['recommendation'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Reputation Trajectory --}}
            @if(!empty($reputationAnalytics['reputationTrajectory']))
            <div id="trajectory" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Reputation Trajectory Analysis</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Academic Reputation Trajectory --}}
                    @if(!empty($reputationAnalytics['reputationTrajectory']['academicReputation']['dataPoints']))
                    @php $arTrajectory = $reputationAnalytics['reputationTrajectory']['academicReputation']; @endphp
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Academic Reputation Trajectory</h4>
                            @php
                                $trendColors = [
                                    'strong_growth' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                    'growth' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                    'stable' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                    'decline' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                    'strong_decline' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded {{ $trendColors[$arTrajectory['trend']] ?? $trendColors['stable'] }}">
                                {{ ucwords(str_replace('_', ' ', $arTrajectory['trend'])) }}
                            </span>
                        </div>
                        
                        <div class="h-40 mb-4">
                            <canvas id="arTrajectoryChart"></canvas>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4 text-center border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total Change</p>
                                <p class="text-lg font-bold {{ $arTrajectory['totalChange'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $arTrajectory['totalChange'] >= 0 ? '+' : '' }}{{ $arTrajectory['totalChange'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Avg/Year</p>
                                <p class="text-lg font-bold {{ $arTrajectory['avgYearlyChange'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $arTrajectory['avgYearlyChange'] >= 0 ? '+' : '' }}{{ $arTrajectory['avgYearlyChange'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">3-Year Projection</p>
                                <p class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ $arTrajectory['projections']['in3Years'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Employer Reputation Trajectory --}}
                    @if(!empty($reputationAnalytics['reputationTrajectory']['employerReputation']['dataPoints']))
                    @php $erTrajectory = $reputationAnalytics['reputationTrajectory']['employerReputation']; @endphp
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Employer Reputation Trajectory</h4>
                            <span class="px-2 py-1 text-xs font-medium rounded {{ $trendColors[$erTrajectory['trend']] ?? $trendColors['stable'] }}">
                                {{ ucwords(str_replace('_', ' ', $erTrajectory['trend'])) }}
                            </span>
                        </div>
                        
                        <div class="h-40 mb-4">
                            <canvas id="erTrajectoryChart"></canvas>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4 text-center border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total Change</p>
                                <p class="text-lg font-bold {{ $erTrajectory['totalChange'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $erTrajectory['totalChange'] >= 0 ? '+' : '' }}{{ $erTrajectory['totalChange'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Avg/Year</p>
                                <p class="text-lg font-bold {{ $erTrajectory['avgYearlyChange'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $erTrajectory['avgYearlyChange'] >= 0 ? '+' : '' }}{{ $erTrajectory['avgYearlyChange'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">3-Year Projection</p>
                                <p class="text-lg font-bold text-green-600 dark:text-green-400">{{ $erTrajectory['projections']['in3Years'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Benchmark Comparison --}}
            @if($reputationAnalytics['benchmarkComparison'])
            <div id="benchmarks" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Performance Tier Benchmarks</h3>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tier</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Min Score</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Academic Rep</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Employer Rep</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($reputationAnalytics['benchmarkComparison']['benchmarks'] as $benchmark)
                                @php
                                    $isCurrentArTier = ($reputationAnalytics['benchmarkComparison']['currentTiers']['academicReputation']['key'] ?? '') === $benchmark['tier'];
                                    $isCurrentErTier = ($reputationAnalytics['benchmarkComparison']['currentTiers']['employerReputation']['key'] ?? '') === $benchmark['tier'];
                                @endphp
                                <tr class="{{ $isCurrentArTier || $isCurrentErTier ? 'bg-purple-50 dark:bg-purple-900/20' : '' }}">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-{{ $benchmark['color'] }}-100 text-{{ $benchmark['color'] }}-800 dark:bg-{{ $benchmark['color'] }}-900/30 dark:text-{{ $benchmark['color'] }}-300">
                                            {{ $benchmark['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center font-semibold text-gray-900 dark:text-white">
                                        {{ $benchmark['minScore'] }}+
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $benchmark['description'] }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        @if($benchmark['academicReputation']['achieved'])
                                            <span class="inline-flex items-center text-green-600 dark:text-green-400">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $benchmark['academicReputation']['gap'] > 0 ? '+' . $benchmark['academicReputation']['gap'] . ' needed' : '-' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        @if($benchmark['employerReputation']['achieved'])
                                            <span class="inline-flex items-center text-green-600 dark:text-green-400">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $benchmark['employerReputation']['gap'] > 0 ? '+' . $benchmark['employerReputation']['gap'] . ' needed' : '-' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Next Target Summary --}}
                    <div class="bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($reputationAnalytics['benchmarkComparison']['nextTargets']['academicReputation'])
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">AR Next Target: {{ $reputationAnalytics['benchmarkComparison']['nextTargets']['academicReputation']['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Need +{{ $reputationAnalytics['benchmarkComparison']['nextTargets']['academicReputation']['gap'] }} points to reach {{ $reputationAnalytics['benchmarkComparison']['nextTargets']['academicReputation']['targetScore'] }}</p>
                                </div>
                            </div>
                            @endif
                            @if($reputationAnalytics['benchmarkComparison']['nextTargets']['employerReputation'])
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">ER Next Target: {{ $reputationAnalytics['benchmarkComparison']['nextTargets']['employerReputation']['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Need +{{ $reputationAnalytics['benchmarkComparison']['nextTargets']['employerReputation']['gap'] }} points to reach {{ $reputationAnalytics['benchmarkComparison']['nextTargets']['employerReputation']['targetScore'] }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Faculty Area Analysis --}}
            @if(!empty($reputationAnalytics['facultyAreaAnalysis']['areas']))
            <div id="faculty-coverage" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Faculty Area Coverage</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ $reputationAnalytics['facultyAreaAnalysis']['insight'] }}</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach($reputationAnalytics['facultyAreaAnalysis']['areas'] as $area)
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-medium text-gray-900 dark:text-white text-sm">{{ $area['name'] }}</h4>
                            <span class="text-xs font-bold text-purple-600 dark:text-purple-400">{{ $area['weight'] }}%</span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">{{ $area['subjectCount'] }} subject areas</p>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $area['recommendation'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-800">
                    <p class="text-sm text-blue-800 dark:text-blue-200">
                        <strong>Strategy:</strong> {{ $reputationAnalytics['facultyAreaAnalysis']['strategy'] }}
                    </p>
                </div>
            </div>
            @endif

            {{-- Strategic Recommendations --}}
            @if(!empty($reputationAnalytics['strategicRecommendations']))
            <div id="reputation-recommendations" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Strategic Reputation Recommendations</h3>
                <div class="space-y-4">
                    @foreach($reputationAnalytics['strategicRecommendations'] as $rec)
                    @php
                        $priorityConfig = [
                            'critical' => ['bg' => 'bg-red-50 dark:bg-red-900/20', 'border' => 'border-red-300 dark:border-red-800', 'badge' => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'],
                            'high' => ['bg' => 'bg-orange-50 dark:bg-orange-900/20', 'border' => 'border-orange-300 dark:border-orange-800', 'badge' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300'],
                            'strategic' => ['bg' => 'bg-purple-50 dark:bg-purple-900/20', 'border' => 'border-purple-300 dark:border-purple-800', 'badge' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300'],
                            'medium' => ['bg' => 'bg-blue-50 dark:bg-blue-900/20', 'border' => 'border-blue-300 dark:border-blue-800', 'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300'],
                            'maintain' => ['bg' => 'bg-green-50 dark:bg-green-900/20', 'border' => 'border-green-300 dark:border-green-800', 'badge' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300'],
                        ];
                        $config = $priorityConfig[$rec['priority']] ?? $priorityConfig['medium'];
                    @endphp
                    <div class="rounded-xl border {{ $config['border'] }} {{ $config['bg'] }} p-5">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center">
                                <span class="px-2.5 py-1 text-xs font-bold rounded {{ $config['badge'] }} mr-3">
                                    {{ strtoupper($rec['priority']) }}
                                </span>
                                <h4 class="font-semibold text-gray-900 dark:text-white">{{ $rec['title'] }}</h4>
                            </div>
                            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $rec['expectedTimeframe'] }}
                            </div>
                        </div>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">{{ $rec['description'] }}</p>
                        
                        @if(!empty($rec['actions']))
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Action Items:</p>
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach($rec['actions'] as $action)
                                <li class="text-xs text-gray-600 dark:text-gray-400 flex items-start">
                                    <svg class="w-3 h-3 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $action }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <div class="mt-3 flex items-center text-sm font-medium text-green-600 dark:text-green-400">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            Potential Impact: {{ $rec['potentialImpact'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Action Plan Timeline --}}
            @if(!empty($reputationAnalytics['actionPlan']))
            <div id="implementation-roadmap" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Implementation Roadmap</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach(['immediate', 'shortTerm', 'mediumTerm', 'longTerm'] as $phase)
                    @if(!empty($reputationAnalytics['actionPlan'][$phase]))
                    @php
                        $phaseConfig = [
                            'immediate' => ['title' => 'Immediate', 'color' => 'red', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                            'shortTerm' => ['title' => 'Short-Term', 'color' => 'orange', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                            'mediumTerm' => ['title' => 'Medium-Term', 'color' => 'blue', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                            'longTerm' => ['title' => 'Long-Term', 'color' => 'purple', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
                        ];
                        $cfg = $phaseConfig[$phase];
                    @endphp
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <div class="bg-{{ $cfg['color'] }}-600 dark:bg-{{ $cfg['color'] }}-700 px-4 py-3 flex items-center">
                            <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cfg['icon'] }}"></path>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-white">{{ $cfg['title'] }}</h4>
                                <p class="text-xs text-white/80">{{ $reputationAnalytics['actionPlan'][$phase]['timeframe'] }}</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <ul class="space-y-2">
                                @foreach($reputationAnalytics['actionPlan'][$phase]['actions'] as $action)
                                <li class="text-sm text-gray-700 dark:text-gray-300 flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-{{ $cfg['color'] }}-500 mr-2 mt-2 flex-shrink-0"></span>
                                    {{ $action }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

        </div>
        @endif

        {{-- ============================================== --}}
        {{-- ENHANCED TARGETING ANALYTICS SECTION --}}
        {{-- ============================================== --}}
        @if(!empty($targetingAnalytics))
        
        <div id="targeting-outreach" class="my-12 border-t-4 border-indigo-500 dark:border-indigo-600 pt-8 scroll-mt-20">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="bg-indigo-600 dark:bg-indigo-500 rounded-lg p-3 mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Targeting & Outreach Guide</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Actionable database filtering criteria and contact strategies</p>
                    </div>
                </div>
                <button onclick="window.print()" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center print:hidden">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print Report
                </button>
            </div>

            {{-- QS Hub Outreach Planner --}}
            @if(!empty($targetingAnalytics['voteVolumeEstimates']))
            <div id="hub-planner" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">QS Hub Outreach Planner</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    Based on official QS Hub limits: <span class="font-medium text-indigo-600 dark:text-indigo-400">max 400 contacts per survey type</span>
                </p>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Academic Reputation Outreach --}}
                    @if($targetingAnalytics['voteVolumeEstimates']['academic_reputation'])
                    @php $arVotes = $targetingAnalytics['voteVolumeEstimates']['academic_reputation']; @endphp
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 rounded-xl border border-blue-200 dark:border-blue-800 p-5">
                        <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            Academic Reputation
                        </h4>
                        
                        {{-- Official Limits --}}
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-4">
                            <div class="text-center mb-3">
                                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $arVotes['maxContactsAllowed'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Max Contacts Allowed</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $arVotes['recommendedInternationalContacts'] }}</p>
                                    <p class="text-xs text-blue-600 dark:text-blue-400">International ({{ $arVotes['internationalWeight'] }}%)</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $arVotes['recommendedDomesticContacts'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Domestic ({{ $arVotes['domesticWeight'] }}%)</p>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Expected Outcomes --}}
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-4">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-2">Expected Outcomes</p>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">At {{ $arVotes['assumedResponseRate'] }}% response rate</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">~{{ $arVotes['potentialVotesFromMaxContacts'] }} votes</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Potential score increase</span>
                                    <span class="font-semibold text-green-600 dark:text-green-400">+{{ $arVotes['potentialScoreIncrease'] }} pts</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Current → Projected</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $arVotes['currentScore'] }} → {{ $arVotes['projectedScoreWithOutreach'] }}</span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Context --}}
                        <div class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                            <p>• Global academic responses: ~{{ number_format($arVotes['globalResponses']) }} annually</p>
                            <p>• Average votes per institution: ~{{ $arVotes['avgVotesPerInstitution'] }}</p>
                            <p class="italic mt-2">{{ $arVotes['methodology'] }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Employer Reputation Outreach --}}
                    @if($targetingAnalytics['voteVolumeEstimates']['employer_reputation'])
                    @php $erVotes = $targetingAnalytics['voteVolumeEstimates']['employer_reputation']; @endphp
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 rounded-xl border border-green-200 dark:border-green-800 p-5">
                        <h4 class="font-semibold text-green-800 dark:text-green-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Employer Reputation
                        </h4>
                        
                        {{-- Official Limits --}}
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-4">
                            <div class="text-center mb-3">
                                <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $erVotes['maxContactsAllowed'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Max Contacts Allowed</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $erVotes['recommendedInternationalContacts'] }}</p>
                                    <p class="text-xs text-green-600 dark:text-green-400">International ({{ $erVotes['internationalWeight'] }}%)</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $erVotes['recommendedDomesticContacts'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Domestic ({{ $erVotes['domesticWeight'] }}%)</p>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Expected Outcomes --}}
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-4">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-2">Expected Outcomes</p>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">At {{ $erVotes['assumedResponseRate'] }}% response rate</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">~{{ $erVotes['potentialVotesFromMaxContacts'] }} votes</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Potential score increase</span>
                                    <span class="font-semibold text-green-600 dark:text-green-400">+{{ $erVotes['potentialScoreIncrease'] }} pts</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Current → Projected</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $erVotes['currentScore'] }} → {{ $erVotes['projectedScoreWithOutreach'] }}</span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Context --}}
                        <div class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                            <p>• Global employer responses: ~{{ number_format($erVotes['globalResponses']) }} annually</p>
                            <p>• Average votes per institution: ~{{ $erVotes['avgVotesPerInstitution'] }}</p>
                            <p class="italic mt-2">{{ $erVotes['methodology'] }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                
                {{-- Source Attribution --}}
                <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        <span class="font-medium">Source:</span> 
                        <a href="https://support.qs.com/hc/en-gb/articles/4413986473618-Academic-and-Employer-Surveys" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                            QS Support - Academic and Employer Surveys
                        </a>
                    </p>
                </div>
            </div>
            @endif

            {{-- Country Targeting Matrix --}}
            @if(!empty($targetingAnalytics['countryTargeting']['countries']))
            <div id="country-matrix" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Country Targeting Matrix</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    {{ $targetingAnalytics['countryTargeting']['totalCountries'] }} countries | 
                    Total estimated vote pool: ~{{ number_format($targetingAnalytics['countryTargeting']['totalVotePool']) }} academics
                </p>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Country</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Priority</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Vote Pool</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Top Universities</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Language</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach(array_slice($targetingAnalytics['countryTargeting']['countries'], 0, 25) as $country)
                                @php
                                    $priorityColors = [
                                        5 => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
                                        4 => 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300',
                                        3 => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300',
                                        2 => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                                        1 => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                    ];
                                @endphp
                                <tr class="{{ $country['isHomeCountry'] ? 'bg-indigo-50 dark:bg-indigo-900/20' : '' }}">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="font-medium text-gray-900 dark:text-white">{{ $country['name'] }}</span>
                                            @if($country['isHomeCountry'])
                                            <span class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300">Home</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ ucfirst($country['region']) }}</p>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $priorityColors[$country['priority']] }}">
                                            {{ $country['priorityLabel'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="font-semibold text-gray-900 dark:text-white">~{{ number_format($country['votePoolEstimate']) }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ implode(', ', array_slice($country['topUniversities'], 0, 3)) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                        {{ $country['language'] }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 p-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            <strong>Strategy:</strong> {{ $targetingAnalytics['countryTargeting']['recommendation'] }}
                        </p>
                    </div>
                </div>
            </div>
            @endif

            {{-- QS Vote Weighting Rules - IMPORTANT --}}
            @if(!empty($voteWeightingRules))
            <div id="vote-weighting-rules" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        QS Vote Weighting Rules (Verified)
                    </span>
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    These are <strong>official QS rules</strong> that affect how votes are weighted. Understanding these is crucial for effective targeting.
                </p>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    {{-- Academic Reputation Rules --}}
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl border border-blue-200 dark:border-blue-800 p-5">
                        <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Academic Reputation Rules
                        </h4>
                        <div class="space-y-4">
                            @foreach($voteWeightingRules['academic_reputation'] as $key => $rule)
                            <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                                <div class="flex items-start">
                                    <span class="flex-shrink-0 inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold mr-2">✓</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $rule['rule'] }}</p>
                                        <p class="text-xs text-blue-700 dark:text-blue-300 mt-1">
                                            <strong>Strategy:</strong> {{ $rule['strategy'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Employer Reputation Rules --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800 p-5">
                        <h4 class="font-semibold text-green-800 dark:text-green-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Employer Reputation Rules
                        </h4>
                        <div class="space-y-4">
                            @foreach($voteWeightingRules['employer_reputation'] as $key => $rule)
                            <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                                <div class="flex items-start">
                                    <span class="flex-shrink-0 inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-600 text-white text-xs font-bold mr-2">✓</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $rule['rule'] }}</p>
                                        <p class="text-xs text-green-700 dark:text-green-300 mt-1">
                                            <strong>Strategy:</strong> {{ $rule['strategy'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Key Insights Summary --}}
                <div class="bg-gradient-to-r from-amber-50 to-yellow-50 dark:from-amber-900/20 dark:to-yellow-900/20 rounded-xl border border-amber-200 dark:border-amber-800 p-5">
                    <h4 class="font-semibold text-amber-800 dark:text-amber-200 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        Key Strategic Insights
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($voteWeightingRules['key_insights'] as $insight)
                        <div class="flex items-start">
                            <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $insight }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Academic Profile Criteria --}}
            @if(!empty($targetingAnalytics['academicProfileCriteria']))
            <div id="academic-criteria" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Academic Voter Profile Criteria</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Use these criteria to filter your academic contact database for optimal targeting.</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                    @foreach(['ideal', 'high_value', 'standard'] as $tier)
                    @if(isset($targetingAnalytics['academicProfileCriteria'][$tier]))
                    @php 
                        $profile = $targetingAnalytics['academicProfileCriteria'][$tier];
                        $tierColors = [
                            'ideal' => 'border-green-500 bg-green-50 dark:bg-green-900/20',
                            'high_value' => 'border-blue-500 bg-blue-50 dark:bg-blue-900/20',
                            'standard' => 'border-gray-400 bg-gray-50 dark:bg-gray-900/20',
                        ];
                        $tierBadges = [
                            'ideal' => 'bg-green-600',
                            'high_value' => 'bg-blue-600',
                            'standard' => 'bg-gray-600',
                        ];
                    @endphp
                    <div class="rounded-xl border-l-4 {{ $tierColors[$tier] }} p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ ucwords(str_replace('_', ' ', $tier)) }}</h4>
                            <span class="px-2 py-1 text-xs font-bold rounded text-white {{ $tierBadges[$tier] }}">
                                {{ $tier === 'ideal' ? 'Priority 1' : ($tier === 'high_value' ? 'Priority 2' : 'Priority 3') }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">{{ $profile['description'] }}</p>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Positions:</span> <span class="text-gray-600 dark:text-gray-400">{{ implode(', ', array_slice($profile['positions'], 0, 3)) }}</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Experience:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['min_experience_years'] }}+ years</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">H-Index:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['min_h_index'] }}+</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Publications:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['min_publications'] }}+</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Institution:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['institution_tier'] }}</span></div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>

                {{-- SQL Filter Templates --}}
                @if(!empty($targetingAnalytics['academicProfileCriteria']['filterTemplates']))
                <div class="bg-gray-900 dark:bg-gray-950 rounded-xl p-5 overflow-x-auto">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-gray-200">Database Filter Templates (SQL-like)</h4>
                        <button onclick="copyToClipboard('academic-sql')" class="text-xs text-indigo-400 hover:text-indigo-300 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Copy
                        </button>
                    </div>
                    <pre id="academic-sql" class="text-xs text-green-400 font-mono whitespace-pre-wrap">-- IDEAL Academic Targets (Highest Priority)
{{ $targetingAnalytics['academicProfileCriteria']['filterTemplates']['ideal']['sql'] }}

-- HIGH-VALUE Academic Targets
{{ $targetingAnalytics['academicProfileCriteria']['filterTemplates']['high_value']['sql'] }}

-- INTERNATIONAL FOCUS (85% of AR weight)
{{ $targetingAnalytics['academicProfileCriteria']['filterTemplates']['international_focus']['sql'] }}</pre>
                </div>
                @endif

                {{-- Survey Eligibility --}}
                @if(!empty($targetingAnalytics['academicProfileCriteria']['survey_eligibility']))
                <div class="mt-4 bg-amber-50 dark:bg-amber-900/20 rounded-lg p-4 border border-amber-200 dark:border-amber-800">
                    <h4 class="font-semibold text-amber-800 dark:text-amber-200 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        QS Survey Rules (Verified)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-green-700 dark:text-green-300 mb-1">Official QS Rules:</p>
                            <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                @foreach($targetingAnalytics['academicProfileCriteria']['survey_eligibility']['verified_rules'] ?? [] as $rule)
                                <li class="flex items-start">
                                    <svg class="w-3 h-3 text-green-500 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $rule }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-1">Best Practice Recommendations:</p>
                            <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                @foreach($targetingAnalytics['academicProfileCriteria']['survey_eligibility']['targeting_recommendations'] ?? [] as $rec)
                                <li class="flex items-start">
                                    <svg class="w-3 h-3 text-blue-500 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $rec }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @if(!empty($targetingAnalytics['academicProfileCriteria']['survey_eligibility']['source']))
                    <p class="text-xs text-amber-700 dark:text-amber-300 mt-3 pt-2 border-t border-amber-200 dark:border-amber-700">
                        <span class="font-medium">Source:</span> 
                        <a href="{{ $targetingAnalytics['academicProfileCriteria']['survey_eligibility']['source'] }}" target="_blank" class="underline hover:text-amber-900 dark:hover:text-amber-100">
                            QS World University Rankings Methodology
                        </a>
                    </p>
                    @endif
                </div>
                @endif
            </div>
            @endif

            {{-- Employer Profile Criteria --}}
            @if(!empty($targetingAnalytics['employerProfileCriteria']))
            <div id="employer-criteria" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Employer Voter Profile Criteria</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Use these criteria to filter your employer contact database.</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                    @foreach(['ideal', 'high_value', 'standard'] as $tier)
                    @if(isset($targetingAnalytics['employerProfileCriteria'][$tier]))
                    @php 
                        $profile = $targetingAnalytics['employerProfileCriteria'][$tier];
                        $tierColors = [
                            'ideal' => 'border-green-500 bg-green-50 dark:bg-green-900/20',
                            'high_value' => 'border-blue-500 bg-blue-50 dark:bg-blue-900/20',
                            'standard' => 'border-gray-400 bg-gray-50 dark:bg-gray-900/20',
                        ];
                    @endphp
                    <div class="rounded-xl border-l-4 {{ $tierColors[$tier] }} p-5">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{ ucwords(str_replace('_', ' ', $tier)) }}</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">{{ $profile['description'] }}</p>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Company Size:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['company_size'] }}</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Positions:</span> <span class="text-gray-600 dark:text-gray-400">{{ implode(', ', array_slice($profile['positions'], 0, 2)) }}</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Hiring Volume:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['hiring_volume'] }}</span></div>
                            <div><span class="font-medium text-gray-700 dark:text-gray-300">Reach:</span> <span class="text-gray-600 dark:text-gray-400">{{ $profile['geographic_reach'] }}</span></div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>

                {{-- Industries by Faculty --}}
                @if(!empty($targetingAnalytics['employerProfileCriteria']['industries_by_faculty']))
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-4">Target Industries by Faculty Area</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($targetingAnalytics['employerProfileCriteria']['industries_by_faculty'] as $faculty => $industries)
                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-3">
                            <h5 class="text-sm font-medium text-gray-900 dark:text-white mb-2">{{ ucwords(str_replace('_', ' ', $faculty)) }}</h5>
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice($industries, 0, 4) as $industry)
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400">{{ $industry }}</span>
                                @endforeach
                                @if(count($industries) > 4)
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-200 dark:bg-gray-700 text-gray-500">+{{ count($industries) - 4 }}</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- Conference & Journal Guide --}}
            @if(!empty($targetingAnalytics['conferenceJournalGuide']))
            <div id="conference-guide" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Conference & Journal Guide by Faculty</h3>
                
                <div class="space-y-4">
                    @foreach($targetingAnalytics['conferenceJournalGuide'] as $facultyKey => $faculty)
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <button onclick="toggleFacultyGuide('{{ $facultyKey }}')" class="w-full px-5 py-4 flex items-center justify-between bg-gray-50 dark:bg-gray-900/50 hover:bg-gray-100 dark:hover:bg-gray-900 transition-colors">
                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ $faculty['name'] }}</h4>
                            <svg id="icon-{{ $facultyKey }}" class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="guide-{{ $facultyKey }}" class="hidden p-5">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                {{-- Conferences --}}
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Top Conferences</h5>
                                    <div class="space-y-2">
                                        @foreach(array_slice($faculty['top_conferences'], 0, 5) as $conf)
                                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-3">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $conf['name'] }}</p>
                                            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                <span>{{ $conf['location'] }}</span>
                                                <span class="mx-2">•</span>
                                                <span>{{ $conf['timing'] }}</span>
                                                <span class="mx-2">•</span>
                                                <span>{{ $conf['attendees'] }} attendees</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Journals & Networks --}}
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Top Journals</h5>
                                    <div class="flex flex-wrap gap-1 mb-4">
                                        @foreach(array_slice($faculty['top_journals'], 0, 8) as $journal)
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">{{ $journal }}</span>
                                        @endforeach
                                    </div>

                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Key Networks</h5>
                                    <div class="flex flex-wrap gap-1 mb-4">
                                        @foreach($faculty['key_networks'] as $network)
                                        <span class="px-2 py-1 text-xs rounded bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">{{ $network }}</span>
                                        @endforeach
                                    </div>

                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Funding Bodies</h5>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($faculty['funding_bodies'] as $funder)
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">{{ $funder }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Outreach Checklist --}}
            @if(!empty($targetingAnalytics['outreachChecklist']))
            <div id="action-checklist" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Outreach Action Checklist</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach(['immediate', 'shortTerm', 'mediumTerm', 'ongoing'] as $phase)
                    @if(!empty($targetingAnalytics['outreachChecklist'][$phase]))
                    @php
                        $phaseConfig = [
                            'immediate' => ['title' => 'Immediate (0-3 months)', 'color' => 'red', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                            'shortTerm' => ['title' => 'Short-Term (3-12 months)', 'color' => 'orange', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                            'mediumTerm' => ['title' => 'Medium-Term (1-2 years)', 'color' => 'blue', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                            'ongoing' => ['title' => 'Ongoing', 'color' => 'green', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                        ];
                        $cfg = $phaseConfig[$phase];
                    @endphp
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                        <div class="bg-{{ $cfg['color'] }}-600 dark:bg-{{ $cfg['color'] }}-700 px-4 py-3 flex items-center">
                            <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cfg['icon'] }}"></path>
                            </svg>
                            <h4 class="font-semibold text-white">{{ $cfg['title'] }}</h4>
                        </div>
                        <div class="p-4 space-y-2">
                            @foreach($targetingAnalytics['outreachChecklist'][$phase] as $item)
                            <label class="flex items-start cursor-pointer group">
                                <input type="checkbox" class="mt-1 mr-3 rounded border-gray-300 dark:border-gray-600 text-{{ $cfg['color'] }}-600 focus:ring-{{ $cfg['color'] }}-500">
                                <div>
                                    <span class="text-xs font-medium text-{{ $cfg['color'] }}-600 dark:text-{{ $cfg['color'] }}-400 uppercase">{{ $item['category'] }}</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white">{{ $item['action'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Yearly Targets --}}
            @if(!empty($targetingAnalytics['yearlyTargets']))
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">5-Year Target Roadmap</h3>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">AR Target</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ER Target</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Focus</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Note</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($targetingAnalytics['yearlyTargets'] as $target)
                                <tr class="{{ $target['yearOffset'] === 0 ? 'bg-indigo-50 dark:bg-indigo-900/20' : '' }}">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="font-semibold text-gray-900 dark:text-white">{{ $target['year'] }}</span>
                                        @if($target['yearOffset'] === 0)
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300">Current</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        @if($target['academicReputationTarget'])
                                        <span class="font-semibold text-blue-600 dark:text-blue-400">{{ number_format($target['academicReputationTarget'], 1) }}</span>
                                        @else
                                        <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        @if($target['employerReputationTarget'])
                                        <span class="font-semibold text-green-600 dark:text-green-400">{{ number_format($target['employerReputationTarget'], 1) }}</span>
                                        @else
                                        <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $target['focus'] }}
                                    </td>
                                    <td class="px-4 py-3 text-xs text-amber-600 dark:text-amber-400">
                                        {{ $target['voteDecayNote'] ?? '' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>
        @endif

        <!-- Survey Process & Other Indicators Section -->
        <div id="survey-process" class="my-12 border-t-4 border-cyan-500 dark:border-cyan-600 pt-8 scroll-mt-20">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Process & Other Indicators</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Understanding the full QS methodology and how to improve across all indicators</p>
                </div>
            </div>

            {{-- Survey Questions & Process --}}
            <div id="survey-questions" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Official Survey Questions</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Academic Survey --}}
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl border border-blue-200 dark:border-blue-800 p-6">
                        <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Academic Survey (30% Weight)
                        </h4>
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-4 mb-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Survey Question:</p>
                            <p class="text-blue-800 dark:text-blue-200 font-medium italic">"Which universities are demonstrating academic excellence in your field?"</p>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Annual Responses:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">150,000+</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Nomination Limit:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">10 domestic + unlimited intl.</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Rolling Period:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">5 years</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-blue-200 dark:border-blue-700">
                            <p class="text-xs font-medium text-blue-700 dark:text-blue-300 mb-2">Respondent Process:</p>
                            <ol class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                <li>1. Identify faculty area expertise</li>
                                <li>2. Indicate familiar regions</li>
                                <li>3. Nominate institutions</li>
                                <li>4. Weights applied based on familiarity</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Employer Survey --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800 p-6">
                        <h4 class="font-semibold text-green-900 dark:text-green-200 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Employer Survey (15% Weight)
                        </h4>
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-4 mb-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Survey Question:</p>
                            <p class="text-green-800 dark:text-green-200 font-medium italic">"From which universities do you recruit the best graduates?"</p>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Annual Responses:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">99,000+</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Nomination Limit:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">Up to 10 institutions</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Rolling Period:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">5 years</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-700">
                            <p class="text-xs font-medium text-green-700 dark:text-green-300 mb-2">Eligible Respondents:</p>
                            <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                <li>• HR Directors and Managers</li>
                                <li>• Talent Acquisition professionals</li>
                                <li>• Graduate recruitment specialists</li>
                                <li>• C-suite executives in hiring</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Score Calculation Process --}}
            <div id="score-calculation" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Score Calculation Process</h3>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {{-- AR Calculation Steps --}}
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-3">Academic Reputation (AR) Calculation</h4>
                            <ol class="space-y-2">
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">1</span>
                                    <span class="text-gray-600 dark:text-gray-400">Collect nominations from academic survey</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">2</span>
                                    <span class="text-gray-600 dark:text-gray-400">Apply year weights (100/100/100/50/25)</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">3</span>
                                    <span class="text-gray-600 dark:text-gray-400">Apply regional familiarity weights</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">4</span>
                                    <span class="text-gray-600 dark:text-gray-400">Apply faculty knowledge weights</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">5</span>
                                    <span class="text-gray-600 dark:text-gray-400">Calculate domestic weighted count</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">6</span>
                                    <span class="text-gray-600 dark:text-gray-400">Calculate international weighted count</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">7</span>
                                    <span class="text-gray-600 dark:text-gray-400">Combine with 15%/85% split</span>
                                </li>
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">8</span>
                                    <span class="text-gray-600 dark:text-gray-400">Z-score normalize to 0-100 scale</span>
                                </li>
                            </ol>
                        </div>

                        {{-- Normalization Info --}}
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 dark:text-white mb-3">Final Score Aggregation</h4>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Normalization Method:</p>
                                    <p class="text-gray-900 dark:text-white font-medium">Z-score normalization with transformation</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Scale:</p>
                                    <p class="text-gray-900 dark:text-white font-medium">0-100</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Outlier Handling:</p>
                                    <p class="text-gray-900 dark:text-white font-medium">Transformation techniques minimize outlier impact</p>
                                </div>
                                <div class="pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        <strong>Process:</strong> Each indicator score is calculated → weighted by indicator weight → summed for overall score → institutions ranked by overall score
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Citations per Faculty (20% - Often Overlooked!) --}}
            <div id="citations-improvement" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    Citations per Faculty Improvement (20% Weight)
                    <span class="ml-2 px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-xs rounded-full">HIGH IMPACT</span>
                </h3>
                <div class="bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 rounded-xl border border-red-200 dark:border-red-800 p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        {{-- Methodology --}}
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3">Methodology</h4>
                            <dl class="space-y-2 text-sm">
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Database:</dt>
                                    <dd class="font-medium text-gray-900 dark:text-white">Scopus (Elsevier)</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Period:</dt>
                                    <dd class="font-medium text-gray-900 dark:text-white">5-year window</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Calculation:</dt>
                                    <dd class="font-medium text-gray-900 dark:text-white">Total citations ÷ Faculty count</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Self-citations:</dt>
                                    <dd class="font-medium text-amber-600 dark:text-amber-400">Included but monitored</dd>
                                </div>
                            </dl>
                        </div>

                        {{-- Improvement Strategies --}}
                        <div class="lg:col-span-2 bg-white/60 dark:bg-gray-800/60 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3">Improvement Strategies</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-2">Publication Quality</p>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• Target high-impact Scopus-indexed journals</li>
                                        <li>• Focus on Q1/Q2 journals in field</li>
                                        <li>• Ensure all research is Scopus-indexed</li>
                                        <li>• Publish in international journals</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-2">Citation Growth</p>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• International research collaborations</li>
                                        <li>• Open access publishing when possible</li>
                                        <li>• Present at major conferences</li>
                                        <li>• Engage with research communities</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-2">Faculty Management</p>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• Recruit highly-cited researchers</li>
                                        <li>• Support faculty publishing efforts</li>
                                        <li>• Accurate faculty count reporting</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-2">Avoid</p>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• Excessive self-citation (monitored)</li>
                                        <li>• Predatory journals (not indexed)</li>
                                        <li>• Local-only publications</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Other Indicators Improvement --}}
            <div id="other-indicators" class="mb-8 scroll-mt-20">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Other Indicators Improvement Strategies</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {{-- Faculty/Student Ratio --}}
                    <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl border border-purple-200 dark:border-purple-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-purple-900 dark:text-purple-200">Faculty/Student Ratio</h4>
                            <span class="text-lg font-bold text-purple-600 dark:text-purple-400">10%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Measures teaching resources relative to students</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• Hire more full-time faculty</li>
                            <li>• Optimize student enrollment</li>
                            <li>• Convert part-time to FTE correctly</li>
                            <li>• Accurate staff classification</li>
                        </ul>
                    </div>

                    {{-- International Faculty --}}
                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl border border-orange-200 dark:border-orange-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-orange-900 dark:text-orange-200">International Faculty</h4>
                            <span class="text-lg font-bold text-orange-600 dark:text-orange-400">5%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Proportion of international academic staff</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• Global recruitment campaigns</li>
                            <li>• Competitive compensation</li>
                            <li>• International research partnerships</li>
                            <li>• Visiting scholar programs</li>
                        </ul>
                    </div>

                    {{-- International Students --}}
                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl border border-orange-200 dark:border-orange-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-orange-900 dark:text-orange-200">International Students</h4>
                            <span class="text-lg font-bold text-orange-600 dark:text-orange-400">5%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Proportion of international students</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• International marketing</li>
                            <li>• Scholarships for int'l students</li>
                            <li>• Exchange program expansion</li>
                            <li>• Regional recruitment offices</li>
                        </ul>
                    </div>

                    {{-- International Research Network --}}
                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl border border-orange-200 dark:border-orange-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-orange-900 dark:text-orange-200">Research Network</h4>
                            <span class="text-lg font-bold text-orange-600 dark:text-orange-400">5%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Scopus-measured global collaboration</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• International co-authorship</li>
                            <li>• Joint research projects</li>
                            <li>• Global research consortiums</li>
                            <li>• Cross-border funding applications</li>
                        </ul>
                    </div>

                    {{-- Employment Outcomes --}}
                    <div class="bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-green-900 dark:text-green-200">Employment Outcomes</h4>
                            <span class="text-lg font-bold text-green-600 dark:text-green-400">5%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Graduate employment & alumni impact</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• Career services investment</li>
                            <li>• Industry partnerships</li>
                            <li>• Internship programs</li>
                            <li>• Alumni tracking systems</li>
                        </ul>
                    </div>

                    {{-- Sustainability --}}
                    <div class="bg-teal-50 dark:bg-teal-900/20 rounded-xl border border-teal-200 dark:border-teal-800 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-teal-900 dark:text-teal-200">Sustainability</h4>
                            <span class="text-lg font-bold text-teal-600 dark:text-teal-400">5%</span>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">Environmental & social sustainability</p>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li>• Carbon reduction initiatives</li>
                            <li>• Sustainability curriculum</li>
                            <li>• Green campus operations</li>
                            <li>• SDG-aligned research</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- QS Methodology Reference -->
        <div id="methodology" class="mt-8 bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-6 scroll-mt-20">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">QS Methodology Reference</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">The QS World University Rankings use 9 weighted indicators grouped into 5 performance lenses.</p>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center">
                <div>
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">50%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Research & Discovery</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">20%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Employability</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">10%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Learning Experience</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">15%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Global Engagement</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-teal-600 dark:text-teal-400">5%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Sustainability</div>
                </div>
            </div>
        </div>
            </div><!-- End Main Content -->
        </div><!-- End Flex Container -->
    @endif
</div>

<!-- Smooth Scrolling CSS -->
<style>
html {
    scroll-behavior: smooth;
}

.nav-link.active {
    @apply bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-medium;
}

/* Custom Scrollbar Styling */
.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #CBD5E1 transparent;
}

.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #CBD5E1;
    border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #94A3B8;
}

.dark .custom-scrollbar {
    scrollbar-color: #4B5563 transparent;
}

.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #4B5563;
}

.dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #6B7280;
}
</style>

@if($analytics['hasData'])
<!-- Chart.js for visualizations -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navigation active state on scroll
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('[id]');
    
    function updateActiveNav() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (window.pageYOffset >= (sectionTop - 100)) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active', 'bg-blue-100', 'dark:bg-blue-900/30', 'text-blue-700', 'dark:text-blue-300', 'font-medium');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active', 'bg-blue-100', 'dark:bg-blue-900/30', 'text-blue-700', 'dark:text-blue-300', 'font-medium');
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveNav);
    updateActiveNav(); // Initial call
    

    const isDarkMode = document.documentElement.classList.contains('dark');
    const textColor = isDarkMode ? '#9CA3AF' : '#6B7280';
    const gridColor = isDarkMode ? '#374151' : '#E5E7EB';
    
    @if(count($analytics['progression']) > 1)
    const progressionData = @json($analytics['progression']);
    const years = progressionData.map(d => d.year);
    const rankings = progressionData.map(d => d.worldRanking);
    const scores = progressionData.map(d => d.overallScore);

    // World Ranking Chart (inverted - lower is better)
    const worldRankCtx = document.getElementById('worldRankingChart');
    if (worldRankCtx) {
        new Chart(worldRankCtx, {
            type: 'line',
            data: {
                labels: years,
                datasets: [{
                    label: 'World Ranking',
                    data: rankings,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        reverse: true, // Lower ranking = better
                        beginAtZero: false,
                        grid: { color: gridColor },
                        ticks: { 
                            color: textColor,
                            callback: function(value) { return '#' + value; }
                        }
                    },
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: textColor }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rank: #' + context.raw;
                            }
                        }
                    }
                }
            }
        });
    }

    // Overall Score Chart
    const scoreCtx = document.getElementById('overallScoreChart');
    if (scoreCtx) {
        new Chart(scoreCtx, {
            type: 'line',
            data: {
                labels: years,
                datasets: [{
                    label: 'Overall Score',
                    data: scores,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    },
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: textColor }
                    }
                }
            }
        });
    }
    @endif

    // Reputation Trajectory Charts
    @if(!empty($reputationAnalytics['reputationTrajectory']['academicReputation']['dataPoints']))
    const arTrajectoryData = @json($reputationAnalytics['reputationTrajectory']['academicReputation']['dataPoints']);
    const arTrajectoryCtx = document.getElementById('arTrajectoryChart');
    if (arTrajectoryCtx && arTrajectoryData.length > 0) {
        new Chart(arTrajectoryCtx, {
            type: 'line',
            data: {
                labels: arTrajectoryData.map(d => d.year),
                datasets: [{
                    label: 'Academic Reputation',
                    data: arTrajectoryData.map(d => d.score),
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#3B82F6',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: Math.max(0, Math.min(...arTrajectoryData.map(d => d.score)) - 10),
                        max: Math.min(100, Math.max(...arTrajectoryData.map(d => d.score)) + 10),
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
    @endif

    @if(!empty($reputationAnalytics['reputationTrajectory']['employerReputation']['dataPoints']))
    const erTrajectoryData = @json($reputationAnalytics['reputationTrajectory']['employerReputation']['dataPoints']);
    const erTrajectoryCtx = document.getElementById('erTrajectoryChart');
    if (erTrajectoryCtx && erTrajectoryData.length > 0) {
        new Chart(erTrajectoryCtx, {
            type: 'line',
            data: {
                labels: erTrajectoryData.map(d => d.year),
                datasets: [{
                    label: 'Employer Reputation',
                    data: erTrajectoryData.map(d => d.score),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#10B981',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: Math.max(0, Math.min(...erTrajectoryData.map(d => d.score)) - 10),
                        max: Math.min(100, Math.max(...erTrajectoryData.map(d => d.score)) + 10),
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
    @endif
});

// Helper functions for targeting analytics
function toggleFacultyGuide(facultyKey) {
    const guide = document.getElementById('guide-' + facultyKey);
    const icon = document.getElementById('icon-' + facultyKey);
    if (guide && icon) {
        guide.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
}

function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        const text = element.textContent;
        navigator.clipboard.writeText(text).then(() => {
            // Show brief feedback
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Copied!';
            setTimeout(() => {
                btn.innerHTML = originalText;
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy:', err);
        });
    }
}
</script>
@endif
@endsection

