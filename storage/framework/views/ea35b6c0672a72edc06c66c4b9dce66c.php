<?php $__env->startSection('title', 'QS Surveys'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full px-4 sm:px-6 lg:px-8 py-8" x-data="{ expandedSurvey: null }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">QS Surveys</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage QS survey campaigns and track participation</p>
        </div>
        <a href="<?php echo e(route('qs-surveys.create')); ?>" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Survey
        </a>
    </div>

    <?php if($surveys->count() > 0): ?>
        <!-- Survey Cards -->
        <div class="space-y-6">
            <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $percentage = $survey->participations_count > 0 
                        ? round(($survey->completed_count / $survey->participations_count) * 100) 
                        : 0;
                    $isAcademic = $survey->type === 'academic';
                    $gradientFrom = $isAcademic ? 'from-blue-500' : 'from-purple-500';
                    $gradientTo = $isAcademic ? 'to-cyan-500' : 'to-pink-500';
                    $accentColor = $isAcademic ? 'blue' : 'purple';
                ?>
                
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-lg">
                    <!-- Card Header with Gradient Accent -->
                    <div class="relative">
                        <!-- Main Header Content -->
                        <div class="pt-6 px-6 pb-4">
                            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                                <!-- Survey Info -->
                                <div class="flex items-start gap-4">
                                    <!-- Icon -->
                                    <div class="flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br <?php echo e($gradientFrom); ?> <?php echo e($gradientTo); ?> flex items-center justify-center shadow-lg">
                                        <?php if($isAcademic): ?>
                                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                            </svg>
                                        <?php else: ?>
                                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Title & Meta -->
                                    <div>
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($survey->name); ?></h2>
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full 
                                                <?php echo e($survey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 ring-1 ring-green-600/20' : ''); ?>

                                                <?php echo e($survey->status === 'draft' ? 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-1 ring-amber-600/20' : ''); ?>

                                                <?php echo e($survey->status === 'closed' ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 ring-1 ring-gray-600/20' : ''); ?>">
                                                <?php if($survey->status === 'active'): ?>
                                                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5 animate-pulse"></span>
                                                <?php endif; ?>
                                                <?php echo e(ucfirst($survey->status)); ?>

                                            </span>
                                        </div>
                                        <div class="mt-1.5 flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <?php echo e($survey->year); ?>

                                            </span>
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-md bg-<?php echo e($accentColor); ?>-50 dark:bg-<?php echo e($accentColor); ?>-900/20 text-<?php echo e($accentColor); ?>-700 dark:text-<?php echo e($accentColor); ?>-300">
                                                <?php echo e(ucfirst($survey->type)); ?>

                                            </span>
                                            <?php if($survey->start_date || $survey->end_date): ?>
                                                <span class="text-gray-400 dark:text-gray-500">
                                                    <?php echo e($survey->start_date?->format('M d') ?? '?'); ?> - <?php echo e($survey->end_date?->format('M d, Y') ?? '?'); ?>

                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($survey->description): ?>
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 max-w-2xl"><?php echo e(Str::limit($survey->description, 120)); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?php echo e($survey->type === 'employer' ? route('qs-surveys.participants.add-employers', $survey) : route('qs-surveys.participants.add-academics', $survey)); ?>" 
                                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-green-700 dark:text-green-300 bg-green-50 dark:bg-green-900/20 hover:bg-green-100 dark:hover:bg-green-900/40 rounded-lg transition-colors"
                                       title="Add Participants">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                        </svg>
                                        Add
                                    </a>
                                    <a href="<?php echo e(route('qs-surveys.edit', $survey)); ?>" 
                                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                                       title="Edit Survey">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <a href="<?php echo e(route('qs-surveys.show', $survey)); ?>" 
                                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r <?php echo e($gradientFrom); ?> <?php echo e($gradientTo); ?> hover:opacity-90 rounded-lg transition-all shadow-md">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Open
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statistics Section -->
                    <div class="px-6 pb-6">
                        <!-- Progress Bar -->
                        <div class="mb-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Completion Progress</span>
                                <span class="text-sm font-bold text-<?php echo e($accentColor); ?>-600 dark:text-<?php echo e($accentColor); ?>-400"><?php echo e($percentage); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                                <div class="h-3 rounded-full bg-gradient-to-r <?php echo e($gradientFrom); ?> <?php echo e($gradientTo); ?> transition-all duration-500" style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                        </div>
                        
                        <!-- Stats Grid -->
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                            <!-- Total Participants -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 text-center">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($survey->participations_count); ?></div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total Participants</div>
                            </div>
                            
                            <!-- Completed -->
                            <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4 text-center">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-500 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo e($survey->completed_count); ?></span>
                                </div>
                                <div class="text-xs text-green-600 dark:text-green-400 mt-1">Completed</div>
                            </div>
                            
                            <!-- In Progress -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 text-center">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-500 mr-1.5 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span class="text-2xl font-bold text-blue-600 dark:text-blue-400"><?php echo e($survey->in_progress_count); ?></span>
                                </div>
                                <div class="text-xs text-blue-600 dark:text-blue-400 mt-1">In Progress</div>
                            </div>
                            
                            <!-- Pending -->
                            <div class="bg-amber-50 dark:bg-amber-900/20 rounded-xl p-4 text-center">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 text-amber-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-2xl font-bold text-amber-600 dark:text-amber-400"><?php echo e($survey->pending_count); ?></span>
                                </div>
                                <div class="text-xs text-amber-600 dark:text-amber-400 mt-1">Pending</div>
                            </div>
                            
                            <!-- With URL -->
                            <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl p-4 text-center">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    <span class="text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo e($survey->with_url_count); ?></span>
                                </div>
                                <div class="text-xs text-purple-600 dark:text-purple-400 mt-1">With URL</div>
                            </div>
                        </div>
                        
                        <!-- Expandable Details Toggle -->
                        <button 
                            @click="expandedSurvey = expandedSurvey === <?php echo e($survey->id); ?> ? null : <?php echo e($survey->id); ?>"
                            class="mt-4 w-full flex items-center justify-center gap-2 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors">
                            <span x-text="expandedSurvey === <?php echo e($survey->id); ?> ? 'Hide Details' : 'Show More Details'"></span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': expandedSurvey === <?php echo e($survey->id); ?> }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Expanded Details -->
                    <div x-show="expandedSurvey === <?php echo e($survey->id); ?>" 
                         x-collapse
                         x-cloak
                         class="border-t border-gray-200 dark:border-gray-700">
                        <div class="px-6 py-5 bg-gray-50 dark:bg-gray-900/30">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Survey Details -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Survey Details
                                    </h4>
                                    <dl class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <dt class="text-gray-500 dark:text-gray-400">Type</dt>
                                            <dd class="font-medium text-gray-900 dark:text-white"><?php echo e(ucfirst($survey->type)); ?></dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-gray-500 dark:text-gray-400">Year</dt>
                                            <dd class="font-medium text-gray-900 dark:text-white"><?php echo e($survey->year); ?></dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                                            <dd class="font-medium text-gray-900 dark:text-white"><?php echo e(ucfirst($survey->status)); ?></dd>
                                        </div>
                                        <?php if($survey->start_date): ?>
                                        <div class="flex justify-between">
                                            <dt class="text-gray-500 dark:text-gray-400">Start Date</dt>
                                            <dd class="font-medium text-gray-900 dark:text-white"><?php echo e($survey->start_date->format('M d, Y')); ?></dd>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($survey->end_date): ?>
                                        <div class="flex justify-between">
                                            <dt class="text-gray-500 dark:text-gray-400">End Date</dt>
                                            <dd class="font-medium text-gray-900 dark:text-white"><?php echo e($survey->end_date->format('M d, Y')); ?></dd>
                                        </div>
                                        <?php endif; ?>
                                    </dl>
                                </div>
                                
                                <!-- Participation Breakdown -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                        Participation Stats
                                    </h4>
                                    <div class="space-y-3">
                                        <!-- Mini progress bars for each status -->
                                        <?php if($survey->participations_count > 0): ?>
                                            <div>
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-green-600 dark:text-green-400">Completed</span>
                                                    <span class="text-green-600 dark:text-green-400"><?php echo e(round(($survey->completed_count / $survey->participations_count) * 100)); ?>%</span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                                                    <div class="h-1.5 rounded-full bg-green-500" style="width: <?php echo e(($survey->completed_count / $survey->participations_count) * 100); ?>%"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-blue-600 dark:text-blue-400">In Progress</span>
                                                    <span class="text-blue-600 dark:text-blue-400"><?php echo e(round(($survey->in_progress_count / $survey->participations_count) * 100)); ?>%</span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                                                    <div class="h-1.5 rounded-full bg-blue-500" style="width: <?php echo e(($survey->in_progress_count / $survey->participations_count) * 100); ?>%"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-amber-600 dark:text-amber-400">Pending</span>
                                                    <span class="text-amber-600 dark:text-amber-400"><?php echo e(round(($survey->pending_count / $survey->participations_count) * 100)); ?>%</span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                                                    <div class="h-1.5 rounded-full bg-amber-500" style="width: <?php echo e(($survey->pending_count / $survey->participations_count) * 100); ?>%"></div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">No participants yet</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Quick Actions -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Quick Actions
                                    </h4>
                                    <div class="space-y-2">
                                        <a href="<?php echo e(route('qs-surveys.show', $survey)); ?>" 
                                           class="flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            View All Participants
                                        </a>
                                        <a href="<?php echo e($survey->type === 'employer' ? route('qs-surveys.participants.add-employers', $survey) : route('qs-surveys.participants.add-academics', $survey)); ?>" 
                                           class="flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                            Add New Participants
                                        </a>
                                        <a href="<?php echo e(route('qs-surveys.edit', $survey)); ?>" 
                                           class="flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            Survey Settings
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($survey->description): ?>
                                <div class="mt-5 pt-5 border-t border-gray-200 dark:border-gray-700">
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Description</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($survey->description); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-center py-16 px-6">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Surveys Yet</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">Get started by creating your first QS survey campaign to track academic or employer participation.</p>
                <a href="<?php echo e(route('qs-surveys.create')); ?>" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-sm font-medium transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Your First Survey
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 3s linear infinite;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/index.blade.php ENDPATH**/ ?>