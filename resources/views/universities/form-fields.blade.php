<!-- AI Lookup Section -->
<div class="bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-lg border border-purple-200 dark:border-purple-700 shadow-sm p-6 mb-6" x-data="universityAiLookup()">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">AI-Powered Lookup</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Search online for university information</p>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <!-- Model Selector -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">AI Model</label>
            <select x-model="selectedModel" id="ai_model_selector"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                :disabled="loading">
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
        </div>

        <!-- Find Information Button -->
        <div class="flex items-center space-x-3">
            <button type="button" @click="findInformation()" 
                :disabled="loading || !selectedModel || !canSearch()"
                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 disabled:from-gray-400 disabled:to-gray-500 text-white text-sm font-medium rounded-lg transition-all shadow-sm disabled:cursor-not-allowed">
                <template x-if="!loading">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Find Information
                    </span>
                </template>
                <template x-if="loading">
                    <span class="flex items-center">
                        <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Searching...
                    </span>
                </template>
            </button>
            <p class="text-sm text-gray-500 dark:text-gray-400" x-show="!canSearch()">
                Enter university name first
            </p>
        </div>

        <!-- Status Messages -->
        <div x-show="error" x-cloak class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="ml-3 text-sm text-red-700 dark:text-red-300" x-text="error"></p>
            </div>
        </div>

        <div x-show="success" x-cloak class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-green-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm text-green-700 dark:text-green-300" x-text="success"></p>
                    <!-- API Cost Display -->
                    <div x-show="usageInfo" class="mt-2 flex items-center space-x-3 text-xs text-green-600 dark:text-green-400">
                        <span class="flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="formatCost(usageInfo.cost)"></span>
                        </span>
                        <span class="text-green-400 dark:text-green-600">•</span>
                        <span x-text="usageInfo.total_tokens + ' tokens'"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 1: Basic Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">University Name *</label>
            <input type="text" name="name" id="field_name" value="{{ old('name', $university->name ?? '') }}" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            @error('name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country *</label>
            <select name="country" id="field_country" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Country</option>
                @foreach(config('academic_options.countries') as $code => $name)
                    <option value="{{ $code }}" {{ old('country', $university->country ?? '') == $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            @error('country')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City *</label>
            <input type="text" name="city" id="field_city" value="{{ old('city', $university->city ?? '') }}" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            @error('city')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Established Year</label>
            <input type="number" name="established_year" id="field_established_year" value="{{ old('established_year', $university->established_year ?? '') }}" min="1000" max="{{ date('Y') + 10 }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Website URL</label>
            <input type="url" name="website_url" id="field_website_url" value="{{ old('website_url', $university->website_url ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
            <select name="type" id="field_type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Type</option>
                @foreach(config('academic_options.university_types') as $key => $label)
                    <option value="{{ $key }}" {{ old('type', $university->type ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
            <select name="status" id="field_status" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                @foreach(config('academic_options.university_status') as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $university->status ?? 'active') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- Section 2: QS Rankings -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6" x-data="qsRankingsLookup()">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">QS Rankings</h2>
        <button type="button" @click="findQsRankings()" 
            :disabled="loading || !canSearch()"
            class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 disabled:from-gray-400 disabled:to-gray-500 text-white text-xs font-medium rounded-lg transition-all shadow-sm disabled:cursor-not-allowed">
            <template x-if="!loading">
                <span class="flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search QS Rankings
                </span>
            </template>
            <template x-if="loading">
                <span class="flex items-center">
                    <svg class="animate-spin w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Searching...
                </span>
            </template>
        </button>
    </div>
    
    <!-- QS Search Status Messages -->
    <div x-show="error" x-cloak class="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3">
        <p class="text-sm text-red-700 dark:text-red-300" x-text="error"></p>
    </div>
    <div x-show="success" x-cloak class="mb-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3">
        <p class="text-sm text-green-700 dark:text-green-300" x-text="success"></p>
        <!-- API Cost Display -->
        <div x-show="usageInfo" class="mt-2 flex items-center space-x-3 text-xs text-green-600 dark:text-green-400">
            <span class="flex items-center">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="formatCost(usageInfo.cost)"></span>
            </span>
            <span class="text-green-400 dark:text-green-600">•</span>
            <span x-text="usageInfo.total_tokens + ' tokens'"></span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QS World Ranking</label>
            <input type="number" name="qs_world_ranking" id="field_qs_world_ranking" value="{{ old('qs_world_ranking', $university->qs_world_ranking ?? '') }}" min="1" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QS Asia Ranking</label>
            <input type="number" name="qs_asia_ranking" id="field_qs_asia_ranking" value="{{ old('qs_asia_ranking', $university->qs_asia_ranking ?? '') }}" min="1" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Overall Score (0-100)</label>
            <input type="number" name="qs_overall_score" id="field_qs_overall_score" value="{{ old('qs_overall_score', $university->qs_overall_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Academic Reputation Score</label>
            <input type="number" name="academic_reputation_score" id="field_academic_reputation_score" value="{{ old('academic_reputation_score', $university->academic_reputation_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Employer Reputation Score</label>
            <input type="number" name="employer_reputation_score" id="field_employer_reputation_score" value="{{ old('employer_reputation_score', $university->employer_reputation_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Faculty/Student Ratio Score</label>
            <input type="number" name="faculty_student_ratio_score" id="field_faculty_student_ratio_score" value="{{ old('faculty_student_ratio_score', $university->faculty_student_ratio_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Citations per Faculty Score</label>
            <input type="number" name="citations_per_faculty_score" id="field_citations_per_faculty_score" value="{{ old('citations_per_faculty_score', $university->citations_per_faculty_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Faculty Ratio Score</label>
            <input type="number" name="international_faculty_ratio_score" id="field_international_faculty_ratio_score" value="{{ old('international_faculty_ratio_score', $university->international_faculty_ratio_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Student Ratio Score</label>
            <input type="number" name="international_student_ratio_score" id="field_international_student_ratio_score" value="{{ old('international_student_ratio_score', $university->international_student_ratio_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Research Network Score</label>
            <input type="number" name="international_research_network_score" id="field_international_research_network_score" value="{{ old('international_research_network_score', $university->international_research_network_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Employment Outcomes Score</label>
            <input type="number" name="employment_outcomes_score" id="field_employment_outcomes_score" value="{{ old('employment_outcomes_score', $university->employment_outcomes_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sustainability Score</label>
            <input type="number" name="sustainability_score" id="field_sustainability_score" value="{{ old('sustainability_score', $university->sustainability_score ?? '') }}" min="0" max="100" step="0.01" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>
    </div>
</div>

<!-- Section 3: Statistics -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Statistics</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Students</label>
            <input type="number" name="total_students" id="field_total_students" value="{{ old('total_students', $university->total_students ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Faculty</label>
            <input type="number" name="total_faculty" id="field_total_faculty" value="{{ old('total_faculty', $university->total_faculty ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Students Count</label>
            <input type="number" name="international_students_count" id="field_international_students_count" value="{{ old('international_students_count', $university->international_students_count ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Faculty Count</label>
            <input type="number" name="international_faculty_count" id="field_international_faculty_count" value="{{ old('international_faculty_count', $university->international_faculty_count ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>
    </div>
</div>

<!-- Section 4: Additional Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Additional Information</h2>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Research Output</label>
            <select name="research_output" id="field_research_output" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Level</option>
                @foreach(config('academic_options.research_output') as $key => $label)
                    <option value="{{ $key }}" {{ old('research_output', $university->research_output ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subject Strengths</label>
            <textarea name="subject_strengths" id="field_subject_strengths" rows="3" placeholder="e.g., Engineering, Computer Science, Medicine" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('subject_strengths', $university->subject_strengths ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Affiliations</label>
            <textarea name="affiliations" id="field_affiliations" rows="2" placeholder="Academic associations and memberships" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('affiliations', $university->affiliations ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Accreditations</label>
            <textarea name="accreditations" id="field_accreditations" rows="2" placeholder="Official accreditations" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('accreditations', $university->accreditations ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Logo URL</label>
            <input type="url" name="logo_url" id="field_logo_url" value="{{ old('logo_url', $university->logo_url ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
            <textarea name="description" id="field_description" rows="3" placeholder="Brief description of the university" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('description', $university->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
            <textarea name="notes" id="field_notes" rows="3" placeholder="Internal notes" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('notes', $university->notes ?? '') }}</textarea>
        </div>
    </div>
</div>

<!-- AI Lookup JavaScript -->
<script>
function universityAiLookup() {
    return {
        models: [],
        selectedModel: '',
        loadingModels: true,
        loading: false,
        error: null,
        success: null,
        usageInfo: null,
        universityName: '',

        init() {
            this.loadModels();
            this.setupNameWatcher();
        },

        setupNameWatcher() {
            const nameField = document.getElementById('field_name');
            if (nameField) {
                // Get initial value
                this.universityName = nameField.value.trim();
                
                // Watch for changes
                nameField.addEventListener('input', (e) => {
                    this.universityName = e.target.value.trim();
                });
            }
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

        canSearch() {
            return this.universityName.length >= 3;
        },

        formatCost(cost) {
            if (cost === null || cost === undefined) return 'Cost: N/A';
            // Cost is typically in dollars from OpenRouter
            if (cost < 0.01) {
                return 'Cost: $' + cost.toFixed(6);
            } else if (cost < 0.10) {
                return 'Cost: $' + cost.toFixed(4);
            }
            return 'Cost: $' + cost.toFixed(2);
        },

        async findInformation() {
            this.loading = true;
            this.error = null;
            this.success = null;
            this.usageInfo = null;

            const nameField = document.getElementById('field_name');
            const countryField = document.getElementById('field_country');

            const universityName = nameField ? nameField.value.trim() : '';
            const country = countryField ? countryField.value : '';

            if (!universityName) {
                this.error = 'Please enter a university name first.';
                this.loading = false;
                return;
            }

            if (!this.selectedModel) {
                this.error = 'Please select an AI model.';
                this.loading = false;
                return;
            }

            try {
                const response = await fetch('{{ route("universities.ai-lookup") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_name: universityName,
                        country: country,
                        model_id: this.selectedModel,
                    }),
                });

                const data = await response.json();

                if (data.success && data.data) {
                    this.populateForm(data.data);
                    this.success = 'Information found and populated! Please review the data.';
                    // Store usage info for display
                    if (data.usage) {
                        this.usageInfo = data.usage;
                    }
                } else {
                    this.error = data.message || 'Failed to fetch university information.';
                }
            } catch (error) {
                console.error('AI lookup failed:', error);
                this.error = 'An error occurred while searching. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        populateForm(data) {
            const fields = [
                'city', 'established_year', 'website_url', 'type', 'status',
                'qs_world_ranking', 'qs_asia_ranking', 'qs_overall_score',
                'academic_reputation_score', 'employer_reputation_score',
                'faculty_student_ratio_score', 'citations_per_faculty_score',
                'international_faculty_ratio_score', 'international_student_ratio_score',
                'international_research_network_score', 'employment_outcomes_score',
                'sustainability_score', 'total_students', 'total_faculty',
                'international_students_count', 'international_faculty_count',
                'research_output', 'subject_strengths', 'affiliations',
                'accreditations', 'logo_url', 'description'
            ];

            // Also handle country if provided
            if (data.country) {
                const countryField = document.getElementById('field_country');
                if (countryField && !countryField.value) {
                    // Try to find matching country code
                    const options = countryField.querySelectorAll('option');
                    for (const option of options) {
                        if (option.text.toLowerCase() === data.country.toLowerCase() ||
                            option.value.toLowerCase() === data.country.toLowerCase()) {
                            countryField.value = option.value;
                            break;
                        }
                    }
                }
            }

            fields.forEach(field => {
                const value = data[field];
                if (value !== null && value !== undefined && value !== '') {
                    const element = document.getElementById('field_' + field);
                    if (element) {
                        // Handle select elements
                        if (element.tagName === 'SELECT') {
                            const options = element.querySelectorAll('option');
                            let matched = false;
                            for (const option of options) {
                                if (option.value.toLowerCase() === String(value).toLowerCase()) {
                                    element.value = option.value;
                                    matched = true;
                                    break;
                                }
                            }
                            // If no exact match, try partial match for type field
                            if (!matched && field === 'type') {
                                const valueStr = String(value).toLowerCase();
                                if (valueStr.includes('public')) {
                                    element.value = 'public';
                                } else if (valueStr.includes('private') && valueStr.includes('non')) {
                                    element.value = 'private_non_profit';
                                } else if (valueStr.includes('private')) {
                                    element.value = 'private';
                                }
                            }
                        } else {
                            element.value = value;
                        }
                        
                        // Trigger change event for any listeners
                        element.dispatchEvent(new Event('change', { bubbles: true }));
                        element.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                }
            });
        }
    };
}

function qsRankingsLookup() {
    return {
        loading: false,
        error: null,
        success: null,
        usageInfo: null,

        canSearch() {
            const nameField = document.getElementById('field_name');
            return nameField && nameField.value.trim().length >= 3;
        },

        getSelectedModel() {
            const modelSelector = document.getElementById('ai_model_selector');
            return modelSelector ? modelSelector.value : '';
        },

        formatCost(cost) {
            if (cost === null || cost === undefined) return 'Cost: N/A';
            if (cost < 0.01) {
                return 'Cost: $' + cost.toFixed(6);
            } else if (cost < 0.10) {
                return 'Cost: $' + cost.toFixed(4);
            }
            return 'Cost: $' + cost.toFixed(2);
        },

        async findQsRankings() {
            this.loading = true;
            this.error = null;
            this.success = null;
            this.usageInfo = null;

            const nameField = document.getElementById('field_name');
            const countryField = document.getElementById('field_country');
            const modelId = this.getSelectedModel();

            const universityName = nameField ? nameField.value.trim() : '';
            const country = countryField ? countryField.value : '';

            if (!universityName) {
                this.error = 'Please enter a university name first.';
                this.loading = false;
                return;
            }

            if (!modelId) {
                this.error = 'Please select an AI model in the AI-Powered Lookup section above.';
                this.loading = false;
                return;
            }

            try {
                const response = await fetch('{{ route("universities.ai-lookup-qs") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_name: universityName,
                        country: country,
                        model_id: modelId,
                    }),
                });

                const data = await response.json();

                if (data.success && data.data) {
                    this.populateQsFields(data.data);
                    const fieldsFound = Object.keys(data.data).length;
                    this.success = `QS Rankings data found! ${fieldsFound} field(s) populated.`;
                    // Store usage info for display
                    if (data.usage) {
                        this.usageInfo = data.usage;
                    }
                } else {
                    let errorMsg = data.message || 'Failed to fetch QS rankings data.';
                    if (data.raw_response) {
                        console.log('AI Response:', data.raw_response);
                        errorMsg += ' Check console for AI response.';
                    }
                    this.error = errorMsg;
                }
            } catch (error) {
                console.error('QS Rankings lookup failed:', error);
                this.error = 'An error occurred while searching. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        populateQsFields(data) {
            const qsFields = [
                'qs_world_ranking', 'qs_asia_ranking', 'qs_overall_score',
                'academic_reputation_score', 'employer_reputation_score',
                'faculty_student_ratio_score', 'citations_per_faculty_score',
                'international_faculty_ratio_score', 'international_student_ratio_score',
                'international_research_network_score', 'employment_outcomes_score',
                'sustainability_score'
            ];

            qsFields.forEach(field => {
                const value = data[field];
                if (value !== null && value !== undefined && value !== '') {
                    const element = document.getElementById('field_' + field);
                    if (element) {
                        element.value = value;
                        element.dispatchEvent(new Event('change', { bubbles: true }));
                        element.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                }
            });
        }
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

