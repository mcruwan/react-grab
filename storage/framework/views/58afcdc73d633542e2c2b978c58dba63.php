

<?php $__env->startSection('title', $qsSurvey->name . ' - Activity Log'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Activity Log</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Track all actions and changes made to this survey
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <form method="GET" action="<?php echo e(route('qs-surveys.activity-log', $qsSurvey)); ?>" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Action Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Action Category</label>
                            <select 
                                name="action_category" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                                <?php $__currentLoopData = $actionCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>" <?php echo e(request('action_category') === $value ? 'selected' : ''); ?>>
                                        <?php echo e($label); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- User -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">User</label>
                            <select 
                                name="user_id" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                                <option value="all">All Users</option>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>" <?php echo e(request('user_id') == $user->id ? 'selected' : ''); ?>>
                                        <?php echo e($user->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                            <input 
                                type="text" 
                                name="search" 
                                value="<?php echo e(request('search')); ?>"
                                placeholder="Search descriptions..."
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>

                        <!-- Date From -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">From Date</label>
                            <input 
                                type="date" 
                                name="date_from" 
                                value="<?php echo e(request('date_from')); ?>"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>

                        <!-- Date To -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">To Date</label>
                            <input 
                                type="date" 
                                name="date_to" 
                                value="<?php echo e(request('date_to')); ?>"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-2">
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Filter
                        </button>
                        <?php if(request()->hasAny(['action_category', 'user_id', 'search', 'date_from', 'date_to'])): ?>
                            <a 
                                href="<?php echo e(route('qs-surveys.activity-log', $qsSurvey)); ?>"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors"
                            >
                                Clear Filters
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                Showing <?php echo e($logs->count()); ?> of <?php echo e($logs->total()); ?> activity logs
            </div>

            <!-- Activity Log Table -->
            <?php if($logs->count() > 0): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Timestamp
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        User
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Action
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Description
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Participant
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Details
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <!-- Timestamp -->
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            <div class="flex flex-col">
                                                <span class="font-medium" title="<?php echo e($log->created_at->format('M d, Y h:i:s A')); ?>">
                                                    <?php echo e($log->created_at->diffForHumans()); ?>

                                                </span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    <?php echo e($log->created_at->format('M d, g:i A')); ?>

                                                </span>
                                            </div>
                                        </td>

                                        <!-- User -->
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                            <?php if($log->user): ?>
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-medium text-xs">
                                                        <?php echo e(strtoupper(substr($log->user->name, 0, 2))); ?>

                                                    </div>
                                                    <div class="ml-2">
                                                        <?php echo e($log->user->name); ?>

                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-gray-400 dark:text-gray-500 italic">System</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Action Badge -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <?php
                                                $badgeColors = [
                                                    'blue' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
                                                    'green' => 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
                                                    'purple' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300',
                                                    'orange' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300',
                                                    'yellow' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300',
                                                    'gray' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
                                                ];
                                                $badgeColor = $badgeColors[$log->badge_color] ?? $badgeColors['gray'];
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($badgeColor); ?>">
                                                <?php echo e(str_replace('_', ' ', ucwords($log->action, '_'))); ?>

                                            </span>
                                        </td>

                                        <!-- Description -->
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                            <div class="max-w-md">
                                                <?php echo e($log->description); ?>

                                            </div>
                                        </td>

                                        <!-- Participant -->
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                            <?php if($log->participant): ?>
                                                <a href="<?php echo e(route('academics.show', $log->participant)); ?>" 
                                                   class="text-blue-600 dark:text-blue-400 hover:underline"
                                                   target="_blank">
                                                    <?php echo e($log->participant->full_name); ?>

                                                </a>
                                            <?php else: ?>
                                                <span class="text-gray-400 dark:text-gray-500">—</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Details Button -->
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm">
                                            <?php if($log->metadata): ?>
                                                <button 
                                                    type="button"
                                                    onclick="toggleMetadata('log-<?php echo e($log->id); ?>')"
                                                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium"
                                                >
                                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            <?php else: ?>
                                                <span class="text-gray-400 dark:text-gray-500">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php if($log->metadata): ?>
                                        <tr id="log-<?php echo e($log->id); ?>-metadata" class="hidden bg-gray-50 dark:bg-gray-900/50">
                                            <td colspan="6" class="px-4 py-3">
                                                <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Additional Details</h4>
                                                    <pre class="text-xs text-gray-700 dark:text-gray-300 overflow-x-auto"><?php echo e(json_encode($log->metadata, JSON_PRETTY_PRINT)); ?></pre>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($logs->links()); ?>

                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No activity logs found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        <?php if(request()->hasAny(['action_category', 'user_id', 'search', 'date_from', 'date_to'])): ?>
                            Try adjusting your filters to see more results.
                        <?php else: ?>
                            Activity logs will appear here as actions are performed on this survey.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleMetadata(logId) {
        const metadataRow = document.getElementById(logId + '-metadata');
        if (metadataRow) {
            metadataRow.classList.toggle('hidden');
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>











































<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/activity-log.blade.php ENDPATH**/ ?>