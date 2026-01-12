<?php $__env->startSection('title', $plan->name . ' - University Finder'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $accentColor = 'purple';
?>

<div class="flex h-full overflow-hidden min-h-0" 
     x-data="universityFinder()"
     x-init="init()">
    
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">University Finder</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Search and bulk-add universities 
                        <?php if($lockedPlanCountry ?? null): ?>
                            from <span class="font-semibold text-purple-600 dark:text-purple-400"><?php echo e($lockedPlanCountry->country_name); ?></span>
                        <?php else: ?>
                            from plan countries
                        <?php endif; ?>
                        to <?php echo e($plan->name); ?>

                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?php echo e(route('qs-surveys.plan.universities', array_merge(['qsSurvey' => $qsSurvey], $lockedPlanCountry ? ['country_id' => $lockedPlanCountry->id] : []))); ?>" 
                       class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>View Plan Universities</span>
                    </a>
                </div>
            </div>

            <?php if($planCountries->count() === 0): ?>
                
                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-6 text-center">
                    <svg class="w-12 h-12 mx-auto mb-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-amber-800 dark:text-amber-300 mb-2">No Countries in Plan</h3>
                    <p class="text-sm text-amber-700 dark:text-amber-400 mb-4">
                        Add countries to your plan first before searching for universities.
                    </p>
                    <a href="<?php echo e(route('qs-surveys.plan.countries', $qsSurvey)); ?>" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Countries
                    </a>
                </div>
            <?php else: ?>
                
                <div x-data="{ filtersExpanded: true }" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Filters</h2>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        <span x-text="pagination ? pagination.total : '...'"></span> universities available
                                        <span x-show="hasActiveFilters" class="text-purple-600 dark:text-purple-400">
                                            (filtered)
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <button @click="filtersExpanded = !filtersExpanded" 
                                    class="p-1.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                                <svg class="w-5 h-5 transform transition-transform" :class="{ 'rotate-180': !filtersExpanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div x-show="filtersExpanded" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="p-4 bg-gray-50 dark:bg-gray-900/30">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            
                            <div class="lg:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Search</label>
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text" 
                                           x-model="filters.search" 
                                           @input.debounce.400ms="search()"
                                           placeholder="Search by university name or city..." 
                                           class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                </div>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                    Countries
                                    <?php if($lockedPlanCountry ?? null): ?>
                                        <span class="ml-1 text-purple-600 dark:text-purple-400">(Locked)</span>
                                    <?php endif; ?>
                                </label>
                                <?php if($lockedPlanCountry ?? null): ?>
                                    
                                    <div class="w-full px-3 py-2 rounded-lg border border-purple-300 dark:border-purple-600 bg-purple-50 dark:bg-purple-900/20 text-gray-900 dark:text-white text-sm flex items-center justify-between">
                                        <span class="font-medium"><?php echo e($lockedPlanCountry->country_name); ?></span>
                                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                <?php else: ?>
                                    
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = !open" type="button"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm text-left focus:ring-2 focus:ring-purple-500 focus:border-transparent flex items-center justify-between">
                                            <span x-text="filters.countries.length ? filters.countries.length + ' selected' : 'All Countries'"></span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                        <div x-show="open" @click.away="open = false" 
                                             class="absolute z-20 mt-1 w-full bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-lg max-h-60 overflow-y-auto">
                                            <?php $__currentLoopData = $planCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <label class="flex items-center px-3 py-2 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer">
                                                    <input type="checkbox" 
                                                           value="<?php echo e($country->id); ?>" 
                                                           x-model="filters.countries"
                                                           @change="search()"
                                                           class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"><?php echo e($country->country_name); ?></span>
                                                </label>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">QS Ranking</label>
                                <select x-model="filters.rankingPreset" @change="applyRankingPreset(); search()"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="all">All Rankings</option>
                                    <option value="top100">Top 100</option>
                                    <option value="101-300">101-300</option>
                                    <option value="301-500">301-500</option>
                                    <option value="501-1000">501-1000</option>
                                    <option value="1000+">1000+</option>
                                    <option value="unranked">Unranked Only</option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Data Completeness</label>
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" type="button"
                                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm text-left focus:ring-2 focus:ring-purple-500 focus:border-transparent flex items-center justify-between">
                                        <span x-text="filters.dataCompleteness.length ? filters.dataCompleteness.length + ' selected' : 'Any'"></span>
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute z-20 mt-1 w-full bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-lg">
                                        <?php $__currentLoopData = ['complete', 'partial', 'basic', 'minimal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="flex items-center px-3 py-2 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer">
                                                <input type="checkbox" 
                                                       value="<?php echo e($level); ?>" 
                                                       x-model="filters.dataCompleteness"
                                                       @change="search()"
                                                       class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500">
                                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300 capitalize"><?php echo e($level); ?></span>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">University Type</label>
                                <select x-model="filters.type" @change="search()"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">Any Type</option>
                                    <?php $__currentLoopData = $universityTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($type); ?>"><?php echo e(ucfirst($type)); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Min. Academics</label>
                                <input type="number" 
                                       x-model.number="filters.academicsMin" 
                                       @input.debounce.400ms="search()"
                                       placeholder="0" 
                                       min="0"
                                       class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">In Plan</label>
                                <select x-model="filters.inPlan" @change="search()"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="all">All Universities</option>
                                    <option value="yes">In Plan Only</option>
                                    <option value="no">Not in Plan Only</option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Previous Surveys</label>
                                <select x-model="filters.previousSurveys" @change="search()"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="all">All Universities</option>
                                    <option value="yes">Used Before</option>
                                    <option value="no">Never Used</option>
                                </select>
                            </div>

                            
                            <?php if($subjectCategories->count() > 0): ?>
                            <div class="lg:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Subjects</label>
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" type="button"
                                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm text-left focus:ring-2 focus:ring-purple-500 focus:border-transparent flex items-center justify-between">
                                        <span x-text="filters.subjects.length ? filters.subjects.length + ' subjects selected' : 'Any Subject'"></span>
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute z-20 mt-1 w-full bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-lg max-h-80 overflow-y-auto">
                                        <?php $__currentLoopData = $subjectCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($category->subjects->count() > 0): ?>
                                                <div class="px-3 py-1.5 bg-gray-100 dark:bg-gray-800 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                                    <?php echo e($category->name); ?>

                                                </div>
                                                <?php $__currentLoopData = $category->subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <label class="flex items-center px-3 py-1.5 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer">
                                                        <input type="checkbox" 
                                                               value="<?php echo e($subject->id); ?>" 
                                                               x-model="filters.subjects"
                                                               @change="search()"
                                                               class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500">
                                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"><?php echo e($subject->name); ?></span>
                                                    </label>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button @click="clearFilters()" 
                                    x-show="hasActiveFilters"
                                    class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                                Clear All Filters
                            </button>
                            <div class="flex items-center gap-2 ml-auto">
                                <label class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <input type="checkbox" 
                                           x-model="filters.includeUnranked"
                                           @change="search()"
                                           class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500 mr-2">
                                    Include Unranked
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <label class="flex items-center">
                                <input type="checkbox" 
                                       x-model="selectAll"
                                       @change="toggleSelectAll()"
                                       class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Select All</span>
                            </label>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                <span x-text="selectedIds.length"></span> selected
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <button @click="selectedIds = []" 
                                    x-show="selectedIds.length > 0"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                                Clear Selection
                            </button>
                            <button @click="bulkAdd()" 
                                    :disabled="selectedIds.length === 0 || adding"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg transition-colors">
                                <svg x-show="adding" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg x-show="!adding" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <span x-text="adding ? 'Adding...' : 'Add ' + selectedIds.length + ' to Plan'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    
                    <div x-show="loading" class="text-center py-12 px-6">
                        <svg class="animate-spin h-8 w-8 mx-auto mb-3 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Loading universities...</p>
                    </div>

                    
                    <div x-show="!loading && universities.length === 0" class="text-center py-12 px-6">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">No universities found</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            Try adjusting your filters or all matching universities may already be in the plan.
                        </p>
                    </div>

                    
                    <div x-show="!loading && universities.length > 0" class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-900/30">
                                <tr>
                                    <th class="px-4 py-3 text-left w-10">
                                        <span class="sr-only">Select</span>
                                    </th>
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
                                    <th @click="sort('qs_ranking')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center gap-1">
                                            <span>QS Rank</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('qs_ranking')"></span>
                                        </div>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-32">
                                        Previous Surveys
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Subjects
                                    </th>
                                    <th @click="sort('academics_count')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Academics</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('academics_count')"></span>
                                        </div>
                                    </th>
                                    <th @click="sort('data_completeness')" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Data Status</span>
                                            <span class="text-purple-600 dark:text-purple-400" x-text="getSortIcon('data_completeness')"></span>
                                        </div>
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <template x-for="uni in universities" :key="uni.id">
                                    <tr :class="uni.in_plan ? 'bg-purple-50 dark:bg-purple-900/15' : 'hover:bg-gray-50 dark:hover:bg-gray-900/20'">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" 
                                                   :value="uni.id"
                                                   :checked="selectedIds.includes(uni.id)"
                                                   @change="toggleSelect(uni.id)"
                                                   :disabled="uni.in_plan"
                                                   class="rounded border-gray-300 dark:border-gray-500 text-purple-600 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <a :href="`<?php echo e(url('universities')); ?>/${uni.id}/edit`" 
                                                   target="_blank"
                                                   class="font-medium hover:underline text-sm" 
                                                   :class="uni.in_plan ? 'text-purple-600 dark:text-purple-400' : 'text-gray-900 dark:text-white'"
                                                   x-text="uni.name"></a>
                                                <svg x-show="uni.in_plan" class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <a x-show="uni.website_url" 
                                                   :href="uni.website_url" 
                                                   target="_blank"
                                                   rel="nofollow noreferrer noopener"
                                                   class="text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors"
                                                   title="Visit website">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="uni.city || '-'"></div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm text-gray-700 dark:text-gray-300" x-text="uni.country_name"></span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span x-show="uni.qs_ranking" class="text-sm font-medium text-gray-900 dark:text-white" x-text="'#' + uni.qs_ranking"></span>
                                            <span x-show="!uni.qs_ranking" class="text-xs text-gray-400">N/A</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex flex-wrap gap-1">
                                                <template x-for="(year, idx) in uni.previous_survey_years" :key="idx">
                                                    <span class="inline-flex px-1.5 py-0.5 text-xs font-medium rounded bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300" x-text="year"></span>
                                                </template>
                                                <span x-show="uni.previous_survey_years.length === 0" class="text-xs text-gray-400">-</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1">
                                                <template x-for="(subject, idx) in uni.subjects.slice(0, 3)" :key="idx">
                                                    <span class="inline-flex px-1.5 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300" x-text="subject"></span>
                                                </template>
                                                <span x-show="uni.subjects.length > 3" class="inline-flex px-1.5 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400" x-text="'+' + (uni.subjects.length - 3)"></span>
                                                <span x-show="uni.subjects.length === 0" class="text-xs text-gray-400">-</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm text-gray-900 dark:text-white" x-text="uni.academics_count"></span>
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
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <button @click="quickAdd(uni.id)" 
                                                    :disabled="quickAdding === uni.id || uni.in_plan"
                                                    class="px-3 py-1 text-sm bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition-colors">
                                                <span x-show="quickAdding !== uni.id && !uni.in_plan">Add</span>
                                                <span x-show="uni.in_plan">Added</span>
                                                <span x-show="quickAdding === uni.id && !uni.in_plan">...</span>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    
                    <div x-show="!loading && pagination && pagination.last_page > 1" class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/30">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                Showing page <span x-text="pagination.current_page"></span> of <span x-text="pagination.last_page"></span>
                                (<span x-text="pagination.total"></span> total)
                            </div>
                            <div class="flex items-center gap-2">
                                <button @click="goToPage(pagination.current_page - 1)" 
                                        :disabled="pagination.current_page === 1"
                                        class="px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Previous
                                </button>
                                <button @click="goToPage(pagination.current_page + 1)" 
                                        :disabled="pagination.current_page === pagination.last_page"
                                        class="px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Next
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div x-data="{ show: false, message: '' }" 
     x-on:show-toast.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"
     x-show="show"
     x-transition
     class="fixed bottom-4 right-4 z-50 bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg">
    <div class="flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span x-text="message"></span>
    </div>
</div>

<script>
function universityFinder() {
    return {
        // URLs
        searchUrl: '<?php echo e(route("qs-surveys.plan.university-finder.search", $qsSurvey)); ?>',
        bulkAddUrl: '<?php echo e(route("qs-surveys.plan.university-finder.bulk-add", $qsSurvey)); ?>',
        
        // Filters
        filters: {
            search: '',
            countries: <?php if($lockedPlanCountry ?? null): ?> [<?php echo e($lockedPlanCountry->id); ?>] <?php else: ?> [] <?php endif; ?>,
            rankingPreset: 'all',
            rankingMin: null,
            rankingMax: null,
            includeUnranked: true,
            subjects: [],
            dataCompleteness: [],
            type: '',
            academicsMin: null,
            inPlan: 'all',
            previousSurveys: 'all',
        },
        
        // Sorting
        sortBy: 'name',
        sortDir: 'asc',
        
        // Results
        universities: [],
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0,
            per_page: 20,
            from: 0,
            to: 0
        },
        loading: false,
        
        // Selection
        selectedIds: [],
        selectAll: false,
        
        // Action states
        adding: false,
        quickAdding: null,
        
        init() {
            this.search();
        },
        
        async search(page = 1) {
            this.loading = true;
            this.selectAll = false;
            
            const params = new URLSearchParams();
            
            if (this.filters.search) params.append('search', this.filters.search);
            if (this.filters.type) params.append('type', this.filters.type);
            if (this.filters.academicsMin) params.append('academics_min', this.filters.academicsMin);
            if (this.filters.rankingMin) params.append('ranking_min', this.filters.rankingMin);
            if (this.filters.rankingMax) params.append('ranking_max', this.filters.rankingMax);
            if (this.filters.inPlan !== 'all') params.append('in_plan', this.filters.inPlan);
            if (this.filters.previousSurveys !== 'all') params.append('previous_surveys', this.filters.previousSurveys);
            params.append('include_unranked', this.filters.includeUnranked ? '1' : '0');
            params.append('sort_by', this.sortBy);
            params.append('sort_dir', this.sortDir);
            params.append('page', page);
            
            this.filters.countries.forEach(c => params.append('countries[]', c));
            this.filters.subjects.forEach(s => params.append('subjects[]', s));
            this.filters.dataCompleteness.forEach(d => params.append('data_completeness[]', d));
            
            try {
                const response = await fetch(this.searchUrl + '?' + params.toString());
                const data = await response.json();
                this.universities = data.universities;
                this.pagination = data.pagination;
                
                // Update selectAll state based on current selection
                this.updateSelectAllState();
            } catch (error) {
                console.error('Search failed:', error);
            } finally {
                this.loading = false;
            }
        },
        
        applyRankingPreset() {
            switch (this.filters.rankingPreset) {
                case 'top100':
                    this.filters.rankingMin = 1;
                    this.filters.rankingMax = 100;
                    this.filters.includeUnranked = false;
                    break;
                case '101-300':
                    this.filters.rankingMin = 101;
                    this.filters.rankingMax = 300;
                    this.filters.includeUnranked = false;
                    break;
                case '301-500':
                    this.filters.rankingMin = 301;
                    this.filters.rankingMax = 500;
                    this.filters.includeUnranked = false;
                    break;
                case '501-1000':
                    this.filters.rankingMin = 501;
                    this.filters.rankingMax = 1000;
                    this.filters.includeUnranked = false;
                    break;
                case '1000+':
                    this.filters.rankingMin = 1001;
                    this.filters.rankingMax = null;
                    this.filters.includeUnranked = false;
                    break;
                case 'unranked':
                    this.filters.rankingMin = null;
                    this.filters.rankingMax = null;
                    this.filters.includeUnranked = true;
                    break;
                default: // 'all'
                    this.filters.rankingMin = null;
                    this.filters.rankingMax = null;
                    this.filters.includeUnranked = true;
            }
        },
        
        toggleSelect(id) {
            const uni = this.universities.find(u => u.id === id);
            if (uni && uni.in_plan) return; // Don't allow selecting universities already in plan
            
            const index = this.selectedIds.indexOf(id);
            if (index === -1) {
                this.selectedIds.push(id);
            } else {
                this.selectedIds.splice(index, 1);
            }
            this.updateSelectAllState();
        },
        
        toggleSelectAll() {
            if (this.selectAll) {
                // Only add universities not already in plan
                const selectableIds = this.universities.filter(u => !u.in_plan).map(u => u.id);
                this.selectedIds = [...new Set([...this.selectedIds, ...selectableIds])];
            } else {
                const pageIds = this.universities.map(u => u.id);
                this.selectedIds = this.selectedIds.filter(id => !pageIds.includes(id));
            }
        },
        
        updateSelectAllState() {
            if (this.universities.length === 0) {
                this.selectAll = false;
                return;
            }
            const selectableIds = this.universities.filter(u => !u.in_plan).map(u => u.id);
            if (selectableIds.length === 0) {
                this.selectAll = false;
                return;
            }
            this.selectAll = selectableIds.every(id => this.selectedIds.includes(id));
        },
        
        async bulkAdd() {
            if (this.selectedIds.length === 0 || this.adding) return;
            
            this.adding = true;
            
            try {
                const response = await fetch(this.bulkAddUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ university_ids: this.selectedIds }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Mark all selected universities as in plan
                    this.selectedIds.forEach(id => {
                        const uni = this.universities.find(u => u.id === id);
                        if (uni) uni.in_plan = true;
                    });
                    this.selectedIds = [];
                    this.updateSelectAllState();
                    
                    window.dispatchEvent(new CustomEvent('show-toast', { 
                        detail: { message: data.message }
                    }));
                } else {
                    alert(data.message || 'Failed to add universities');
                }
            } catch (error) {
                console.error('Bulk add failed:', error);
                alert('Failed to add universities. Please try again.');
            } finally {
                this.adding = false;
            }
        },
        
        async quickAdd(universityId) {
            if (this.quickAdding) return;
            
            const uni = this.universities.find(u => u.id === universityId);
            if (uni && uni.in_plan) return; // Already in plan
            
            this.quickAdding = universityId;
            
            try {
                const response = await fetch(this.bulkAddUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ university_ids: [universityId] }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Mark as in plan instead of removing
                    if (uni) {
                        uni.in_plan = true;
                    }
                    this.selectedIds = this.selectedIds.filter(id => id !== universityId);
                    this.updateSelectAllState();
                    
                    window.dispatchEvent(new CustomEvent('show-toast', { 
                        detail: { message: 'University added to plan' }
                    }));
                }
            } catch (error) {
                console.error('Quick add failed:', error);
            } finally {
                this.quickAdding = null;
            }
        },
        
        sort(column) {
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortBy = column;
                this.sortDir = 'asc';
            }
            this.search();
        },
        
        getSortIcon(column) {
            if (this.sortBy !== column) return '';
            return this.sortDir === 'asc' ? '↑' : '↓';
        },
        
        goToPage(page) {
            if (page < 1 || page > this.pagination.last_page) return;
            this.search(page);
        },
        
        clearFilters() {
            this.filters = {
                search: '',
                countries: <?php if($lockedPlanCountry ?? null): ?> [<?php echo e($lockedPlanCountry->id); ?>] <?php else: ?> [] <?php endif; ?>,
                rankingPreset: 'all',
                rankingMin: null,
                rankingMax: null,
                includeUnranked: true,
                subjects: [],
                dataCompleteness: [],
                type: '',
                academicsMin: null,
                inPlan: 'all',
                previousSurveys: 'all',
            };
            this.search();
        },
        
        get hasActiveFilters() {
            <?php if($lockedPlanCountry ?? null): ?>
                const lockedCountryOnly = this.filters.countries.length === 1 && this.filters.countries[0] === <?php echo e($lockedPlanCountry->id); ?>;
                const hasCountryFilter = !lockedCountryOnly && this.filters.countries.length > 0;
            <?php else: ?>
                const hasCountryFilter = this.filters.countries.length > 0;
            <?php endif; ?>
            
            return this.filters.search !== '' ||
                   hasCountryFilter ||
                   this.filters.rankingPreset !== 'all' ||
                   this.filters.subjects.length > 0 ||
                   this.filters.dataCompleteness.length > 0 ||
                   this.filters.type !== '' ||
                   this.filters.academicsMin ||
                   this.filters.inPlan !== 'all' ||
                   this.filters.previousSurveys !== 'all';
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/plan/university-finder.blade.php ENDPATH**/ ?>