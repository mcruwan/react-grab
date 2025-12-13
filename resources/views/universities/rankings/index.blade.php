@extends('layouts.app')

@section('title', $university->name . ' - Rankings')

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
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $university->city }}, {{ $university->country }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('universities.rankings.analytics', $university) }}" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Analytics
                </a>
                @if(!auth()->user()->isManager())
                    <a href="{{ route('universities.rankings.create', $university) }}" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Add Ranking
                    </a>
                @endif
                <a href="{{ route('universities.show', $university) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Back
                </a>
            </div>
        </div>
    </div>

    <!-- Sub-Navigation Tabs -->
    <div class="mb-6">
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <a href="{{ route('universities.show', $university) }}" 
                   class="border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Overview
                </a>
                <a href="{{ route('universities.rankings.index', $university) }}" 
                   class="border-blue-500 text-blue-600 dark:text-blue-400 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Rankings
                </a>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Rankings Content -->
    @if($rankings->isEmpty())
        <!-- Empty State -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No rankings yet</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by adding the first ranking for this university.</p>
            @if(!auth()->user()->isManager())
                <div class="mt-6">
                    <a href="{{ route('universities.rankings.create', $university) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add First Ranking
                    </a>
                </div>
            @endif
        </div>
    @else
        <!-- Rankings by Provider -->
        <div class="space-y-6">
            @foreach($rankings as $providerId => $providerRankings)
                @php
                    $provider = $providerRankings->first()->provider;
                @endphp
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    <!-- Provider Header -->
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $provider->name }}</h2>
                            @if($provider->description)
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $provider->description }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Rankings List -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($providerRankings as $ranking)
                                @php
                                    $hasData = $ranking->hasRankingData();
                                @endphp
                                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 border border-gray-200 dark:border-gray-600 {{ !$hasData ? 'border-dashed border-yellow-400 dark:border-yellow-600' : '' }}">
                                    <div class="flex justify-between items-start mb-3">
                                        @if($hasData)
                                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $ranking->year }}</div>
                                        @else
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Marked as Ranked
                                                </span>
                                                @if($ranking->year)
                                                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ $ranking->year }}</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if(!auth()->user()->isManager())
                                            <div class="flex gap-2">
                                                <a href="{{ route('universities.rankings.edit', [$university, $ranking]) }}" 
                                                   class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400"
                                                   title="{{ !$hasData ? 'Add ranking details' : 'Edit ranking' }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('universities.rankings.destroy', [$university, $ranking]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this ranking?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-gray-600 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>

                                    @if($hasData)
                                        <dl class="space-y-2">
                                            @if($ranking->world_ranking)
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">World Ranking</dt>
                                                    <dd class="text-sm font-semibold text-gray-900 dark:text-white">#{{ $ranking->world_ranking }}</dd>
                                                </div>
                                            @endif
                                            @if($ranking->regional_ranking)
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Regional Ranking</dt>
                                                    <dd class="text-sm font-semibold text-gray-900 dark:text-white">#{{ $ranking->regional_ranking }}</dd>
                                                </div>
                                            @endif
                                            @if($ranking->overall_score)
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Overall Score</dt>
                                                    <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $ranking->overall_score }}</dd>
                                                </div>
                                            @endif
                                        </dl>
                                    @else
                                        <div class="text-sm text-gray-500 dark:text-gray-400 italic">
                                            Ranking details pending. Click edit to add information.
                                        </div>
                                    @endif

                                    @if($ranking->notes)
                                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $ranking->notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

