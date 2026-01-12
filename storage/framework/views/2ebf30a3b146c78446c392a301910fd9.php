

<?php $__env->startSection('title', $plan->name . ' - Generate Academics'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $accentColor = 'purple';
?>

<div class="flex h-full overflow-hidden min-h-0">
    
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6" x-data="generateAcademics()">
            
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Generate Academics</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Generate AI voter academics for spotlight universities in 
                    <a href="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>" class="text-purple-600 dark:text-purple-400 hover:underline"><?php echo e($qsSurvey->name); ?></a>
                </p>
            </div>

            
            <?php if(!$blockReason): ?>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4 md:col-span-2">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Overall Progress</div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-bold <?php echo e($stats['total'] >= $stats['total_target'] && $stats['total_target'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-gray-900 dark:text-white'); ?>">
                            <?php echo e(number_format($stats['total'])); ?>

                        </span>
                        <?php if($stats['total_target'] > 0): ?>
                            <span class="text-sm text-gray-500 dark:text-gray-400">/ <?php echo e(number_format($stats['total_target'])); ?> target</span>
                        <?php else: ?>
                            <span class="text-sm text-gray-500 dark:text-gray-400">(no targets set)</span>
                        <?php endif; ?>
                    </div>
                    <?php if($stats['total_target'] > 0): ?>
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="<?php echo e($stats['total'] >= $stats['total_target'] ? 'text-green-600 dark:text-green-400' : 'text-gray-500'); ?>">
                                    <?php echo e($stats['target_percentage']); ?>%
                                </span>
                                <?php if($stats['total'] >= $stats['total_target']): ?>
                                    <span class="text-green-600 dark:text-green-400 font-medium">✓ Target met</span>
                                <?php endif; ?>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                <div class="h-2 rounded-full <?php echo e($stats['total'] >= $stats['total_target'] ? 'bg-green-500' : 'bg-purple-500'); ?>" style="width: <?php echo e($stats['target_percentage']); ?>%"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Domestic (15%)</div>
                    <div class="text-2xl font-bold text-amber-600 dark:text-amber-400"><?php echo e($stats['domestic']); ?></div>
                    <div class="text-xs text-gray-500"><?php echo e($stats['domestic_percentage']); ?>%</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">International (85%)</div>
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo e($stats['international']); ?></div>
                    <div class="text-xs text-gray-500"><?php echo e($stats['international_percentage']); ?>%</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Universities</div>
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo e($stats['universities']); ?></div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Active Spotlights</div>
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400"><?php echo e($stats['spotlights']); ?></div>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($blockReason): ?>
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <svg class="w-6 h-6 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-amber-800 dark:text-amber-200">Cannot Generate Academics</h3>
                        <p class="mt-1 text-sm text-amber-700 dark:text-amber-300"><?php echo e($blockReason); ?></p>
                        <div class="mt-4 flex gap-3">
                            <a href="<?php echo e(route('settings.spotlight.index')); ?>" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-amber-700 dark:text-amber-200 bg-amber-100 dark:bg-amber-800/50 hover:bg-amber-200 dark:hover:bg-amber-800 rounded-lg transition-colors">
                                Manage Spotlights
                            </a>
                            <a href="<?php echo e(route('qs-surveys.plan.countries', $qsSurvey)); ?>" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-amber-700 dark:text-amber-200 bg-amber-100 dark:bg-amber-800/50 hover:bg-amber-200 dark:hover:bg-amber-800 rounded-lg transition-colors">
                                Add Countries
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                
                <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <div class="flex items-center gap-4">
                        <template x-for="(stepName, index) in ['Country', 'University', 'Generate', 'Save']" :key="index">
                            <div class="flex items-center">
                                <div class="flex items-center gap-2">
                                    <div :class="{
                                        'bg-purple-600 text-white': step > index + 1,
                                        'bg-purple-600 text-white ring-2 ring-purple-300': step === index + 1,
                                        'bg-gray-200 dark:bg-gray-700 text-gray-500': step < index + 1
                                    }" class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-medium transition-colors">
                                        <template x-if="step > index + 1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </template>
                                        <template x-if="step <= index + 1">
                                            <span x-text="index + 1"></span>
                                        </template>
                                    </div>
                                    <span :class="step >= index + 1 ? 'text-gray-900 dark:text-white font-medium' : 'text-gray-500'" class="text-sm" x-text="stepName"></span>
                                </div>
                                <template x-if="index < 3">
                                    <div class="w-12 h-0.5 mx-3" :class="step > index + 1 ? 'bg-purple-600' : 'bg-gray-200 dark:bg-gray-700'"></div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                
                <div x-show="step === 1" class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Select Voter Country</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                        Choose the country where the voter academic will be based. International voters (different country than spotlight) are worth <strong class="text-green-600">5.67x more</strong> than domestic.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <?php $__currentLoopData = $planCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $hasNames = isset($nameAvailability[$country->country_code]) && $nameAvailability[$country->country_code] > 0;
                            ?>
                            <button 
                                type="button"
                                @click="selectCountry('<?php echo e($country->id); ?>', '<?php echo e($country->country_code); ?>', '<?php echo e(addslashes($country->country_name)); ?>', '<?php echo e($country->vote_type); ?>')"
                                :class="selectedCountryId === '<?php echo e($country->id); ?>' ? 'ring-2 ring-purple-500 bg-purple-50 dark:bg-purple-900/20' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'"
                                class="p-4 text-left rounded-lg border border-gray-200 dark:border-gray-700 transition-all <?php echo e(!$hasNames ? 'opacity-50' : ''); ?>"
                                <?php echo e(!$hasNames ? 'disabled' : ''); ?>

                            >
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-gray-900 dark:text-white"><?php echo e($country->country_name); ?></span>
                                    <?php if($country->vote_type === 'international'): ?>
                                        <span class="px-2 py-0.5 text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full">International 85%</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full">Domestic 15%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <?php echo e($country->universities_count); ?> universities
                                    <?php if(!$hasNames): ?>
                                        <span class="text-red-500 dark:text-red-400 ml-2">• No names in DB</span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if($country->target_quota > 0): ?>
                                    <?php
                                        $progressPercent = min(100, round(($country->generated_count / $country->target_quota) * 100));
                                        $isComplete = $country->generated_count >= $country->target_quota;
                                    ?>
                                    <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="<?php echo e($isComplete ? 'text-green-600 dark:text-green-400 font-medium' : 'text-gray-600 dark:text-gray-400'); ?>">
                                                <?php echo e($country->generated_count); ?> / <?php echo e($country->target_quota); ?> generated
                                            </span>
                                            <?php if($isComplete): ?>
                                                <span class="text-green-600 dark:text-green-400">✓ Target met</span>
                                            <?php else: ?>
                                                <span class="text-gray-500"><?php echo e($progressPercent); ?>%</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full <?php echo e($isComplete ? 'bg-green-500' : 'bg-purple-500'); ?>" style="width: <?php echo e($progressPercent); ?>%"></div>
                                        </div>
                                    </div>
                                <?php elseif($country->generated_count > 0): ?>
                                    <div class="mt-2 text-xs text-purple-600 dark:text-purple-400">
                                        <?php echo e($country->generated_count); ?> generated (no target set)
                                    </div>
                                <?php endif; ?>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div x-show="step === 2" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Select Voter University</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Universities in <span class="font-medium" x-text="selectedCountryName"></span>
                                <span class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full" 
                                    :class="selectedVoteType === 'international' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'"
                                    x-text="selectedVoteType === 'international' ? 'International 85%' : 'Domestic 15%'"></span>
                            </p>
                        </div>
                        <button @click="step = 1" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Change Country
                        </button>
                    </div>

                    
                    <div class="mb-4">
                        <input 
                            type="text" 
                            x-model="universitySearch"
                            placeholder="Search universities..."
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400"
                        >
                    </div>

                    
                    <div class="max-h-96 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="uni in filteredUniversities" :key="uni.id">
                            <button 
                                type="button"
                                @click="selectUniversity(uni)"
                                :disabled="uni.isSpotlight || !uni.hasSubjects"
                                :class="{
                                    'opacity-50 cursor-not-allowed': uni.isSpotlight || !uni.hasSubjects,
                                    'hover:bg-gray-50 dark:hover:bg-gray-700/50': !uni.isSpotlight && uni.hasSubjects
                                }"
                                class="w-full p-4 text-left transition-colors"
                            >
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="font-medium text-gray-900 dark:text-white" x-text="uni.name"></span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2" x-text="uni.city ? '(' + uni.city + ')' : ''"></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <template x-if="uni.qsRank">
                                            <span class="px-2 py-0.5 text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-full">
                                                QS #<span x-text="uni.qsRank"></span>
                                            </span>
                                        </template>
                                        <template x-if="uni.isSpotlight">
                                            <span class="px-2 py-0.5 text-xs bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full">Spotlight (excluded)</span>
                                        </template>
                                        <template x-if="!uni.hasSubjects">
                                            <span class="px-2 py-0.5 text-xs bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full">No subjects</span>
                                        </template>
                                    </div>
                                </div>
                                <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    <span x-text="uni.academicsCount + ' academics'"></span>
                                    <template x-if="uni.generatedCount > 0">
                                        <span class="ml-2 text-purple-600 dark:text-purple-400" x-text="'• ' + uni.generatedCount + ' generated'"></span>
                                    </template>
                                </div>
                            </button>
                        </template>
                        <template x-if="filteredUniversities.length === 0">
                            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                No universities found matching your search.
                            </div>
                        </template>
                    </div>
                </div>

                
                <div x-show="step === 3" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Generate Academic Profile</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                University: <span class="font-medium" x-text="selectedUniversity?.name"></span>
                            </p>
                        </div>
                        <button @click="step = 2" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Change University
                        </button>
                    </div>

                    
                    <div x-show="isGenerating" class="flex flex-col items-center justify-center py-12">
                        <svg class="animate-spin h-12 w-12 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Generating academic profile...</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">This may take 5-10 seconds</p>
                    </div>

                    
                    <div x-show="!isGenerating && !generatedData" class="text-center py-12">
                        <button 
                            @click="generateProfile()"
                            class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Generate Academic Profile
                        </button>
                    </div>

                    
                    <div x-show="generatedData && !isGenerating" class="space-y-6">
                        
                        <template x-if="generatedData?.duplicate_warning">
                            <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                                <p class="text-sm text-red-700 dark:text-red-300">
                                    <strong>Warning:</strong> An academic with this name already exists at this university. Consider regenerating.
                                </p>
                            </div>
                        </template>
                        <template x-if="generatedData?.name_exhaustion_warning">
                            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    <strong>Note:</strong> This university already has <span x-text="generatedData.generated_count_at_university"></span> generated academics. Names may start repeating.
                                </p>
                            </div>
                        </template>

                        
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Vote Type:</span>
                            <span class="px-3 py-1 text-sm font-medium rounded-full"
                                :class="generatedData?.vote_type === 'international' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'"
                                x-text="generatedData?.vote_type === 'international' ? 'International (85% weight)' : 'Domestic (15% weight)'">
                            </span>
                        </div>

                        
                        <template x-if="generatedData">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Given Name</label>
                                    <input type="text" x-model="generatedData.given_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Family Name</label>
                                    <input type="text" x-model="generatedData.family_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</label>
                                    <select x-model="generatedData.gender" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                        <option value="prefer_not_to_say">Prefer not to say</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years in Academia</label>
                                    <input type="number" x-model="generatedData.years_in_academia" min="0" max="70" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Classification</label>
                                    <select x-model="generatedData.job_classification" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <?php $__currentLoopData = academic_options()['job_classifications']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Title</label>
                                    <input type="text" x-model="generatedData.job_title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                                    <input type="text" x-model="generatedData.department" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject 1</label>
                                    <input type="text" x-model="generatedData.specific_subject_1" readonly class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject 2</label>
                                    <input type="text" x-model="generatedData.specific_subject_2" readonly class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-900 dark:text-white">
                                </div>
                            </div>
                        </template>

                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button 
                                @click="generateProfile()"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Generate Again
                            </button>
                            <button 
                                @click="step = 4"
                                class="inline-flex items-center px-6 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors"
                            >
                                Review & Save
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                
                <div x-show="step === 4" class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Review & Save</h3>
                        <button @click="step = 3" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                            ← Back to Edit
                        </button>
                    </div>

                    
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6 mb-6">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Name:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.given_name + ' ' + generatedData?.family_name"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">University:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.university_name"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Country:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.country"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Vote Type:</span>
                                <span class="ml-2 font-medium" 
                                    :class="generatedData?.vote_type === 'international' ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'"
                                    x-text="generatedData?.vote_type === 'international' ? 'International (85%)' : 'Domestic (15%)'"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Years:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.years_in_academia"></span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Subject:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white" x-text="generatedData?.specific_subject_1"></span>
                            </div>
                        </div>
                    </div>

                    
                    <template x-if="saveError">
                        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                            <p class="text-sm text-red-700 dark:text-red-300" x-text="saveError"></p>
                        </div>
                    </template>

                    
                    <div x-show="!saveSuccess" class="flex justify-end">
                        <button 
                            @click="saveAcademic()"
                            :disabled="isSaving"
                            class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 rounded-lg transition-colors"
                        >
                            <template x-if="isSaving">
                                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <template x-if="!isSaving">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </template>
                            <span x-text="isSaving ? 'Saving...' : 'Save Academic'"></span>
                        </button>
                    </div>

                    
                    <div x-show="saveSuccess" class="text-center py-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/30 mb-4">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Academic Saved Successfully!</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6" x-text="saveSuccessMessage"></p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                            <button 
                                @click="generateAnother(true)"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition-colors"
                            >
                                Generate Another (Same Uni)
                            </button>
                            <button 
                                @click="generateAnother(false)"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                            >
                                Change University
                            </button>
                            <a 
                                href="<?php echo e(route('qs-surveys.plan.generate-academics', $qsSurvey)); ?>"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                            >
                                Done
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Active Spotlights</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php $__currentLoopData = $spotlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spotlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
                            <div class="font-medium text-gray-900 dark:text-white"><?php echo e($spotlight->university->name); ?></div>
                            <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($spotlight->university->country); ?> • <?php echo e($spotlight->university->subjects->count()); ?> subjects</div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function generateAcademics() {
    return {
        step: 1,
        selectedCountryId: null,
        selectedCountryCode: null,
        selectedCountryName: null,
        selectedVoteType: null,
        selectedUniversity: null,
        universitySearch: '',
        universities: [],
        isGenerating: false,
        generatedData: null,
        isSaving: false,
        saveError: null,
        saveSuccess: false,
        saveSuccessMessage: '',

        get filteredUniversities() {
            if (!this.universitySearch) return this.universities;
            const search = this.universitySearch.toLowerCase();
            return this.universities.filter(u => 
                u.name.toLowerCase().includes(search) || 
                (u.city && u.city.toLowerCase().includes(search))
            );
        },

        selectCountry(id, code, name, voteType) {
            this.selectedCountryId = id;
            this.selectedCountryCode = code;
            this.selectedCountryName = name;
            this.selectedVoteType = voteType;
            this.loadUniversities();
            this.step = 2;
        },

        async loadUniversities() {
            const planUniversities = <?php echo json_encode($planUniversitiesData, 15, 512) ?>;
            this.universities = planUniversities.filter(u => u.country === this.selectedCountryCode);
        },

        selectUniversity(uni) {
            this.selectedUniversity = uni;
            this.generatedData = null;
            this.step = 3;
        },

        async generateProfile() {
            this.isGenerating = true;
            this.generatedData = null;
            this.saveError = null;

            try {
                const response = await fetch('<?php echo e(route('qs-surveys.plan.generate-academics.generate', $qsSurvey)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_id: this.selectedUniversity.id,
                    }),
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.generatedData = data.data;
                } else {
                    const errorMsg = data.error || data.message || (typeof data === 'string' ? data : JSON.stringify(data));
                    alert('Generation failed: ' + errorMsg);
                    console.error('Generation failed:', data);
                }
            } catch (error) {
                console.error('Generation error:', error);
                alert('Generation failed: ' + error.message);
            } finally {
                this.isGenerating = false;
            }
        },

        async saveAcademic() {
            this.isSaving = true;
            this.saveError = null;

            try {
                const response = await fetch('<?php echo e(route('qs-surveys.plan.generate-academics.store', $qsSurvey)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    },
                    body: JSON.stringify({
                        university_id: this.generatedData.university_id,
                        given_name: this.generatedData.given_name,
                        family_name: this.generatedData.family_name,
                        gender: this.generatedData.gender,
                        country: this.generatedData.country,
                        job_classification: this.generatedData.job_classification,
                        job_title: this.generatedData.job_title,
                        department: this.generatedData.department,
                        years_in_academia: parseInt(this.generatedData.years_in_academia),
                        regional_knowledge_main: this.generatedData.regional_knowledge_main,
                        broad_subject_categories: this.generatedData.broad_subject_categories,
                        specific_subject_1: this.generatedData.specific_subject_1,
                        specific_subject_2: this.generatedData.specific_subject_2,
                        spotlight_id: this.generatedData.spotlight_id,
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    this.saveSuccess = true;
                    this.saveSuccessMessage = data.message;
                } else {
                    this.saveError = data.error || 'Save failed';
                }
            } catch (error) {
                console.error('Save error:', error);
                this.saveError = 'Save failed: ' + error.message;
            } finally {
                this.isSaving = false;
            }
        },

        generateAnother(sameUniversity) {
            this.saveSuccess = false;
            this.saveSuccessMessage = '';
            this.saveError = null;
            this.generatedData = null;

            if (sameUniversity) {
                this.step = 3;
            } else {
                this.selectedUniversity = null;
                this.step = 2;
            }
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/plan/generate-academics.blade.php ENDPATH**/ ?>