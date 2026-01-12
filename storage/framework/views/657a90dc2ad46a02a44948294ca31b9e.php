
<div class="w-64 h-full bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 overflow-y-auto hide-scrollbar">
    <div class="p-6">
        <div class="mb-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-3 text-center shadow-sm">
            <div class="flex items-center justify-center gap-2 mb-1">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">
                    <?php echo e($qsSurvey->name); ?>

                </h2>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium
                    <?php echo e($qsSurvey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : ''); ?>

                    <?php echo e($qsSurvey->status === 'closed' ? 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' : ''); ?>">
                    <?php echo e(ucfirst($qsSurvey->status)); ?>

                </span>
            </div>
            <div class="flex items-center justify-center gap-2">
                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(ucfirst($qsSurvey->type)); ?></span>
                <span class="text-xs text-gray-400 dark:text-gray-500">•</span>
                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($qsSurvey->year); ?></span>
            </div>
        </div>
        
        <nav class="space-y-2">
            
            <a href="<?php echo e(route('qs-surveys.overview', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.overview') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span>Overview</span>
                </div>
            </a>

            
            <a href="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.show') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Participations</span>
                </div>
            </a>

            
            <a href="<?php echo e($qsSurvey->type === 'employer' ? route('qs-surveys.participants.add-employers', $qsSurvey) : route('qs-surveys.participants.add-academics', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.participants.add-academics') || request()->routeIs('qs-surveys.participants.add-employers') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Add Participants</span>
                </div>
            </a>

            
            <a href="<?php echo e(route('qs-surveys.add-link', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.add-link') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    <span>Add Survey Link</span>
                </div>
            </a>

            
            <a href="<?php echo e(route('qs-surveys.responses', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.responses') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Responses</span>
                    </div>
                    <?php
                        $completedCount = $qsSurvey->participations->where('status', 'completed')->count();
                    ?>
                    <?php if($completedCount > 0): ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                            <?php echo e($completedCount); ?>

                        </span>
                    <?php endif; ?>
                </div>
            </a>

            
            <a href="<?php echo e(route('qs-surveys.check-ip-page', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.check-ip-page') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    <span>Check IP</span>
                </div>
            </a>

            
            <a href="<?php echo e(route('qs-surveys.edit', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.edit') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Edit Survey</span>
                </div>
            </a>

            
            <?php
                $hasPlan = $qsSurvey->plan()->exists();
                $planProgress = $hasPlan ? $qsSurvey->plan->calculateProgress() : 0;
                $planTarget = $hasPlan ? $qsSurvey->plan->total_target_quota : 0;
            ?>
            <div x-data="{ expanded: <?php echo e(request()->routeIs('qs-surveys.plan.*') ? 'true' : 'false'); ?> }" class="space-y-1">
                <button 
                    @click="expanded = !expanded"
                    class="w-full block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.*') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span>Plan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <?php if($hasPlan): ?>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                                    <?php echo e($planProgress); ?>/<?php echo e($planTarget); ?>

                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">
                                    Not Set
                                </span>
                            <?php endif; ?>
                            <svg 
                                class="w-4 h-4 text-gray-500 dark:text-gray-400 transition-transform duration-200"
                                :class="{ 'rotate-180': expanded }"
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </button>
                
                <div 
                    x-show="expanded"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    style="display: none;"
                    class="pl-4 space-y-1"
                >
                    
                    <a href="<?php echo e(route('qs-surveys.plan.show', $qsSurvey)); ?>"
                        class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.show') || request()->routeIs('qs-surveys.plan.edit') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            <span><?php echo e($hasPlan ? 'Overview' : 'Initialize'); ?></span>
                        </div>
                    </a>

                    <?php if($hasPlan): ?>
                        
                        <a href="<?php echo e(route('qs-surveys.plan.countries', $qsSurvey)); ?>"
                            class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.countries') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Countries</span>
                            </div>
                        </a>

                        
                        <a href="<?php echo e(route('qs-surveys.plan.university-finder', $qsSurvey)); ?>"
                            class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.university-finder') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>University Finder</span>
                            </div>
                        </a>

                        
                        <a href="<?php echo e(route('qs-surveys.plan.universities', $qsSurvey)); ?>"
                            class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.universities') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span>Universities</span>
                            </div>
                        </a>

                        
                        <a href="<?php echo e(route('qs-surveys.plan.progress', $qsSurvey)); ?>"
                            class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.progress') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Progress</span>
                            </div>
                        </a>

                        
                        <?php if($qsSurvey->type === 'academic'): ?>
                        <a href="<?php echo e(route('qs-surveys.plan.generate-academics', $qsSurvey)); ?>"
                            class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.plan.generate-academics') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : ''); ?>">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>Generate Academics</span>
                            </div>
                        </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            
            <div x-data="{ expanded: <?php echo e(request()->routeIs('qs-surveys.analytics.*') ? 'true' : 'false'); ?> }" class="space-y-1">
                <button 
                    @click="expanded = !expanded"
                    class="w-full block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.analytics.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span>Analytics</span>
                        </div>
                        <svg 
                            class="w-4 h-4 text-gray-500 dark:text-gray-400 transition-transform duration-200"
                            :class="{ 'rotate-180': expanded }"
                            fill="none" 
                            stroke="currentColor" 
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>
                
                <div 
                    x-show="expanded"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    style="display: none;"
                    class="pl-4 space-y-1"
                >
                    
                    <a href="<?php echo e(route('qs-surveys.analytics.email-statistics', $qsSurvey)); ?>"
                        class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.analytics.email-statistics') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Email Statistics</span>
                        </div>
                    </a>

                    
                    <a href="<?php echo e(route('qs-surveys.analytics.universities', $qsSurvey)); ?>"
                        class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.analytics.universities') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span>Universities</span>
                        </div>
                    </a>
                </div>
            </div>

            
            <a href="<?php echo e(route('qs-surveys.activity-log', $qsSurvey)); ?>"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors <?php echo e(request()->routeIs('qs-surveys.activity-log') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium' : ''); ?>">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span>Survey Log</span>
                </div>
            </a>
        </nav>

        
        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="space-y-2">
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-2.5 flex items-center justify-between">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Participants</span>
                    <span class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($qsSurvey->participations->count()); ?></span>
                </div>
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-2.5 flex items-center justify-between">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Survey Links</span>
                    <span class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($qsSurvey->participations->sum(fn($p) => $p->surveyUrls->count())); ?></span>
                </div>
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-2.5 flex items-center justify-between">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Completed</span>
                    <span class="text-lg font-bold text-green-600 dark:text-green-400"><?php echo e($qsSurvey->participations->where('status', 'completed')->count()); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>


<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/partials/navigation.blade.php ENDPATH**/ ?>