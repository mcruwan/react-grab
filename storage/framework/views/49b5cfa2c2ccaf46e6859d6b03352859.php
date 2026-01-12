<?php $__env->startSection('title', $plan->name . ' - Universities'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
?>

<div class="flex h-full overflow-hidden min-h-0" x-data="universitySearch()">
    
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Universities</h1>
                    <?php if($selectedPlanCountry): ?>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Select universities for <span class="font-semibold text-purple-600 dark:text-purple-400"><?php echo e($selectedPlanCountry->country_name); ?></span> in <?php echo e($plan->name); ?>

                        </p>
                    <?php else: ?>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select universities to include in <?php echo e($plan->name); ?></p>
                    <?php endif; ?>
                </div>
                <?php if($selectedPlanCountry): ?>
                    <a href="<?php echo e(route('qs-surveys.plan.countries', $qsSurvey)); ?>" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                        View All Countries
                    </a>
                <?php endif; ?>
            </div>

            
            <?php if(!$selectedPlanCountry): ?>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <form method="GET" class="flex items-center gap-3">
                        
                        <input type="hidden" name="country_id" value="<?php echo e($selectedCountryId); ?>">
                        <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
                        <input type="hidden" name="source" value="<?php echo e($sourceFilter); ?>">
                        <div class="relative flex-1">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" id="search" value="<?php echo e($search); ?>" placeholder="Search plan universities by name..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                        <button type="submit" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                            Search
                        </button>
                        <?php if($search): ?>
                            <a href="<?php echo e(route('qs-surveys.plan.universities', array_merge(request()->except('search'), ['id' => $qsSurvey->id]))); ?>" class="px-3 py-2.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-sm">
                                Clear
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <form method="GET" class="flex flex-wrap items-end gap-3">
                        
                        <input type="hidden" name="search" value="<?php echo e($search); ?>">
                        <div class="flex-1 min-w-[180px]">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Country</label>
                            <select name="country_id" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">All Countries</option>
                                <?php $__currentLoopData = $planCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->id); ?>" <?php echo e($selectedCountryId == $country->id ? 'selected' : ''); ?>>
                                        <?php echo e($country->country_name); ?> (<?php echo e($country->universities()->count()); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[160px]">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Survey Status</label>
                            <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="all" <?php echo e($statusFilter === 'all' ? 'selected' : ''); ?>>All Status</option>
                                <option value="in_survey" <?php echo e($statusFilter === 'in_survey' ? 'selected' : ''); ?>>In Survey</option>
                                <option value="not_in_survey" <?php echo e($statusFilter === 'not_in_survey' ? 'selected' : ''); ?>>Not in Survey</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[160px]">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Source</label>
                            <select name="source" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="all" <?php echo e($sourceFilter === 'all' ? 'selected' : ''); ?>>All Sources</option>
                                <option value="previous_year" <?php echo e($sourceFilter === 'previous_year' ? 'selected' : ''); ?>>Previous Year Survey</option>
                                <option value="preselected" <?php echo e($sourceFilter === 'preselected' ? 'selected' : ''); ?>>Preselected</option>
                                <option value="search_added" <?php echo e($sourceFilter === 'search_added' ? 'selected' : ''); ?>>Added from Search</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Apply
                            </button>
                            <?php if($selectedCountryId || $statusFilter !== 'all' || $sourceFilter !== 'all'): ?>
                                <a href="<?php echo e(route('qs-surveys.plan.universities', $qsSurvey)); ?>" class="px-3 py-2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-sm">
                                    Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <?php if($planCountries->count() > 0): ?>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <?php if($selectedPlanCountry): ?>
                                            Add Universities to <?php echo e($selectedPlanCountry->country_name); ?>

                                        <?php else: ?>
                                            Add Universities
                                        <?php endif; ?>
                                    </h2>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Search and add universities from plan countries</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <?php if($selectedPlanCountry): ?>
                                    <a href="<?php echo e(route('qs-surveys.plan.university-finder', ['qsSurvey' => $qsSurvey->id, 'country_id' => $selectedPlanCountry->id])); ?>"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-purple-600 dark:text-purple-400 bg-purple-50 hover:bg-purple-100 dark:bg-purple-900/20 dark:hover:bg-purple-900/30 rounded-lg transition-colors shadow-sm border border-purple-200 dark:border-purple-800"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        <span>Find Universities</span>
                                    </a>
                                    <a href="<?php echo e(route('universities.create', ['qs_survey_id' => $qsSurvey->id, 'plan_country_id' => $selectedPlanCountry->id])); ?>"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 rounded-lg transition-colors shadow-sm"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span>Create New</span>
                                    </a>
                                <?php endif; ?>
                                <button 
                                    @click="$el.closest('.space-y-6').querySelector('#plan-universities-section').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                >
                                    <span>View Plan (<?php echo e($planUniversities->count()); ?>)</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="sm:w-64">
                                <select x-model="selectedCountry" @change="searchUniversities()" :disabled="<?php echo e($selectedPlanCountry ? 'true' : 'false'); ?>" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:opacity-75 disabled:cursor-not-allowed">
                                    <option value="">Select a country...</option>
                                    <?php $__currentLoopData = $planCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country->id); ?>" <?php echo e($selectedPlanCountry && $selectedPlanCountry->id == $country->id ? 'selected' : ''); ?>>
                                            <?php echo e($country->country_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="flex-1 relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" x-model="searchQuery" @input.debounce.300ms="searchUniversities()" placeholder="Search universities to add..." :disabled="!selectedCountry" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:opacity-50 disabled:cursor-not-allowed">
                            </div>
                        </div>
                        <p x-show="!selectedCountry" class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Select a country to search for universities not yet in the plan
                        </p>
                    </div>
                </div>

                
                <div x-show="selectedCountry" x-data="{ expanded: false }" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Available Universities</h2>
                                <span x-show="filteredResults.length > 0" class="text-sm text-gray-500 dark:text-gray-400">
                                    <span x-text="filteredResults.length"></span> of <span x-text="searchResults.length"></span> <span x-text="searchResults.length === 1 ? 'university' : 'universities'"></span>
                                </span>
                            </div>
                            <button 
                                @click="expanded = !expanded"
                                class="p-1.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                :title="expanded ? 'Collapse' : 'Expand'"
                            >
                                <svg class="w-5 h-5 transform transition-transform" :class="{ 'rotate-180': !expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    
                    <div x-show="expanded && searchResults.length > 0" class="p-4 bg-gray-50 dark:bg-gray-900/30 border-b border-gray-200 dark:border-gray-700">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Data Completeness</label>
                                <select x-model="filters.dataCompleteness" @change="applyFilters()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">All</option>
                                    <option value="complete">Complete</option>
                                    <option value="partial">Partial</option>
                                    <option value="basic">Basic</option>
                                    <option value="minimal">Minimal</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">QS Ranking</label>
                                <select x-model="filters.rankingStatus" @change="applyFilters()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">All</option>
                                    <option value="ranked">Ranked Only</option>
                                    <option value="unranked">Unranked Only</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Previous Academics</label>
                                <select x-model="filters.previousAcademics" @change="applyFilters()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">All</option>
                                    <option value="with">With Previous</option>
                                    <option value="without">Without Previous</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Min. Academics</label>
                                <input type="number" x-model.number="filters.minAcademics" @input.debounce.300ms="applyFilters()" placeholder="0" min="0" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Sort By</label>
                                <select x-model="filters.sortBy" @change="applyFilters()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="name">Name (A-Z)</option>
                                    <option value="rank">QS Rank</option>
                                    <option value="academics">Academics Count</option>
                                    <option value="previous">Previous Academics</option>
                                    <option value="data">Data Completeness</option>
                                </select>
                            </div>
                        </div>
                        <div x-show="hasActiveFilters()" class="mt-3 flex items-center gap-2">
                            <button @click="clearFilters()" class="text-xs text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                                Clear Filters
                            </button>
                        </div>
                    </div>
                    
                    
                    <div x-show="expanded && searching" class="text-center py-12 px-6">
                        <svg class="animate-spin h-8 w-8 mx-auto mb-3 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Loading universities...</p>
                    </div>

                    
                    <div x-show="expanded && !searching && searchResults.length === 0" class="text-center py-12 px-6">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400">No universities available to add. All universities from this country are already in the plan.</p>
                    </div>
                    
                    
                    <div x-show="expanded && !searching && searchResults.length > 0 && filteredResults.length === 0" class="text-center py-12 px-6">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">No universities match your filters</p>
                        <button @click="clearFilters()" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                            Clear Filters
                        </button>
                    </div>
                    
                    
                    <div x-show="expanded && !searching && filteredResults.length > 0" class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900/30">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">QS Rank</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Academics</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <span class="inline-flex items-center gap-1" title="Academics who participated in previous years">
                                            Previous
                                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </span>
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <template x-for="uni in filteredResults" :key="uni.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                        <td class="px-4 py-3">
                                            <a :href="uni.edit_url || `/universities/${uni.id}/edit`" target="_blank" rel="noopener noreferrer" class="font-medium text-gray-900 dark:text-white text-sm hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer" x-text="uni.name"></a>
                                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="uni.city"></div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full"
                                                :class="{
                                                    'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300': uni.data_completeness === 'complete',
                                                    'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300': uni.data_completeness === 'partial',
                                                    'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300': uni.data_completeness === 'basic',
                                                    'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300': uni.data_completeness === 'minimal'
                                                }"
                                                x-text="uni.data_completeness"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span x-show="uni.qs_ranking" class="text-sm text-gray-900 dark:text-white" x-text="'#' + uni.qs_ranking"></span>
                                            <span x-show="!uni.qs_ranking" class="text-xs text-gray-400">N/A</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm text-gray-900 dark:text-white" x-text="uni.academics_count"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span x-show="uni.previous_academics_count > 0" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300" x-text="uni.previous_academics_count"></span>
                                            <span x-show="uni.previous_academics_count === 0" class="text-xs text-gray-400">-</span>
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <button @click="addUniversity(uni.id)" class="px-3 py-1 text-sm bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors">
                                                Add
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <div id="plan-universities-section" 
                     x-data="{
                         expanded: true,
                         sortColumn: '',
                         sortDirection: 'asc',
                         universities: <?php echo \Illuminate\Support\Js::from($planUniversities->filter(function($planUni) {
                             return $planUni->university !== null;
                         })->map(function($planUni) use ($universitiesInSurveys, $qsSurvey) {
                             $inSurvey = in_array($planUni->university_id, $universitiesInSurveys);
                             $dataStatus = $planUni->university->data_completeness ?? 'minimal';
                             return [
                                 'id' => $planUni->id,
                                 'university_id' => $planUni->university_id,
                                 'name' => $planUni->university->name,
                                 'city' => $planUni->university->city,
                                 'website_url' => $planUni->university->website_url,
                                 'country' => $planUni->planCountry?->country_name ?? 'N/A',
                                 'data_status' => $dataStatus,
                                 'qs_ranking' => $planUni->qs_ranking,
                                 'academics_count' => $planUni->academics_in_database_count,
                                 'status' => $inSurvey ? 'in_survey' : 'pending',
                                 'source' => $planUni->source,
                                 'is_preselected' => $planUni->is_preselected ?? false,
                                'notes' => $planUni->notes ?? '',
                                'update_url' => route('qs-surveys.plan.universities.update', [$qsSurvey, $planUni]),
                                'remove_url' => route('qs-surveys.plan.universities.remove', [$qsSurvey, $planUni]),
                                'edit_url' => route('universities.edit', $planUni->university_id),
                             ];
                         })->values()->all())->toHtml() ?>,
                         get sortedUniversities() {
                             if (!this.sortColumn) return this.universities;
                             return [...this.universities].sort((a, b) => {
                                 let aVal = a[this.sortColumn];
                                 let bVal = b[this.sortColumn];
                                 
                                 // Handle null/undefined values
                                 if (aVal === null || aVal === undefined) aVal = '';
                                 if (bVal === null || bVal === undefined) bVal = '';
                                 
                                 // Handle numeric comparisons
                                 if (this.sortColumn === 'qs_ranking' || this.sortColumn === 'academics_count') {
                                     aVal = aVal === '' ? (this.sortDirection === 'asc' ? Infinity : -Infinity) : Number(aVal);
                                     bVal = bVal === '' ? (this.sortDirection === 'asc' ? Infinity : -Infinity) : Number(bVal);
                                 }
                                 
                                 // Handle string comparisons
                                 if (typeof aVal === 'string') aVal = aVal.toLowerCase();
                                 if (typeof bVal === 'string') bVal = bVal.toLowerCase();
                                 
                                 if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                                 if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                                 return 0;
                             });
                         },
                         sort(column) {
                             if (this.sortColumn === column) {
                                 this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                             } else {
                                 this.sortColumn = column;
                                 this.sortDirection = 'asc';
                             }
                         },
                         getSortIcon(column) {
                             if (this.sortColumn !== column) return '';
                             return this.sortDirection === 'asc' ? '↑' : '↓';
                         }
                     }" 
                     class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Plan Universities
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">(<?php echo e($planUniversities->count()); ?> total)</span>
                        </h2>
                        <button 
                            @click="expanded = !expanded"
                            class="p-1.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                            :title="expanded ? 'Collapse' : 'Expand'"
                        >
                            <svg class="w-5 h-5 transform transition-transform" :class="{ 'rotate-180': !expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                            </svg>
                        </button>
                    </div>

                    <div x-show="expanded">
                    <?php if($planUniversities->count() > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-900/30">
                                    <tr>
                                        <th @click="sort('name')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>University</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('name')"></span>
                                            </div>
                                        </th>
                                        <th @click="sort('country')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>Country</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('country')"></span>
                                            </div>
                                        </th>
                                        <th @click="sort('data_status')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>Data Status</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('data_status')"></span>
                                            </div>
                                        </th>
                                        <th @click="sort('qs_ranking')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>QS Rank</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('qs_ranking')"></span>
                                            </div>
                                        </th>
                                        <th @click="sort('academics_count')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>Academics</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('academics_count')"></span>
                                            </div>
                                        </th>
                                        <th @click="sort('status')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                            <div class="flex items-center gap-1">
                                                <span>Status</span>
                                                <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('status')"></span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Notes</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="uni in sortedUniversities" :key="uni.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <div>
                                                        <div class="flex items-center gap-2">
                                                            <a :href="uni.edit_url" target="_blank" rel="noopener noreferrer" class="font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer" x-text="uni.name"></a>
                                                            <template x-if="uni.website_url">
                                                                <a :href="uni.website_url" target="_blank" rel="nofollow noopener noreferrer" 
                                                                   class="text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                                                                   title="Visit university website">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                                                    </svg>
                                                                </a>
                                                            </template>
                                                            <template x-if="uni.source === 'previous_year'">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300" title="From previous year survey">
                                                                    <svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                    Previous Year
                                                                </span>
                                                            </template>
                                                            <template x-if="uni.source === 'preselected' || uni.is_preselected">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300" title="Added via preselection">
                                                                    <svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                                    </svg>
                                                                    Preselected
                                                                </span>
                                                            </template>
                                                        </div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400" x-text="uni.city"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="text-sm text-gray-600 dark:text-gray-400" x-text="uni.country"></span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-2 py-0.5 text-xs font-medium rounded-full"
                                                    :class="{
                                                        'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300': uni.data_status === 'complete',
                                                        'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300': uni.data_status === 'partial',
                                                        'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300': uni.data_status === 'basic',
                                                        'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400': uni.data_status === 'minimal'
                                                    }"
                                                    x-text="uni.data_status.charAt(0).toUpperCase() + uni.data_status.slice(1)"></span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <template x-if="uni.qs_ranking">
                                                    <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="'#' + uni.qs_ranking"></span>
                                                </template>
                                                <template x-if="!uni.qs_ranking">
                                                    <span class="text-xs text-gray-400">N/A</span>
                                                </template>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="text-sm text-gray-600 dark:text-gray-400" x-text="uni.academics_count"></span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <template x-if="uni.status === 'in_survey'">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                        </svg>
                                                        In Survey
                                                    </span>
                                                </template>
                                                <template x-if="uni.status === 'pending'">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                                        Pending
                                                    </span>
                                                </template>
                                            </td>
                                            <td class="px-4 py-3">
                                                <form :action="uni.update_url" method="POST" x-data="{ editing: false }">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="text" name="notes" :value="uni.notes" placeholder="Add notes..." @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-full px-2 py-1 text-sm rounded border border-transparent hover:border-gray-300 dark:hover:border-gray-600 bg-transparent focus:bg-white dark:focus:bg-gray-700 text-gray-600 dark:text-gray-400 focus:text-gray-900 dark:focus:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                </form>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                                <form :action="uni.remove_url" method="POST" onsubmit="return confirm('Remove this university from the plan?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm">
                                                        Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12 px-6">
                            <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400">No universities added yet. Use the search above to add universities.</p>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>

                
                <?php if($universitiesWithResponses->count() > 0): ?>
                <div id="previous-universities-section" 
                     x-data="{
                         expanded: true,
                         sortColumn: '',
                         sortDirection: 'asc',
                        universities: <?php echo \Illuminate\Support\Js::from($universitiesWithResponses->map(function($uni) {
                            return [
                                'id' => $uni->id,
                                'name' => $uni->name,
                                'city' => $uni->city,
                                'website_url' => $uni->website_url,
                                'country' => $uni->plan_country_name ?? $uni->country,
                                'data_status' => $uni->data_completeness ?? 'minimal',
                                'qs_ranking' => $uni->getLatestRanking('qs')?->world_ranking,
                                'total_responses' => $uni->total_responses,
                                'completed_responses' => $uni->completed_responses,
                                'in_progress_responses' => $uni->in_progress_responses,
                                'is_in_plan' => $uni->is_in_plan ?? false,
                            ];
                        })->values()->all())->toHtml() ?>,
                         get sortedUniversities() {
                             if (!this.sortColumn) return this.universities;
                             return [...this.universities].sort((a, b) => {
                                 let aVal = a[this.sortColumn];
                                 let bVal = b[this.sortColumn];
                                 
                                 // Handle null/undefined values
                                 if (aVal === null || aVal === undefined) aVal = '';
                                 if (bVal === null || bVal === undefined) bVal = '';
                                 
                                 // Handle numeric comparisons
                                 if (this.sortColumn === 'qs_ranking' || this.sortColumn === 'total_responses' || 
                                     this.sortColumn === 'completed_responses' || this.sortColumn === 'in_progress_responses') {
                                     aVal = aVal === '' ? (this.sortDirection === 'asc' ? Infinity : -Infinity) : Number(aVal);
                                     bVal = bVal === '' ? (this.sortDirection === 'asc' ? Infinity : -Infinity) : Number(bVal);
                                 }
                                 
                                 // Handle string comparisons
                                 if (typeof aVal === 'string') aVal = aVal.toLowerCase();
                                 if (typeof bVal === 'string') bVal = bVal.toLowerCase();
                                 
                                 if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                                 if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                                 return 0;
                             });
                         },
                         sort(column) {
                             if (this.sortColumn === column) {
                                 this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                             } else {
                                 this.sortColumn = column;
                                 this.sortDirection = 'asc';
                             }
                         },
                         getSortIcon(column) {
                             if (this.sortColumn !== column) return '';
                             return this.sortDirection === 'asc' ? '↑' : '↓';
                         }
                     }" 
                     class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Previous Years Universities
                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">(<?php echo e($universitiesWithResponses->count()); ?> universities)</span>
                                    </h2>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Universities with academics participating in this survey</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <button 
                                    @click="expanded = !expanded"
                                    class="p-1.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                    :title="expanded ? 'Collapse' : 'Expand'"
                                >
                                    <svg class="w-5 h-5 transform transition-transform" :class="{ 'rotate-180': !expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div x-show="expanded" class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900/30">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                                    <th @click="sort('data_status')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Data Status</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('data_status')"></span>
                                        </div>
                                    </th>
                                    <th @click="sort('qs_ranking')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center gap-1">
                                            <span>QS Rank</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('qs_ranking')"></span>
                                        </div>
                                    </th>
                                    <th @click="sort('total_responses')" class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center justify-center gap-1">
                                            <span>Academics</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('total_responses')"></span>
                                        </div>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Plan Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <template x-for="uni in sortedUniversities" :key="uni.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-medium text-gray-900 dark:text-white" x-text="uni.name"></span>
                                                        <template x-if="uni.website_url">
                                                            <a :href="uni.website_url" target="_blank" rel="nofollow noopener noreferrer" 
                                                               class="text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                                                               title="Visit university website">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                                                </svg>
                                                            </a>
                                                        </template>
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400" x-text="uni.city"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm text-gray-600 dark:text-gray-400" x-text="uni.country"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full"
                                                :class="{
                                                    'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300': uni.data_status === 'complete',
                                                    'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300': uni.data_status === 'partial',
                                                    'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300': uni.data_status === 'basic',
                                                    'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400': uni.data_status === 'minimal'
                                                }"
                                                x-text="uni.data_status.charAt(0).toUpperCase() + uni.data_status.slice(1)"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <template x-if="uni.qs_ranking">
                                                <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="'#' + uni.qs_ranking"></span>
                                            </template>
                                            <template x-if="!uni.qs_ranking">
                                                <span class="text-xs text-gray-400">N/A</span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200" x-text="uni.total_responses"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <template x-if="uni.is_in_plan">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                    In Plan
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Not in Plan
                                                </span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            <?php else: ?>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="text-center py-12 px-6">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Add Countries First</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">You need to add countries to the plan before adding universities.</p>
                        <a href="<?php echo e(route('qs-surveys.plan.countries', $qsSurvey)); ?>" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Countries
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function universitySearch() {
    return {
        selectedCountry: '<?php echo e($selectedPlanCountry->id ?? ""); ?>',
        searchQuery: '',
        searchResults: [],
        filteredResults: [],
        searching: false,
        filters: {
            dataCompleteness: '',
            rankingStatus: '',
            previousAcademics: '',
            minAcademics: '',
            sortBy: 'name'
        },
        
        init() {
            // Auto-load universities if country is pre-selected
            if (this.selectedCountry) {
                this.searchUniversities();
            }
        },
        
        async searchUniversities() {
            if (!this.selectedCountry) {
                this.searchResults = [];
                this.filteredResults = [];
                return;
            }
            
            this.searching = true;
            
            try {
                const response = await fetch(`<?php echo e(route('qs-surveys.plan.universities.search', $qsSurvey)); ?>?country_id=${this.selectedCountry}&search=${this.searchQuery}`);
                this.searchResults = await response.json();
                this.applyFilters();
            } catch (e) {
                console.error('Search failed:', e);
            }
            
            this.searching = false;
        },
        
        applyFilters() {
            let results = [...this.searchResults];
            
            // Filter by data completeness
            if (this.filters.dataCompleteness) {
                results = results.filter(uni => uni.data_completeness === this.filters.dataCompleteness);
            }
            
            // Filter by ranking status
            if (this.filters.rankingStatus === 'ranked') {
                results = results.filter(uni => uni.qs_ranking !== null && uni.qs_ranking !== undefined);
            } else if (this.filters.rankingStatus === 'unranked') {
                results = results.filter(uni => !uni.qs_ranking);
            }
            
            // Filter by previous academics
            if (this.filters.previousAcademics === 'with') {
                results = results.filter(uni => uni.previous_academics_count > 0);
            } else if (this.filters.previousAcademics === 'without') {
                results = results.filter(uni => uni.previous_academics_count === 0);
            }
            
            // Filter by minimum academics
            if (this.filters.minAcademics !== '' && this.filters.minAcademics > 0) {
                results = results.filter(uni => uni.academics_count >= this.filters.minAcademics);
            }
            
            // Sort results
            results.sort((a, b) => {
                switch (this.filters.sortBy) {
                    case 'rank':
                        // Unranked universities go to the end
                        if (!a.qs_ranking) return 1;
                        if (!b.qs_ranking) return -1;
                        return a.qs_ranking - b.qs_ranking;
                    
                    case 'academics':
                        return b.academics_count - a.academics_count;
                    
                    case 'previous':
                        return b.previous_academics_count - a.previous_academics_count;
                    
                    case 'data':
                        const dataOrder = { complete: 0, partial: 1, basic: 2, minimal: 3 };
                        return (dataOrder[a.data_completeness] || 4) - (dataOrder[b.data_completeness] || 4);
                    
                    case 'name':
                    default:
                        return a.name.localeCompare(b.name);
                }
            });
            
            this.filteredResults = results;
        },
        
        hasActiveFilters() {
            return this.filters.dataCompleteness !== '' 
                || this.filters.rankingStatus !== '' 
                || this.filters.previousAcademics !== ''
                || (this.filters.minAcademics !== '' && this.filters.minAcademics > 0);
        },
        
        clearFilters() {
            this.filters.dataCompleteness = '';
            this.filters.rankingStatus = '';
            this.filters.previousAcademics = '';
            this.filters.minAcademics = '';
            this.filters.sortBy = 'name';
            this.applyFilters();
        },
        
        async addUniversity(universityId) {
            try {
                const response = await fetch(`<?php echo e(route('qs-surveys.plan.universities.add', $qsSurvey)); ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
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
                    this.applyFilters();
                    location.reload();
                }
            } catch (e) {
                console.error('Add failed:', e);
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/plan/universities.blade.php ENDPATH**/ ?>