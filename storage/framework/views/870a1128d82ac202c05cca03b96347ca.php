<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('settings.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8 max-w-3xl">
            <!-- Header -->
            <div class="mb-6">
                <a href="<?php echo e(route('settings.spotlight.index')); ?>" class="text-blue-600 dark:text-blue-400 hover:underline text-sm mb-2 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Spotlights
                </a>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add Spotlight University</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Configure a university to appear with priority in survey voting</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?php echo e(route('settings.spotlight.store')); ?>" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
                <?php echo csrf_field(); ?>

                <!-- Survey Selection -->
                <div>
                    <label for="qs_survey_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Survey <span class="text-red-500">*</span>
                    </label>
                    <select name="qs_survey_id" id="qs_survey_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a survey...</option>
                        <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($survey->id); ?>" <?php echo e(old('qs_survey_id') == $survey->id ? 'selected' : ''); ?>>
                                <?php echo e($survey->name); ?> (<?php echo e($survey->year); ?>) - <?php echo e(ucfirst($survey->type)); ?>

                                <?php if($survey->status === 'active'): ?> [Active] <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Choose which survey this spotlight applies to</p>
                </div>

                <!-- University Selection -->
                <div x-data="universitySearch(<?php echo e(old('university_id', 'null')); ?>, '<?php echo e(old('university_search', '')); ?>')">
                    <label for="university_search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        University <span class="text-red-500">*</span>
                    </label>
                    
                    <!-- Hidden input for form submission -->
                    <input type="hidden" name="university_id" id="university_id" x-model="selectedId" required>
                    
                    <!-- Search input -->
                    <div class="relative">
                        <input type="text" 
                            id="university_search"
                            name="university_search"
                            x-model="searchQuery"
                            @input="search(); showDropdown = true"
                            @focus="showDropdown = true"
                            @click.away="showDropdown = false"
                            x-show="!selectedId || showDropdown"
                            placeholder="Search universities..."
                            autocomplete="off"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        
                        <!-- Search icon -->
                        <div x-show="!selectedId || showDropdown" class="absolute right-3 top-2.5 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        
                        <!-- Dropdown results -->
                        <div x-show="showDropdown && (loading || results.length > 0 || (searchQuery.length >= 2 && results.length === 0))"
                            x-transition
                            class="absolute z-10 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-80 overflow-y-auto">
                            
                            <!-- Loading state -->
                            <div x-show="loading" class="p-4 text-center text-gray-500 dark:text-gray-400">
                                <svg class="animate-spin h-5 w-5 mx-auto text-blue-500 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            
                            <!-- Results -->
                            <div x-show="!loading && results.length > 0">
                                <template x-for="university in results" :key="university.id">
                                    <button type="button"
                                        @click="selectUniversity(university)"
                                        class="w-full text-left px-4 py-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-b border-gray-100 dark:border-gray-700 last:border-b-0 focus:outline-none focus:bg-blue-50 dark:focus:bg-blue-900/20">
                                        <div class="font-medium text-gray-900 dark:text-white" x-text="university.name"></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <span x-text="university.city"></span><span x-show="university.city">, </span><span x-text="university.country"></span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                            
                            <!-- No results -->
                            <div x-show="!loading && results.length === 0 && searchQuery.length >= 2" class="p-4 text-center text-gray-500 dark:text-gray-400">
                                <p class="mb-2">No universities found</p>
                                <a href="<?php echo e(route('universities.create')); ?>" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                                    + Add New University
                                </a>
                            </div>
                            
                            <!-- Search hint -->
                            <div x-show="!loading && searchQuery.length < 2 && searchQuery.length > 0" class="p-4 text-center text-gray-400 dark:text-gray-500 text-sm">
                                Type at least 2 characters to search...
                            </div>
                        </div>
                        
                        <!-- Selected university display -->
                        <div x-show="selectedId && !showDropdown" class="mt-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white" x-text="selectedName"></div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400" x-text="selectedDetails"></div>
                                </div>
                                <button type="button" @click="clearSelection(); showDropdown = true;" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm font-medium">
                                    Change
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Search by university name, city, or country</p>
                    
                    <!-- Validation error display -->
                    <?php $__errorArgs = ['university_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Target Exposures -->
                <div>
                    <label for="target_exposures" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Target Exposures <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="target_exposures" id="target_exposures" min="1" max="10000" 
                        value="<?php echo e(old('target_exposures', 100)); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">How many times should this university appear to academics? (1-10,000)</p>
                </div>

                <!-- Participant Type -->
                <div>
                    <label for="participant_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Participant Type <span class="text-red-500">*</span>
                    </label>
                    <select name="participant_type" id="participant_type" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="App\Models\Academic" <?php echo e(old('participant_type', 'App\Models\Academic') === 'App\Models\Academic' ? 'selected' : ''); ?>>
                            Academic Survey
                        </option>
                        <option value="App\Models\Employer" <?php echo e(old('participant_type') === 'App\Models\Employer' ? 'selected' : ''); ?> disabled>
                            Employer Survey (Coming Soon)
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Which type of survey participants will see this spotlight</p>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Initial Status <span class="text-red-500">*</span>
                    </label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="status" value="active" <?php echo e(old('status', 'active') === 'active' ? 'checked' : ''); ?>

                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                            <span class="ml-1 text-xs text-gray-500">(Start immediately)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="status" value="paused" <?php echo e(old('status') === 'paused' ? 'checked' : ''); ?>

                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Paused</span>
                            <span class="ml-1 text-xs text-gray-500">(Configure now, activate later)</span>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Notes <span class="text-gray-400">(Optional)</span>
                    </label>
                    <textarea name="notes" id="notes" rows="3" maxlength="1000"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Add any notes about why this university is being spotlighted..."><?php echo e(old('notes')); ?></textarea>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm text-blue-700 dark:text-blue-300">
                            <p class="font-medium mb-1">How Spotlight Works:</p>
                            <ul class="list-disc list-inside space-y-1 text-blue-600 dark:text-blue-400">
                                <li>The university will appear in voting lists until target exposures are reached</li>
                                <li>It will show as domestic or international based on each academic's country</li>
                                <li>Position in the list is randomized (no visual distinction)</li>
                                <li>Each academic only sees the spotlight once</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="<?php echo e(route('settings.spotlight.index')); ?>" 
                        class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Create Spotlight
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<script>
function universitySearch(initialId = null, initialName = '') {
    return {
        searchQuery: initialName,
        selectedId: initialId,
        selectedName: initialName,
        selectedDetails: '',
        results: [],
        loading: false,
        showDropdown: false,

        init() {
            // If we have an initial ID and name, fetch the full details
            if (this.selectedId && this.selectedName) {
                this.fetchUniversityDetails();
            }
        },

        async fetchUniversityDetails() {
            if (!this.selectedId) return;
            
            try {
                const response = await fetch(`/api/universities/search?q=${encodeURIComponent(this.selectedName)}`);
                
                if (!response.ok) {
                    console.warn('University search returned error, skipping details fetch');
                    return;
                }
                
                const data = await response.json();
                
                if (Array.isArray(data)) {
                    const university = data.find(u => u.id == this.selectedId);
                    if (university) {
                        this.selectedDetails = `${university.city || ''}${university.city && university.country ? ', ' : ''}${university.country || ''}`;
                    }
                }
            } catch (error) {
                console.warn('Error fetching university details (non-critical):', error.message);
                // Non-critical error - just skip showing details
            }
        },

        async search() {
            if (this.searchQuery.length < 2) {
                this.results = [];
                return;
            }

            this.loading = true;
            
            try {
                const response = await fetch(`/api/universities/search?q=${encodeURIComponent(this.searchQuery)}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                this.results = data;
            } catch (error) {
                console.error('Error searching universities:', error);
                this.results = [];
            } finally {
                this.loading = false;
            }
        },

        selectUniversity(university) {
            this.selectedId = university.id;
            this.selectedName = university.name;
            this.selectedDetails = `${university.city || ''}${university.city && university.country ? ', ' : ''}${university.country || ''}`;
            this.searchQuery = university.name;
            this.showDropdown = false;
            this.results = [];
        },

        clearSelection() {
            this.selectedId = null;
            this.selectedName = '';
            this.selectedDetails = '';
            this.searchQuery = '';
            this.results = [];
            this.showDropdown = false;
        }
    };
}
</script>
<?php echo $__env->make('layouts.settings', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/settings/spotlight/create.blade.php ENDPATH**/ ?>