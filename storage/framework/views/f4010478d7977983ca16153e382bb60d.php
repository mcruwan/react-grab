<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add Participants</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">
            Select academics to add to <span class="font-medium"><?php echo e($qsSurvey->name); ?></span> (<?php echo e($qsSurvey->year); ?>)
        </p>
    </div>

    <form action="<?php echo e(route('qs-surveys.participants.store-academics', $qsSurvey)); ?>" method="POST" x-data="participantSelector()">
        <?php echo csrf_field(); ?>

        <!-- Filters Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter Academics
                </h2>
                <button type="button" @click="clearFilters()" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                    Clear all filters
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" x-model="filters.search" placeholder="Search by name or email..."
                               class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- University -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University</label>
                    <select x-model="filters.university" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Universities</option>
                        <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uni): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($uni->id); ?>"><?php echo e($uni->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Country -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                    <select x-model="filters.country" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Countries</option>
                        <?php $__currentLoopData = academic_options('countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($code); ?>"><?php echo e($name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Subject Area -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject Area</label>
                    <select x-model="filters.subject" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Subjects</option>
                        <?php $__currentLoopData = academic_options('broad_subject_categories'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Academic Rank -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Academic Rank</label>
                    <select x-model="filters.rank" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Ranks</option>
                        <?php $__currentLoopData = academic_options('academic_ranks'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <!-- Second row of filters -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 mt-4">
                <!-- Regional Knowledge -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Regional Knowledge</label>
                    <select x-model="filters.region" 
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Regions</option>
                        <?php $__currentLoopData = academic_options('regional_knowledge_main'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- H-Index Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">H-Index (min)</label>
                    <input type="number" x-model="filters.hIndexMin" min="0" placeholder="Min h-index"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Publications Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Publications (min)</label>
                    <input type="number" x-model="filters.pubsMin" min="0" placeholder="Min publications"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Years in Academia -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years in Academia (min)</label>
                    <input type="number" x-model="filters.yearsMin" min="0" placeholder="Min years"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Selection Actions -->
                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="button" @click="selectAllVisible()" 
                            class="flex-1 px-4 py-2 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Select All Visible
                    </button>
                    <button type="button" @click="clearSelection()" 
                            class="flex-1 px-4 py-2 bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear Selection
                    </button>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-6 text-sm">
                    <span class="text-gray-500 dark:text-gray-400">
                        Showing <span class="font-medium text-gray-900 dark:text-white" x-text="visibleCount"></span> of <?php echo e($availableAcademics->count()); ?> academics
                    </span>
                    <span class="text-gray-500 dark:text-gray-400">
                        •
                    </span>
                    <span class="font-medium text-blue-600 dark:text-blue-400">
                        <span x-text="selectedCount"></span> selected
                    </span>
                </div>
                <div class="flex items-center gap-2" x-show="selectedCount > 0">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Ready to add</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                        <span x-text="selectedCount"></span> participant(s)
                    </span>
                </div>
            </div>
        </div>

        <!-- Academics Table -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <div class="max-h-[600px] overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900 sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                                    <input type="checkbox" x-model="allSelected" @change="toggleAll()"
                                           class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Academic
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    University
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Subject Area
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Rank & Experience
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Metrics
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Region
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $availableAcademics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $academic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $subjectCategories = $academic->broad_subject_categories ?? [];
                                    $subjectLabels = collect($subjectCategories)->map(fn($cat) => config("academic_options.broad_subject_categories.{$cat}", $cat))->take(2);
                                    $rankLabel = config("academic_options.academic_ranks.{$academic->academic_rank}", $academic->academic_rank);
                                    $regionLabel = config("academic_options.regional_knowledge_main.{$academic->regional_knowledge_main}", $academic->regional_knowledge_main);
                                ?>
                                <tr x-show="matchesFilters(<?php echo e(json_encode([
                                        'id' => $academic->id,
                                        'name' => $academic->given_name . ' ' . $academic->family_name,
                                        'email' => $academic->primary_email,
                                        'university_id' => $academic->university_id,
                                        'country' => $academic->country,
                                        'subjects' => $subjectCategories,
                                        'rank' => $academic->academic_rank,
                                        'region' => $academic->regional_knowledge_main,
                                        'h_index' => $academic->h_index,
                                        'publications' => $academic->publications_count,
                                        'years' => $academic->years_in_academia,
                                    ])); ?>)"
                                    @click="toggleSelection(<?php echo e($academic->id); ?>)"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer"
                                    :class="{ 'bg-blue-50 dark:bg-blue-900/20': selected.includes(<?php echo e($academic->id); ?>) }">
                                    <td class="px-4 py-3 whitespace-nowrap" @click.stop>
                                        <input type="checkbox" name="academic_ids[]" value="<?php echo e($academic->id); ?>"
                                               x-model.number="selected"
                                               class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                                                <span class="text-white font-medium text-sm">
                                                    <?php echo e(strtoupper(substr($academic->given_name ?? '', 0, 1) . substr($academic->family_name ?? '', 0, 1))); ?>

                                                </span>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    <?php echo e($academic->title ? config("academic_options.titles.{$academic->title}", $academic->title) . ' ' : ''); ?><?php echo e($academic->given_name); ?> <?php echo e($academic->family_name); ?>

                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    <?php echo e($academic->primary_email ?? 'No email'); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900 dark:text-white">
                                            <?php echo e($academic->university?->name ?? 'N/A'); ?>

                                        </div>
                                        <?php if($academic->university?->country): ?>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <?php echo e(config("academic_options.countries.{$academic->university->country}", $academic->university->country)); ?>

                                            </div>
                                        <?php endif; ?>
                                        <?php if($academic->university?->qs_world_ranking): ?>
                                            <span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300">
                                                QS #<?php echo e($academic->university->qs_world_ranking); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php if(count($subjectLabels) > 0): ?>
                                            <div class="flex flex-wrap gap-1">
                                                <?php $__currentLoopData = $subjectLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                                        <?php echo e(Str::limit($label, 20)); ?>

                                                    </span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">—</span>
                                        <?php endif; ?>
                                        <?php if($academic->specific_subject_1): ?>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                <?php echo e(config("academic_options.specific_subjects.{$academic->specific_subject_1}", $academic->specific_subject_1)); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php if($academic->academic_rank): ?>
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                <?php echo e($rankLabel); ?>

                                            </div>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">—</span>
                                        <?php endif; ?>
                                        <?php if($academic->years_in_academia): ?>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <?php echo e($academic->years_in_academia); ?> years
                                            </div>
                                        <?php endif; ?>
                                        <?php if($academic->job_title): ?>
                                            <div class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[150px]" title="<?php echo e($academic->job_title); ?>">
                                                <?php echo e($academic->job_title); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <?php if($academic->h_index): ?>
                                                <div class="text-center">
                                                    <div class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($academic->h_index); ?></div>
                                                    <div class="text-xs text-gray-400">h-index</div>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($academic->publications_count): ?>
                                                <div class="text-center">
                                                    <div class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($academic->publications_count); ?></div>
                                                    <div class="text-xs text-gray-400">pubs</div>
                                                </div>
                                            <?php endif; ?>
                                            <?php if(!$academic->h_index && !$academic->publications_count): ?>
                                                <span class="text-xs text-gray-400">—</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php if($academic->regional_knowledge_main): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-teal-100 dark:bg-teal-900/30 text-teal-800 dark:text-teal-300">
                                                <?php echo e($regionLabel); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">—</span>
                                        <?php endif; ?>
                                        <?php if($academic->country): ?>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                <?php echo e(config("academic_options.countries.{$academic->country}", $academic->country)); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No academics available</h3>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">All academics are already in this survey.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sticky Footer Actions -->
        <div class="sticky bottom-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400" x-show="selectedCount > 0">
                        <span class="font-semibold text-blue-600 dark:text-blue-400" x-text="selectedCount"></span> academic(s) ready to add
                    </span>
                    <span class="text-sm text-gray-400 dark:text-gray-500" x-show="selectedCount === 0">
                        Select academics from the list above
                    </span>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>" 
                       class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium">
                        Cancel
                    </a>
                    <button type="submit" x-bind:disabled="selectedCount === 0"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition-colors inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add <span x-text="selectedCount" class="mx-1"></span> Participant(s)
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function participantSelector() {
    return {
        filters: {
            search: '',
            university: '',
            country: '',
            subject: '',
            rank: '',
            region: '',
            hIndexMin: '',
            pubsMin: '',
            yearsMin: '',
        },
        selected: [],
        allSelected: false,
        academics: <?php echo json_encode($academicsForJs, 15, 512) ?>,
        
        get selectedCount() {
            return this.selected.length;
        },
        
        get visibleCount() {
            return this.academics.filter(a => this.matchesFilters(a)).length;
        },
        
        matchesFilters(academic) {
            // Search filter
            if (this.filters.search) {
                const search = this.filters.search.toLowerCase();
                const nameMatch = academic.name?.toLowerCase().includes(search);
                const emailMatch = academic.email?.toLowerCase().includes(search);
                if (!nameMatch && !emailMatch) return false;
            }
            
            // University filter
            if (this.filters.university && academic.university_id != this.filters.university) {
                return false;
            }
            
            // Country filter
            if (this.filters.country && academic.country !== this.filters.country) {
                return false;
            }
            
            // Subject filter
            if (this.filters.subject) {
                const subjects = academic.subjects || [];
                if (!subjects.includes(this.filters.subject)) return false;
            }
            
            // Rank filter
            if (this.filters.rank && academic.rank !== this.filters.rank) {
                return false;
            }
            
            // Region filter
            if (this.filters.region && academic.region !== this.filters.region) {
                return false;
            }
            
            // H-Index min filter
            if (this.filters.hIndexMin && (academic.h_index === null || academic.h_index < parseInt(this.filters.hIndexMin))) {
                return false;
            }
            
            // Publications min filter
            if (this.filters.pubsMin && (academic.publications === null || academic.publications < parseInt(this.filters.pubsMin))) {
                return false;
            }
            
            // Years min filter
            if (this.filters.yearsMin && (academic.years === null || academic.years < parseInt(this.filters.yearsMin))) {
                return false;
            }
            
            return true;
        },
        
        selectAllVisible() {
            const visibleIds = this.academics
                .filter(a => this.matchesFilters(a))
                .map(a => a.id);
            
            // Add visible IDs to selection (without duplicates)
            visibleIds.forEach(id => {
                if (!this.selected.includes(id)) {
                    this.selected.push(id);
                }
            });
        },
        
        clearSelection() {
            this.selected = [];
            this.allSelected = false;
        },
        
        clearFilters() {
            this.filters = {
                search: '',
                university: '',
                country: '',
                subject: '',
                rank: '',
                region: '',
                hIndexMin: '',
                pubsMin: '',
                yearsMin: '',
            };
        },
        
        toggleAll() {
            if (this.allSelected) {
                this.selected = this.academics.map(a => a.id);
            } else {
                this.selected = [];
            }
        },
        
        toggleSelection(id) {
            const index = this.selected.indexOf(id);
            if (index === -1) {
                this.selected.push(id);
            } else {
                this.selected.splice(index, 1);
            }
        }
    };
}
</script>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/participants/add-academics.blade.php ENDPATH**/ ?>