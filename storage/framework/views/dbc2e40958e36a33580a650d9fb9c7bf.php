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
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Spotlight</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update spotlight configuration for <?php echo e($spotlight->university->name); ?></p>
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

            <!-- Current Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-4">
                            <?php echo e(strtoupper(substr($spotlight->university->name, 0, 2))); ?>

                        </div>
                        <div>
                            <div class="font-medium text-gray-900 dark:text-white"><?php echo e($spotlight->university->name); ?></div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo e($spotlight->university->country); ?>

                                <?php if($spotlight->university->qs_world_ranking): ?>
                                    &bull; QS #<?php echo e($spotlight->university->qs_world_ranking); ?>

                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($spotlight->completion_percentage); ?>%</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($spotlight->current_exposures); ?> / <?php echo e($spotlight->target_exposures); ?></div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                        <div class="h-2 rounded-full <?php echo e($spotlight->status === 'completed' ? 'bg-emerald-500' : ($spotlight->status === 'paused' ? 'bg-yellow-500' : 'bg-blue-500')); ?>" 
                             style="width: <?php echo e(min(100, $spotlight->completion_percentage)); ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="<?php echo e(route('settings.spotlight.update', $spotlight)); ?>" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Read-only Info -->
                <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Survey</label>
                        <div class="text-sm text-gray-900 dark:text-white"><?php echo e($spotlight->survey->name); ?> (<?php echo e($spotlight->survey->year); ?>)</div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Participant Type</label>
                        <div class="text-sm text-gray-900 dark:text-white"><?php echo e($spotlight->participant_type === 'App\Models\Academic' ? 'Academic' : 'Employer'); ?></div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Current Exposures</label>
                        <div class="text-sm text-gray-900 dark:text-white"><?php echo e(number_format($spotlight->current_exposures)); ?></div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Created</label>
                        <div class="text-sm text-gray-900 dark:text-white"><?php echo e($spotlight->created_at->format('M d, Y')); ?></div>
                    </div>
                </div>

                <!-- Target Exposures -->
                <div>
                    <label for="target_exposures" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Target Exposures <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="target_exposures" id="target_exposures" min="<?php echo e($spotlight->current_exposures); ?>" max="10000" 
                        value="<?php echo e(old('target_exposures', $spotlight->target_exposures)); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Minimum: <?php echo e($spotlight->current_exposures); ?> (current exposures). 
                        Remaining: <strong><?php echo e($spotlight->remaining_exposures); ?></strong>
                    </p>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="active" <?php echo e(old('status', $spotlight->status) === 'active' ? 'selected' : ''); ?>>
                            Active - Currently showing to academics
                        </option>
                        <option value="paused" <?php echo e(old('status', $spotlight->status) === 'paused' ? 'selected' : ''); ?>>
                            Paused - Temporarily stopped
                        </option>
                        <option value="completed" <?php echo e(old('status', $spotlight->status) === 'completed' ? 'selected' : ''); ?>>
                            Completed - Target reached or manually completed
                        </option>
                    </select>
                    <?php if($spotlight->status === 'completed' && $spotlight->current_exposures < $spotlight->target_exposures): ?>
                        <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            Changing status to Active will resume exposures until target is reached.
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Notes <span class="text-gray-400">(Optional)</span>
                    </label>
                    <textarea name="notes" id="notes" rows="3" maxlength="1000"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Add any notes about this spotlight..."><?php echo e(old('notes', $spotlight->notes)); ?></textarea>
                </div>

                <!-- Quick Stats -->
                <?php if($spotlight->current_exposures > 0): ?>
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200 mb-3">Performance Statistics</h4>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-xl font-bold text-purple-700 dark:text-purple-300"><?php echo e($spotlight->daily_rate); ?></div>
                            <div class="text-xs text-purple-600 dark:text-purple-400">Per Day</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-purple-700 dark:text-purple-300"><?php echo e($spotlight->domestic_exposures); ?></div>
                            <div class="text-xs text-purple-600 dark:text-purple-400">Domestic</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-purple-700 dark:text-purple-300"><?php echo e($spotlight->international_exposures); ?></div>
                            <div class="text-xs text-purple-600 dark:text-purple-400">International</div>
                        </div>
                    </div>
                    <?php if($spotlight->estimated_completion && $spotlight->status !== 'completed'): ?>
                        <div class="mt-3 pt-3 border-t border-purple-200 dark:border-purple-700 text-center">
                            <span class="text-sm text-purple-700 dark:text-purple-300">
                                Estimated completion: <strong><?php echo e($spotlight->estimated_completion->format('M d, Y')); ?></strong>
                                (<?php echo e($spotlight->estimated_completion->diffForHumans()); ?>)
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="<?php echo e(route('settings.spotlight.show', $spotlight)); ?>" 
                        class="text-blue-600 dark:text-blue-400 hover:underline text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        View Detailed Analytics
                    </a>
                    <div class="flex items-center space-x-3">
                        <a href="<?php echo e(route('settings.spotlight.index')); ?>" 
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 font-medium">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.settings', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/settings/spotlight/edit.blade.php ENDPATH**/ ?>