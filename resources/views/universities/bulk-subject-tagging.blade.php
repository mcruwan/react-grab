@extends('layouts.app')

@section('title', 'Bulk Subject Tagging - Universities')

@section('content')
<?php
$countriesMap = academic_options('countries');
$universitiesJson = $universities->map(function($u) use ($countriesMap) {
    $countryName = $countriesMap[$u->country] ?? $u->country;
    return [
        'id' => $u->id,
        'name' => $u->name,
        'country' => $u->country,
        'country_name' => $countryName,
        'city' => $u->city,
        'data_completeness' => $u->data_completeness,
        'subjects_count' => $u->subjects_count ?? 0,
    ];
})->values();
$defaultModelId = !empty($aiModels) ? ($aiModels[0]['id'] ?? '') : '';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="bulkSubjectTagging()">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Bulk Subject Tagging</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Select universities and suggest subject tags using AI
                </p>
            </div>
            <a href="{{ route('universities.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Universities
            </a>
        </div>
    </div>

    <!-- Phase Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-center">
            <div class="flex items-center">
                <!-- Phase 1: Selection -->
                <div class="flex items-center">
                    <div :class="phase === 'selection' ? 'bg-teal-600 text-white' : (phase === 'processing' || phase === 'review') ? 'bg-green-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
                         class="w-10 h-10 rounded-full flex items-center justify-center font-semibold transition-colors">
                        <template x-if="phase === 'selection'">
                            <span>1</span>
                        </template>
                        <template x-if="phase !== 'selection'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </template>
                    </div>
                    <span class="ml-2 text-sm font-medium" :class="phase === 'selection' ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400'">Select</span>
                </div>
                
                <div class="w-16 h-1 mx-2" :class="phase !== 'selection' ? 'bg-green-600' : 'bg-gray-300 dark:bg-gray-600'"></div>
                
                <!-- Phase 2: Processing -->
                <div class="flex items-center">
                    <div :class="phase === 'processing' ? 'bg-teal-600 text-white' : phase === 'review' ? 'bg-green-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
                         class="w-10 h-10 rounded-full flex items-center justify-center font-semibold transition-colors">
                        <template x-if="phase === 'review'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </template>
                        <template x-if="phase !== 'review'">
                            <span>2</span>
                        </template>
                    </div>
                    <span class="ml-2 text-sm font-medium" :class="phase === 'processing' ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400'">Process</span>
                </div>
                
                <div class="w-16 h-1 mx-2" :class="phase === 'review' ? 'bg-green-600' : 'bg-gray-300 dark:bg-gray-600'"></div>
                
                <!-- Phase 3: Review -->
                <div class="flex items-center">
                    <div :class="phase === 'review' ? 'bg-teal-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
                         class="w-10 h-10 rounded-full flex items-center justify-center font-semibold transition-colors">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium" :class="phase === 'review' ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400'">Review & Save</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Phase 1: Selection -->
    <div x-show="phase === 'selection'" x-transition>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
            <!-- Filters -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Search -->
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" 
                               x-model="searchQuery"
                               @input.debounce.300ms="filterUniversities()"
                               placeholder="Search universities..."
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:focus:ring-teal-400 focus:border-teal-500 dark:focus:border-teal-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <!-- Country Filter -->
                    <div class="w-48">
                        <select x-model="countryFilter" 
                                @change="filterUniversities()"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:focus:ring-teal-400 focus:border-teal-500 dark:focus:border-teal-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <?php $countryLabel = $countriesMap[$country] ?? $country; ?>
                                <option value="{{ $country }}">{{ $countryLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Tagged Status Filter -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Status:</span>
                        <select x-model="taggedStatusFilter" 
                                @change="filterUniversities()"
                                class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:focus:ring-teal-400 focus:border-teal-500 dark:focus:border-teal-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                            <option value="all">All</option>
                            <option value="untagged">Untagged Only</option>
                            <option value="tagged">Tagged Only</option>
                        </select>
                    </div>
                    
                    <!-- Completeness Filter -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Completeness:</span>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="minimal" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">Minimal</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="basic" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">Basic</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="partial" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400">Partial</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="complete" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">Complete</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Selection Controls -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button @click="selectAllVisible()" 
                                class="text-sm text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 font-medium">
                            Select All Visible
                        </button>
                        <button @click="clearSelection()" 
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 font-medium">
                            Clear Selection
                        </button>
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <span x-text="selectedIds.length" class="font-semibold text-teal-600 dark:text-teal-400"></span> selected
                            <span x-show="selectedIds.length > 50" class="text-amber-600 dark:text-amber-400 ml-2">
                                (Warning: More than 50 selected - this may take a while)
                            </span>
                        </span>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <!-- Model Selector -->
                        <div class="flex items-center gap-2">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">AI Model:</label>
                            <select x-model="selectedModel" 
                                    class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:focus:ring-teal-400 focus:border-teal-500 dark:focus:border-teal-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                                @forelse($aiModels as $index => $model)
                                    <option value="{{ $model['id'] }}" {{ $index === 0 ? 'selected' : '' }}>
                                        {{ $model['name'] ?? $model['id'] }}
                                    </option>
                                @empty
                                    <option value="" disabled>No AI models configured</option>
                                @endforelse
                            </select>
                        </div>
                        
                        <button @click="startProcessing()" 
                                :disabled="selectedIds.length === 0"
                                :class="selectedIds.length === 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-teal-600 hover:bg-teal-700'"
                                class="px-4 py-2 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Suggest Subjects for <span x-text="selectedIds.length" class="mx-1"></span> Selected
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Universities Table -->
            <div class="overflow-x-auto max-h-[500px] overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                                <input type="checkbox" 
                                       @click="toggleAllVisible()"
                                       :checked="allVisibleSelected"
                                       :indeterminate="someVisibleSelected && !allVisibleSelected"
                                       class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Completeness</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Current Subjects</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tagged Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="university in filteredUniversities" :key="university.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3">
                                    <input type="checkbox" 
                                           :value="university.id"
                                           :checked="selectedIds.includes(university.id)"
                                           @change="toggleSelection(university.id)"
                                           class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                                </td>
                                <td class="px-4 py-3">
                                    <a :href="`/universities/${university.id}/edit`" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer" x-text="university.name"></a>
                                    <div class="text-xs text-gray-500 dark:text-gray-400" x-text="university.city || ''"></div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300" x-text="university.country_name"></td>
                                <td class="px-4 py-3">
                                    <span x-show="university.data_completeness === 'minimal'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">Minimal</span>
                                    <span x-show="university.data_completeness === 'basic'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">Basic</span>
                                    <span x-show="university.data_completeness === 'partial'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400">Partial</span>
                                    <span x-show="university.data_completeness === 'complete'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">Complete</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                                    <span x-text="university.subjects_count || 0"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span x-show="university.subjects_count > 0" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">Tagged</span>
                                    <span x-show="!university.subjects_count || university.subjects_count === 0" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">Untagged</span>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredUniversities.length === 0">
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                No universities found matching your filters
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Showing <span x-text="filteredUniversities.length" class="font-medium"></span> universities
                </p>
            </div>
        </div>
    </div>

    <!-- Phase 2: Processing -->
    <div x-show="phase === 'processing'" x-transition>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-8">
            <div class="max-w-xl mx-auto text-center">
                <!-- Progress -->
                <div class="mb-6">
                    <div class="text-4xl font-bold text-teal-600 dark:text-teal-400 mb-2">
                        <span x-text="processedCount"></span> / <span x-text="totalToProcess"></span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">Universities processed</p>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-6">
                    <div class="bg-teal-600 h-4 rounded-full transition-all duration-300" 
                         :style="'width: ' + progressPercent + '%'"></div>
                </div>
                
                <!-- Current Status -->
                <div class="mb-8">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Currently processing:</p>
                    <p class="text-lg font-medium text-gray-900 dark:text-white" x-text="currentUniversityName || 'Starting...'"></p>
                </div>
                
                <!-- Stats -->
                <div class="flex justify-center gap-8 mb-8">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400" x-text="successCount"></div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Successful</p>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400" x-text="failedCount"></div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Failed</p>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400" x-text="noSuggestionsCount"></div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">No Suggestions</p>
                    </div>
                </div>
                
                <!-- Cancel Button -->
                <button @click="cancelProcessing()" 
                        class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
                    Cancel Processing
                </button>
            </div>
        </div>
    </div>

    <!-- Phase 3: Review -->
    <div x-show="phase === 'review'" x-transition>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
            <!-- Summary -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-900 dark:text-white" x-text="results.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-green-600 dark:text-green-400" x-text="successfulResults.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">With Suggestions</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-amber-600 dark:text-amber-400" x-text="noSuggestionResults.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">No Suggestions</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-red-600 dark:text-red-400" x-text="failedResults.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Failed</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-teal-600 dark:text-teal-400" x-text="totalApprovedSubjects"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Approved Subjects</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <button @click="approveAllSubjects()" 
                                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                            Approve All Suggestions
                        </button>
                        <button @click="saveApproved()" 
                                :disabled="totalApprovedSubjects === 0 || saving"
                                :class="totalApprovedSubjects === 0 || saving ? 'bg-gray-400 cursor-not-allowed' : 'bg-teal-600 hover:bg-teal-700'"
                                class="px-4 py-2 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                            <svg x-show="saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Save Approved Tags
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Results List -->
            <div class="max-h-[600px] overflow-y-auto divide-y divide-gray-200 dark:divide-gray-700">
                <template x-for="result in results" :key="result.university_id">
                    <div class="p-4" :class="result.success && result.suggestions.length > 0 ? '' : 'bg-gray-50 dark:bg-gray-700/30'">
                        <!-- University Header -->
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white" x-text="result.university_name"></h3>
                                <span x-show="result.current_subjects_count > 0" class="text-xs px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">
                                    <span x-text="result.current_subjects_count"></span> existing
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <!-- Status Badge -->
                                <span x-show="result.success && result.suggestions.length > 0" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                    <span x-text="result.suggestions.length"></span> suggestions
                                </span>
                                <span x-show="result.success && result.suggestions.length === 0" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                                    No suggestions
                                </span>
                                <span x-show="!result.success" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                                    <span x-text="result.message"></span>
                                </span>
                                
                                <!-- Per-university actions -->
                                <template x-if="result.success && result.suggestions.length > 0">
                                    <div class="flex items-center gap-2 ml-2">
                                        <button @click="selectAllForUniversity(result.university_id)" 
                                                class="text-xs text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300">
                                            Select All
                                        </button>
                                        <span class="text-gray-300 dark:text-gray-600">|</span>
                                        <button @click="deselectAllForUniversity(result.university_id)" 
                                                class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                            Deselect All
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <!-- Subject Suggestions -->
                        <template x-if="result.success && result.suggestions.length > 0">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="suggestion in result.suggestions" :key="result.university_id + '_' + suggestion.subject_id">
                                    <label class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium cursor-pointer transition-colors"
                                           :class="isSubjectApproved(result.university_id, suggestion.subject_id) 
                                               ? 'bg-purple-600 text-white' 
                                               : 'bg-purple-100 dark:bg-purple-800/50 text-purple-800 dark:text-purple-200 hover:bg-purple-200 dark:hover:bg-purple-700/50'">
                                        <input type="checkbox" 
                                               :checked="isSubjectApproved(result.university_id, suggestion.subject_id)"
                                               @change="toggleSubjectApproval(result.university_id, suggestion)"
                                               class="sr-only">
                                        <span x-text="suggestion.name"></span>
                                        <span class="ml-1.5 text-xs opacity-75" x-text="'(' + Math.round(suggestion.confidence * 100) + '%)'"></span>
                                        <!-- Strength indicator -->
                                        <span class="ml-1.5 w-2 h-2 rounded-full"
                                              :class="{
                                                  'bg-green-400': suggestion.strength === 'strong',
                                                  'bg-yellow-400': suggestion.strength === 'moderate',
                                                  'bg-gray-400': suggestion.strength === 'weak'
                                              }"></span>
                                    </label>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
                
                <template x-if="results.length === 0">
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        No results to display.
                    </div>
                </template>
            </div>
            
            <!-- Footer Actions -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <div class="flex items-center justify-between">
                    <button @click="startOver()" 
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                        Start Over
                    </button>
                    
                    <div class="flex items-center gap-4">
                        <!-- Strength Legend -->
                        <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                            <span class="inline-flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-green-400"></span> Strong
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-yellow-400"></span> Moderate
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span> Weak
                            </span>
                        </div>
                        
                        <div x-show="saveMessage" 
                             :class="saveSuccess ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'"
                             class="text-sm font-medium" x-text="saveMessage"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function bulkSubjectTagging() {
    return {
        // Data
        universities: @json($universitiesJson),
        
        // Phase state
        phase: 'selection',
        
        // Selection phase
        searchQuery: '',
        countryFilter: '',
        taggedStatusFilter: 'untagged',
        completenessFilter: [],
        selectedIds: [],
        selectedModel: @json($defaultModelId),
        
        // Processing phase
        processedCount: 0,
        totalToProcess: 0,
        currentUniversityName: '',
        successCount: 0,
        failedCount: 0,
        noSuggestionsCount: 0,
        cancelled: false,
        
        // Review phase
        results: [],
        approvedSubjects: {}, // { university_id: [{ subject_id, name, strength, confidence }, ...] }
        saving: false,
        saveMessage: '',
        saveSuccess: false,
        
        // Computed
        get filteredUniversities() {
            return this.universities.filter(u => {
                // Search filter
                if (this.searchQuery && !u.name.toLowerCase().includes(this.searchQuery.toLowerCase())) {
                    return false;
                }
                // Country filter
                if (this.countryFilter && u.country !== this.countryFilter) {
                    return false;
                }
                // Tagged status filter
                if (this.taggedStatusFilter === 'tagged' && (!u.subjects_count || u.subjects_count === 0)) {
                    return false;
                }
                if (this.taggedStatusFilter === 'untagged' && u.subjects_count > 0) {
                    return false;
                }
                // Completeness filter
                if (this.completenessFilter.length > 0 && !this.completenessFilter.includes(u.data_completeness)) {
                    return false;
                }
                return true;
            });
        },
        
        get allVisibleSelected() {
            if (this.filteredUniversities.length === 0) return false;
            return this.filteredUniversities.every(u => this.selectedIds.includes(u.id));
        },
        
        get someVisibleSelected() {
            return this.filteredUniversities.some(u => this.selectedIds.includes(u.id));
        },
        
        get progressPercent() {
            if (this.totalToProcess === 0) return 0;
            return Math.round((this.processedCount / this.totalToProcess) * 100);
        },
        
        get successfulResults() {
            return this.results.filter(r => r.success && r.suggestions && r.suggestions.length > 0);
        },
        
        get noSuggestionResults() {
            return this.results.filter(r => r.success && (!r.suggestions || r.suggestions.length === 0));
        },
        
        get failedResults() {
            return this.results.filter(r => !r.success);
        },
        
        get totalApprovedSubjects() {
            let count = 0;
            for (const universityId in this.approvedSubjects) {
                count += this.approvedSubjects[universityId].length;
            }
            return count;
        },
        
        // Methods
        filterUniversities() {
            // Already reactive via getters
        },
        
        toggleSelection(id) {
            const index = this.selectedIds.indexOf(id);
            if (index === -1) {
                this.selectedIds.push(id);
            } else {
                this.selectedIds.splice(index, 1);
            }
        },
        
        selectAllVisible() {
            this.filteredUniversities.forEach(u => {
                if (!this.selectedIds.includes(u.id)) {
                    this.selectedIds.push(u.id);
                }
            });
        },
        
        clearSelection() {
            this.selectedIds = [];
        },
        
        toggleAllVisible() {
            if (this.allVisibleSelected) {
                this.filteredUniversities.forEach(u => {
                    const index = this.selectedIds.indexOf(u.id);
                    if (index !== -1) {
                        this.selectedIds.splice(index, 1);
                    }
                });
            } else {
                this.selectAllVisible();
            }
        },
        
        async startProcessing() {
            if (this.selectedIds.length === 0) return;
            
            this.phase = 'processing';
            this.processedCount = 0;
            this.totalToProcess = this.selectedIds.length;
            this.successCount = 0;
            this.failedCount = 0;
            this.noSuggestionsCount = 0;
            this.results = [];
            this.approvedSubjects = {};
            this.cancelled = false;
            
            for (const id of this.selectedIds) {
                if (this.cancelled) break;
                
                const university = this.universities.find(u => u.id === id);
                this.currentUniversityName = university ? university.name : 'Unknown';
                
                try {
                    const response = await fetch('{{ route('universities.bulk-subject-tagging.process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            university_id: id,
                            model_id: this.selectedModel,
                        }),
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        this.results.push({
                            university_id: data.university_id,
                            university_name: data.university_name,
                            success: true,
                            suggestions: data.suggestions || [],
                            current_subjects_count: data.current_subjects_count || 0,
                            message: data.message,
                        });
                        
                        if (data.suggestions && data.suggestions.length > 0) {
                            this.successCount++;
                            // Auto-approve all suggestions initially
                            this.approvedSubjects[data.university_id] = data.suggestions.map(s => ({
                                subject_id: s.subject_id,
                                name: s.name,
                                strength: s.strength,
                                confidence: s.confidence,
                            }));
                        } else {
                            this.noSuggestionsCount++;
                        }
                    } else {
                        this.results.push({
                            university_id: id,
                            university_name: university ? university.name : 'Unknown',
                            success: false,
                            suggestions: [],
                            current_subjects_count: 0,
                            message: data.message || 'Request failed',
                        });
                        this.failedCount++;
                    }
                } catch (error) {
                    this.results.push({
                        university_id: id,
                        university_name: university ? university.name : 'Unknown',
                        success: false,
                        suggestions: [],
                        current_subjects_count: 0,
                        message: 'Network error',
                    });
                    this.failedCount++;
                }
                
                this.processedCount++;
            }
            
            this.phase = 'review';
        },
        
        cancelProcessing() {
            this.cancelled = true;
        },
        
        isSubjectApproved(universityId, subjectId) {
            const approved = this.approvedSubjects[universityId] || [];
            return approved.some(s => s.subject_id === subjectId);
        },
        
        toggleSubjectApproval(universityId, suggestion) {
            if (!this.approvedSubjects[universityId]) {
                this.approvedSubjects[universityId] = [];
            }
            
            const index = this.approvedSubjects[universityId].findIndex(s => s.subject_id === suggestion.subject_id);
            if (index === -1) {
                this.approvedSubjects[universityId].push({
                    subject_id: suggestion.subject_id,
                    name: suggestion.name,
                    strength: suggestion.strength,
                    confidence: suggestion.confidence,
                });
            } else {
                this.approvedSubjects[universityId].splice(index, 1);
            }
            
            // Clean up empty arrays
            if (this.approvedSubjects[universityId].length === 0) {
                delete this.approvedSubjects[universityId];
            }
        },
        
        selectAllForUniversity(universityId) {
            const result = this.results.find(r => r.university_id === universityId);
            if (!result || !result.suggestions) return;
            
            this.approvedSubjects[universityId] = result.suggestions.map(s => ({
                subject_id: s.subject_id,
                name: s.name,
                strength: s.strength,
                confidence: s.confidence,
            }));
        },
        
        deselectAllForUniversity(universityId) {
            delete this.approvedSubjects[universityId];
        },
        
        approveAllSubjects() {
            this.successfulResults.forEach(result => {
                this.approvedSubjects[result.university_id] = result.suggestions.map(s => ({
                    subject_id: s.subject_id,
                    name: s.name,
                    strength: s.strength,
                    confidence: s.confidence,
                }));
            });
        },
        
        async saveApproved() {
            if (this.totalApprovedSubjects === 0 || this.saving) return;
            
            this.saving = true;
            this.saveMessage = '';
            
            // Build results array for saving
            const resultsToSave = [];
            for (const universityId in this.approvedSubjects) {
                const subjects = this.approvedSubjects[universityId];
                if (subjects.length > 0) {
                    resultsToSave.push({
                        university_id: parseInt(universityId),
                        subjects: subjects.map(s => ({
                            subject_id: s.subject_id,
                            strength: s.strength,
                            confidence: s.confidence,
                        })),
                    });
                }
            }
            
            try {
                const response = await fetch('{{ route('universities.bulk-subject-tagging.save') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        results: resultsToSave,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.saveSuccess = true;
                    this.saveMessage = data.message;
                    
                    setTimeout(() => {
                        window.location.href = '{{ route('universities.index') }}';
                    }, 1500);
                } else {
                    this.saveSuccess = false;
                    this.saveMessage = data.message || 'Failed to save results';
                }
            } catch (error) {
                this.saveSuccess = false;
                this.saveMessage = 'Network error while saving';
            }
            
            this.saving = false;
        },
        
        startOver() {
            this.phase = 'selection';
            this.selectedIds = [];
            this.results = [];
            this.approvedSubjects = {};
            this.saveMessage = '';
        },
    };
}
</script>
@endsection
