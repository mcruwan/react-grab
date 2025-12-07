@extends('layouts.imports')

@section('title', 'Quick Text Import - Universities')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('universities.imports.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-4xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Quick Text Import</h1>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Paste university names to quickly bulk import basic university records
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

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Quick Text Import Form -->
                    <div class="lg:col-span-2" x-data="textImportForm()">
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                            <div class="p-6">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Quick Text Import</h2>
                                
                                <form action="{{ route('universities.import.text.preview') }}" method="POST">
                                    @csrf
                                    
                                    <!-- Country Selection -->
                                    <div class="mb-6 relative">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Country *
                                        </label>
                                        
                                        <!-- Hidden input for form submission -->
                                        <input type="hidden" name="country" x-model="selectedCountry" required>
                                        
                                        <!-- Custom Searchable Dropdown -->
                                        <div class="relative">
                                            <button type="button"
                                                    @click="countryDropdownOpen = !countryDropdownOpen; if(countryDropdownOpen) $nextTick(() => $refs.countrySearchInput?.focus())"
                                                    @click.away="countryDropdownOpen = false"
                                                    class="w-full flex items-center justify-between px-3 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 transition-colors"
                                                    :class="{ 'ring-2 ring-blue-500 border-blue-500': countryDropdownOpen }">
                                                <span x-text="selectedCountryName || 'Select a country...'" 
                                                      :class="!selectedCountryName ? 'text-gray-500 dark:text-gray-400' : 'text-gray-900 dark:text-white'">
                                                    Select a country...
                                                </span>
                                                <svg class="w-5 h-5 text-gray-400 transition-transform" 
                                                     :class="{ 'transform rotate-180': countryDropdownOpen }"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>
                                            
                                            <div x-show="countryDropdownOpen"
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="opacity-100 scale-100"
                                                 x-transition:leave-end="opacity-0 scale-95"
                                                 class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg overflow-hidden"
                                                 @click.away="countryDropdownOpen = false">
                                                
                                                <!-- Search Input -->
                                                <div class="p-2 border-b border-gray-200 dark:border-gray-600">
                                                    <input type="text"
                                                           x-ref="countrySearchInput"
                                                           x-model="countrySearchQuery"
                                                           @keydown.escape="countryDropdownOpen = false"
                                                           @keydown.enter.prevent=""
                                                           placeholder="Search countries..."
                                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                                                </div>
                                                
                                                <!-- Countries List -->
                                                <div class="max-h-60 overflow-y-auto">
                                                    <template x-for="country in filteredCountries" :key="country.code">
                                                        <button type="button"
                                                                @click="selectCountry(country)"
                                                                class="w-full px-3 py-2 text-left hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center justify-between transition-colors"
                                                                :class="{ 'bg-blue-50 dark:bg-blue-900/20': selectedCountry === country.code }">
                                                            <span class="text-sm text-gray-900 dark:text-white" x-text="country.name"></span>
                                                            <span class="text-xs text-gray-500 dark:text-gray-400 font-mono" x-text="country.code"></span>
                                                        </button>
                                                    </template>
                                                    
                                                    <!-- No Results -->
                                                    <div x-show="filteredCountries.length === 0" 
                                                         class="px-3 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                                        No countries found
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @error('country')
                                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- University Names Text Area -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            University Names * <span class="text-gray-500 text-xs">(one per line)</span>
                                        </label>
                                        <textarea name="university_names" required rows="12" placeholder="Harvard University&#10;Stanford University&#10;Massachusetts Institute of Technology&#10;University of Cambridge&#10;..."
                                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono text-sm">{{ old('university_names') }}</textarea>
                                        @error('university_names')
                                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Paste one university name per line. Empty lines will be skipped.
                                        </p>
                                    </div>

                                    <!-- Import Options -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Import Mode *
                                        </label>
                                        <div class="space-y-3">
                                            <label class="flex items-start">
                                                <input type="radio" name="import_mode" value="skip" checked class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                <span class="ml-3">
                                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">Skip duplicates</span>
                                                    <span class="block text-sm text-gray-500 dark:text-gray-400">If a university already exists (same name + country), skip it</span>
                                                </span>
                                            </label>
                                            <label class="flex items-start">
                                                <input type="radio" name="import_mode" value="update" class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                <span class="ml-3">
                                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">Update existing</span>
                                                    <span class="block text-sm text-gray-500 dark:text-gray-400">If a university already exists, update its country (in case it was different)</span>
                                                </span>
                                            </label>
                                        </div>
                                        @error('import_mode')
                                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="flex items-center justify-end pt-6 border-t border-gray-200 dark:border-gray-700">
                                        <button type="submit" 
                                                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Preview Import
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm sticky top-6">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Import Instructions</h3>
                                
                                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">1. Select Country</h4>
                                        <p>Choose the country where all these universities are located.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">2. Paste University Names</h4>
                                        <p>Copy and paste university names, one per line. Empty lines will be automatically skipped.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">3. Choose Import Mode</h4>
                                        <p>Decide whether to skip or update existing universities.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">4. Import</h4>
                                        <p>Click "Preview Import" to process the list. You'll see a summary of results.</p>
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                            <p class="font-medium text-gray-900 dark:text-white mb-1">Quick & Simple</p>
                                            <p>This method creates basic university records with name and country. Use CSV import for full data including rankings.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <h4 class="font-medium text-gray-900 dark:text-white mb-2">Example Input</h4>
                                    <div class="bg-gray-50 dark:bg-gray-900 rounded p-3 text-xs font-mono text-gray-800 dark:text-gray-300">
                                        Harvard University<br>
                                        Stanford University<br>
                                        MIT<br>
                                        Yale University
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Alpine.js component for text import form
function textImportForm() {
    return {
        countryDropdownOpen: false,
        selectedCountry: '{{ old("country") }}',
        selectedCountryName: '',
        countrySearchQuery: '',
        countries: [
            @foreach(\App\Models\Country::where('is_active', true)->orderBy('name')->get() as $country)
                { code: '{{ $country->code }}', name: '{{ $country->name }}' },
            @endforeach
        ],
        
        init() {
            // Set initial selected country name if there's an old value
            if (this.selectedCountry) {
                const country = this.countries.find(c => c.code === this.selectedCountry);
                if (country) {
                    this.selectedCountryName = country.name;
                }
            }
        },
        
        get filteredCountries() {
            if (!this.countrySearchQuery) {
                return this.countries;
            }
            const query = this.countrySearchQuery.toLowerCase();
            return this.countries.filter(country => 
                country.name.toLowerCase().includes(query) || 
                country.code.toLowerCase().includes(query)
            );
        },
        
        selectCountry(country) {
            this.selectedCountry = country.code;
            this.selectedCountryName = country.name;
            this.countryDropdownOpen = false;
            this.countrySearchQuery = '';
        }
    };
}
</script>
@endsection

