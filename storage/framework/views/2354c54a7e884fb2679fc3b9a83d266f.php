

<?php $__env->startSection('title', 'Edit ' . $university->name); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('universities.partials.edit-navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900 overflow-y-auto">
        <div class="p-8">
            <div class="max-w-5xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Information</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update basic information, statistics, and additional details</p>
                </div>

                <!-- General Information Content -->
                <form action="<?php echo e(route('universities.update', $university)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <?php echo $__env->make('universities.form-fields', ['university' => $university], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Update University
                        </button>
                        <a href="<?php echo e(route('universities.show', $university)); ?>" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/universities/edit.blade.php ENDPATH**/ ?>