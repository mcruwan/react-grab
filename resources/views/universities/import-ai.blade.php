@extends('layouts.app')

@section('title', 'Import Universities')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ activeTab: 'csv' }">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Import Universities</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Upload a CSV file or paste university names to bulk import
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

    <!-- Tab Buttons -->
    <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
        <nav class="flex space-x-8">
            <button @click="activeTab = 'csv'" 
                    :class="activeTab === 'csv' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                CSV Import
            </button>
            <button @click="activeTab = 'text'" 
                    :class="activeTab === 'text' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Quick Text Import
            </button>
            <button @click="activeTab = 'ai'" 
                    :class="activeTab === 'ai' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                AI Search Import
            </button>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- CSV Import Form -->
        <div class="lg:col-span-2" x-show="activeTab === 'csv'" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Upload CSV File</h2>
                    
                    <form action="{{ route('universities.import.preview') }}" method="POST" enctype="multipart/form-data" id="import-form">
                        @csrf
                        
                        <!-- File Upload Area -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                CSV File *
                            </label>
                            <div id="drop-zone" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:border-gray-400 dark:hover:border-gray-500 transition-colors">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                        <label for="csv_file" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                            <span>Upload a file</span>
                                            <input id="csv_file" name="csv_file" type="file" accept=".csv,.txt" required class="sr-only" onchange="displayFileName(this)">
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        CSV or TXT up to 10MB
                                    </p>
                                    <p id="file-name" class="text-sm font-medium text-gray-900 dark:text-white mt-2"></p>
                                </div>
                            </div>
                            @error('csv_file')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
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
                                        <span class="block text-sm text-gray-500 dark:text-gray-400">If a university already exists (same name + country), skip it and leave unchanged</span>
                                    </span>
                                </label>
                                <label class="flex items-start">
                                    <input type="radio" name="import_mode" value="update" class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3">
                                        <span class="block text-sm font-medium text-gray-900 dark:text-white">Update existing</span>
                                        <span class="block text-sm text-gray-500 dark:text-gray-400">If a university already exists, update its information with CSV data (empty cells won't overwrite existing data)</span>
                                    </span>
                                </label>
                            </div>
                            @error('import_mode')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('universities.import.template') }}" 
                               class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download Template
                            </a>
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

        <!-- Quick Text Import Form -->
        <div class="lg:col-span-2" x-show="activeTab === 'text'" x-transition x-data="textImportForm()">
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
        <div class="lg:col-span-1" x-show="activeTab === 'csv'" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm sticky top-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Instructions</h3>
                    
                    <div class="space-y-4 text-sm text-gray-600 dark:text-gray-400">
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">1. Download Template</h4>
                            <p>Click "Download Template" to get a CSV file with all required columns and examples.</p>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">2. Prepare Your Data</h4>
                            <p>Fill in the CSV with your university data. Only <strong>name</strong> and <strong>country</strong> are required.</p>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">3. Rankings Data</h4>
                            <p>Include rankings from QS, THE, or ARWU by filling the respective columns. Rankings are optional.</p>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">4. Upload & Import</h4>
                            <p>Choose your import mode and upload the file. The system will validate and process each row.</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Field Reference</h4>
                        <div class="space-y-2 text-xs">
                            <div>
                                <span class="font-medium text-gray-900 dark:text-white">type:</span>
                                <span class="text-gray-600 dark:text-gray-400"> public, private, private_non_profit</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-900 dark:text-white">status:</span>
                                <span class="text-gray-600 dark:text-gray-400"> active, inactive</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-900 dark:text-white">research_output:</span>
                                <span class="text-gray-600 dark:text-gray-400"> very_high, high, medium, low</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-900 dark:text-white">country:</span>
                                <span class="text-gray-600 dark:text-gray-400"> ISO 2-letter code (e.g., US, GB, CN)</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                <p class="font-medium text-gray-900 dark:text-white mb-1">Tip</p>
                                <p>Leave cells empty to skip those fields. Empty cells won't overwrite existing data when updating.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Import Instructions Sidebar -->
        <div class="lg:col-span-1" x-show="activeTab === 'text'" x-transition>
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
                            <p>Click "Import Universities" to process the list. You'll see a summary of results.</p>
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

        <!-- AI Search Import Form -->
        <div class="lg:col-span-2" x-show="activeTab === 'ai'" x-transition x-data="aiSearchImportForm()">
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">AI Search Import</h2>
                    
                    <form action="{{ route('universities.import.ai.preview') }}" method="POST" @submit="handleSubmit">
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
                                :disabled="loadingModels || searching">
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
                                Models with web search capabilities (like Perplexity Sonar) work best for this task.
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

                        <!-- Error Display -->
                        <div x-show="error" class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                            <div class="flex">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm text-red-700 dark:text-red-300" x-text="error"></p>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit" 
                                    :disabled="searching || !selectedCountry || !selectedModel"
                                    class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg x-show="!searching" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <svg x-show="searching" class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="searching ? 'Searching...' : 'Search Universities'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- AI Search Instructions Sidebar -->
        <div class="lg:col-span-1" x-show="activeTab === 'ai'" x-transition>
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
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">3. Set Import Mode</h4>
                            <p>Decide whether to skip or update existing universities.</p>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">4. Search & Preview</h4>
                            <p>Click "Search Universities" to let AI find all universities in that country. Review the results before importing.</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-purple-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3 text-xs text-gray-600 dark:text-gray-400">
                                <p class="font-medium text-gray-900 dark:text-white mb-1">AI-Powered</p>
                                <p>This feature uses AI to search online for officially recognized universities in the selected country. Results may vary by model.</p>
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

    <!-- Data Structure Info -->
    <div class="mt-8 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6" x-show="activeTab === 'csv'" x-transition>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">CSV Structure - 67 Total Fields</h3>
            <button type="button" onclick="copyStructureToClipboard(event)" 
                    class="inline-flex items-center px-4 py-2 border border-blue-300 dark:border-blue-600 rounded-md shadow-sm text-sm font-medium text-blue-700 dark:text-blue-300 bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-blue-900/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>Copy as Markdown</span>
            </button>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2">Basic Information (7)</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400">
                    <li><strong>name</strong> (required)</li>
                    <li><strong>country</strong> (required)</li>
                    <li>city</li>
                    <li>established_year</li>
                    <li>website_url</li>
                    <li>type</li>
                    <li>status</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2">Statistics & Additional (10)</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400">
                    <li>total_students</li>
                    <li>total_faculty</li>
                    <li>international_students_count</li>
                    <li>international_faculty_count</li>
                    <li>research_output</li>
                    <li>subject_strengths</li>
                    <li>affiliations</li>
                    <li>accreditations</li>
                    <li>description</li>
                    <li>notes</li>
                </ul>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2 mt-4">Metadata (2)</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400">
                    <li>data_source</li>
                    <li>logo_url</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2">QS Rankings (29) 🆕</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400 text-xs">
                    <li><strong>Basic:</strong> qs_year, qs_world_ranking, qs_regional_ranking, qs_previous_rank, qs_overall_score</li>
                    <li><strong>Metadata:</strong> qs_region, qs_size, qs_focus</li>
                    <li><strong>Scores (10):</strong> qs_academic_reputation, qs_employer_reputation, qs_faculty_student_ratio, qs_citations_per_faculty, qs_international_faculty_ratio, qs_international_student_ratio, qs_international_research_network, qs_employment_outcomes, qs_sustainability, qs_isd_score 🆕</li>
                    <li><strong>Ranks (10):</strong> qs_academic_reputation_rank, qs_employer_reputation_rank, qs_faculty_student_ratio_rank, qs_citations_per_faculty_rank, qs_international_faculty_ratio_rank, qs_international_student_ratio_rank, qs_international_research_network_rank, qs_employment_outcomes_rank, qs_sustainability_rank, qs_isd_rank 🆕</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2">THE Rankings (9)</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400 text-xs">
                    <li><strong>Basic:</strong> the_year, the_world_ranking, the_regional_ranking, the_overall_score</li>
                    <li><strong>Metrics:</strong> the_teaching, the_research, the_citations, the_industry_income, the_international_outlook</li>
                </ul>
                <h4 class="font-medium text-gray-900 dark:text-white mb-2 mt-4">ARWU Rankings (10)</h4>
                <ul class="space-y-1 text-gray-600 dark:text-gray-400 text-xs">
                    <li><strong>Basic:</strong> arwu_year, arwu_world_ranking, arwu_regional_ranking, arwu_overall_score</li>
                    <li><strong>Metrics:</strong> arwu_alumni, arwu_award, arwu_hici, arwu_ns, arwu_pub, arwu_pcp</li>
                </ul>
            </div>
        </div>
        
        <!-- Additional Details -->
        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <h4 class="font-medium text-gray-900 dark:text-white mb-3">📊 QS Fields Breakdown</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-gray-600 dark:text-gray-400">
                <div>
                    <p class="font-medium text-gray-900 dark:text-white mb-1">Metadata (4 fields):</p>
                    <ul class="space-y-0.5 ml-4 list-disc">
                        <li>qs_previous_rank - Track ranking changes</li>
                        <li>qs_region - Americas/Europe/Asia/Oceania</li>
                        <li>qs_size - S/M/L/XL</li>
                        <li>qs_focus - FC/FO/CO</li>
                    </ul>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white mb-1">Scores (10 fields):</p>
                    <ul class="space-y-0.5 ml-4 list-disc">
                        <li>9 standard metrics (0-100)</li>
                        <li>qs_isd_score - <span class="text-blue-600 dark:text-blue-400 font-medium">NEW 2026 metric!</span></li>
                    </ul>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white mb-1">Individual Ranks (10 fields):</p>
                    <ul class="space-y-0.5 ml-4 list-disc">
                        <li>*_rank for each metric score</li>
                        <li>Shows position in that specific metric</li>
                        <li>qs_isd_rank - <span class="text-blue-600 dark:text-blue-400 font-medium">NEW 2026!</span></li>
                    </ul>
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
        searching: false,
        error: null,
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
                this.error = 'Failed to load AI models. Please check your API settings.';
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
        },
        
        handleSubmit(e) {
            this.searching = true;
            this.error = null;
        }
    };
}

function displayFileName(input) {
    const fileNameDisplay = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileNameDisplay.textContent = '📄 ' + input.files[0].name;
    } else {
        fileNameDisplay.textContent = '';
    }
}

// Drag and drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('csv_file');
    
    if (!dropZone || !fileInput) return;
    
    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    // Highlight drop zone when item is dragged over it
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight(e) {
        dropZone.classList.add('border-blue-500', 'dark:border-blue-400', 'bg-blue-50', 'dark:bg-blue-900/10');
    }
    
    function unhighlight(e) {
        dropZone.classList.remove('border-blue-500', 'dark:border-blue-400', 'bg-blue-50', 'dark:bg-blue-900/10');
    }
    
    // Handle dropped files
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const file = files[0];
            
            // Check file type
            const validTypes = ['text/csv', 'text/plain', 'application/vnd.ms-excel'];
            const validExtensions = ['.csv', '.txt'];
            const fileExtension = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
            
            if (!validTypes.includes(file.type) && !validExtensions.includes(fileExtension)) {
                alert('Please upload a CSV or TXT file.');
                return;
            }
            
            // Check file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File size must be less than 10MB.');
                return;
            }
            
            // Set the file to the input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;
            
            // Display the file name
            displayFileName(fileInput);
        }
    }
});

// Copy structure to clipboard function
function copyStructureToClipboard(event) {
    const markdown = `# University Import CSV Structure

**Total Fields: 67**

## Basic Information (7 fields)
**Required:** name, country

- \`name\` (required) - University name
- \`country\` (required) - Country name
- \`city\` - City name
- \`established_year\` - Year founded
- \`website_url\` - Official website URL
- \`type\` - Public/Private
- \`status\` - Active/Inactive

## Statistics & Additional Information (10 fields)

- \`total_students\` - Total number of students
- \`total_faculty\` - Total number of faculty members
- \`international_students_count\` - Number of international students
- \`international_faculty_count\` - Number of international faculty
- \`research_output\` - Research publications count
- \`subject_strengths\` - Strong subject areas
- \`affiliations\` - Academic affiliations
- \`accreditations\` - Accreditation bodies
- \`description\` - University description
- \`notes\` - Additional notes

## Metadata (2 fields)

- \`data_source\` - Source of the data
- \`logo_url\` - URL to university logo

## QS Rankings (29 fields) 🆕

### Basic QS Fields (5)
- \`qs_year\` - Ranking year
- \`qs_world_ranking\` - World rank position
- \`qs_regional_ranking\` - Regional rank position
- \`qs_previous_rank\` - Previous year's rank
- \`qs_overall_score\` - Overall score (0-100)

### QS Metadata (4)
- \`qs_region\` - Region (Americas/Europe/Asia/Oceania/Africa)
- \`qs_size\` - University size (S/M/L/XL)
- \`qs_focus\` - Research focus (FC/FO/CO)

### QS Metric Scores (10) - All 0-100
- \`qs_academic_reputation\` - Academic reputation score
- \`qs_employer_reputation\` - Employer reputation score
- \`qs_faculty_student_ratio\` - Faculty to student ratio score
- \`qs_citations_per_faculty\` - Citations per faculty score
- \`qs_international_faculty_ratio\` - International faculty ratio score
- \`qs_international_student_ratio\` - International student ratio score
- \`qs_international_research_network\` - International research network score
- \`qs_employment_outcomes\` - Employment outcomes score
- \`qs_sustainability\` - Sustainability score
- \`qs_isd_score\` - **International Student Diversity score (NEW 2026)**

### QS Individual Metric Ranks (10)
- \`qs_academic_reputation_rank\` - Rank in academic reputation
- \`qs_employer_reputation_rank\` - Rank in employer reputation
- \`qs_faculty_student_ratio_rank\` - Rank in faculty/student ratio
- \`qs_citations_per_faculty_rank\` - Rank in citations per faculty
- \`qs_international_faculty_ratio_rank\` - Rank in international faculty ratio
- \`qs_international_student_ratio_rank\` - Rank in international student ratio
- \`qs_international_research_network_rank\` - Rank in international research network
- \`qs_employment_outcomes_rank\` - Rank in employment outcomes
- \`qs_sustainability_rank\` - Rank in sustainability
- \`qs_isd_rank\` - **Rank in International Student Diversity (NEW 2026)**

## THE Rankings (9 fields)

### Basic THE Fields (4)
- \`the_year\` - Ranking year
- \`the_world_ranking\` - World rank position
- \`the_regional_ranking\` - Regional rank position
- \`the_overall_score\` - Overall score (0-100)

### THE Metrics (5)
- \`the_teaching\` - Teaching score
- \`the_research\` - Research score
- \`the_citations\` - Citations score
- \`the_industry_income\` - Industry income score
- \`the_international_outlook\` - International outlook score

## ARWU Rankings (10 fields)

### Basic ARWU Fields (4)
- \`arwu_year\` - Ranking year
- \`arwu_world_ranking\` - World rank position
- \`arwu_regional_ranking\` - Regional rank position
- \`arwu_overall_score\` - Overall score (0-100)

### ARWU Metrics (6)
- \`arwu_alumni\` - Alumni score
- \`arwu_award\` - Award score
- \`arwu_hici\` - HiCi score
- \`arwu_ns\` - N&S score
- \`arwu_pub\` - PUB score
- \`arwu_pcp\` - PCP score

---

## Important Notes

1. **Required Fields:** Only \`name\` and \`country\` are required
2. **Rankings:** All ranking fields are optional
3. **Multiple Rankings:** You can include QS, THE, and/or ARWU data in the same import
4. **Updates:** If a university exists, the import will update it based on your import mode selection
5. **CSV Format:** Use commas as delimiters, wrap text with commas in quotes
6. **File Size:** Maximum 10MB
7. **Encoding:** UTF-8 recommended

## Download Template
Download the template CSV file from the import page to see examples of all fields with sample data.`;

    navigator.clipboard.writeText(markdown).then(() => {
        // Find the button and update text
        const button = event.target.closest('button');
        const span = button.querySelector('span');
        const originalText = span.textContent;
        span.textContent = '✓ Copied!';
        
        setTimeout(() => {
            span.textContent = originalText;
        }, 2000);
    }).catch(err => {
        alert('Failed to copy to clipboard. Please try again.');
        console.error('Copy failed:', err);
    });
}
</script>
@endsection

