

<?php $__env->startSection('title', $qsSurvey->name . ' - Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-6xl">
                <!-- Survey Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($qsSurvey->name); ?></h1>
                    <div class="mt-2 flex items-center gap-3">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            <?php echo e($qsSurvey->type === 'academic' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300'); ?>">
                            <?php echo e(ucfirst($qsSurvey->type)); ?>

                        </span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            <?php echo e($qsSurvey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : ''); ?>

                            <?php echo e($qsSurvey->status === 'draft' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : ''); ?>

                            <?php echo e($qsSurvey->status === 'closed' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : ''); ?>">
                            <?php echo e(ucfirst($qsSurvey->status)); ?>

                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($qsSurvey->year); ?></span>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Participants</dt>
                        <dd class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($qsSurvey->participations->count()); ?></dd>
                        <?php if($academicCount > 0 || $employerCount > 0): ?>
                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0.5">
                                <?php if($academicCount > 0): ?>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                                        <?php echo e($academicCount); ?> Academics
                                    </span>
                                <?php endif; ?>
                                <?php if($employerCount > 0): ?>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                        <?php echo e($employerCount); ?> Employers
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Unique Universities</dt>
                        <dd class="text-2xl font-bold text-indigo-600 dark:text-indigo-400"><?php echo e($uniqueUniversitiesCount); ?></dd>
                        <?php if($universityTypeBreakdown->count() > 0): ?>
                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0.5">
                                <?php $__currentLoopData = $universityTypeBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="text-[10px] text-gray-500 dark:text-gray-400">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $type->type ?: 'unknown'))); ?>: <?php echo e($type->count); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if($uniqueEmployersCount > 0): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Unique Employers</dt>
                            <dd class="text-2xl font-bold text-emerald-600 dark:text-emerald-400"><?php echo e($uniqueEmployersCount); ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completed</dt>
                        <dd class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo e($qsSurvey->participations->where('status', 'completed')->count()); ?></dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">In Progress</dt>
                        <dd class="text-2xl font-bold text-blue-600 dark:text-blue-400"><?php echo e($qsSurvey->participations->where('status', 'in_progress')->count()); ?></dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completion Rate</dt>
                        <dd class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($qsSurvey->completion_rate); ?>%</dd>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                        <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">With Survey URL</dt>
                        <dd class="text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo e($qsSurvey->participations->filter(fn($p) => $p->surveyUrls->count() > 0)->count()); ?></dd>
                    </div>
                </div>

                <!-- Description -->
                <?php if($qsSurvey->description): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h2>
                        <p class="text-gray-600 dark:text-gray-400"><?php echo e($qsSurvey->description); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Survey Dates -->
                <?php if($qsSurvey->start_date || $qsSurvey->end_date): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Survey Period</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php if($qsSurvey->start_date): ?>
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Start Date</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white"><?php echo e(\Carbon\Carbon::parse($qsSurvey->start_date)->format('M d, Y')); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($qsSurvey->end_date): ?>
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">End Date</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white"><?php echo e(\Carbon\Carbon::parse($qsSurvey->end_date)->format('M d, Y')); ?></dd>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>





















<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/overview.blade.php ENDPATH**/ ?>