@extends('layouts.imports')

@section('title', 'AI Search Import - Universities')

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
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">AI Search Import</h1>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Use AI to search online for universities in a selected country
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
                    <!-- AI Search Import Form -->
                    <div class="lg:col-span-2" x-data="aiSearchImportForm()">
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                            <div class="p-6">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">AI Search Import</h2>
                                
                                <!-- Error Display -->
                                @if(session('error'))
                                    <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                                        <div class="flex">
                                            <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if(session('success'))
                                    <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                        <div class="flex">
                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                                        </div>
                                    </div>
                                @endif
                                
                                <form action="{{ route('universities.import.ai.preview') }}" method="POST">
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
                                    </div>

                                    <!-- AI Model Selection -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            AI Model *
                                        </label>
                                        <select name="model_id" x-model="selectedModel" required
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                            :disabled="loadingModels">
                                            <template x-if="loadingModels">
                                                <option value="">Loading models...</option>
                                            </template>
                                            <template x-if="!loadingModels && models.length === 0">
                                                <option value="">No models enabled - configure in Settings</option>
                                            </template>
                                            <template x-for="model in models" :key="model.id">
                                                <option :value="model.id" x-text="model.name"></option>
                                            </template>
                                        </select>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            <strong>Important:</strong> Models with web search capabilities (like Perplexity Sonar) work best for accurate results. Other models may hallucinate fake universities.
                                        </p>
                                    </div>

                                    <!-- University Type Selection -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            University Type
                                        </label>
                                        <select name="university_type" 
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                            <option value="all">All Universities</option>
                                            <option value="public">Public Universities Only</option>
                                            <option value="private">Private Universities Only</option>
                                        </select>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Filter by type to search in batches and maximize results. Try searching public and private separately.
                                        </p>
                                    </div>

                                    <!-- Number of Universities -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Number of Universities
                                        </label>
                                        <input type="number" name="limit" value="50" min="10" max="200" step="10"
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Request up to this many universities (10-200). Lower numbers are faster and more accurate. Higher numbers may cause timeouts or AI hallucinations.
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
                                                    <span class="block text-sm text-gray-500 dark:text-gray-400">If a university already exists, update its information</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="flex items-center justify-end pt-6 border-t border-gray-200 dark:border-gray-700">
                                        <button type="submit" 
                                                :disabled="!selectedCountry || !selectedModel"
                                                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            Search Universities
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- AI Search Instructions Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm sticky top-6">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">AI Search Instructions</h3>
                                
                                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">1. Select Country</h4>
                                        <p>Choose the country to search for universities.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">2. Choose AI Model</h4>
                                        <p>Select an AI model. Models with web search capabilities (like Perplexity Sonar) work best.</p>
                                    </div>

                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">3. Filter by Type</h4>
                                        <p>Optionally filter by public or private universities. For countries with many universities, search separately to maximize results.</p>
                                    </div>

                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">4. Set Limit</h4>
                                        <p>Specify how many universities to find (10-200). Start with smaller numbers to test, then increase if needed.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">5. Set Import Mode</h4>
                                        <p>Decide whether to skip or update existing universities.</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">6. Search & Preview</h4>
                                        <p>Click "Search Universities" to let AI find universities. Review the results before importing.</p>
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-purple-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                            <p class="font-medium text-gray-900 dark:text-white mb-1">AI-Powered Search</p>
                                            <p>This feature uses AI with web search to find real universities. <strong>Use Perplexity Sonar models</strong> for best results - they have actual web search capabilities and are less likely to hallucinate.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                            <p class="font-medium text-gray-900 dark:text-white mb-1">Pro Tips</p>
                                            <p><strong>Experiment:</strong> Try different limits (30, 50, 100) to find what works best for each country.</p>
                                            <p class="mt-1"><strong>Batch searching:</strong> For large countries, search public (limit 50) then private (limit 50) separately for better coverage.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                            <p class="font-medium text-gray-900 dark:text-white mb-1">Preview First</p>
                                            <p>You'll see a preview of all found universities and can check for duplicates before confirming the import.</p>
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
</div>

<script>
// Alpine.js component for AI search import form
function aiSearchImportForm() {
    return {
        countryDropdownOpen: false,
        selectedCountry: '',
        selectedCountryName: '',
        countrySearchQuery: '',
        selectedModel: '',
        loadingModels: true,
        models: [],
        countries: [
            @foreach(\App\Models\Country::where('is_active', true)->orderBy('name')->get() as $country)
                { code: '{{ $country->code }}', name: '{{ $country->name }}' },
            @endforeach
        ],
        
        init() {
            this.loadModels();
        },
        
        async loadModels() {
            try {
                const response = await fetch('{{ route("settings.api.enabled-models") }}');
                const data = await response.json();
                
                if (data.success && data.models) {
                    this.models = data.models;
                    
                    // Find and select Perplexity/Sonar model by default
                    const perplexityModel = this.models.find(m => 
                        m.id.toLowerCase().includes('sonar') || 
                        m.id.toLowerCase().includes('perplexity')
                    );
                    
                    if (perplexityModel) {
                        this.selectedModel = perplexityModel.id;
                    } else if (this.models.length > 0) {
                        this.selectedModel = this.models[0].id;
                    }
                }
            } catch (error) {
                console.error('Failed to load models:', error);
            } finally {
                this.loadingModels = false;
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

