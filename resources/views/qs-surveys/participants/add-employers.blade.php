@extends('layouts.app')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add Employer Contacts</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">
            Select employer contacts to add to <span class="font-medium">{{ $qsSurvey->name }}</span> ({{ $qsSurvey->year }})
        </p>
    </div>

    <form action="{{ route('qs-surveys.participants.store-employers', $qsSurvey) }}" method="POST" x-data="employerContactSelector()">
        @csrf

        <!-- Filters Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter Employer Contacts
                </h2>
                <button type="button" @click="clearFilters()" class="text-sm text-emerald-600 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-300">
                    Clear all filters
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" x-model="filters.search" placeholder="Search by name or email..."
                               class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Employer -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employer</label>
                    <select x-model="filters.employer" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Employers</option>
                        @foreach($employers as $employer)
                            <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Country -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                    <select x-model="filters.country" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Countries</option>
                        @foreach(config('academic_options.countries') as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Industry -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Industry</label>
                    <select x-model="filters.industry" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Industries</option>
                        @foreach(config('employer_options.industries') as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Hiring Decision Level -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hiring Level</label>
                    <select x-model="filters.hiringLevel" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Levels</option>
                        @foreach(config('employer_options.hiring_decision_levels') as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Second row of filters -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mt-4">
                <!-- Recruitment Region -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recruitment Region</label>
                    <select x-model="filters.region" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Regions</option>
                        @foreach(config('employer_options.recruitment_regions') as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Empty spacers for alignment -->
                <div class="hidden xl:block"></div>
                <div class="hidden xl:block"></div>
                <div class="hidden xl:block"></div>

                <!-- Selection Actions -->
                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="button" @click="selectAllVisible()" 
                            class="flex-1 px-4 py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Select All Visible
                    </button>
                    <button type="button" @click="clearSelection()" 
                            class="flex-1 px-4 py-2 bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear Selection
                    </button>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-6 text-sm">
                    <span class="text-gray-500 dark:text-gray-400">
                        Showing <span class="font-medium text-gray-900 dark:text-white" x-text="visibleCount"></span> of {{ $availableContacts->count() }} contacts
                    </span>
                    <span class="text-gray-500 dark:text-gray-400">
                        •
                    </span>
                    <span class="font-medium text-emerald-600 dark:text-emerald-400">
                        <span x-text="selectedCount"></span> selected
                    </span>
                </div>
                <div class="flex items-center gap-2" x-show="selectedCount > 0">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Ready to add</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                        <span x-text="selectedCount"></span> participant(s)
                    </span>
                </div>
            </div>
        </div>

        <!-- Contacts Table -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <div class="max-h-[600px] overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900 sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                                    <input type="checkbox" x-model="allSelected" @change="toggleAll()"
                                           class="rounded border-gray-300 dark:border-gray-600 text-emerald-600 focus:ring-emerald-500">
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Contact
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Employer
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Country
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Industries
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Hiring Levels
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Regions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($availableContacts as $contact)
                                @php
                                    $industries = $contact->industries ?? [];
                                    $industryLabels = collect($industries)->map(fn($i) => config("employer_options.industries.{$i}", $i))->take(2);
                                    $hiringLevels = $contact->hiring_decision_levels ?? [];
                                    $hiringLabels = collect($hiringLevels)->map(fn($l) => config("employer_options.hiring_decision_levels.{$l}", $l))->take(2);
                                    $regions = $contact->recruitment_regions ?? [];
                                    $regionLabels = collect($regions)->map(fn($r) => config("employer_options.recruitment_regions.{$r}", $r))->take(2);
                                @endphp
                                <tr x-show="matchesFilters({{ json_encode([
                                        'id' => $contact->id,
                                        'name' => $contact->given_name . ' ' . $contact->family_name,
                                        'email' => $contact->primary_email,
                                        'employer_id' => $contact->employer_id,
                                        'employer_name' => $contact->employer?->name,
                                        'country' => $contact->country,
                                        'industries' => $industries,
                                        'hiring_decision_levels' => $hiringLevels,
                                        'recruitment_regions' => $regions,
                                    ]) }})"
                                    @click="toggleSelection({{ $contact->id }})"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer"
                                    :class="{ 'bg-emerald-50 dark:bg-emerald-900/20': selected.includes({{ $contact->id }}) }">
                                    <td class="px-4 py-3 whitespace-nowrap" @click.stop>
                                        <input type="checkbox" name="employer_contact_ids[]" value="{{ $contact->id }}"
                                               x-model.number="selected"
                                               class="rounded border-gray-300 dark:border-gray-600 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center">
                                                <span class="text-white font-medium text-sm">
                                                    {{ strtoupper(substr($contact->given_name ?? '', 0, 1) . substr($contact->family_name ?? '', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $contact->given_name }} {{ $contact->family_name }}
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $contact->primary_email ?? 'No email' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900 dark:text-white">
                                            {{ $contact->employer?->name ?? 'N/A' }}
                                        </div>
                                        @if($contact->employer?->organization_size)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ config("employer_options.sizes.{$contact->employer->organization_size}", $contact->employer->organization_size) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($contact->country)
                                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                                {{ config("academic_options.countries.{$contact->country}", $contact->country) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(count($industryLabels) > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($industryLabels as $label)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                                        {{ Str::limit($label, 18) }}
                                                    </span>
                                                @endforeach
                                                @if(count($industries) > 2)
                                                    <span class="text-xs text-gray-400">+{{ count($industries) - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(count($hiringLabels) > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($hiringLabels as $label)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                                        {{ Str::limit($label, 15) }}
                                                    </span>
                                                @endforeach
                                                @if(count($hiringLevels) > 2)
                                                    <span class="text-xs text-gray-400">+{{ count($hiringLevels) - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(count($regionLabels) > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($regionLabels as $label)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-teal-100 dark:bg-teal-900/30 text-teal-800 dark:text-teal-300">
                                                        {{ $label }}
                                                    </span>
                                                @endforeach
                                                @if(count($regions) > 2)
                                                    <span class="text-xs text-gray-400">+{{ count($regions) - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No employer contacts available</h3>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">All employer contacts are already in this survey.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sticky Footer Actions -->
        <div class="sticky bottom-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400" x-show="selectedCount > 0">
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400" x-text="selectedCount"></span> contact(s) ready to add
                    </span>
                    <span class="text-sm text-gray-400 dark:text-gray-500" x-show="selectedCount === 0">
                        Select employer contacts from the list above
                    </span>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('qs-surveys.show', $qsSurvey) }}" 
                       class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium">
                        Cancel
                    </a>
                    <button type="submit" x-bind:disabled="selectedCount === 0"
                            class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition-colors inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add <span x-text="selectedCount" class="mx-1"></span> Participant(s)
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function employerContactSelector() {
    return {
        filters: {
            search: '',
            employer: '',
            country: '',
            industry: '',
            hiringLevel: '',
            region: '',
        },
        selected: [],
        allSelected: false,
        contacts: @json($contactsForJs),
        
        get selectedCount() {
            return this.selected.length;
        },
        
        get visibleCount() {
            return this.contacts.filter(c => this.matchesFilters(c)).length;
        },
        
        matchesFilters(contact) {
            // Search filter
            if (this.filters.search) {
                const search = this.filters.search.toLowerCase();
                const nameMatch = contact.name?.toLowerCase().includes(search);
                const emailMatch = contact.email?.toLowerCase().includes(search);
                const employerMatch = contact.employer_name?.toLowerCase().includes(search);
                if (!nameMatch && !emailMatch && !employerMatch) return false;
            }
            
            // Employer filter
            if (this.filters.employer && contact.employer_id != this.filters.employer) {
                return false;
            }
            
            // Country filter
            if (this.filters.country && contact.country !== this.filters.country) {
                return false;
            }
            
            // Industry filter
            if (this.filters.industry) {
                const industries = contact.industries || [];
                if (!industries.includes(this.filters.industry)) return false;
            }
            
            // Hiring Level filter
            if (this.filters.hiringLevel) {
                const levels = contact.hiring_decision_levels || [];
                if (!levels.includes(this.filters.hiringLevel)) return false;
            }
            
            // Region filter
            if (this.filters.region) {
                const regions = contact.recruitment_regions || [];
                if (!regions.includes(this.filters.region)) return false;
            }
            
            return true;
        },
        
        selectAllVisible() {
            const visibleIds = this.contacts
                .filter(c => this.matchesFilters(c))
                .map(c => c.id);
            
            // Add visible IDs to selection (without duplicates)
            visibleIds.forEach(id => {
                if (!this.selected.includes(id)) {
                    this.selected.push(id);
                }
            });
        },
        
        clearSelection() {
            this.selected = [];
            this.allSelected = false;
        },
        
        clearFilters() {
            this.filters = {
                search: '',
                employer: '',
                country: '',
                industry: '',
                hiringLevel: '',
                region: '',
            };
        },
        
        toggleAll() {
            if (this.allSelected) {
                this.selected = this.contacts.map(c => c.id);
            } else {
                this.selected = [];
            }
        },
        
        toggleSelection(id) {
            const index = this.selected.indexOf(id);
            if (index === -1) {
                this.selected.push(id);
            } else {
                this.selected.splice(index, 1);
            }
        }
    };
}
</script>
        </div>
    </div>
</div>
@endsection
