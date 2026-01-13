{{-- AI Profile Completion Modal --}}
<div x-data="aiCompletionModal({{ $academic->id }})" 
     @open-ai-completion.window="openModal()"
     x-cloak>
    
    {{-- Modal Overlay --}}
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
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
                 class="relative inline-block w-full max-w-6xl bg-white dark:bg-gray-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8">
                
                {{-- Header --}}
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-purple-600 to-indigo-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-white">Complete Profile with AI</h3>
                                <p class="text-sm text-white/80">{{ $academic->full_name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            {{-- AI Prompt Badge --}}
                            <x-ai-prompt-badge promptKey="academic_profile_complete" />
                            <button @click="closeModal()" class="text-white/80 hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
                    {{-- Error Display --}}
                    <div x-show="error" x-cloak class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-red-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="ml-3 text-sm text-red-700 dark:text-red-300" x-text="error"></p>
                        </div>
                    </div>

                    {{-- Loading State --}}
                    <div x-show="currentStep === 'loading'" x-cloak class="text-center py-12">
                        <svg class="animate-spin h-12 w-12 mx-auto text-purple-600 dark:text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">Analyzing profile...</p>
                    </div>

                    {{-- Analysis View --}}
                    <div x-show="currentStep === 'analysis'" x-cloak>
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Select the fields you want to generate using AI. The generated content will be consistent with your existing profile data.
                            </p>
                        </div>

                        {{-- Summary Stats --}}
                        <div x-show="analysis" class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                <div class="text-2xl font-bold text-green-700 dark:text-green-300" x-text="existingCount"></div>
                                <div class="text-sm text-green-600 dark:text-green-400">Fields Complete</div>
                            </div>
                            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                                <div class="text-2xl font-bold text-red-700 dark:text-red-300" x-text="missingCount"></div>
                                <div class="text-sm text-red-600 dark:text-red-400">Fields Missing</div>
                            </div>
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <div class="text-2xl font-bold text-blue-700 dark:text-blue-300" x-text="selectedFields.length"></div>
                                <div class="text-sm text-blue-600 dark:text-blue-400">Fields Selected</div>
                            </div>
                        </div>

                        {{-- Field Selection --}}
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            {{-- Existing Fields --}}
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900 dark:text-white flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        Existing Fields
                                    </h4>
                                </div>
                                <div class="space-y-3 max-h-80 overflow-y-auto">
                                    <template x-for="(fields, category) in (analysis?.existing || {})" :key="'existing-' + category">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                                            <h5 class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2" x-text="category"></h5>
                                            <template x-for="(field, key) in fields" :key="'field-' + key">
                                                <div class="text-xs text-gray-600 dark:text-gray-400 mb-1 flex items-start">
                                                    <label class="flex items-start cursor-pointer flex-1">
                                                        <input type="checkbox" :value="key" x-model="selectedFields" 
                                                            class="mt-0.5 mr-2 rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500 dark:focus:ring-purple-400">
                                                        <div class="flex-1">
                                                            <span class="font-medium" x-text="field.label"></span>:
                                                            <span class="text-gray-500 dark:text-gray-500" x-text="field.value"></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    <div x-show="!analysis?.existing || Object.keys(analysis?.existing || {}).length === 0" class="text-center py-6 text-gray-500 dark:text-gray-400 text-sm">
                                        No fields are currently filled
                                    </div>
                                </div>
                            </div>

                            {{-- Missing Fields --}}
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900 dark:text-white flex items-center">
                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                        Missing Fields
                                    </h4>
                                    <button type="button" @click="selectAllMissing()" 
                                        class="text-xs text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                                        Select All Missing
                                    </button>
                                </div>
                                <div class="space-y-3 max-h-80 overflow-y-auto">
                                    <template x-for="(fields, category) in (analysis?.missing || {})" :key="'missing-' + category">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                                            <h5 class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2" x-text="category"></h5>
                                            <template x-for="(label, key) in fields" :key="'field-' + key">
                                                <div class="text-xs text-gray-600 dark:text-gray-400 mb-1">
                                                    <label class="flex items-center cursor-pointer">
                                                        <input type="checkbox" :value="key" x-model="selectedFields" 
                                                            class="mr-2 rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500 dark:focus:ring-purple-400">
                                                        <span x-text="label"></span>
                                                    </label>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    <div x-show="!analysis?.missing || Object.keys(analysis?.missing || {}).length === 0" class="text-center py-6 text-gray-500 dark:text-gray-400 text-sm">
                                        All fields are complete!
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- AI Model Selection --}}
                        <div class="mb-6 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                AI Model
                            </label>
                            <select x-model="selectedModel" :disabled="loading" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:opacity-50">
                                <option value="">Auto-select best model</option>
                                <template x-for="model in enabledModels" :key="model.id">
                                    <option :value="model.id" x-text="model.name + ' (' + model.provider + ')'"></option>
                                </template>
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                System will choose the best available model automatically if not specified
                            </p>
                        </div>
                    </div>

                    {{-- Generating State --}}
                    <div x-show="currentStep === 'generating'" x-cloak class="text-center py-12">
                        <svg class="animate-spin h-12 w-12 mx-auto text-purple-600 dark:text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">Generating <span x-text="selectedFields.length"></span> field(s) with AI...</p>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-500">This may take a few moments</p>
                    </div>

                    {{-- Comparison View --}}
                    <div x-show="currentStep === 'comparison'" x-cloak>
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                Review the generated data and select which fields to save. Clicking "Save & Apply" will update the profile in the database and refresh the page.
                            </p>
                            <div class="flex gap-2">
                                <button type="button" @click="acceptAll()" 
                                    class="text-sm px-4 py-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50">
                                    Accept All
                                </button>
                                <button type="button" @click="rejectAll()" 
                                    class="text-sm px-4 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50">
                                    Reject All
                                </button>
                            </div>
                        </div>

                        {{-- Field Comparisons --}}
                        <div class="space-y-3">
                            <template x-for="(value, field) in generatedData" :key="'gen-' + field">
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 bg-white dark:bg-gray-800">
                                    <div class="flex items-start justify-between mb-2">
                                        <label class="flex items-center cursor-pointer flex-1">
                                            <input type="checkbox" 
                                                :checked="acceptedFields[field]"
                                                @change="acceptedFields[field] = $event.target.checked"
                                                class="mr-3 rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500 dark:focus:ring-purple-400">
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900 dark:text-white" x-text="getFieldLabel(field)"></div>
                                                <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                                                    <div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Old Value</div>
                                                        <div class="p-2 bg-gray-50 dark:bg-gray-700/50 rounded text-gray-700 dark:text-gray-300" 
                                                            x-text="getOldValue(field) || '(empty)'"></div>
                                                    </div>
                                                    <div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">New Value</div>
                                                        <div class="p-2 bg-green-50 dark:bg-green-900/20 rounded text-gray-900 dark:text-white font-medium" 
                                                            x-text="formatValue(value, field)"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Success State --}}
                    <div x-show="currentStep === 'success'" x-cloak class="text-center py-12">
                        <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-lg font-medium text-gray-900 dark:text-white">Profile Updated Successfully!</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Refreshing page to show updated fields...</p>
                        <div class="mt-4">
                            <svg class="animate-spin h-6 w-6 mx-auto text-green-600 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    <div class="flex justify-between items-center">
                        <button type="button" @click="closeModal()" 
                            class="px-4 py-2 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium transition-colors">
                            <span x-show="currentStep !== 'success'">Cancel</span>
                            <span x-show="currentStep === 'success'">Close</span>
                        </button>
                        
                        <div class="flex gap-2">
                            <button type="button" @click="generateFields()" 
                                x-show="currentStep === 'analysis'" 
                                :disabled="selectedFields.length === 0 || loading"
                                class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                Generate Selected Fields
                            </button>
                            
                            <button type="button" @click="applyToForm()" 
                                x-show="currentStep === 'comparison'" 
                                :disabled="Object.values(acceptedFields).filter(v => v).length === 0 || loading"
                                class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!loading">Save & Apply (<span x-text="Object.values(acceptedFields).filter(v => v).length"></span>)</span>
                                <span x-show="loading">Saving...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function aiCompletionModal(academicId) {
    return {
        showModal: false,
        currentStep: 'loading', // 'loading', 'analysis', 'generating', 'comparison', 'success'
        analysis: null,
        selectedFields: [],
        generatedData: {},
        acceptedFields: {},
        selectedModel: '',
        enabledModels: [],
        loading: false,
        error: null,
        
        get existingCount() {
            if (!this.analysis?.existing) return 0;
            return Object.values(this.analysis.existing).reduce((sum, cat) => sum + Object.keys(cat).length, 0);
        },
        
        get missingCount() {
            if (!this.analysis?.missing) return 0;
            return Object.values(this.analysis.missing).reduce((sum, cat) => sum + Object.keys(cat).length, 0);
        },
        
        async openModal() {
            this.showModal = true;
            this.currentStep = 'loading';
            this.error = null;
            this.selectedFields = [];
            this.generatedData = {};
            this.acceptedFields = {};
            
            await this.loadEnabledModels();
            await this.analyzeProfile();
        },
        
        closeModal() {
            if (this.currentStep === 'generating') return; // Don't close while generating
            this.showModal = false;
            this.currentStep = 'loading';
            this.analysis = null;
            this.selectedFields = [];
            this.generatedData = {};
            this.acceptedFields = {};
            this.error = null;
        },
        
        async loadEnabledModels() {
            try {
                const response = await fetch('/settings/api/enabled-models');
                const data = await response.json();
                this.enabledModels = data.models || [];
            } catch (error) {
                console.error('Error loading enabled models:', error);
                this.enabledModels = [];
            }
        },
        
        async analyzeProfile() {
            try {
                const response = await fetch(`/academics/${academicId}/analyze-profile`);
                
                if (!response.ok) {
                    // Try to get error message from response
                    let errorMsg = 'Failed to analyze profile.';
                    try {
                        const errorData = await response.json();
                        if (errorData.error) {
                            errorMsg = errorData.error;
                        }
                    } catch (e) {
                        errorMsg = `Server error (${response.status}). Please try again.`;
                    }
                    throw new Error(errorMsg);
                }
                
                const data = await response.json();
                
                // Check if we got an error in the response
                if (data.error) {
                    throw new Error(data.error);
                }
                
                this.analysis = data;
                this.currentStep = 'analysis';
            } catch (error) {
                console.error('Error analyzing profile:', error);
                this.error = error.message || 'Failed to analyze profile. Please try again.';
                this.currentStep = 'analysis';
            }
        },
        
        selectAllMissing() {
            const missingFields = [];
            if (this.analysis?.missing) {
                for (const category in this.analysis.missing) {
                    missingFields.push(...Object.keys(this.analysis.missing[category]));
                }
            }
            this.selectedFields = missingFields;
        },
        
        async generateFields() {
            if (this.selectedFields.length === 0) return;
            
            this.currentStep = 'generating';
            this.loading = true;
            this.error = null;
            
            try {
                const response = await fetch(`/academics/${academicId}/complete-with-ai`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        fields: this.selectedFields,
                        model: this.selectedModel || null,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.generatedData = data.data;
                    // Initialize all fields as accepted
                    this.acceptedFields = {};
                    for (const field in data.data) {
                        this.acceptedFields[field] = true;
                    }
                    this.currentStep = 'comparison';
                } else {
                    this.error = data.error || 'Failed to generate fields';
                    this.currentStep = 'analysis';
                }
            } catch (error) {
                console.error('Error generating fields:', error);
                this.error = 'An error occurred while generating fields. Please try again.';
                this.currentStep = 'analysis';
            } finally {
                this.loading = false;
            }
        },
        
        acceptAll() {
            for (const field in this.generatedData) {
                this.acceptedFields[field] = true;
            }
        },
        
        rejectAll() {
            for (const field in this.generatedData) {
                this.acceptedFields[field] = false;
            }
        },
        
        async applyToForm() {
            // Collect accepted fields to save
            const fieldsToSave = {};
            for (const field in this.acceptedFields) {
                if (this.acceptedFields[field]) {
                    fieldsToSave[field] = this.generatedData[field];
                }
            }
            
            if (Object.keys(fieldsToSave).length === 0) {
                this.error = 'No fields selected to apply';
                return;
            }
            
            console.log('Applying fields:', fieldsToSave);
            
            this.loading = true;
            this.error = null;
            
            try {
                const payload = {
                    fields: Object.keys(fieldsToSave),
                    accepted_fields: fieldsToSave,
                    save: true,
                };
                
                console.log('Sending payload:', payload);
                
                const response = await fetch(`/academics/${academicId}/complete-with-ai`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                
                console.log('Response status:', response.status);
                
                // Try to parse response
                let data;
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    data = await response.json();
                } else {
                    const text = await response.text();
                    console.error('Non-JSON response:', text.substring(0, 500));
                    throw new Error('Server returned non-JSON response');
                }
                
                console.log('Response data:', data);
                
                if (data.success) {
                    this.currentStep = 'success';
                    
                    // Reload the page after 1.5 seconds to show the updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    this.error = data.error || 'Failed to save fields';
                    this.loading = false;
                }
            } catch (error) {
                console.error('Error saving fields:', error);
                this.error = 'An error occurred while saving: ' + error.message;
                this.loading = false;
            }
        },
        
        getFieldLabel(field) {
            if (!this.analysis?.all_fields) return field;
            
            for (const category in this.analysis.all_fields) {
                if (this.analysis.all_fields[category][field]) {
                    return this.analysis.all_fields[category][field];
                }
            }
            return field;
        },
        
        getOldValue(field) {
            if (!this.analysis?.existing) return '';
            
            for (const category in this.analysis.existing) {
                if (this.analysis.existing[category][field]) {
                    return this.analysis.existing[category][field].value;
                }
            }
            return '';
        },
        
        formatValue(value, field) {
            if (value === null || value === undefined) return '(empty)';
            if (typeof value === 'boolean') return value ? 'Yes' : 'No';
            if (Array.isArray(value)) return value.join(', ');
            if (typeof value === 'object') return JSON.stringify(value);
            return String(value);
        },
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

