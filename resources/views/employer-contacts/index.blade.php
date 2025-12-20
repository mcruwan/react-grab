@extends('layouts.app')

@section('title', 'Employer Contacts Management')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4" x-data="{ 
    showFilters: false,
    showModal: false,
    loadingModal: false,
    contactData: null,
    showEmployerModal: false,
    loadingEmployerModal: false,
    employerData: null,
    
    openQuickView(contactId) {
        this.showModal = true;
        this.loadingModal = true;
        this.contactData = null;
        
        fetch(`/employer-contacts/${contactId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                this.contactData = data.contact;
                this.loadingModal = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loadingModal = false;
                alert('Failed to load contact details');
                this.showModal = false;
            });
    },
    
    closeModal() {
        this.showModal = false;
        this.contactData = null;
    },
    
    openEmployerQuickView(employerId) {
        this.showEmployerModal = true;
        this.loadingEmployerModal = true;
        this.employerData = null;
        
        fetch(`/employers/${employerId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                this.employerData = data.employer;
                this.loadingEmployerModal = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loadingEmployerModal = false;
                alert('Failed to load employer details');
                this.showEmployerModal = false;
            });
    },
    
    closeEmployerModal() {
        this.showEmployerModal = false;
        this.employerData = null;
    }
}">
    @php
        // Count active filters per group
        $basicFiltersCount = 0;
        if($countryFilter !== 'all') $basicFiltersCount++;
        if($statusFilter !== 'all') $basicFiltersCount++;
        
        $employerFiltersCount = ($employerFilter !== 'all') ? 1 : 0;
        
        $professionalFiltersCount = !empty($hiringDecisionLevels) ? count($hiringDecisionLevels) : 0;
        
        $surveyFiltersCount = !empty($surveys) ? count($surveys) : 0;

        $activeFilterCount = $basicFiltersCount + $employerFiltersCount + $professionalFiltersCount + $surveyFiltersCount;
    @endphp

    <!-- Combined Header and Filters Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 sticky top-0 z-40">
        <div @click="showFilters = !showFilters" class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors gap-4 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white whitespace-nowrap">Employer Contacts</h1>
                    <span class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap mt-0.5">
                        Showing <span class="font-semibold">{{ $contacts->firstItem() ?? 0 }}</span> to <span class="font-semibold">{{ $contacts->lastItem() ?? 0 }}</span> of <span class="font-semibold">{{ $contacts->total() }}</span>
                    </span>
                </div>
                <!-- Data Cards -->
                <div class="flex items-center gap-2 ml-4 pl-4 border-l border-gray-300 dark:border-gray-600">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $activeContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Verified</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $verifiedContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Survey Participants</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $surveyParticipantCount }}</div>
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
                <form method="GET" action="{{ route('employer-contacts.index') }}" class="flex items-center gap-2" @click.stop>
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
                    <a href="{{ route('employer-contacts.create') }}" @click.stop class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                        + Add Contact
                    </a>
                @endif
            </div>
        </div>
        
        <div>
            <!-- Active Filters Summary -->
            <x-active-filters :filters="[
                ['key' => 'country', 'label' => 'Country', 'options' => config('academic_options.countries', [])],
                ['key' => 'status', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'do_not_contact' => 'Do Not Contact']],
                ['key' => 'employer_id', 'label' => 'Employer', 'value' => $employerFilter !== 'all' ? $employerFilter : null, 'options' => $selectedEmployerName ? [$employerFilter => $selectedEmployerName] : []],
                ['key' => 'hiring_decision_levels', 'label' => 'Hiring Level', 'options' => $hiringDecisionLevelOptions],
                ['key' => 'surveys', 'label' => 'Survey', 'options' => $qsSurveys->pluck('name', 'id')->toArray()],
            ]" />
            
            <div x-show="showFilters" x-transition class="border-t border-gray-200 dark:border-gray-700">
                <form method="GET" action="{{ route('employer-contacts.index') }}" class="p-6">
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
                                <option value="do_not_contact" {{ $statusFilter === 'do_not_contact' ? 'selected' : '' }}>Do Not Contact</option>
                            </select>
                        </div>
                    </x-filter-group>
                    
                    <!-- Employer Group -->
                    <x-filter-group 
                        title="Employer" 
                        :activeCount="$employerFiltersCount"
                        :collapsed="true">
                        <x-slot name="icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </x-slot>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Employer</label>
                            <select name="employer_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="all">All Employers</option>
                                @foreach($employers as $employer)
                                    <option value="{{ $employer->id }}" {{ $employerFilter == $employer->id ? 'selected' : '' }}>
                                        {{ $employer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </x-filter-group>
                    
                    <!-- Professional Group -->
                    <x-filter-group 
                        title="Professional Details" 
                        :activeCount="$professionalFiltersCount"
                        :collapsed="true">
                        <x-slot name="icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </x-slot>
                        
                        <x-multi-select-filter
                            name="hiring_decision_levels"
                            label="Hiring Decision Level"
                            :options="collect($hiringDecisionLevelOptions)->map(fn($label, $key) => ['id' => $key, 'name' => $label])->values()->toArray()"
                            :selected="$hiringDecisionLevels ?? []"
                            allText="All Levels"
                        />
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
                        
                        <x-multi-select-filter
                            name="surveys"
                            label="QS Survey Participation"
                            :options="$qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray()"
                            :selected="$surveys ?? []"
                            allText="All Surveys"
                        />
                    </x-filter-group>
                    
                    <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Apply Filters
                        </button>
                        <a href="{{ route('employer-contacts.index', ['clear_filters' => 1]) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-2 rounded-lg text-sm font-medium transition-colors">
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
                <form method="GET" action="{{ route('employer-contacts.index') }}" class="flex items-center gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               name="search"
                               value="{{ $search }}"
                               placeholder="Search contacts by name or email..." 
                               class="w-full pl-10 pr-10 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                    </div>
                    
                    @if($search)
                        <a href="{{ route('employer-contacts.index') }}?search=" 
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
                        Showing <span class="font-semibold">{{ $contacts->firstItem() ?? 0 }}</span> to <span class="font-semibold">{{ $contacts->lastItem() ?? 0 }}</span> of <span class="font-semibold">{{ $contacts->total() }}</span> results
                    </div>
                @endif
            </div>
            
            <!-- Right Column: Analytics Cards (40%) -->
            <div class="col-span-2 pl-4 border-l border-gray-300 dark:border-gray-600 flex items-center">
                <div class="flex items-center gap-2 w-full">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $activeContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Verified</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $verifiedContactsCount }}</div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Survey Participants</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $surveyParticipantCount }}</div>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Employer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($contacts as $contact)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-purple-100 dark:bg-purple-900/20 flex items-center justify-center mr-3">
                                        <span class="text-purple-600 dark:text-purple-400 font-medium text-sm">{{ strtoupper(substr($contact->given_name, 0, 1) . substr($contact->family_name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <button @click="openQuickView({{ $contact->id }})" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer transition-colors text-left">
                                            {{ $contact->full_name }}
                                        </button>
                                        @if($contact->emails->count() > 1)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $contact->emails->count() }} emails</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($contact->employer)
                                    <button @click="openEmployerQuickView({{ $contact->employer->id }})" 
                                            class="text-sm text-gray-900 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer transition-colors text-left">
                                        {{ $contact->employer->name }}
                                    </button>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">
                                    {{ $contact->email ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $contact->country_label ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $contact->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : '' }}
                                    {{ $contact->status === 'inactive' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}
                                    {{ $contact->status === 'do_not_contact' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : '' }}">
                                    {{ str_replace('_', ' ', ucwords($contact->status, '_')) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Quick View Button -->
                                    <button @click="openQuickView({{ $contact->id }})" 
                                            class="p-2 text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                            title="Quick View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    
                                    <!-- Full Page View -->
                                    <a href="{{ route('employer-contacts.show', $contact) }}" 
                                       class="p-2 text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors"
                                       title="Full Page View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    
                                    @if(!auth()->user()->isManager())
                                        <a href="{{ route('employer-contacts.edit', $contact) }}" 
                                           class="p-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-colors"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <button type="button"
                                                onclick="showDeleteContactModal('{{ route('employer-contacts.destroy', $contact) }}', '{{ addslashes($contact->full_name) }}')"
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">No contacts found</p>
                                <p class="text-sm mt-1 text-gray-600 dark:text-gray-400">Try adjusting your filters or add a new contact.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $contacts->links() }}
    </div>

    <!-- Contact Quick View Modal -->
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
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col transform transition-all">
                
                <!-- Loading State -->
                <template x-if="loadingModal">
                    <div class="p-12 text-center">
                        <svg class="animate-spin h-12 w-12 mx-auto text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading contact details...</p>
                    </div>
                </template>
                
                <!-- Contact Data -->
                <template x-if="!loadingModal && contactData">
                    <div class="flex flex-col h-full w-full">
                        <!-- Modal Header -->
                        <div class="flex-shrink-0 bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-5 flex items-start justify-between rounded-t-xl shadow-md z-10">
                            <div class="flex items-start gap-4 flex-1 min-w-0 pr-4">
                                <div class="flex-shrink-0">
                                    <div class="h-16 w-16 rounded-full bg-white dark:bg-gray-700 flex items-center justify-center border-2 border-white shadow-lg">
                                        <span class="text-purple-600 dark:text-purple-400 font-bold text-xl" x-text="contactData.given_name?.charAt(0) + contactData.family_name?.charAt(0)"></span>
                                    </div>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-2xl font-bold text-white break-words" x-text="contactData.full_name"></h2>
                                    <template x-if="contactData.employer">
                                        <p class="text-purple-100 mt-1.5 text-sm">
                                            at <span class="font-medium" x-text="contactData.employer.name"></span>
                                        </p>
                                    </template>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-purple-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                              x-text="contactData.status?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())">
                                        </span>
                                        <template x-if="contactData.consent_status">
                                            <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-purple-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                                  x-text="'Consent: ' + contactData.consent_status?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())">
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
                                
                                <!-- Email Addresses -->
                                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        Email Addresses
                                    </h3>
                                    <template x-if="contactData.emails && contactData.emails.length > 0">
                                        <div class="space-y-2">
                                            <template x-for="email in contactData.emails" :key="email.id">
                                                <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-gray-900 dark:text-white font-medium text-sm" x-text="email.email"></span>
                                                        <span class="px-2 py-0.5 text-xs rounded-full"
                                                              :class="email.status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'"
                                                              x-text="email.status?.charAt(0).toUpperCase() + email.status?.slice(1)">
                                                        </span>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="!contactData.emails || contactData.emails.length === 0">
                                        <p class="text-gray-500 dark:text-gray-400 text-sm">No email addresses on file.</p>
                                    </template>
                                </div>
                                
                                <!-- Basic Information -->
                                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-5 border border-purple-200 dark:border-purple-800">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                    <dl class="space-y-3">
                                        <template x-if="contactData.country_label">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Country</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.country_label"></dd>
                                            </div>
                                        </template>
                                        <template x-if="contactData.state_province">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">State/Province</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.state_province"></dd>
                                            </div>
                                        </template>
                                        <template x-if="contactData.gender">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Gender</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.gender?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></dd>
                                            </div>
                                        </template>
                                        <template x-if="contactData.linkedin_url">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">LinkedIn</dt>
                                                <dd class="mt-1 text-sm">
                                                    <a :href="contactData.linkedin_url" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:underline">View Profile</a>
                                                </dd>
                                            </div>
                                        </template>
                                    </dl>
                                </div>
                                
                                <!-- Professional Information -->
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-5 border border-blue-200 dark:border-blue-800">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Professional Details</h3>
                                    <dl class="space-y-3">
                                        <template x-if="contactData.highest_education">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Education</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.highest_education?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></dd>
                                            </div>
                                        </template>
                                        <template x-if="contactData.graduated_from_university">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">University</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.graduated_from_university.name"></dd>
                                            </div>
                                        </template>
                                        <div>
                                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Manages Staff</dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.manages_staff ? 'Yes' : 'No'"></dd>
                                        </div>
                                        <template x-if="contactData.hiring_decision_levels && contactData.hiring_decision_levels.length > 0">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Hiring Decision Levels</dt>
                                                <dd class="mt-1 flex flex-wrap gap-1">
                                                    <template x-for="level in contactData.hiring_decision_levels" :key="level">
                                                        <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 text-xs rounded-full" x-text="level"></span>
                                                    </template>
                                                </dd>
                                            </div>
                                        </template>
                                    </dl>
                                </div>
                                
                                <!-- Employer Information -->
                                <template x-if="contactData.employer">
                                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-5 border border-green-200 dark:border-green-800">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Employer</h3>
                                        <dl class="space-y-3">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Organization</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white font-medium" x-text="contactData.employer.name"></dd>
                                            </div>
                                            <template x-if="contactData.employer.country_label">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Location</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="contactData.employer.country_label"></dd>
                                                </div>
                                            </template>
                                        </dl>
                                    </div>
                                </template>
                                
                                <!-- Notes -->
                                <template x-if="contactData.notes">
                                    <div class="lg:col-span-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Notes
                                        </h3>
                                        <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap" x-text="contactData.notes"></p>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                        
                        <!-- Modal Footer -->
                        <div class="flex-shrink-0 bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-between items-center rounded-b-xl">
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <template x-if="contactData.created_at">
                                    <span>Created: <span x-text="new Date(contactData.created_at).toLocaleDateString()"></span></span>
                                </template>
                            </div>
                            <div class="flex gap-3">
                                <button @click="closeModal()" 
                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-800 dark:text-white rounded-lg text-sm font-medium transition-colors">
                                    Close
                                </button>
                                <a :href="`/employer-contacts/${contactData.id}`"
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

    <!-- Employer Quick View Modal -->
    <div x-show="showEmployerModal" 
         x-cloak
         @keydown.escape.window="closeEmployerModal()"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
             @click="closeEmployerModal()"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col transform transition-all">
                
                <!-- Loading State -->
                <template x-if="loadingEmployerModal">
                    <div class="p-12 text-center">
                        <svg class="animate-spin h-12 w-12 mx-auto text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading employer details...</p>
                    </div>
                </template>
                
                <!-- Employer Data -->
                <template x-if="!loadingEmployerModal && employerData">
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
                            
                            <button @click="closeEmployerModal()" 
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
                                <button @click="closeEmployerModal()" 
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

<!-- Delete Contact Confirmation Modal -->
<div id="deleteContactModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">Delete Contact</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="contactNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this contact record.</p>
        </div>

        <form id="deleteContactForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteContactModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteContact()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete Contact
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteContactModal(action, contactName) {
    document.getElementById('deleteContactForm').action = action;
    document.getElementById('contactNameToDelete').textContent = contactName;
    document.getElementById('deleteContactModal').classList.remove('hidden');
}

function hideDeleteContactModal() {
    document.getElementById('deleteContactModal').classList.add('hidden');
}

function confirmDeleteContact() {
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this contact? This action cannot be undone!')) {
        document.getElementById('deleteContactForm').submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteContactModal();
    }
});
</script>

@endsection
