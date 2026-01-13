{{-- AI Academic Generator Modal --}}
<div x-data="aiGenerator()" x-cloak>
    {{-- Trigger Button (to be placed wherever needed) --}}
    <button type="button" @click="openModal()"
        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-sm font-medium rounded-lg shadow-sm hover:shadow-md transition-all">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
        </svg>
        Generate with AI
    </button>

    {{-- Modal Overlay --}}
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto">
        
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" 
                 @click="closeModal()"></div>

            {{-- Modal Panel --}}
            <div x-show="showModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative inline-block w-full max-w-lg bg-white dark:bg-gray-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8">
                
                {{-- Header --}}
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-white">AI Profile Generator</h3>
                                <p class="text-sm text-white/80">Generate a realistic academic profile</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            {{-- AI Prompt Badge --}}
                            <x-ai-prompt-badge promptKey="academic_profile_generate" />
                            <button @click="closeModal()" class="text-white/80 hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5">
                    {{-- Error Display --}}
                    <div x-show="error" x-cloak class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-red-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="ml-3 text-sm text-red-700 dark:text-red-300" x-text="error"></p>
                        </div>
                    </div>

                    {{-- AI Model Selection --}}
                    <div class="mb-5" x-data="{ modelDropdownOpen: false }">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            AI Model
                        </label>
                        <div class="relative">
                            {{-- Custom Dropdown Trigger --}}
                            <button type="button"
                                    @click="modelDropdownOpen = !modelDropdownOpen"
                                    @click.away="modelDropdownOpen = false"
                                    :disabled="loading || enabledModels.length === 0"
                                    class="w-full flex items-center justify-between px-3 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                    :class="{ 'ring-2 ring-violet-500 border-violet-500': modelDropdownOpen }">
                                <span class="block truncate" :class="selectedModel ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'">
                                    <template x-if="!selectedModel">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                            Auto-select best model
                                        </span>
                                    </template>
                                    <template x-if="selectedModel">
                                        <span x-text="enabledModels.find(m => m.id === selectedModel)?.name + ' (' + enabledModels.find(m => m.id === selectedModel)?.provider + ')'"></span>
                                    </template>
                                </span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" 
                                     :class="{ 'rotate-180': modelDropdownOpen }"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            {{-- Custom Dropdown Menu --}}
                            <div x-show="modelDropdownOpen"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                
                                {{-- Auto-select Option --}}
                                <button type="button"
                                        @click="selectedModel = ''; saveModelPreference(); modelDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-violet-50 dark:hover:bg-violet-900/20 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': !selectedModel }">
                                    <div class="flex items-center flex-1">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-purple-500 flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900 dark:text-white">Auto-select best model</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">System chooses optimal model</div>
                                        </div>
                                    </div>
                                    <svg x-show="!selectedModel" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                {{-- Divider --}}
                                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                                {{-- Model Options --}}
                                <template x-for="model in enabledModels" :key="model.id">
                                    <button type="button"
                                            @click="selectedModel = model.id; saveModelPreference(); modelDropdownOpen = false"
                                            class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                            :class="{ 'bg-violet-50 dark:bg-violet-900/20': selectedModel === model.id }">
                                        <div class="flex items-center flex-1 min-w-0">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-xs font-bold text-white"
                                                 :class="{
                                                     'bg-gradient-to-br from-emerald-500 to-teal-500': model.provider === 'openai',
                                                     'bg-gradient-to-br from-orange-500 to-amber-500': model.provider === 'anthropic',
                                                     'bg-gradient-to-br from-blue-500 to-indigo-500': model.provider === 'google',
                                                     'bg-gradient-to-br from-pink-500 to-rose-500': model.provider === 'perplexity',
                                                     'bg-gradient-to-br from-gray-500 to-slate-500': !['openai', 'anthropic', 'google', 'perplexity'].includes(model.provider)
                                                 }">
                                                <span x-text="model.provider.substring(0, 2).toUpperCase()"></span>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="font-medium text-gray-900 dark:text-white truncate" x-text="model.name"></div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400 flex items-center space-x-2">
                                                    <span class="capitalize" x-text="model.provider"></span>
                                                    <span class="text-gray-300 dark:text-gray-600">•</span>
                                                    <span x-text="model.pricing?.prompt || 'N/A'"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <svg x-show="selectedModel === model.id" class="w-5 h-5 text-violet-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </template>

                                {{-- Empty State --}}
                                <div x-show="enabledModels.length === 0" class="px-3 py-4 text-center">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">No models configured</p>
                                </div>
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400" x-show="enabledModels.length > 0">
                            <span x-show="selectedModel" class="flex items-center">
                                <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Model selected: <span x-text="selectedModel" class="font-mono ml-1 text-gray-600 dark:text-gray-300"></span>
                            </span>
                            <span x-show="!selectedModel">System will choose the best available model automatically</span>
                        </p>
                        <p class="mt-1 text-xs text-red-500 flex items-center" x-show="enabledModels.length === 0">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            No AI models enabled. Please configure models in <a href="{{ route('settings.api') }}" class="underline hover:text-red-600">API Settings</a>.
                        </p>
                    </div>

                    {{-- University Selection (Required) --}}
                    <div class="mb-5" x-data="{ 
                        uniDropdownOpen: false, 
                        uniSearch: '',
                        universities: @js(\App\Models\University::orderBy('name')->get(['id', 'name', 'country', 'subject_strengths'])),
                        get filteredUniversities() {
                            if (!this.uniSearch) return this.universities.slice(0, 50);
                            const search = this.uniSearch.toLowerCase();
                            return this.universities.filter(u => u.name.toLowerCase().includes(search)).slice(0, 50);
                        },
                        getSelectedUniversity() {
                            return this.universities.find(u => u.id == universityId);
                        },
                        selectUniversity(uni) {
                            universityId = uni.id;
                            this.uniDropdownOpen = false;
                            this.uniSearch = '';
                            // Auto-select subject area based on university strengths
                            this.autoSelectSubjectArea(uni);
                        },
                        autoSelectSubjectArea(uni) {
                            if (!uni.subject_strengths) return;
                            
                            const strengths = uni.subject_strengths.toLowerCase();
                            
                            // Mapping keywords to subject areas
                            const mappings = [
                                {
                                    area: 'engineering_technology',
                                    keywords: ['engineering', 'computer', 'technology', 'computing', 'software', 'electrical', 'mechanical', 'civil', 'it', 'information technology', 'data science', 'artificial intelligence', 'robotics', 'aerospace']
                                },
                                {
                                    area: 'life_sciences_medicine',
                                    keywords: ['medicine', 'medical', 'health', 'biology', 'biomedical', 'pharmacy', 'nursing', 'dentistry', 'veterinary', 'life science', 'biotechnology', 'genetics', 'neuroscience', 'public health']
                                },
                                {
                                    area: 'natural_sciences',
                                    keywords: ['physics', 'chemistry', 'mathematics', 'math', 'statistics', 'astronomy', 'geology', 'environmental', 'earth science', 'material science', 'natural science']
                                },
                                {
                                    area: 'arts_humanities',
                                    keywords: ['arts', 'humanities', 'history', 'philosophy', 'literature', 'language', 'linguistics', 'music', 'fine arts', 'design', 'architecture', 'theology', 'cultural', 'media', 'communication', 'journalism']
                                },
                                {
                                    area: 'social_sciences_management',
                                    keywords: ['business', 'management', 'economics', 'finance', 'accounting', 'marketing', 'law', 'psychology', 'sociology', 'political', 'international relations', 'education', 'social science', 'public administration', 'hospitality', 'tourism']
                                }
                            ];
                            
                            // Count matches for each area
                            let bestMatch = { area: '', count: 0 };
                            
                            for (const mapping of mappings) {
                                let count = 0;
                                for (const keyword of mapping.keywords) {
                                    if (strengths.includes(keyword)) {
                                        count++;
                                    }
                                }
                                if (count > bestMatch.count) {
                                    bestMatch = { area: mapping.area, count: count };
                                }
                            }
                            
                            // Only auto-select if we found at least one keyword match
                            if (bestMatch.count > 0) {
                                subjectArea = bestMatch.area;
                            }
                        }
                    }">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            University <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            {{-- Custom Dropdown Trigger --}}
                            <button type="button"
                                    @click="uniDropdownOpen = !uniDropdownOpen; if(uniDropdownOpen) $nextTick(() => $refs.uniSearchInput?.focus())"
                                    @click.away="uniDropdownOpen = false"
                                    :disabled="loading"
                                    class="w-full flex items-center justify-between px-3 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                    :class="{ 'ring-2 ring-violet-500 border-violet-500': uniDropdownOpen }">
                                <span class="block truncate" :class="universityId ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'">
                                    <template x-if="!universityId">
                                        <span>Select a university...</span>
                                    </template>
                                    <template x-if="universityId && getSelectedUniversity()">
                                        <span x-text="getSelectedUniversity().name"></span>
                                    </template>
                                </span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" 
                                     :class="{ 'rotate-180': uniDropdownOpen }"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            {{-- Custom Dropdown Menu --}}
                            <div x-show="uniDropdownOpen"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg overflow-hidden">
                                
                                {{-- Search Input --}}
                                <div class="p-2 border-b border-gray-200 dark:border-gray-700">
                                    <div class="relative">
                                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        <input type="text" 
                                               x-ref="uniSearchInput"
                                               x-model="uniSearch"
                                               @keydown.escape="uniDropdownOpen = false"
                                               placeholder="Search universities..."
                                               class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-violet-500 focus:border-violet-500">
                                    </div>
                                </div>

                                {{-- Options List --}}
                                <div class="max-h-48 overflow-y-auto">
                                    <template x-for="uni in filteredUniversities" :key="uni.id">
                                        <button type="button"
                                                @click="selectUniversity(uni)"
                                                class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                                :class="{ 'bg-violet-50 dark:bg-violet-900/20': universityId == uni.id }">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-gray-900 dark:text-white truncate" x-text="uni.name"></div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    <span x-text="uni.country || 'Unknown'"></span>
                                                </div>
                                            </div>
                                            <svg x-show="universityId == uni.id" class="w-5 h-5 text-violet-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </template>

                                    {{-- No Results --}}
                                    <div x-show="filteredUniversities.length === 0" class="px-3 py-4 text-center">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">No universities found</p>
                                        <p class="text-xs text-gray-400 mt-1">Try a different search term</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            The AI will generate a profile matching this university's context
                        </p>
                    </div>

                    {{-- Subject Area (Optional) --}}
                    <div class="mb-5" x-data="{ subjectDropdownOpen: false }">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Subject Area <span class="text-gray-400 font-normal">(Optional)</span>
                            <span x-show="subjectArea && universityId" class="ml-2 text-xs text-green-600 dark:text-green-400 font-normal">
                                ✓ Auto-selected
                            </span>
                        </label>
                        <div class="relative">
                            {{-- Custom Dropdown Trigger --}}
                            <button type="button"
                                    @click="subjectDropdownOpen = !subjectDropdownOpen"
                                    @click.away="subjectDropdownOpen = false"
                                    :disabled="loading"
                                    class="w-full flex items-center justify-between px-3 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                    :class="{ 'ring-2 ring-violet-500 border-violet-500': subjectDropdownOpen }">
                                <span class="block truncate" :class="subjectArea ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'">
                                    <template x-if="!subjectArea">
                                        <span>AI will choose based on university</span>
                                    </template>
                                    <template x-if="subjectArea === 'arts_humanities'"><span>Arts & Humanities</span></template>
                                    <template x-if="subjectArea === 'engineering_technology'"><span>Engineering & Technology</span></template>
                                    <template x-if="subjectArea === 'life_sciences_medicine'"><span>Life Sciences & Medicine</span></template>
                                    <template x-if="subjectArea === 'natural_sciences'"><span>Natural Sciences</span></template>
                                    <template x-if="subjectArea === 'social_sciences_management'"><span>Social Sciences & Management</span></template>
                                </span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" 
                                     :class="{ 'rotate-180': subjectDropdownOpen }"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            {{-- Custom Dropdown Menu --}}
                            <div x-show="subjectDropdownOpen"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg overflow-hidden">
                                
                                {{-- Auto Option --}}
                                <button type="button"
                                        @click="subjectArea = ''; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border-b border-gray-200 dark:border-gray-700"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': !subjectArea }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-purple-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900 dark:text-white">AI will choose</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Based on university strengths</div>
                                    </div>
                                    <svg x-show="!subjectArea" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                {{-- Subject Options --}}
                                <button type="button" @click="subjectArea = 'arts_humanities'; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': subjectArea === 'arts_humanities' }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rose-500 to-pink-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                        </svg>
                                    </div>
                                    <span class="flex-1 text-gray-900 dark:text-white">Arts & Humanities</span>
                                    <svg x-show="subjectArea === 'arts_humanities'" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <button type="button" @click="subjectArea = 'engineering_technology'; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': subjectArea === 'engineering_technology' }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <span class="flex-1 text-gray-900 dark:text-white">Engineering & Technology</span>
                                    <svg x-show="subjectArea === 'engineering_technology'" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <button type="button" @click="subjectArea = 'life_sciences_medicine'; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': subjectArea === 'life_sciences_medicine' }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-green-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    </div>
                                    <span class="flex-1 text-gray-900 dark:text-white">Life Sciences & Medicine</span>
                                    <svg x-show="subjectArea === 'life_sciences_medicine'" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <button type="button" @click="subjectArea = 'natural_sciences'; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': subjectArea === 'natural_sciences' }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                        </svg>
                                    </div>
                                    <span class="flex-1 text-gray-900 dark:text-white">Natural Sciences</span>
                                    <svg x-show="subjectArea === 'natural_sciences'" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <button type="button" @click="subjectArea = 'social_sciences_management'; subjectDropdownOpen = false"
                                        class="w-full flex items-center px-3 py-2.5 text-left text-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                        :class="{ 'bg-violet-50 dark:bg-violet-900/20': subjectArea === 'social_sciences_management' }">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <span class="flex-1 text-gray-900 dark:text-white">Social Sciences & Management</span>
                                    <svg x-show="subjectArea === 'social_sciences_management'" class="w-5 h-5 text-violet-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Seniority Level (Optional) --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Seniority Level <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>
                        
                        {{-- QS Optimized Option (Recommended) --}}
                        <div class="mb-3">
                            <button type="button"
                                    @click="seniority = seniority === 'qs_optimized' ? '' : 'qs_optimized'"
                                    :class="seniority === 'qs_optimized' ? 'bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/30 dark:to-green-900/30 border-2 border-emerald-500 text-emerald-700 dark:text-emerald-300 shadow-md shadow-emerald-200 dark:shadow-emerald-900/50' : 'bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 hover:border-emerald-300'"
                                    class="w-full px-4 py-3 text-sm font-medium rounded-lg transition-all relative"
                                    :disabled="loading">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-5 h-5 mr-2 flex items-center justify-center">
                                            <svg x-show="seniority === 'qs_optimized'" class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <svg x-show="seniority !== 'qs_optimized'" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="9" stroke-width="2"/>
                                            </svg>
                                        </div>
                                        <span class="font-semibold">QS Survey Optimized</span>
                                        <span class="ml-2 px-2 py-0.5 text-xs bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 rounded-full">Recommended</span>
                                    </div>
                                    <span class="text-xs opacity-70">Max vote weight</span>
                                </div>
                                <p class="text-xs text-left mt-1 opacity-70">Senior professor profiles (12-30 yrs) designed for maximum QS Academic Reputation impact</p>
                            </button>
                        </div>
                        
                        {{-- Standard Options --}}
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" 
                                    @click="seniority = seniority === 'junior' ? '' : 'junior'"
                                    :class="seniority === 'junior' ? 'bg-violet-100 dark:bg-violet-900/30 border-2 border-violet-500 text-violet-700 dark:text-violet-300 shadow-sm' : 'bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600'"
                                    class="px-3 py-2 text-sm font-medium rounded-lg transition-all relative"
                                    :disabled="loading">
                                <svg x-show="seniority === 'junior'" class="absolute top-2 right-2 w-4 h-4 text-violet-600 dark:text-violet-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Junior
                                <span class="block text-xs opacity-70">3-8 years</span>
                            </button>
                            <button type="button"
                                    @click="seniority = seniority === 'mid' ? '' : 'mid'"
                                    :class="seniority === 'mid' ? 'bg-violet-100 dark:bg-violet-900/30 border-2 border-violet-500 text-violet-700 dark:text-violet-300 shadow-sm' : 'bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600'"
                                    class="px-3 py-2 text-sm font-medium rounded-lg transition-all relative"
                                    :disabled="loading">
                                <svg x-show="seniority === 'mid'" class="absolute top-2 right-2 w-4 h-4 text-violet-600 dark:text-violet-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Mid-Career
                                <span class="block text-xs opacity-70">8-18 years</span>
                            </button>
                            <button type="button"
                                    @click="seniority = seniority === 'senior' ? '' : 'senior'"
                                    :class="seniority === 'senior' ? 'bg-violet-100 dark:bg-violet-900/30 border-2 border-violet-500 text-violet-700 dark:text-violet-300 shadow-sm' : 'bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600'"
                                    class="px-3 py-2 text-sm font-medium rounded-lg transition-all relative"
                                    :disabled="loading">
                                <svg x-show="seniority === 'senior'" class="absolute top-2 right-2 w-4 h-4 text-violet-600 dark:text-violet-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Senior
                                <span class="block text-xs opacity-70">18+ years</span>
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            QS Optimized is selected by default for maximum impact
                        </p>
                    </div>

                    {{-- Names Database Option --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Name Source
                        </label>
                        <div class="flex items-center p-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           id="useNameDatabase" 
                                           x-model="useNameDatabase"
                                           :disabled="loading"
                                           class="w-4 h-4 text-purple-600 bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded focus:ring-purple-500">
                                    <label for="useNameDatabase" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Use names from database
                                    </label>
                                </div>
                                <p class="ml-6 text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Use culturally-appropriate names from the internal database instead of AI-generated names
                                </p>
                            </div>
                            <div class="ml-4 text-right" x-show="universityId && nameDbStats">
                                <div class="text-xs text-gray-500 dark:text-gray-400">Available names:</div>
                                <div class="text-sm font-medium" :class="nameDbStats?.has_enough ? 'text-green-600 dark:text-green-400' : 'text-yellow-600 dark:text-yellow-400'" x-text="nameDbStats?.total || 0"></div>
                            </div>
                        </div>
                        <div x-show="useNameDatabase && universityId && nameDbStats && !nameDbStats?.has_enough" 
                             class="mt-2 p-2 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                            <p class="text-xs text-yellow-700 dark:text-yellow-300 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                Limited names available. Consider <a href="{{ route('settings.names.generate') }}" target="_blank" class="underline font-medium">generating more</a>.
                            </p>
                        </div>
                    </div>

                    {{-- Info Box --}}
                    <div class="p-4 bg-violet-50 dark:bg-violet-900/20 rounded-lg border border-violet-200 dark:border-violet-800">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-violet-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <h4 class="text-sm font-medium text-violet-700 dark:text-violet-300">What the AI generates:</h4>
                                <ul class="mt-1 text-xs text-violet-600 dark:text-violet-400 space-y-0.5">
                                    <li>• Culturally appropriate name for the country</li>
                                    <li>• Realistic job title, department, and rank</li>
                                    <li>• Subject areas and specializations</li>
                                    <li>• Publications count and h-index</li>
                                    <li>• Regional knowledge aligned with location</li>
                                </ul>
                                <div class="mt-2 pt-2 border-t border-violet-200 dark:border-violet-700">
                                    <p class="text-xs text-violet-600 dark:text-violet-400">
                                        <strong>QS Optimized:</strong> Generates senior academics with higher credentials for maximum survey vote weight.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-3">
                    <button type="button" @click="closeModal()"
                            :disabled="loading"
                            class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Cancel
                    </button>
                    <button type="button" @click="generate()"
                            :disabled="!universityId || loading"
                            class="px-4 py-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 text-white text-sm font-medium rounded-lg transition-all flex items-center">
                        <template x-if="loading">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <span x-text="loading ? 'Generating...' : 'Generate Profile'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function aiGenerator() {
    return {
        showModal: false,
        loading: false,
        error: null,
        universityId: '',
        subjectArea: '',
        seniority: '',
        selectedModel: '',
        enabledModels: [],
        useNameDatabase: false,
        nameDbStats: null,

        init() {
            // Set default seniority to QS Optimized (recommended)
            this.seniority = 'qs_optimized';
            // Load enabled models
            this.loadEnabledModels();
            // Restore last selected model from localStorage
            const savedModel = localStorage.getItem('ai_generator_model');
            if (savedModel) {
                this.selectedModel = savedModel;
            }
            // Restore use name database preference
            const savedUseNameDb = localStorage.getItem('ai_generator_use_name_db');
            if (savedUseNameDb === 'true') {
                this.useNameDatabase = true;
            }
            // Watch for university changes to load name stats
            this.$watch('universityId', (value) => {
                if (value) {
                    this.loadNameDbStats(value);
                } else {
                    this.nameDbStats = null;
                }
            });
            // Watch for useNameDatabase changes to save preference
            this.$watch('useNameDatabase', (value) => {
                localStorage.setItem('ai_generator_use_name_db', value ? 'true' : 'false');
            });
        },

        async loadNameDbStats(universityId) {
            try {
                // Get university country from universities list
                const uni = this.$el.querySelector('[x-data]')?.__x?.$data?.universities?.find(u => u.id == universityId);
                if (!uni || !uni.country) return;
                
                const response = await fetch(`{{ route('settings.names.count') }}?country_code=${uni.country}`);
                const data = await response.json();
                this.nameDbStats = {
                    total: data.count || 0,
                    has_enough: (data.count || 0) >= 10,
                    by_gender: data.by_gender || {}
                };
            } catch (err) {
                console.error('Failed to load name database stats:', err);
                this.nameDbStats = null;
            }
        },

        async loadEnabledModels() {
            try {
                const response = await fetch('{{ route("settings.api.enabled-models") }}');
                const data = await response.json();
                if (data.models) {
                    this.enabledModels = data.models;
                    // Verify saved model is still valid
                    if (this.selectedModel && !this.enabledModels.find(m => m.id === this.selectedModel)) {
                        this.selectedModel = '';
                        localStorage.removeItem('ai_generator_model');
                    }
                }
            } catch (err) {
                console.error('Failed to load enabled models:', err);
            }
        },

        saveModelPreference() {
            if (this.selectedModel) {
                localStorage.setItem('ai_generator_model', this.selectedModel);
            } else {
                localStorage.removeItem('ai_generator_model');
            }
        },

        openModal() {
            this.showModal = true;
            this.error = null;
            // Refresh models list when opening modal
            this.loadEnabledModels();
        },

        closeModal() {
            if (!this.loading) {
                this.showModal = false;
                this.error = null;
            }
        },

        async generate() {
            if (!this.universityId) {
                this.error = 'Please select a university';
                return;
            }

            if (this.enabledModels.length === 0) {
                this.error = 'No AI models enabled. Please configure models in API Settings.';
                return;
            }

            this.loading = true;
            this.error = null;

            try {
                const response = await fetch('{{ route("academics.generate-ai") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_id: this.universityId,
                        subject_area: this.subjectArea || null,
                        seniority: this.seniority || null,
                        model: this.selectedModel || null,
                        use_name_database: this.useNameDatabase,
                    }),
                });

                const data = await response.json();

                if (data.success && data.redirect_url) {
                    // Profile saved to database, redirect to edit page
                    window.location.href = data.redirect_url;
                } else {
                    this.error = data.error || 'Failed to generate profile. Please try again.';
                }
            } catch (err) {
                console.error('Generation error:', err);
                this.error = 'An error occurred. Please check your API settings and try again.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

