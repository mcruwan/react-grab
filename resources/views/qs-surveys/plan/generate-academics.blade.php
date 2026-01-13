@extends('layouts.app')

@section('title', $plan->name . ' - Generate Academics')

@section('content')
@php
    $accentColor = 'purple';
@endphp

<div class="flex h-full overflow-hidden min-h-0">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6" x-data="generateAcademics()">
            {{-- Header --}}
            <div>
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Generate Academics</h1>
                    <x-ai-prompt-badge promptKey="academic_profile_generate" />
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Generate AI voter academics for spotlight universities in 
                    <a href="{{ route('qs-surveys.show', $qsSurvey) }}" class="text-purple-600 dark:text-purple-400 hover:underline">{{ $qsSurvey->name }}</a>
                </p>
            </div>

            {{-- Stats Header --}}
            @if(!$blockReason)
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                {{-- Overall Target Progress --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4 md:col-span-2">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Overall Progress</div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-bold {{ $stats['total'] >= $stats['total_target'] && $stats['total_target'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-gray-900 dark:text-white' }}">
                            {{ number_format($stats['total']) }}
                        </span>
                        @if($stats['total_target'] > 0)
                            <span class="text-sm text-gray-500 dark:text-gray-400">/ {{ number_format($stats['total_target']) }} target</span>
                        @else
                            <span class="text-sm text-gray-500 dark:text-gray-400">(no targets set)</span>
                        @endif
                    </div>
                    @if($stats['total_target'] > 0)
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="{{ $stats['total'] >= $stats['total_target'] ? 'text-green-600 dark:text-green-400' : 'text-gray-500' }}">
                                    {{ $stats['target_percentage'] }}%
                                </span>
                                @if($stats['total'] >= $stats['total_target'])
                                    <span class="text-green-600 dark:text-green-400 font-medium">✓ Target met</span>
                                @endif
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                <div class="h-2 rounded-full {{ $stats['total'] >= $stats['total_target'] ? 'bg-green-500' : 'bg-purple-500' }}" style="width: {{ $stats['target_percentage'] }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Domestic (15%)</div>
                    <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['domestic'] }}</div>
                    <div class="text-xs text-gray-500">{{ $stats['domestic_percentage'] }}%</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">International (85%)</div>
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['international'] }}</div>
                    <div class="text-xs text-gray-500">{{ $stats['international_percentage'] }}%</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Universities</div>
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['universities'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Active Spotlights</div>
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['spotlights'] }}</div>
                </div>
            </div>
            @endif

            {{-- Block Message --}}
            @if($blockReason)
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <svg class="w-6 h-6 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-amber-800 dark:text-amber-200">Cannot Generate Academics</h3>
                        <p class="mt-1 text-sm text-amber-700 dark:text-amber-300">{{ $blockReason }}</p>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('settings.spotlight.index') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-amber-700 dark:text-amber-200 bg-amber-100 dark:bg-amber-800/50 hover:bg-amber-200 dark:hover:bg-amber-800 rounded-lg transition-colors">
                                Manage Spotlights
                            </a>
                            <a href="{{ route('qs-surveys.plan.countries', $qsSurvey) }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-amber-700 dark:text-amber-200 bg-amber-100 dark:bg-amber-800/50 hover:bg-amber-200 dark:hover:bg-amber-800 rounded-lg transition-colors">
                                Add Countries
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @else
            {{-- Main Generation Flow --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                {{-- Step Indicator --}}
                <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <div class="flex items-center gap-4">
                        <template x-for="(stepName, index) in ['Country', 'University', 'Generate', 'Save']" :key="index">
                            <div class="flex items-center">
                                <div class="flex items-center gap-2">
                                    <div :class="{
                                        'bg-purple-600 text-white': step > index + 1,
                                        'bg-purple-600 text-white ring-2 ring-purple-300': step === index + 1,
                                        'bg-gray-200 dark:bg-gray-700 text-gray-500': step < index + 1
                                    }" class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-medium transition-colors">
                                        <template x-if="step > index + 1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </template>
                                        <template x-if="step <= index + 1">
                                            <span x-text="index + 1"></span>
                                        </template>
                                    </div>
                                    <span :class="step >= index + 1 ? 'text-gray-900 dark:text-white font-medium' : 'text-gray-500'" class="text-sm" x-text="stepName"></span>
                                </div>
                                <template x-if="index < 3">
                                    <div class="w-12 h-0.5 mx-3" :class="step > index + 1 ? 'bg-purple-600' : 'bg-gray-200 dark:bg-gray-700'"></div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Step 1: Select Country --}}
                <div x-show="step === 1" class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Select Voter Country</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                        Choose the country where the voter academic will be based. International voters (different country than spotlight) are worth <strong class="text-green-600">5.67x more</strong> than domestic.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($planCountries as $country)
                            @php
                                $hasNames = isset($nameAvailability[$country->country_code]) && $nameAvailability[$country->country_code] > 0;
                            @endphp
                            <button 
                                type="button"
                                @click="selectCountry('{{ $country->id }}', '{{ $country->country_code }}', '{{ addslashes($country->country_name) }}', '{{ $country->vote_type }}')"
                                :class="selectedCountryId === '{{ $country->id }}' ? 'ring-2 ring-purple-500 bg-purple-50 dark:bg-purple-900/20' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'"
                                class="p-4 text-left rounded-lg border border-gray-200 dark:border-gray-700 transition-all {{ !$hasNames ? 'opacity-50' : '' }}"
                                {{ !$hasNames ? 'disabled' : '' }}
                            >
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $country->country_name }}</span>
                                    @if($country->vote_type === 'international')
                                        <span class="px-2 py-0.5 text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full">International 85%</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full">Domestic 15%</span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $country->universities_count }} universities
                                    @if(!$hasNames)
                                        <span class="text-red-500 dark:text-red-400 ml-2">• No names in DB</span>
                                    @endif
                                </div>
                                {{-- Target Progress --}}
                                @if($country->target_quota > 0)
                                    @php
                                        $progressPercent = min(100, round(($country->generated_count / $country->target_quota) * 100));
                                        $isComplete = $country->generated_count >= $country->target_quota;
                                    @endphp
                                    <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="{{ $isComplete ? 'text-green-600 dark:text-green-400 font-medium' : 'text-gray-600 dark:text-gray-400' }}">
                                                {{ $country->generated_count }} / {{ $country->target_quota }} generated
                                            </span>
                                            @if($isComplete)
                                                <span class="text-green-600 dark:text-green-400">✓ Target met</span>
                                            @else
                                                <span class="text-gray-500">{{ $progressPercent }}%</span>
                                            @endif
                                        </div>
                                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $isComplete ? 'bg-green-500' : 'bg-purple-500' }}" style="width: {{ $progressPercent }}%"></div>
                                        </div>
                                    </div>
                                @elseif($country->generated_count > 0)
                                    <div class="mt-2 text-xs text-purple-600 dark:text-purple-400">
                                        {{ $country->generated_count }} generated (no target set)
                                    </div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Step 2: Select University --}}
                <div x-show="step === 2" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Select Voter University</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Universities in <span class="font-medium" x-text="selectedCountryName"></span>
                                <span class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full" 
                                    :class="selectedVoteType === 'international' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'"
                                    x-text="selectedVoteType === 'international' ? 'International 85%' : 'Domestic 15%'"></span>
                            </p>
                        </div>
                        <button @click="step = 1" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Change Country
                        </button>
                    </div>

                    {{-- Search --}}
                    <div class="mb-4">
                        <input 
                            type="text" 
                            x-model="universitySearch"
                            placeholder="Search universities..."
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400"
                        >
                    </div>

                    {{-- University List --}}
                    <div class="max-h-96 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="uni in filteredUniversities" :key="uni.id">
                            <button 
                                type="button"
                                @click="selectUniversity(uni)"
                                :disabled="uni.isSpotlight || !uni.hasSubjects"
                                :class="{
                                    'opacity-50 cursor-not-allowed': uni.isSpotlight || !uni.hasSubjects,
                                    'hover:bg-gray-50 dark:hover:bg-gray-700/50': !uni.isSpotlight && uni.hasSubjects
                                }"
                                class="w-full p-4 text-left transition-colors"
                            >
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="font-medium text-gray-900 dark:text-white" x-text="uni.name"></span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2" x-text="uni.city ? '(' + uni.city + ')' : ''"></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <template x-if="uni.qsRank">
                                            <span class="px-2 py-0.5 text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-full">
                                                QS #<span x-text="uni.qsRank"></span>
                                            </span>
                                        </template>
                                        <template x-if="uni.isSpotlight">
                                            <span class="px-2 py-0.5 text-xs bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full">Spotlight (excluded)</span>
                                        </template>
                                        <template x-if="!uni.hasSubjects">
                                            <span class="px-2 py-0.5 text-xs bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full">No subjects</span>
                                        </template>
                                    </div>
                                </div>
                                <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    <span x-text="uni.academicsCount + ' academics'"></span>
                                    <template x-if="uni.generatedCount > 0">
                                        <span class="ml-2 text-purple-600 dark:text-purple-400" x-text="'• ' + uni.generatedCount + ' generated'"></span>
                                    </template>
                                </div>
                            </button>
                        </template>
                        <template x-if="filteredUniversities.length === 0">
                            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                No universities found matching your search.
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Step 3: Generate --}}
                <div x-show="step === 3" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Generate Academic Profile</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                University: <span class="font-medium" x-text="selectedUniversity?.name"></span>
                            </p>
                        </div>
                        <button @click="step = 2" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Change University
                        </button>
                    </div>

                    {{-- Loading State --}}
                    <div x-show="isGenerating" class="flex flex-col items-center justify-center py-12">
                        <svg class="animate-spin h-12 w-12 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Generating academic profile...</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">Using model: <span x-text="selectedModel"></span></p>
                    </div>

                    {{-- Generate Button with Model Selector --}}
                    <div x-show="!isGenerating && !generatedData" class="text-center py-8">
                        {{-- Model Selector --}}
                        <div class="mb-6 max-w-md mx-auto">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">AI Model</label>
                            <select x-model="selectedModel" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                                @forelse($enabledModels as $modelId => $modelName)
                                    <option value="{{ $modelId }}">{{ $modelName }}</option>
                                @empty
                                    <option value="google/gemini-2.0-flash-001">Google Gemini 2.0 Flash (Default)</option>
                                @endforelse
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Select the AI model to use for profile generation</p>
                        </div>
                        
                        <button 
                            @click="generateProfile()"
                            class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Generate Academic Profile
                        </button>
                    </div>

                    {{-- Generated Form --}}
                    <div x-show="generatedData && !isGenerating" class="space-y-6">
                        {{-- Warnings --}}
                        <template x-if="generatedData?.duplicate_warning">
                            <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                                <p class="text-sm text-red-700 dark:text-red-300">
                                    <strong>Warning:</strong> An academic with this name already exists at this university. Consider regenerating.
                                </p>
                            </div>
                        </template>
                        <template x-if="generatedData?.name_exhaustion_warning">
                            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    <strong>Note:</strong> This university already has <span x-text="generatedData.generated_count_at_university"></span> generated academics. Names may start repeating.
                                </p>
                            </div>
                        </template>

                        {{-- Vote Type Badge --}}
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Vote Type:</span>
                            <span class="px-3 py-1 text-sm font-medium rounded-full"
                                :class="generatedData?.vote_type === 'international' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'"
                                x-text="generatedData?.vote_type === 'international' ? 'International (85% weight)' : 'Domestic (15% weight)'">
                            </span>
                        </div>

                        {{-- Form Fields --}}
                        <template x-if="generatedData">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Given Name</label>
                                    <input type="text" x-model="generatedData.given_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Family Name</label>
                                    <input type="text" x-model="generatedData.family_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</label>
                                    <select x-model="generatedData.gender" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                        <option value="prefer_not_to_say">Prefer not to say</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years in Academia</label>
                                    <input type="number" x-model="generatedData.years_in_academia" min="0" max="70" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Classification</label>
                                    <select x-model="generatedData.job_classification" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        @foreach(academic_options()['job_classifications'] as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Title</label>
                                    <input type="text" x-model="generatedData.job_title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                                    <input type="text" x-model="generatedData.department" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject 1</label>
                                    <input type="text" x-model="generatedData.specific_subject_1" readonly class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject 2</label>
                                    <input type="text" x-model="generatedData.specific_subject_2" readonly class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white">
                                </div>
                                
                                {{-- Additional Saved Fields --}}
                                <div class="md:col-span-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Additional Profile Settings</h4>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Regional Knowledge</label>
                                    <select x-model="generatedData.regional_knowledge_main" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="all_regions">All Regions</option>
                                        @foreach(config('academic_options.regional_knowledge_main') as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Broad Subject Categories</label>
                                    <input type="text" 
                                        :value="Array.isArray(generatedData.broad_subject_categories) ? generatedData.broad_subject_categories.join(', ') : generatedData.broad_subject_categories" 
                                        readonly 
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white text-sm">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Education Level Focus</label>
                                    <select x-model="generatedData.education_level_focus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="">Select Education Level</option>
                                        @foreach(config('academic_options.education_level_focus') as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="flex items-center gap-6">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" x-model="generatedData.research" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Research Active</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" x-model="generatedData.teaching" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Teaching Active</span>
                                    </label>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Spotlight</label>
                                    <input type="text" :value="generatedData.spotlight_university_name" readonly class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white text-sm">
                                </div>
                                
                                {{-- Metadata (read-only) --}}
                                {{-- Sub-Specializations (if any) --}}
                                <template x-if="generatedData.subject_sub_specializations && Object.keys(generatedData.subject_sub_specializations).length > 0">
                                    <div class="md:col-span-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Sub-Specializations (Auto-Selected)</h4>
                                        <div class="space-y-2">
                                            <template x-for="(specs, subject) in generatedData.subject_sub_specializations" :key="subject">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400 min-w-[120px]" x-text="subject.replace(/_/g, ' ')"></span>
                                                    <template x-for="spec in specs" :key="spec">
                                                        <span class="px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded" x-text="spec.replace(/_/g, ' ')"></span>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                
                                <div class="md:col-span-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">System Metadata</h4>
                                    <div class="flex flex-wrap gap-3 text-xs">
                                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">Status: <strong>active</strong></span>
                                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">Consent: <strong>consent_given</strong></span>
                                        <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded">Source: <strong>ai_generated_voter</strong></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button 
                                @click="generateProfile()"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Generate Again
                            </button>
                            <button 
                                @click="step = 4"
                                class="inline-flex items-center px-6 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors"
                            >
                                Review & Save
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Step 4: Save --}}
                <div x-show="step === 4" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Review & Save</h3>
                        <button @click="step = 3" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Back to Edit
                        </button>
                    </div>

                    {{-- Summary --}}
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6 mb-6">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Name:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.given_name + ' ' + generatedData?.family_name"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Gender:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.gender"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">University:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.university_name"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Country:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="selectedCountryName"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Vote Type:</span>
                                <span class="ml-2 font-medium" 
                                    :class="generatedData?.vote_type === 'international' ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'"
                                    x-text="generatedData?.vote_type === 'international' ? 'International (85%)' : 'Domestic (15%)'"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Years:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.years_in_academia"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Job Classification:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.job_classification"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Job Title:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.job_title"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Department:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.department"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Subject 1:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.specific_subject_1"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Subject 2:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.specific_subject_2 || '-'"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Education Focus:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.education_level_focus"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Regional Knowledge:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.regional_knowledge_main"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Research:</span>
                                <span class="ml-2 font-medium" :class="generatedData?.research ? 'text-green-600' : 'text-gray-400'" x-text="generatedData?.research ? 'Yes' : 'No'"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Teaching:</span>
                                <span class="ml-2 font-medium" :class="generatedData?.teaching ? 'text-green-600' : 'text-gray-400'" x-text="generatedData?.teaching ? 'Yes' : 'No'"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Target Spotlight:</span>
                                <span class="ml-2 font-medium text-purple-600 dark:text-purple-400" x-text="generatedData?.spotlight_university_name"></span>
                            </div>
                            <div class="md:col-span-2">
                                <span class="text-gray-500 dark:text-gray-400">Broad Categories:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="Array.isArray(generatedData?.broad_subject_categories) ? generatedData.broad_subject_categories.join(', ') : '-'"></span>
                            </div>
                            <template x-if="generatedData?.subject_sub_specializations && Object.keys(generatedData.subject_sub_specializations).length > 0">
                                <div class="md:col-span-3">
                                    <span class="text-gray-500 dark:text-gray-400">Sub-Specializations:</span>
                                    <span class="ml-2 font-medium text-blue-600 dark:text-blue-400" 
                                        x-text="Object.entries(generatedData.subject_sub_specializations).map(([subj, specs]) => specs.map(s => s.replace(/_/g, ' ')).join(', ')).join('; ')"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Error Message --}}
                    <template x-if="saveError">
                        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                            <p class="text-sm text-red-700 dark:text-red-300" x-text="saveError"></p>
                        </div>
                    </template>

                    {{-- Save Button --}}
                    <div x-show="!saveSuccess" class="flex justify-end">
                        <button 
                            @click="saveAcademic()"
                            :disabled="isSaving"
                            class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 rounded-lg transition-colors"
                        >
                            <template x-if="isSaving">
                                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <template x-if="!isSaving">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </template>
                            <span x-text="isSaving ? 'Saving...' : 'Save Academic'"></span>
                        </button>
                    </div>

                    {{-- Success Options --}}
                    <div x-show="saveSuccess" class="text-center py-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/30 mb-4">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Academic Saved Successfully!</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4" x-text="saveSuccessMessage"></p>
                        
                        {{-- View/Edit Profile Link --}}
                        <div class="mb-6">
                            <a 
                                :href="'/academics/' + savedAcademicId + '/edit'"
                                target="_blank"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                View/Edit Profile
                            </a>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                            <button 
                                @click="generateAnother(true)"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition-colors"
                            >
                                Generate Another (Same Uni)
                            </button>
                            <button 
                                @click="generateAnother(false)"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                            >
                                Change University
                            </button>
                            <a 
                                href="{{ route('qs-surveys.plan.generate-academics', $qsSurvey) }}"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                            >
                                Done
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Spotlights Info --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Active Spotlights</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($spotlights as $spotlight)
                        <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
                            <div class="font-medium text-gray-900 dark:text-white">{{ $spotlight->university->name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $spotlight->university->country }} • {{ $spotlight->university->subjects->count() }} subjects</div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function generateAcademics() {
    return {
        step: 1,
        selectedCountryId: null,
        selectedCountryCode: null,
        selectedCountryName: null,
        selectedVoteType: null,
        selectedUniversity: null,
        universitySearch: '',
        universities: [],
        isGenerating: false,
        generatedData: null,
        selectedModel: '{{ $defaultModel }}',
        isSaving: false,
        saveError: null,
        saveSuccess: false,
        saveSuccessMessage: '',
        savedAcademicId: null,

        get filteredUniversities() {
            if (!this.universitySearch) return this.universities;
            const search = this.universitySearch.toLowerCase();
            return this.universities.filter(u => 
                u.name.toLowerCase().includes(search) || 
                (u.city && u.city.toLowerCase().includes(search))
            );
        },

        selectCountry(id, code, name, voteType) {
            this.selectedCountryId = id;
            this.selectedCountryCode = code;
            this.selectedCountryName = name;
            this.selectedVoteType = voteType;
            this.loadUniversities();
            this.step = 2;
        },

        async loadUniversities() {
            const planUniversities = @json($planUniversitiesData);
            this.universities = planUniversities.filter(u => u.country === this.selectedCountryCode);
        },

        selectUniversity(uni) {
            this.selectedUniversity = uni;
            this.generatedData = null;
            this.step = 3;
        },

        async generateProfile() {
            this.isGenerating = true;
            this.generatedData = null;
            this.saveError = null;

            try {
                const response = await fetch('{{ route('qs-surveys.plan.generate-academics.generate', $qsSurvey) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_id: this.selectedUniversity.id,
                        model_id: this.selectedModel,
                    }),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    const text = await response.text();
                    alert('Generation failed: Server returned invalid response. Status: ' + response.status);
                    console.error('Generation failed - invalid JSON:', text);
                    this.isGenerating = false;
                    return;
                }

                if (response.ok && data.success) {
                    this.generatedData = data.data;
                } else {
                    const errorMsg = data.error || data.message || (typeof data === 'string' ? data : JSON.stringify(data));
                    alert('Generation failed: ' + errorMsg);
                    console.error('Generation failed:', data);
                }
            } catch (error) {
                console.error('Generation error:', error);
                alert('Generation failed: ' + error.message);
            } finally {
                this.isGenerating = false;
            }
        },

        async saveAcademic() {
            this.isSaving = true;
            this.saveError = null;

            try {
                const response = await fetch('{{ route('qs-surveys.plan.generate-academics.store', $qsSurvey) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_id: this.generatedData.university_id,
                        given_name: this.generatedData.given_name,
                        family_name: this.generatedData.family_name,
                        gender: this.generatedData.gender,
                        country: this.generatedData.country,
                        job_classification: this.generatedData.job_classification,
                        job_title: this.generatedData.job_title,
                        department: this.generatedData.department,
                        years_in_academia: parseInt(this.generatedData.years_in_academia),
                        regional_knowledge_main: this.generatedData.regional_knowledge_main,
                        broad_subject_categories: this.generatedData.broad_subject_categories,
                        specific_subject_1: this.generatedData.specific_subject_1,
                        specific_subject_2: this.generatedData.specific_subject_2,
                        spotlight_id: this.generatedData.spotlight_id,
                        research: !!this.generatedData.research,
                        teaching: !!this.generatedData.teaching,
                        education_level_focus: this.generatedData.education_level_focus,
                        subject_sub_specializations: this.generatedData.subject_sub_specializations || {},
                    }),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    this.saveError = 'Server error (status ' + response.status + '). Please try again.';
                    console.error('Save failed - invalid JSON response');
                    return;
                }

                if (data.success) {
                    this.saveSuccess = true;
                    this.saveSuccessMessage = data.message;
                    this.savedAcademicId = data.academic_id;
                } else {
                    this.saveError = data.error || 'Save failed';
                }
            } catch (error) {
                console.error('Save error:', error);
                this.saveError = 'Save failed: ' + error.message;
            } finally {
                this.isSaving = false;
            }
        },

        generateAnother(sameUniversity) {
            this.saveSuccess = false;
            this.saveSuccessMessage = '';
            this.saveError = null;
            this.generatedData = null;

            if (sameUniversity) {
                this.step = 3;
            } else {
                this.selectedUniversity = null;
                this.step = 2;
            }
        }
    };
}
</script>
@endsection
