

<?php $__env->startSection('title', $qsSurvey->name . ' - Responses'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Responses</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    View and analyze completed survey submissions
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <form method="GET" action="<?php echo e(route('qs-surveys.responses', $qsSurvey)); ?>" class="flex flex-col md:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <input 
                            type="text" 
                            name="search" 
                            value="<?php echo e(request('search')); ?>"
                            placeholder="Search by name, email, or IP address..."
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Status -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select 
                            name="status" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="in_progress" <?php echo e(request('status') === 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
                            <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                        </select>
                    </div>

                    <!-- Date From -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">From Date</label>
                        <input 
                            type="date" 
                            name="date_from" 
                            value="<?php echo e(request('date_from')); ?>"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Date To -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">To Date</label>
                        <input 
                            type="date" 
                            name="date_to" 
                            value="<?php echo e(request('date_to')); ?>"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-end gap-2">
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Filter
                        </button>
                        <?php if(request()->hasAny(['search', 'status', 'date_from', 'date_to'])): ?>
                            <a 
                                href="<?php echo e(route('qs-surveys.responses', $qsSurvey)); ?>"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors"
                            >
                                Clear
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                Showing <?php echo e($responses->count()); ?> of <?php echo e($responses->total()); ?> completed responses
            </div>

            <!-- Responses Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <?php if($responses->count() > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Participant
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Country
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Completed
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        IP Address
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <?php $__currentLoopData = $responses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $response): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $participant = $response->participant;
                                        $isAcademic = $response->participant_type === \App\Models\Academic::class;
                                        $isEmployerContact = $response->participant_type === \App\Models\EmployerContact::class;
                                    ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-start">
                                                <div class="min-w-0">
                                                    <?php if($isAcademic): ?>
                                                        <a href="<?php echo e(route('academics.show', $participant)); ?>" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline block truncate">
                                                            <?php echo e($participant->full_name); ?>

                                                        </a>
                                                        <div class="text-sm text-gray-900 dark:text-white truncate">
                                                            <?php echo e($participant->university?->name ?? 'N/A'); ?>

                                                        </div>
                                                    <?php else: ?>
                                                        <a href="<?php echo e(route('employer-contacts.show', $participant)); ?>" class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline block truncate">
                                                            <?php echo e($participant->full_name); ?>

                                                        </a>
                                                        <div class="text-sm text-gray-900 dark:text-white truncate">
                                                            <?php echo e($participant->employer?->name ?? 'N/A'); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        <?php echo e($participant->primary_email); ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                <?php if($isAcademic): ?>
                                                    <?php echo e($participant->country ? (academic_options('countries')[$participant->country] ?? $participant->country) : 'N/A'); ?>

                                                <?php else: ?>
                                                    <?php echo e($participant->country ? (academic_options('countries')[$participant->country] ?? $participant->country) : 'N/A'); ?>

                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                <?php echo e($response->completed_at?->format('M d, Y')); ?>

                                                <?php if($response->total_duration_seconds): ?>
                                                    <?php
                                                        $hours = floor($response->total_duration_seconds / 3600);
                                                        $minutes = floor(($response->total_duration_seconds % 3600) / 60);
                                                        $seconds = $response->total_duration_seconds % 60;
                                                    ?>
                                                    <span class="text-gray-400 dark:text-gray-500 mx-1">•</span>
                                                    <span class="text-gray-600 dark:text-gray-400">
                                                        <?php if($hours > 0): ?>
                                                            <?php echo e(sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds)); ?>

                                                        <?php else: ?>
                                                            <?php echo e(sprintf('%02d:%02d', $minutes, $seconds)); ?>

                                                        <?php endif; ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo e($response->completed_at?->format('h:i A')); ?>

                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                <?php echo e($response->conductedBy?->name ?? 'System'); ?>

                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900 dark:text-white font-mono">
                                                <?php echo e($response->ip_address ?? 'N/A'); ?>

                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button 
                                                onclick="viewResponseDetails(<?php echo e($response->id); ?>)"
                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        <?php echo e($responses->links()); ?>

                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No responses found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            <?php if(request()->hasAny(['search', 'date_from', 'date_to'])): ?>
                                Try adjusting your filters.
                            <?php else: ?>
                                No surveys have been completed yet.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Response Detail Modal -->
<?php echo $__env->make('qs-surveys.partials.response-detail-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
    function viewResponseDetails(participationId) {
        // Open modal with loading state
        const modal = document.getElementById('responseDetailModal');
        const modalContent = document.getElementById('modalContent');
        const modalLoading = document.getElementById('modalLoading');
        
        modal.classList.remove('hidden');
        modalLoading.classList.remove('hidden');
        modalContent.classList.add('hidden');
        
        // Fetch response details
        fetch(`<?php echo e(route('qs-surveys.responses', $qsSurvey)); ?>/${participationId}/details`)
            .then(response => response.json())
            .then(data => {
                // Populate modal with data
                populateModal(data);
                
                // Show content, hide loading
                modalLoading.classList.add('hidden');
                modalContent.classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load response details');
                closeModal();
            });
    }

    function populateModal(data) {
        // This function will be completed in the modal partial
        window.currentResponseData = data;
        
        // Populate overview tab (default active)
        populateOverviewTab(data.overview);
    }

    function closeModal() {
        document.getElementById('responseDetailModal').classList.add('hidden');
        window.currentResponseData = null;
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/responses.blade.php ENDPATH**/ ?>