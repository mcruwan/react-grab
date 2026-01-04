@extends('layouts.app')

@section('title', 'Employers Management')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4" x-data="{ 
    showFilters: false,
    showModal: false,
    loadingModal: false,
    employerData: null,
    
    openQuickView(employerId) {
        this.showModal = true;
        this.loadingModal = true;
        this.employerData = null;
        
        fetch(`/employers/${employerId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                this.employerData = data.employer;
                this.loadingModal = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loadingModal = false;
                alert('Failed to load employer details');
                this.showModal = false;
            });
    },
    
    closeModal() {
        this.showModal = false;
        this.employerData = null;
    }
}">
    @php
        // Count active filters per group
        $basicFiltersCount = 0;
        if($countryFilter !== 'all') $basicFiltersCount++;
        if($statusFilter !== 'all') $basicFiltersCount++;
        
        $classificationFiltersCount = 0;
        if($sizeFilter !== 'all') $classificationFiltersCount++;
        
        $surveyFiltersCount = !empty($surveys) ? count($surveys) : 0;
        if(!empty($noSurvey)) $surveyFiltersCount++;

        $activeFilterCount = $basicFiltersCount + $classificationFiltersCount + $surveyFiltersCount;
    @endphp

    <!-- Combined Header and Filters Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 sticky top-0 z-40">
        <div @click="showFilters = !showFilters" class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors gap-4 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white whitespace-nowrap">Employers</h1>
                    <span class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap mt-0.5">
                        Showing <span class="font-semibold">{{ $employers->firstItem() ?? 0 }}</span> to <span class="font-semibold">{{ $employers->lastItem() ?? 0 }}</span> of <span class="font-semibold">{{ $employers->total() }}</span>
                    </span>
                </div>
                <!-- Data Cards -->
                <div class="flex items-center gap-2 ml-4 pl-4 border-l border-gray-300 dark:border-gray-600">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $activeEmployersCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Total Contacts</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $totalContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">With Contacts</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $employersWithContactsCount }}</div>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-semibold text-gray-900 dark:text-white whitespace-nowrap">Advanced Filters</span>
                    @if($activeFilterCount > 0)
                        <span class="flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">
                            {{ $activeFilterCount }}
                        </span>
                    @endif
                    <svg x-show="!showFilters" class="w-5 h-5 flex-shrink-0 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    <svg x-show="showFilters" class="w-5 h-5 flex-shrink-0 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </div>
                <!-- Per Page Selector -->
                <form method="GET" action="{{ route('employers.index') }}" class="flex items-center gap-2" @click.stop>
                    <select name="per_page" id="per_page" 
                            onchange="this.form.submit()"
                            class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        <option value="200" {{ $perPage == 200 ? 'selected' : '' }}>200</option>
                    </select>
                </form>
                @if(!auth()->user()->isManager())
                    <a href="{{ route('employers.create') }}" @click.stop class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                        + Add Employer
                    </a>
                @endif
            </div>
        </div>
        
        <div>
            <!-- Active Filters Summary -->
            <x-active-filters :filters="[
                ['key' => 'country', 'label' => 'Country', 'options' => config('academic_options.countries', [])],
                ['key' => 'status', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
                ['key' => 'size', 'label' => 'Size', 'options' => $sizes],
                ['key' => 'surveys', 'label' => 'Survey', 'options' => $qsSurveys->pluck('name', 'id')->toArray()],
                ['key' => 'no_survey', 'label' => 'Not in Surveys', 'options' => ['1' => 'Yes']],
            ]" />
            
            <div x-show="showFilters" x-transition class="border-t border-gray-200 dark:border-gray-700">
                <form method="GET" action="{{ route('employers.index') }}" class="p-6">
                    <!-- Basic Filters Group -->
                    <x-filter-group 
                        title="Location & Status" 
                        :activeCount="$basicFiltersCount"
                        :collapsed="false">
                        <x-slot name="icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </x-slot>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                            <select name="country" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="all">All Countries</option>
                                @foreach($countries as $countryCode)
                                    <option value="{{ $countryCode }}" {{ $countryFilter === $countryCode ? 'selected' : '' }}>
                                        {{ config("academic_options.countries.{$countryCode}", $countryCode) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="all">All Statuses</option>
                                <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </x-filter-group>
                    
                    <!-- Classification Group -->
                    <x-filter-group 
                        title="Classification" 
                        :activeCount="$classificationFiltersCount"
                        :collapsed="true">
                        <x-slot name="icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </x-slot>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Organization Size</label>
                            <select name="size" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="all">All Sizes</option>
                                @foreach($sizes as $key => $label)
                                    <option value="{{ $key }}" {{ $sizeFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </x-filter-group>
                    
                    <!-- Survey Participation Group -->
                    <x-filter-group 
                        title="Survey Participation" 
                        :activeCount="$surveyFiltersCount"
                        :collapsed="true">
                        <x-slot name="icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </x-slot>
                        
                        <div x-data="{ noSurvey: {{ !empty($noSurvey) ? 'true' : 'false' }} }">
                            <!-- Not in any survey checkbox -->
                            <div class="mb-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           name="no_survey" 
                                           value="1"
                                           x-model="noSurvey"
                                           class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Not in any survey</span>
                                </label>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 ml-6">Show only employers whose contacts have no survey participation</p>
                            </div>

                            <div :class="{ 'opacity-50 pointer-events-none': noSurvey }">
                                <x-multi-select-filter
                                    name="surveys"
                                    label="QS Survey Participation (via Contacts)"
                                    :options="$qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray()"
                                    :selected="$surveys ?? []"
                                    allText="All Surveys"
                                />
                            </div>
                        </div>
                    </x-filter-group>
                    
                    <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Apply Filters
                        </button>
                        <a href="{{ route('employers.index', ['clear_filters' => 1]) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                            Reset All
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-4 p-4">
        <div class="grid grid-cols-5 gap-4">
            <!-- Left Column: Search (60%) -->
            <div class="col-span-3">
                <form method="GET" action="{{ route('employers.index') }}" class="flex items-center gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               name="search"
                               value="{{ $search }}"
                               placeholder="Search employers by name..." 
                               class="w-full pl-10 pr-10 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                    </div>
                    
                    @if($search)
                        <a href="{{ route('employers.index') }}?search=" 
                           class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Clear
                        </a>
                    @else
                        <button type="submit"
                                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                            Search
                        </button>
                    @endif
                </form>
                @if($search)
                    <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Showing <span class="font-semibold">{{ $employers->firstItem() ?? 0 }}</span> to <span class="font-semibold">{{ $employers->lastItem() ?? 0 }}</span> of <span class="font-semibold">{{ $employers->total() }}</span> results
                    </div>
                @endif
            </div>
            
            <!-- Right Column: Analytics Cards (40%) -->
            <div class="col-span-2 pl-4 border-l border-gray-300 dark:border-gray-600 flex items-center">
                <div class="flex items-center gap-2 w-full">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $activeEmployersCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Total Contacts</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $totalContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">With Contacts</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $employersWithContactsCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <a href="{{ route('employers.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => $sortField === 'name' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                               class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-gray-200">
                                Name
                                @if($sortField === 'name')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Size</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <a href="{{ route('employers.index', array_merge(request()->query(), ['sort' => 'contacts_count', 'direction' => $sortField === 'contacts_count' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                               class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-gray-200">
                                Contacts
                                @if($sortField === 'contacts_count')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($employers as $employer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded bg-purple-100 dark:bg-purple-900/20 flex items-center justify-center mr-3">
                                        <span class="text-purple-600 dark:text-purple-400 font-medium text-sm">{{ strtoupper(substr($employer->name, 0, 2)) }}</span>
                                    </div>
                                    <div>
                                        <button @click="openQuickView({{ $employer->id }})" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer transition-colors text-left">
                                            {{ $employer->name }}
                                        </button>
                                        @if($employer->website_url)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <a href="{{ $employer->website_url }}" target="_blank" class="hover:text-blue-600 dark:hover:text-blue-400">{{ parse_url($employer->website_url, PHP_URL_HOST) }}</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $employer->country_label ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $employer->size_label ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $employer->contacts_count }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $employer->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }}">
                                    {{ ucfirst($employer->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Quick View Button -->
                                    <button @click="openQuickView({{ $employer->id }})" 
                                            class="p-2 text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                            title="Quick View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    
                                    <!-- Full Page View -->
                                    <a href="{{ route('employers.show', $employer) }}" 
                                       class="p-2 text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors"
                                       title="Full Page View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    
                                    @if(!auth()->user()->isManager())
                                        <a href="{{ route('employers.edit', $employer) }}" 
                                           class="p-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-colors"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <button type="button"
                                                onclick="showDeleteEmployerModal('{{ route('employers.destroy', $employer) }}', '{{ addslashes($employer->name) }}')"
                                                class="p-2 text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                                title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="text-gray-400 dark:text-gray-500 mb-2">
                                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">No employers found</p>
                                <p class="text-sm mt-1 text-gray-600 dark:text-gray-400">Try adjusting your filters or add a new employer.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $employers->links() }}
    </div>

    <!-- Quick View Modal -->
    <div x-show="showModal" 
         x-cloak
         @keydown.escape.window="closeModal()"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
             @click="closeModal()"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col transform transition-all">
                
                <!-- Loading State -->
                <template x-if="loadingModal">
                    <div class="p-12 text-center">
                        <svg class="animate-spin h-12 w-12 mx-auto text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading employer details...</p>
                    </div>
                </template>
                
                <!-- Employer Data -->
                <template x-if="!loadingModal && employerData">
                    <div class="flex flex-col h-full w-full">
                        <!-- Modal Header -->
                        <div class="flex-shrink-0 bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-5 flex items-start justify-between rounded-t-xl shadow-md z-10">
                            <div class="flex items-start gap-4 flex-1 min-w-0 pr-4">
                                <div class="flex-shrink-0">
                                    <div class="h-16 w-16 rounded bg-white dark:bg-gray-700 flex items-center justify-center border-2 border-white shadow-lg">
                                        <span class="text-purple-600 dark:text-purple-400 font-bold text-xl" x-text="employerData.name?.substring(0, 2).toUpperCase()"></span>
                                    </div>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-2xl font-bold text-white break-words" x-text="employerData.name"></h2>
                                    <p class="text-purple-100 mt-1.5 text-sm" x-text="employerData.country_label || 'Location not specified'"></p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-purple-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                              x-text="employerData.status?.charAt(0).toUpperCase() + employerData.status?.slice(1)">
                                        </span>
                                        <template x-if="employerData.size_label">
                                            <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-purple-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                                  x-text="employerData.size_label">
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            
                            <button @click="closeModal()" 
                                    class="flex-shrink-0 text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition-colors ml-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Modal Body -->
                        <div class="flex-1 overflow-y-auto p-6 bg-white dark:bg-gray-800 min-h-0">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                
                                <!-- Basic Information -->
                                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-5 border border-purple-200 dark:border-purple-800">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                    <dl class="space-y-3">
                                        <template x-if="employerData.country_label">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Country</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="employerData.country_label"></dd>
                                            </div>
                                        </template>
                                        <template x-if="employerData.state_province">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">State/Province</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="employerData.state_province"></dd>
                                            </div>
                                        </template>
                                        <template x-if="employerData.website_url">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Website</dt>
                                                <dd class="mt-1 text-sm">
                                                    <a :href="employerData.website_url" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:underline" x-text="employerData.website_url"></a>
                                                </dd>
                                            </div>
                                        </template>
                                        <template x-if="employerData.size_label">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Organization Size</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="employerData.size_label"></dd>
                                            </div>
                                        </template>
                                    </dl>
                                </div>
                                
                                <!-- Contacts Information -->
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-5 border border-blue-200 dark:border-blue-800">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Contacts</h3>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="text-center">
                                            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400" x-text="employerData.contacts_count || 0"></div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Total Contacts</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-3xl font-bold text-green-600 dark:text-green-400" x-text="employerData.active_contacts_count || 0"></div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Active Contacts</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Notes -->
                                <template x-if="employerData.notes">
                                    <div class="lg:col-span-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Notes
                                        </h3>
                                        <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap" x-text="employerData.notes"></p>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                        
                        <!-- Modal Footer -->
                        <div class="flex-shrink-0 bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-between items-center rounded-b-xl">
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <template x-if="employerData.created_at">
                                    <span>Created: <span x-text="new Date(employerData.created_at).toLocaleDateString()"></span></span>
                                </template>
                            </div>
                            <div class="flex gap-3">
                                <button @click="closeModal()" 
                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-800 dark:text-white rounded-lg text-sm font-medium transition-colors">
                                    Close
                                </button>
                                <a :href="`/employers/${employerData.id}`"
                                   class="px-4 py-2 bg-purple-600 dark:bg-purple-500 hover:bg-purple-700 dark:hover:bg-purple-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    View Full Details
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
                
            </div>
        </div>
    </div>
</div>

<!-- Delete Employer Confirmation Modal -->
<div id="deleteEmployerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">Delete Employer</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="employerNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this employer and may affect associated contacts.</p>
        </div>

        <form id="deleteEmployerForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteEmployerModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteEmployer()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete Employer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteEmployerModal(action, employerName) {
    document.getElementById('deleteEmployerForm').action = action;
    document.getElementById('employerNameToDelete').textContent = employerName;
    document.getElementById('deleteEmployerModal').classList.remove('hidden');
}

function hideDeleteEmployerModal() {
    document.getElementById('deleteEmployerModal').classList.add('hidden');
}

function confirmDeleteEmployer() {
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this employer? This action cannot be undone!')) {
        document.getElementById('deleteEmployerForm').submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteEmployerModal();
    }
});
</script>

@endsection
