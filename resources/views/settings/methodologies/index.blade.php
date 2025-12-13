@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-6xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Ranking Methodologies</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Comprehensive documentation of university ranking methodologies. Data is structured for both human users and AI agents.
                    </p>
                </div>

                <!-- API Endpoints Info -->
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800 p-6 mb-8">
                    <h2 class="text-lg font-semibold text-indigo-900 dark:text-indigo-200 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                        API Endpoints for AI Agents
                    </h2>
                    <p class="text-sm text-indigo-700 dark:text-indigo-300 mb-4">
                        Access methodology data programmatically for integration with AI systems.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                            <code class="text-indigo-600 dark:text-indigo-400 font-mono text-xs">/settings/methodologies/{id}/json</code>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">Full structured JSON data</p>
                        </div>
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                            <code class="text-indigo-600 dark:text-indigo-400 font-mono text-xs">/settings/methodologies/{id}/text</code>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">AI-readable plain text format</p>
                        </div>
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                            <code class="text-indigo-600 dark:text-indigo-400 font-mono text-xs">/settings/methodologies/{id}/indicators</code>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">Indicators summary with weights</p>
                        </div>
                        <div class="bg-white/60 dark:bg-gray-800/60 rounded-lg p-3">
                            <code class="text-indigo-600 dark:text-indigo-400 font-mono text-xs">/settings/methodologies-search?q=term</code>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">Search across all methodologies</p>
                        </div>
                    </div>
                </div>

                <!-- Methodologies List -->
                @if($methodologies->isEmpty())
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No Methodologies Found</h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Run the methodology seeder to populate the database.
                        </p>
                        <div class="mt-4 bg-gray-100 dark:bg-gray-700 rounded-lg p-3">
                            <code class="text-sm text-gray-700 dark:text-gray-300">php artisan db:seed --class=QSMethodologySeeder</code>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-6">
                        @foreach($methodologies as $methodology)
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center">
                                        @if($methodology->provider_code === 'qs')
                                        <div class="flex-shrink-0 w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                            <span class="text-white font-bold text-lg">QS</span>
                                        </div>
                                        @else
                                        <div class="flex-shrink-0 w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                                            <span class="text-white font-bold text-lg">{{ strtoupper(substr($methodology->provider_code, 0, 2)) }}</span>
                                        </div>
                                        @endif
                                        <div class="ml-4">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                {{ $methodology->provider_name }}
                                            </h3>
                                            <div class="flex items-center mt-1 space-x-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                    Version {{ $methodology->version }}
                                                </span>
                                                @if($methodology->verified_at)
                                                <span class="inline-flex items-center text-xs text-green-600 dark:text-green-400">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Verified {{ $methodology->verified_at->format('M d, Y') }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('settings.methodologies.show', $methodology) }}" 
                                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View Details
                                        </a>
                                    </div>
                                </div>

                                <!-- Quick Stats -->
                                @php
                                    $overview = $methodology->getSection('overview');
                                    $indicators = $methodology->getIndicators();
                                    $indicatorCount = count(array_filter(array_keys($indicators), fn($k) => !str_starts_with($k, '_')));
                                @endphp
                                <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $indicatorCount }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Indicators</p>
                                    </div>
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $overview['total_lenses'] ?? 5 }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Performance Lenses</p>
                                    </div>
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $overview['institutions_ranked'] ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Institutions Ranked</p>
                                    </div>
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $overview['data_collection_period'] ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Data Period</p>
                                    </div>
                                </div>

                                <!-- Indicators Preview -->
                                @if($methodology->provider_code === 'qs')
                                <div class="mt-6">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Indicator Weights</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($indicators as $key => $indicator)
                                            @if(!str_starts_with($key, '_') && isset($indicator['weight']))
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                                {{ $indicator['weight_decimal'] >= 0.20 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 
                                                   ($indicator['weight_decimal'] >= 0.10 ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 
                                                   'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                                {{ $indicator['abbreviation'] ?? $indicator['name'] }}: {{ $indicator['weight'] }}
                                            </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Sources -->
                                @if($methodology->meta && isset($methodology->meta['sources']))
                                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Official Sources</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($methodology->meta['sources'] as $source)
                                        <a href="{{ $source['url'] }}" target="_blank" 
                                           class="inline-flex items-center text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            {{ $source['name'] }}
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

