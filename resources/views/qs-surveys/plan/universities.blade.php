@extends('layouts.app')

@section('title', $plan->name . ' - Universities')

@section('content')
@php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
@endphp

<div class="flex h-full overflow-hidden min-h-0" x-data="universitySearch()">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Universities</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select universities to include in {{ $plan->name }}</p>
                </div>
            </div>

            {{-- Filters --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <form method="GET" class="flex flex-wrap items-center gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="search" class="sr-only">Search</label>
                        <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Search universities..." class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <select name="country_id" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Countries</option>
                            @foreach($planCountries as $country)
                                <option value="{{ $country->id }}" {{ $selectedCountryId == $country->id ? 'selected' : '' }}>
                                    {{ $country->country_name }} ({{ $country->universities()->count() }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="status" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="in_survey" {{ $statusFilter === 'in_survey' ? 'selected' : '' }}>In Survey</option>
                            <option value="not_in_survey" {{ $statusFilter === 'not_in_survey' ? 'selected' : '' }}>Not in Survey</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        Filter
                    </button>
                </form>
            </div>

            @if($planCountries->count() > 0)
                {{-- Add University Section --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Add University</h2>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select Country</label>
                                <select x-model="selectedCountry" @change="searchUniversities()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">Choose a country...</option>
                                    @foreach($planCountries as $country)
                                        <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Universities</label>
                                <input type="text" x-model="searchQuery" @input.debounce.300ms="searchUniversities()" placeholder="Type to search..." :disabled="!selectedCountry" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:opacity-50">
                            </div>
                        </div>

                        {{-- Search Results --}}
                        <div x-show="searchResults.length > 0" class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-900/30">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">University</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">QS Rank</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Academics</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Data</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="uni in searchResults" :key="uni.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                            <td class="px-4 py-2">
                                                <div class="font-medium text-gray-900 dark:text-white text-sm" x-text="uni.name"></div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400" x-text="uni.city"></div>
                                            </td>
                                            <td class="px-4 py-2">
                                                <span x-show="uni.qs_ranking" class="text-sm text-gray-900 dark:text-white" x-text="'#' + uni.qs_ranking"></span>
                                                <span x-show="!uni.qs_ranking" class="text-xs text-gray-400">N/A</span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="text-sm text-gray-900 dark:text-white" x-text="uni.academics_count"></span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-0.5 text-xs font-medium rounded-full"
                                                    :class="{
                                                        'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300': uni.data_completeness === 'complete',
                                                        'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300': uni.data_completeness === 'partial',
                                                        'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300': uni.data_completeness === 'basic',
                                                        'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300': uni.data_completeness === 'minimal'
                                                    }"
                                                    x-text="uni.data_completeness"></span>
                                            </td>
                                            <td class="px-4 py-2 text-right">
                                                <button @click="addUniversity(uni.id)" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                                                    + Add
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        
                        <div x-show="searching" class="mt-4 text-center py-4 text-gray-500 dark:text-gray-400">
                            <svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Current Universities --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Plan Universities
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">({{ $planUniversities->count() }} total)</span>
                        </h2>
                    </div>

                    @if($planUniversities->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-900/30">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">QS Rank</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">In DB</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Notes</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($planUniversities as $planUni)
                                        @php
                                            $inSurvey = in_array($planUni->university_id, $universitiesInSurveys);
                                        @endphp
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <div>
                                                        <div class="font-medium text-gray-900 dark:text-white">{{ $planUni->university->name }}</div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $planUni->university->city }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ $planUni->planCountry->country_name }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @if($planUni->qs_ranking)
                                                    <span class="text-sm font-medium text-gray-900 dark:text-white">#{{ $planUni->qs_ranking }}</span>
                                                @else
                                                    <span class="text-xs text-gray-400">N/A</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ $planUni->academics_in_database_count }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @if($inSurvey)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                        </svg>
                                                        In Survey
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                                        Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <form action="{{ route('qs-surveys.plan.universities.update', [$qsSurvey, $planUni]) }}" method="POST" x-data="{ editing: false }">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="text" name="notes" value="{{ $planUni->notes }}" placeholder="Add notes..." @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-full px-2 py-1 text-sm rounded border border-transparent hover:border-gray-300 dark:hover:border-gray-600 bg-transparent focus:bg-white dark:focus:bg-gray-700 text-gray-600 dark:text-gray-400 focus:text-gray-900 dark:focus:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                </form>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                                <form action="{{ route('qs-surveys.plan.universities.remove', [$qsSurvey, $planUni]) }}" method="POST" onsubmit="return confirm('Remove this university from the plan?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm">
                                                        Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12 px-6">
                            <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400">No universities added yet. Use the search above to add universities.</p>
                        </div>
                    @endif
                </div>
            @else
                {{-- No Countries --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="text-center py-12 px-6">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Add Countries First</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">You need to add countries to the plan before adding universities.</p>
                        <a href="{{ route('qs-surveys.plan.countries', $qsSurvey) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Countries
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function universitySearch() {
    return {
        selectedCountry: '',
        searchQuery: '',
        searchResults: [],
        searching: false,
        
        async searchUniversities() {
            if (!this.selectedCountry) {
                this.searchResults = [];
                return;
            }
            
            this.searching = true;
            
            try {
                const response = await fetch(`{{ route('qs-surveys.plan.universities.search', $qsSurvey) }}?country_id=${this.selectedCountry}&search=${this.searchQuery}`);
                this.searchResults = await response.json();
            } catch (e) {
                console.error('Search failed:', e);
            }
            
            this.searching = false;
        },
        
        async addUniversity(universityId) {
            try {
                const response = await fetch(`{{ route('qs-surveys.plan.universities.add', $qsSurvey) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        country_id: this.selectedCountry,
                        university_id: universityId
                    })
                });
                
                if (response.ok) {
                    // Remove from search results and refresh
                    this.searchResults = this.searchResults.filter(u => u.id !== universityId);
                    location.reload();
                }
            } catch (e) {
                console.error('Add failed:', e);
            }
        }
    }
}
</script>
@endpush
@endsection
