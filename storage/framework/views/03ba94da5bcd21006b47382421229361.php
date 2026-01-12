

<?php $__env->startSection('title', 'Add New University'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <?php if(!empty($preselectContext)): ?>
            
            <div class="mb-6 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-purple-900 dark:text-purple-200">
                            Adding university for <span class="font-semibold"><?php echo e($preselectContext['country_name']); ?></span>
                        </p>
                        <p class="text-xs text-purple-700 dark:text-purple-300 mt-0.5">
                            This university will be automatically added to <span class="font-medium"><?php echo e($preselectContext['survey_name']); ?></span> as preselected.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add New University</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Create a new university profile with QS ranking data</p>
        </div>

        <form action="<?php echo e(route('universities.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <?php if(!empty($preselectContext)): ?>
                
                <input type="hidden" name="qs_survey_id" value="<?php echo e($preselectContext['qs_survey_id']); ?>">
                <input type="hidden" name="plan_country_id" value="<?php echo e($preselectContext['plan_country_id']); ?>">
            <?php endif; ?>
            
            <?php echo $__env->make('universities.form-fields', [
                'university' => null,
                'preselectContext' => $preselectContext ?? null
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    <?php echo e(!empty($preselectContext) ? 'Create & Add to Plan' : 'Create University'); ?>

                </button>
                <?php if(!empty($preselectContext)): ?>
                    <a href="<?php echo e(route('qs-surveys.plan.universities', ['qsSurvey' => $preselectContext['qs_survey_id'], 'country_id' => $preselectContext['plan_country_id']])); ?>" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('universities.index')); ?>" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/universities/create.blade.php ENDPATH**/ ?>