@extends('layouts.app')

@section('title', 'Bulk AI Lookup - Universities')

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
        'website_url' => $u->website_url,
    ];
})->values();
$defaultModelId = !empty($aiModels) ? ($aiModels[0]['id'] ?? '') : '';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="bulkAiLookup()">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Bulk AI Lookup</h1>
                    <x-ai-prompt-badge promptKey="university_lookup" />
                </div>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Select universities and fetch missing data using AI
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
                    <div :class="phase === 'selection' ? 'bg-blue-600 text-white' : (phase === 'processing' || phase === 'review') ? 'bg-green-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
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
                    <span class="ml-2 text-sm font-medium" :class="phase === 'selection' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400'">Select</span>
                </div>
                
                <div class="w-16 h-1 mx-2" :class="phase !== 'selection' ? 'bg-green-600' : 'bg-gray-300 dark:bg-gray-600'"></div>
                
                <!-- Phase 2: Processing -->
                <div class="flex items-center">
                    <div :class="phase === 'processing' ? 'bg-blue-600 text-white' : phase === 'review' ? 'bg-green-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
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
                    <span class="ml-2 text-sm font-medium" :class="phase === 'processing' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400'">Process</span>
                </div>
                
                <div class="w-16 h-1 mx-2" :class="phase === 'review' ? 'bg-green-600' : 'bg-gray-300 dark:bg-gray-600'"></div>
                
                <!-- Phase 3: Review -->
                <div class="flex items-center">
                    <div :class="phase === 'review' ? 'bg-blue-600 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400'"
                         class="w-10 h-10 rounded-full flex items-center justify-center font-semibold transition-colors">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium" :class="phase === 'review' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400'">Review & Save</span>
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
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <!-- Country Filter -->
                    <div class="w-48">
                        <select x-model="countryFilter" 
                                @change="filterUniversities()"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <?php $countryLabel = $countriesMap[$country] ?? $country; ?>
                                <option value="{{ $country }}">{{ $countryLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Completeness Filter -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Completeness:</span>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="minimal" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">Minimal</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="basic" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">Basic</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="partial" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400">Partial</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" x-model="completenessFilter" value="complete" @change="filterUniversities()" class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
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
                                class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                            Select All Visible
                        </button>
                        <button @click="clearSelection()" 
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 font-medium">
                            Clear Selection
                        </button>
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <span x-text="selectedIds.length" class="font-semibold text-blue-600 dark:text-blue-400"></span> selected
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
                                    class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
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
                                :class="selectedIds.length === 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'"
                                class="px-4 py-2 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Run AI Lookup on <span x-text="selectedIds.length" class="mx-1"></span> Selected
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
                                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">City</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Completeness</th>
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
                                           class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-4 py-3">
                                    <a :href="`/universities/${university.id}/edit`" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer" x-text="university.name"></a>
                                    <div class="text-xs text-gray-500 dark:text-gray-400" x-text="university.website_url" x-show="university.website_url"></div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300" x-text="university.country_name"></td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300" x-text="university.city || '-'"></td>
                                <td class="px-4 py-3">
                                    <span x-show="university.data_completeness === 'minimal'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">Minimal</span>
                                    <span x-show="university.data_completeness === 'basic'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">Basic</span>
                                    <span x-show="university.data_completeness === 'partial'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400">Partial</span>
                                    <span x-show="university.data_completeness === 'complete'" class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">Complete</span>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredUniversities.length === 0">
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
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
                    <div class="text-4xl font-bold text-blue-600 dark:text-blue-400 mb-2">
                        <span x-text="processedCount"></span> / <span x-text="totalToProcess"></span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">Universities processed</p>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-6">
                    <div class="bg-blue-600 h-4 rounded-full transition-all duration-300" 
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
                            <p class="text-xs text-gray-500 dark:text-gray-400">Successful</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-red-600 dark:text-red-400" x-text="failedResults.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Failed</p>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-blue-600 dark:text-blue-400" x-text="approvedIds.length"></div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Approved</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <button @click="approveAll()" 
                                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                            Approve All Successful
                        </button>
                        <button @click="saveApproved()" 
                                :disabled="approvedIds.length === 0 || saving"
                                :class="approvedIds.length === 0 || saving ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700'"
                                class="px-4 py-2 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                            <svg x-show="saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Save <span x-text="approvedIds.length" class="mx-1"></span> Approved
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Results Table -->
            <div class="overflow-x-auto max-h-[500px] overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">Approve</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Fields Retrieved</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">Details</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="result in results" :key="result.university_id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3">
                                    <input type="checkbox" 
                                           :disabled="!result.success"
                                           :checked="approvedIds.includes(result.university_id)"
                                           @change="toggleApproval(result.university_id)"
                                           class="rounded border-gray-300 dark:border-gray-600 text-green-600 focus:ring-green-500 disabled:opacity-50">
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="result.university_name"></div>
                                </td>
                                <td class="px-4 py-3">
                                    <span x-show="result.success" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Success
                                    </span>
                                    <span x-show="!result.success" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span x-text="result.message"></span>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div x-show="result.success && result.data" class="text-sm text-gray-600 dark:text-gray-400">
                                        <span x-text="Object.keys(result.data || {}).length"></span> fields
                                    </div>
                                    <div x-show="!result.success" class="text-sm text-gray-400">-</div>
                                </td>
                                <td class="px-4 py-3">
                                    <button x-show="result.success && result.data" 
                                            @click="openDetailModal(result)"
                                            class="px-3 py-1 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 rounded-lg transition-colors inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            
            <!-- Footer Actions -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <div class="flex items-center justify-between">
                    <button @click="startOver()" 
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                        Start Over
                    </button>
                    
                    <div x-show="saveMessage" 
                         :class="saveSuccess ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'"
                         class="text-sm font-medium" x-text="saveMessage"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Details Modal -->
    <div x-show="modalResult" 
         x-cloak 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" 
         @keydown.escape.window="closeDetailModal()">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50" @click="closeDetailModal()"></div>
        
        <!-- Modal Content -->
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-show="modalResult"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full max-h-[85vh] overflow-hidden">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white" x-text="modalResult?.university_name"></h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">AI Retrieved Data</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- Approve checkbox in modal -->
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       :checked="modalResult && approvedIds.includes(modalResult.university_id)"
                                       @change="modalResult && toggleApproval(modalResult.university_id)"
                                       class="rounded border-gray-300 dark:border-gray-600 text-green-600 focus:ring-green-500">
                                <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Approve</span>
                            </label>
                            <button @click="closeDetailModal()" 
                                    class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Body -->
                <div class="px-6 py-4 overflow-y-auto max-h-[60vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="(value, key) in (modalResult?.data || {})" :key="key">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1" x-text="formatFieldName(key)"></label>
                                <p class="text-sm font-medium text-gray-900 dark:text-white break-words" x-text="value || '-'"></p>
                            </div>
                        </template>
                    </div>
                    
                    <template x-if="modalResult?.data && Object.keys(modalResult.data).length === 0">
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            No data retrieved for this university.
                        </div>
                    </template>
                </div>
                
                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <button @click="navigateModal(-1)" 
                                    :disabled="!canNavigatePrev"
                                    :class="canNavigatePrev ? 'text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' : 'text-gray-400 dark:text-gray-600 cursor-not-allowed'"
                                    class="px-3 py-1.5 text-sm font-medium bg-gray-100 dark:bg-gray-700 rounded-lg transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                Previous
                            </button>
                            <button @click="navigateModal(1)" 
                                    :disabled="!canNavigateNext"
                                    :class="canNavigateNext ? 'text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' : 'text-gray-400 dark:text-gray-600 cursor-not-allowed'"
                                    class="px-3 py-1.5 text-sm font-medium bg-gray-100 dark:bg-gray-700 rounded-lg transition-colors inline-flex items-center">
                                Next
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <span class="text-sm text-gray-500 dark:text-gray-400 ml-2" x-text="modalPositionText"></span>
                        </div>
                        <button @click="closeDetailModal()" 
                                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function bulkAiLookup() {
    return {
        // Data
        universities: @json($universitiesJson),
        
        // Phase state
        phase: 'selection',
        
        // Selection phase
        searchQuery: '',
        countryFilter: '',
        completenessFilter: ['minimal', 'basic'],
        selectedIds: [],
        selectedModel: @json($defaultModelId),
        
        // Processing phase
        processedCount: 0,
        totalToProcess: 0,
        currentUniversityName: '',
        successCount: 0,
        failedCount: 0,
        cancelled: false,
        
        // Review phase
        results: [],
        approvedIds: [],
        modalResult: null,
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
            return this.results.filter(r => r.success);
        },
        
        get failedResults() {
            return this.results.filter(r => !r.success);
        },
        
        get currentModalIndex() {
            if (!this.modalResult) return -1;
            return this.successfulResults.findIndex(r => r.university_id === this.modalResult.university_id);
        },
        
        get canNavigatePrev() {
            return this.currentModalIndex > 0;
        },
        
        get canNavigateNext() {
            return this.currentModalIndex < this.successfulResults.length - 1;
        },
        
        get modalPositionText() {
            if (this.currentModalIndex === -1) return '';
            return `${this.currentModalIndex + 1} of ${this.successfulResults.length}`;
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
                // Deselect all visible
                this.filteredUniversities.forEach(u => {
                    const index = this.selectedIds.indexOf(u.id);
                    if (index !== -1) {
                        this.selectedIds.splice(index, 1);
                    }
                });
            } else {
                // Select all visible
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
            this.results = [];
            this.cancelled = false;
            
            // Process one at a time via individual AJAX calls for real-time updates
            for (const id of this.selectedIds) {
                if (this.cancelled) break;
                
                const university = this.universities.find(u => u.id === id);
                this.currentUniversityName = university ? university.name : 'Unknown';
                
                try {
                    const response = await fetch('{{ route('universities.bulk-ai-lookup.process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            university_ids: [id],
                            model_id: this.selectedModel,
                        }),
                    });
                    
                    const data = await response.json();
                    
                    if (data.success && data.results && data.results.length > 0) {
                        const result = data.results[0];
                        this.results.push(result);
                        
                        if (result.success) {
                            this.successCount++;
                        } else {
                            this.failedCount++;
                        }
                    } else {
                        this.results.push({
                            university_id: id,
                            university_name: university ? university.name : 'Unknown',
                            success: false,
                            message: data.message || 'Request failed',
                            data: null,
                        });
                        this.failedCount++;
                    }
                } catch (error) {
                    this.results.push({
                        university_id: id,
                        university_name: university ? university.name : 'Unknown',
                        success: false,
                        message: 'Network error',
                        data: null,
                    });
                    this.failedCount++;
                }
                
                this.processedCount++;
            }
            
            this.phase = 'review';
            this.approvedIds = this.successfulResults.map(r => r.university_id);
        },
        
        cancelProcessing() {
            this.cancelled = true;
        },
        
        toggleApproval(id) {
            const index = this.approvedIds.indexOf(id);
            if (index === -1) {
                this.approvedIds.push(id);
            } else {
                this.approvedIds.splice(index, 1);
            }
        },
        
        approveAll() {
            this.approvedIds = this.successfulResults.map(r => r.university_id);
        },
        
        async saveApproved() {
            if (this.approvedIds.length === 0 || this.saving) return;
            
            this.saving = true;
            this.saveMessage = '';
            
            const resultsToSave = this.results
                .filter(r => this.approvedIds.includes(r.university_id) && r.success && r.data)
                .map(r => ({
                    university_id: r.university_id,
                    data: r.data,
                }));
            
            try {
                const response = await fetch('{{ route('universities.bulk-ai-lookup.save') }}', {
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
                    
                    // Redirect after short delay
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
            this.approvedIds = [];
            this.modalResult = null;
            this.saveMessage = '';
        },
        
        formatFieldName(key) {
            return key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        },
        
        openDetailModal(result) {
            this.modalResult = result;
            document.body.style.overflow = 'hidden';
        },
        
        closeDetailModal() {
            this.modalResult = null;
            document.body.style.overflow = '';
        },
        
        navigateModal(direction) {
            const newIndex = this.currentModalIndex + direction;
            if (newIndex >= 0 && newIndex < this.successfulResults.length) {
                this.modalResult = this.successfulResults[newIndex];
            }
        },
    };
}
</script>
@endsection
