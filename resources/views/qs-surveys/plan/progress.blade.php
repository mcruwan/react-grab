@extends('layouts.app')

@section('title', $plan->name . ' - Progress')

@section('content')
@php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
    $overallPercentage = $totalTarget > 0 ? round(($totalProgress / $totalTarget) * 100) : 0;
@endphp

<div class="flex h-full overflow-hidden min-h-0">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            {{-- Header --}}
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Progress Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Tracking progress for <span class="font-medium">{{ $plan->name }}</span> against 
                    <a href="{{ route('qs-surveys.show', $qsSurvey) }}" class="text-purple-600 dark:text-purple-400 hover:underline">{{ $qsSurvey->name }}</a> 
                    ({{ $qsSurvey->year }}) participations
                </p>
            </div>

            {{-- Overall Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Target Quota</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalTarget) }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Current Progress</div>
                    <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{ number_format($totalProgress) }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Remaining</div>
                    <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ number_format(max(0, $totalTarget - $totalProgress)) }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Completion</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $overallPercentage }}%</div>
                </div>
            </div>

            {{-- Overall Progress Bar --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Overall Progress</h2>
                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $totalProgress }} / {{ $totalTarget }}</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                    <div class="h-4 rounded-full bg-purple-500 transition-all duration-500" style="width: {{ min($overallPercentage, 100) }}%"></div>
                </div>
            </div>

            {{-- Progress by Region --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Progress by Region</h2>
                </div>
                
                @if(count($progressByRegion) > 0)
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($progressByRegion as $slug => $data)
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-4">
                                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $data['region']->region_name }}</h3>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $data['region']->countries->count() }} countries</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $data['progress'] }}</span>
                                        <span class="text-gray-500 dark:text-gray-400"> / {{ $data['target'] }}</span>
                                        <span class="ml-2 text-sm font-medium {{ $data['percentage'] >= 100 ? 'text-green-600 dark:text-green-400' : 'text-purple-600 dark:text-purple-400' }}">
                                            {{ $data['percentage'] }}%
                                        </span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mb-4">
                                    <div class="h-2.5 rounded-full transition-all duration-500 {{ $data['percentage'] >= 100 ? 'bg-green-500' : 'bg-purple-500' }}" style="width: {{ min($data['percentage'], 100) }}%"></div>
                                </div>
                                
                                {{-- Countries in Region --}}
                                @php
                                    $regionCountries = collect($progressByCountry)->filter(fn($c) => $c['country']->qs_plan_region_id === $data['region']->id);
                                @endphp
                                @if($regionCountries->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                                        @foreach($regionCountries as $countryId => $countryData)
                                            <div class="p-3 bg-gray-50 dark:bg-gray-900/30 rounded-lg">
                                                <div class="flex items-center justify-between mb-2">
                                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $countryData['country']->country_name }}</span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $countryData['progress'] }}/{{ $countryData['target'] }}</span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                                                    <div class="h-1.5 rounded-full {{ $countryData['percentage'] >= 100 ? 'bg-green-500' : 'bg-purple-500' }}" style="width: {{ min($countryData['percentage'], 100) }}%"></div>
                                                </div>
                                                <div class="flex items-center justify-between mt-1">
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $countryData['university_count'] }} universities</span>
                                                    <span class="text-xs font-medium {{ $countryData['percentage'] >= 100 ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400' }}">{{ $countryData['percentage'] }}%</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 px-6">
                        <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400">No regions added yet. Add countries to start tracking progress.</p>
                        <a href="{{ route('qs-surveys.plan.countries', $qsSurvey) }}" class="inline-flex items-center mt-4 px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                            Add Countries
                        </a>
                    </div>
                @endif
            </div>

            {{-- Legend --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">How Progress is Calculated</h2>
                <div class="prose dark:prose-invert max-w-none text-sm text-gray-600 dark:text-gray-400">
                    @if($isAcademic)
                        <p>Progress is calculated by counting <strong>academics from the selected universities</strong> who have been added as participants to 
                            <a href="{{ route('qs-surveys.show', $qsSurvey) }}" class="text-purple-600 dark:text-purple-400 hover:underline">{{ $qsSurvey->name }}</a>.
                        </p>
                    @else
                        <p>Progress is calculated by counting <strong>employer contacts from the selected countries</strong> who have been added as participants to 
                            <a href="{{ route('qs-surveys.show', $qsSurvey) }}" class="text-purple-600 dark:text-purple-400 hover:underline">{{ $qsSurvey->name }}</a>.
                        </p>
                    @endif
                    <p class="mt-2">This updates automatically as participants are added to the survey.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
