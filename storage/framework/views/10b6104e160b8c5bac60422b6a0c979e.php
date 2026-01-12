<?php $__env->startSection('title', $university->name); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('universities.partials.edit-navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900 overflow-y-auto">
        <div class="p-8">
            <div class="max-w-7xl">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex justify-between items-start">
                        <div class="flex items-start">
                            <?php if($university->logo_url): ?>
                                <img src="<?php echo e($university->logo_url); ?>" alt="<?php echo e($university->name); ?>" class="h-16 w-16 rounded object-cover mr-4">
                            <?php else: ?>
                                <div class="h-16 w-16 rounded bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-4">
                                    <span class="text-blue-600 dark:text-blue-400 font-bold text-xl"><?php echo e(substr($university->name, 0, 2)); ?></span>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Overview</h1>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View university information and statistics</p>
                                <div class="mt-2 flex gap-2">
                                    <span class="px-3 py-1 <?php echo e($university->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'); ?> text-xs font-semibold rounded-full">
                                        <?php echo e(ucfirst($university->status)); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <?php if(!auth()->user()->isManager()): ?>
                                <a href="<?php echo e(route('universities.edit', $university)); ?>" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                                    Edit
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->isSuperAdmin()): ?>
                                <button type="button"
                                        onclick="showDeleteUniversityModal('<?php echo e(route('universities.destroy', $university)); ?>', '<?php echo e($university->name); ?>')"
                                        class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                                    Delete
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Location and Basic Information Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Location Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Location</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">University</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white font-semibold"><?php echo e($university->name); ?></dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">City</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white font-semibold"><?php echo e($university->city); ?></dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white font-semibold"><?php echo e($university->country); ?></dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Basic Information Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Basic Information</h3>
                            <dl class="space-y-3">
                                <?php if($university->established_year): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Established</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($university->established_year); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if($university->type): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Type</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e(academic_options('university_types')[$university->type] ?? ucfirst(str_replace('_', ' ', $university->type))); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if($university->website_url): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Website</dt>
                                        <dd class="mt-1 text-sm"><a href="<?php echo e($university->website_url); ?>" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 break-all"><?php echo e($university->website_url); ?></a></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <?php if($university->total_students || $university->total_faculty || $university->international_students_count || $university->international_faculty_count): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Statistics</h3>
                        <dl class="grid grid-cols-2 gap-4">
                            <?php if($university->total_students): ?>
                                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                    <dt class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Students</dt>
                                    <dd class="mt-1 text-2xl font-bold text-blue-600 dark:text-blue-400"><?php echo e(number_format($university->total_students)); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->total_faculty): ?>
                                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                                    <dt class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Faculty</dt>
                                    <dd class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400"><?php echo e(number_format($university->total_faculty)); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->international_students_count): ?>
                                <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                                    <dt class="text-sm font-medium text-gray-600 dark:text-gray-400">International Students</dt>
                                    <dd class="mt-1 text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo e(number_format($university->international_students_count)); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->international_faculty_count): ?>
                                <div class="bg-amber-50 dark:bg-amber-900/20 p-4 rounded-lg">
                                    <dt class="text-sm font-medium text-gray-600 dark:text-gray-400">International Faculty</dt>
                                    <dd class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400"><?php echo e(number_format($university->international_faculty_count)); ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>
                    </div>
                    <?php endif; ?>

                    <!-- Research & Academic -->
                    <?php if($university->research_output || $university->subject_strengths || $university->affiliations || $university->accreditations): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Academic & Research</h3>
                        <dl class="space-y-3">
                            <?php if($university->research_output): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Research Output</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e(academic_options('research_output')[$university->research_output] ?? ucfirst(str_replace('_', ' ', $university->research_output))); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->subjects->isNotEmpty()): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tagged Subjects</dt>
                                    <dd class="mt-1 flex flex-wrap gap-2">
                                        <?php $__currentLoopData = $university->subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                <?php echo e($subject->pivot->strength === 'strong' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : ''); ?>

                                                <?php echo e($subject->pivot->strength === 'moderate' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : ''); ?>

                                                <?php echo e($subject->pivot->strength === 'weak' ? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' : ''); ?>">
                                                <?php echo e($subject->name); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->subject_strengths): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Subject Strengths (Legacy)</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($university->subject_strengths); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->affiliations): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Affiliations</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($university->affiliations); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($university->accreditations): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Accreditations</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($university->accreditations); ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>
                    </div>
                    <?php endif; ?>

                    <!-- Latest Rankings Summary -->
                    <?php
                        $latestRankings = $university->rankings()->with('provider')->latestFirst()->limit(3)->get();
                    ?>
                    <?php if($latestRankings->count() > 0): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Latest Rankings</h3>
                            <a href="<?php echo e(route('universities.edit.rankings', $university)); ?>" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">View All →</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $latestRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ranking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                                    <div class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2"><?php echo e($ranking->provider->name); ?></div>
                                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mb-1">
                                        <?php if($ranking->world_ranking): ?>
                                            #<?php echo e($ranking->world_ranking); ?>

                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($ranking->year); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Description -->
                    <?php if($university->description): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">About</h3>
                        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed"><?php echo e($university->description); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Academics from this University -->
                    <?php if($university->academics->count() > 0): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Academics (<?php echo e($university->academics->count()); ?>)</h3>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $university->academics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $academic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <div class="flex items-center">
                                        <?php if($academic->profile_photo): ?>
                                            <img src="<?php echo e(asset('storage/' . $academic->profile_photo)); ?>" class="h-10 w-10 rounded-full object-cover mr-3">
                                        <?php else: ?>
                                            <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-3">
                                                <span class="text-blue-600 dark:text-blue-400 font-medium text-sm"><?php echo e(substr($academic->given_name, 0, 1)); ?><?php echo e(substr($academic->family_name, 0, 1)); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($academic->full_name); ?></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($academic->department ?? 'N/A'); ?></div>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('academics.show', $academic)); ?>" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">View</a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Additional Notes -->
                    <?php if($university->notes): ?>
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-yellow-900 dark:text-yellow-300 mb-3">Notes</h3>
                        <p class="text-sm text-yellow-800 dark:text-yellow-200"><?php echo e($university->notes); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Metadata -->
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Record Information</h3>
                        <dl class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                            <div>
                                <dt class="inline">Data Source:</dt>
                                <dd class="inline"><?php echo e(academic_options('university_data_sources')[$university->data_source] ?? ucfirst(str_replace('-', ' ', $university->data_source))); ?></dd>
                            </div>
                            <div>
                                <dt class="inline">Created:</dt>
                                <dd class="inline"><?php echo e($university->created_at->format('M d, Y')); ?></dd>
                            </div>
                            <div>
                                <dt class="inline">Updated:</dt>
                                <dd class="inline"><?php echo e($university->updated_at->format('M d, Y')); ?></dd>
                            </div>
                        </dl>
                    </div>
                </div>
    </div>
</div>

<!-- Delete University Confirmation Modal -->
<div id="deleteUniversityModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete University</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="universityNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this university record.</p>
        </div>

        <form id="deleteUniversityForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteUniversityModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteUniversity()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete University
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteUniversityModal(action, universityName) {
    document.getElementById('deleteUniversityForm').action = action;
    document.getElementById('universityNameToDelete').textContent = universityName;
    document.getElementById('deleteUniversityModal').classList.remove('hidden');
}

function hideDeleteUniversityModal() {
    document.getElementById('deleteUniversityModal').classList.add('hidden');
}

function confirmDeleteUniversity() {
    // Second confirmation
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this university? This action cannot be undone!')) {
        document.getElementById('deleteUniversityForm').submit();
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteUniversityModal();
    }
});
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/universities/show.blade.php ENDPATH**/ ?>