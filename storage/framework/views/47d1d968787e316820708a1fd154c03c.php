<?php $__env->startSection('title', $plan->name . ' - Countries'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
?>

<div class="flex h-full overflow-hidden min-h-0">
    
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6" x-data="{ showForm: false }">
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Countries & Regions</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage target countries and set quotas for <?php echo e($plan->name); ?></p>
                </div>
                <button @click="showForm = !showForm" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span x-show="!showForm">Add Country</span>
                    <span x-show="showForm">Cancel</span>
                </button>
            </div>

            
            <?php
                $totalTargets = $plan->regions->sum('target_quota');
                $totalCountries = $plan->countries->count();
                $totalUniversities = $plan->universities->count();
                $totalCountryQuotas = $plan->regions->sum(fn($r) => $r->countries->sum('target_quota'));
                $quotaGap = $totalTargets - $totalCountryQuotas;
            ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Targets</p>
                            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($totalTargets)); ?></p>
                        </div>
                        <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Countries</p>
                            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($totalCountries)); ?></p>
                        </div>
                        <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Universities</p>
                            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($totalUniversities)); ?></p>
                        </div>
                        <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Quota Balance</p>
                            <p class="mt-1 text-2xl font-bold <?php echo e($quotaGap === 0 ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'); ?>">
                                <?php if($quotaGap === 0): ?>
                                    Balanced
                                <?php elseif($quotaGap > 0): ?>
                                    +<?php echo e(number_format($quotaGap)); ?>

                                <?php else: ?>
                                    <?php echo e(number_format($quotaGap)); ?>

                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="p-2 <?php echo e($quotaGap === 0 ? 'bg-green-100 dark:bg-green-900/30' : 'bg-amber-100 dark:bg-amber-900/30'); ?> rounded-lg">
                            <?php if($quotaGap === 0): ?>
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            <?php else: ?>
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <div x-show="showForm" x-collapse class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-visible">
                <form action="<?php echo e(route('qs-surveys.plan.countries.add', $qsSurvey)); ?>" method="POST" class="p-4 relative" x-data="countrySelector()">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="country_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                            <input type="hidden" name="country_code" x-model="selectedCountry" required>
                            
                            <!-- Custom Searchable Dropdown -->
                            <div class="relative" @click.away="countryDropdownOpen = false">
                                <button type="button"
                                        @click="countryDropdownOpen = !countryDropdownOpen; if(countryDropdownOpen) $nextTick(() => $refs.countrySearchInput?.focus())"
                                        class="w-full flex items-center justify-between px-3 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 transition-colors"
                                        :class="{ 'ring-2 ring-purple-500 border-purple-500': countryDropdownOpen }">
                                    <span x-text="selectedCountryName || 'Select country...'" 
                                          :class="!selectedCountryName ? 'text-gray-500 dark:text-gray-400' : 'text-gray-900 dark:text-white'">
                                        Select country...
                                    </span>
                                    <svg class="w-5 h-5 text-gray-400 transition-transform" 
                                         :class="{ 'transform rotate-180': countryDropdownOpen }"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                
                                <div x-show="countryDropdownOpen"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute z-[9999] mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-xl overflow-hidden"
                                     style="position: absolute; top: 100%; left: 0;"
                                     @click.stop>
                                    
                                    <!-- Search Input -->
                                    <div class="p-2 border-b border-gray-200 dark:border-gray-600" @click.stop>
                                        <input type="text"
                                               x-ref="countrySearchInput"
                                               x-model="countrySearchQuery"
                                               @keydown.escape="countryDropdownOpen = false"
                                               @keydown.enter.prevent=""
                                               @click.stop
                                               placeholder="Search countries..."
                                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                                    </div>
                                    
                                    <!-- Countries List -->
                                    <div class="max-h-60 overflow-y-auto">
                                        <template x-for="country in filteredCountries" :key="country.code">
                                            <button type="button"
                                                    @click="selectCountry(country)"
                                                    class="w-full px-3 py-2 text-left hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center justify-between transition-colors"
                                                    :class="{ 'bg-purple-50 dark:bg-purple-900/20': selectedCountry === country.code }">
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
                        <div>
                            <label for="target_quota" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Quota</label>
                            <input type="number" name="target_quota" id="target_quota" value="0" min="0" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Add Country
                            </button>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (optional)</label>
                        <input type="text" name="notes" id="notes" placeholder="Why targeting this country..." class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </form>
            </div>

            
            <?php if($plan->regions->count() > 0): ?>
                <div class="space-y-6">
                    <?php $__currentLoopData = $plan->regions->sortBy(fn($r) => $regionsConfig[$r->region_slug]['sort_order'] ?? 999); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $regionData = $region->getQuotaDistributionData();
                            // Sort countries by quota (highest to lowest)
                            if (isset($regionData['countries'])) {
                                $regionData['countries'] = collect($regionData['countries'])
                                    ->sortByDesc('quota')
                                    ->values()
                                    ->toArray();
                            }
                        ?>
                        <div 
                            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
                            x-data="quotaManager(<?php echo \Illuminate\Support\Js::from($regionData)->toHtml() ?>, {
                                quota: '<?php echo e(route('qs-surveys.plan.countries.quota', [$qsSurvey, '__COUNTRY_ID__'])); ?>',
                                distribute: '<?php echo e(route('qs-surveys.plan.regions.accept-suggestions', [$qsSurvey, $region])); ?>'
                            }, '<?php echo e(csrf_token()); ?>')"
                        >
                            
                            <div class="p-4 bg-gray-50 dark:bg-gray-900/30 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between flex-wrap gap-3">
                                    <div class="flex items-center gap-3">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e($region->region_name); ?></h3>
                                        <span class="text-sm text-gray-500 dark:text-gray-400" x-text="countries.length + ' countries'"></span>
                                    </div>
                                    <div class="flex items-center gap-3 flex-wrap">
                                        
                                        <div class="flex items-center gap-2">
                                            <template x-if="isBalanced">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Balanced
                                                </span>
                                            </template>
                                            <template x-if="!isBalanced && gap > 0">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                    Need <span x-text="gap" class="mx-0.5"></span> more
                                                </span>
                                            </template>
                                            <template x-if="!isBalanced && gap < 0">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                    Reduce by <span x-text="Math.abs(gap)" class="mx-0.5"></span>
                                                </span>
                                            </template>
                                        </div>

                                        
                                        <template x-if="!isBalanced">
                                            <button 
                                                @click="distributeEvenly()"
                                                :disabled="saving"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 hover:bg-purple-200 dark:hover:bg-purple-900/50 transition-colors disabled:opacity-50"
                                            >
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                                <span x-text="saving ? 'Saving...' : 'Distribute Evenly'"></span>
                                            </button>
                                        </template>

                                        
                                        <template x-if="hasChanges">
                                            <button 
                                                @click="acceptChanges()"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 hover:bg-green-200 dark:hover:bg-green-900/50 transition-colors"
                                            >
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Accept Changes
                                            </button>
                                        </template>

                                        
                                        <div class="flex items-center gap-2 text-sm">
                                            <span class="text-gray-500 dark:text-gray-400">Total:</span>
                                            <span 
                                                class="font-medium"
                                                :class="isBalanced ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'"
                                                x-text="totalQuota + ' / ' + regionTarget"
                                            ></span>
                                        </div>

                                        
                                        <form action="<?php echo e(route('qs-surveys.plan.regions.update', [$qsSurvey, $region])); ?>" method="POST" class="flex items-center gap-2" x-data="{ editing: false }">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">Target:</span>
                                            <input type="number" name="target_quota" value="<?php echo e($region->target_quota); ?>" min="0" @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-20 px-2 py-1 text-sm text-right rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        </form>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="overflow-x-auto">
                                <table class="w-full table-fixed">
                                    <thead class="bg-gray-50 dark:bg-gray-900/20">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap w-48">Country</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap w-48">Target Academics</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap w-32">Universities</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap w-32">Academics in DB</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">Notes</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap w-52">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <template x-for="(country, index) in countries" :key="country.id">
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                                <td class="px-4 py-3 w-48">
                                                    <div class="flex items-center gap-2 truncate">
                                                        <span class="font-medium text-gray-900 dark:text-white truncate" x-text="country.name"></span>
                                                        <span class="text-xs text-gray-500 dark:text-gray-400 flex-shrink-0" x-text="'(' + country.code + ')'"></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 w-48 text-center">
                                                    <div class="flex items-center justify-center gap-2">
                                                        <input 
                                                            type="number" 
                                                            x-model.number="country.quota"
                                                            @change="updateQuota(index)"
                                                            min="0" 
                                                            class="w-20 px-2 py-1 text-sm rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                                        >
                                                        
                                                        <template x-if="getChange(index) !== 0">
                                                            <span 
                                                                :class="getChange(index) > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'"
                                                                class="text-xs font-medium"
                                                                x-text="'(' + (getChange(index) > 0 ? '+' : '') + getChange(index) + ')'"
                                                            ></span>
                                                        </template>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 w-32 text-center">
                                                    <div class="flex flex-col gap-1 items-center">
                                                        <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="country.university_count"></span>
                                                        <span class="text-xs text-gray-500 dark:text-gray-400" x-text="'~' + Math.round(country.quota / country.university_count) + ' per uni'"></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 w-32 text-center">
                                                    <span class="text-sm text-gray-600 dark:text-gray-400" x-text="country.total_universities_in_db"></span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <form :action="`<?php echo e(url('qs-surveys/' . $qsSurvey->id . '/plan/countries')); ?>/${country.id}`" method="POST" x-data="{ editing: false }">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="target_quota" :value="country.quota">
                                                        <input type="text" name="notes" :value="country.notes" placeholder="Add notes..." @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-full px-2 py-1 text-sm rounded border border-transparent hover:border-gray-300 dark:hover:border-gray-600 bg-transparent focus:bg-white dark:focus:bg-gray-700 text-gray-600 dark:text-gray-400 focus:text-gray-900 dark:focus:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                    </form>
                                                </td>
                                                <td class="px-4 py-3 text-right w-52">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a :href="'<?php echo e(route('qs-surveys.plan.universities', $qsSurvey)); ?>?country_id=' + country.id" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm whitespace-nowrap transition-colors">
                                                            View Unis
                                                        </a>
                                                        <a :href="'<?php echo e(route('qs-surveys.plan.university-finder', $qsSurvey)); ?>?country_id=' + country.id" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm whitespace-nowrap transition-colors">
                                                            Find Unis
                                                        </a>
                                                        <form :action="`<?php echo e(url('qs-surveys/' . $qsSurvey->id . '/plan/countries')); ?>/${country.id}`" method="POST" onsubmit="return confirm('Remove this country from the plan?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm whitespace-nowrap transition-colors">
                                                                Remove
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            
                            <div x-show="saving" x-transition class="px-4 py-2 bg-purple-50 dark:bg-purple-900/20 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex items-center gap-2 text-sm text-purple-600 dark:text-purple-400">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Saving...</span>
                                </div>
                            </div>

                            
                            <div x-show="message" x-transition x-cloak class="px-4 py-2 bg-green-50 dark:bg-green-900/20 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex items-center gap-2 text-sm text-green-600 dark:text-green-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span x-text="message"></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="text-center py-12 px-6">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Countries Added</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Start by adding countries to your targeting plan using the form above.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function countrySelector() {
    return {
        countryDropdownOpen: false,
        selectedCountry: '',
        selectedCountryName: '',
        countrySearchQuery: '',
        countries: <?php echo json_encode($allCountries->filter(fn($country) => !in_array($country->code, $planCountryCodes))->map(fn($country) => ['code' => $country->code, 'name' => $country->name])->values()) ?>,
        
        init() {
            // Debug: Log countries count and check for Latvia
            console.log('Total countries in dropdown:', this.countries.length);
            const latvia = this.countries.find(c => c.code === 'LV');
            if (latvia) {
                console.log('Latvia found in dropdown:', latvia);
            } else {
                console.log('Latvia NOT found in dropdown - likely already in plan');
            }
            
            // Set initial selected country name if there's an old value
            if (this.selectedCountry) {
                const country = this.countries.find(c => c.code === this.selectedCountry);
                if (country) {
                    this.selectedCountryName = country.name;
                }
            }
        },
        
        get filteredCountries() {
            if (!this.countrySearchQuery || !this.countrySearchQuery.trim()) {
                return this.countries;
            }
            const query = this.countrySearchQuery.toLowerCase().trim();
            const filtered = this.countries.filter(country => 
                country.name.toLowerCase().includes(query) || 
                country.code.toLowerCase().includes(query)
            );
            return filtered;
        },
        
        selectCountry(country) {
            this.selectedCountry = country.code;
            this.selectedCountryName = country.name;
            this.countryDropdownOpen = false;
            this.countrySearchQuery = '';
        }
    };
}

function quotaManager(initialData, urls, csrfToken) {
    return {
        regionId: initialData.regionId,
        regionTarget: initialData.regionTarget,
        countries: initialData.countries,
        // Store original values with country IDs to track changes across sorting
        originalQuotas: {},
        saving: false,
        message: '',
        saveTimeout: null,
        sortTimeout: null,

        init() {
            // Initialize original quotas with country IDs as keys
            this.countries.forEach(c => {
                this.originalQuotas[c.id] = c.quota;
            });
        },

        // Sort countries by quota (highest to lowest)
        sortCountries() {
            this.countries.sort((a, b) => {
                const quotaA = parseInt(a.quota) || 0;
                const quotaB = parseInt(b.quota) || 0;
                return quotaB - quotaA; // Descending order
            });
        },

        // Debounced sorting - waits 2 seconds after last change
        scheduleSorting() {
            if (this.sortTimeout) {
                clearTimeout(this.sortTimeout);
            }
            this.sortTimeout = setTimeout(() => {
                this.sortCountries();
            }, 2000); // 2 second delay
        },

        get totalQuota() {
            return this.countries.reduce((sum, c) => sum + (parseInt(c.quota) || 0), 0);
        },

        get gap() {
            return this.regionTarget - this.totalQuota;
        },

        get isBalanced() {
            return this.gap === 0;
        },

        // Check if any country has changes from original
        get hasChanges() {
            return this.countries.some(c => c.quota !== this.originalQuotas[c.id]);
        },

        // Get difference from original value for a country by ID
        getChange(index) {
            const country = this.countries[index];
            return (parseInt(country.quota) || 0) - (this.originalQuotas[country.id] || 0);
        },

        // Accept all changes - make current values the new baseline
        acceptChanges() {
            this.countries.forEach(c => {
                this.originalQuotas[c.id] = c.quota;
            });
            this.showMessage('Changes accepted');
        },

        async updateQuota(index) {
            const country = this.countries[index];
            
            // Schedule sorting with delay (2 seconds after last change)
            this.scheduleSorting();
            
            // Debounce saves
            if (this.saveTimeout) {
                clearTimeout(this.saveTimeout);
            }

            this.saveTimeout = setTimeout(async () => {
                this.saving = true;
                this.message = '';

                const url = urls.quota.replace('__COUNTRY_ID__', country.id);
                
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ target_quota: country.quota })
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage('Quota saved');
                    }
                } catch (error) {
                    console.error('Error saving quota:', error);
                    this.showMessage('Error saving');
                } finally {
                    this.saving = false;
                }
            }, 300);
        },

        async distributeEvenly() {
            this.saving = true;
            this.message = '';

            try {
                const response = await fetch(urls.distribute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();
                
                if (data.success && data.data) {
                    // Update local state with server data
                    for (let i = 0; i < this.countries.length; i++) {
                        const serverCountry = data.data.countries.find(c => c.id === this.countries[i].id);
                        if (serverCountry) {
                            this.countries[i].quota = serverCountry.quota;
                        }
                    }
                    // Sort after distributing
                    this.sortCountries();
                    this.showMessage(data.message || 'Quotas distributed evenly');
                } else {
                    this.showMessage(data.message || 'Error distributing quotas');
                }
            } catch (error) {
                console.error('Error distributing quotas:', error);
                this.showMessage('Error distributing quotas');
            } finally {
                this.saving = false;
            }
        },

        showMessage(msg) {
            this.message = msg;
            setTimeout(() => {
                this.message = '';
            }, 3000);
        }
    };
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/plan/countries.blade.php ENDPATH**/ ?>