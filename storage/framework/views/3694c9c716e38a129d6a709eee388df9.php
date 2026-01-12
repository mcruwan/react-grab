<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('settings.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Database Backup</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Create and manage database backups</p>
            </div>

            <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
                <div id="successMessage" class="mb-6 bg-green-50 dark:bg-green-900/20 border-2 border-green-500 dark:border-green-600 text-green-800 dark:text-green-200 px-6 py-4 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="font-semibold text-base"><?php echo e(session('success')); ?></p>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div id="errorMessage" class="mb-6 bg-red-50 dark:bg-red-900/20 border-2 border-red-500 dark:border-red-600 text-red-800 dark:text-red-200 px-6 py-4 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="font-semibold text-base"><?php echo e(session('error')); ?></p>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Database Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Database Information</h2>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">Database Name:</span> <?php echo e($databaseInfo['name']); ?>

                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">Driver:</span> <?php echo e($databaseInfo['driver']); ?>

                            </p>
                            <?php if(count($backups) > 0): ?>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">Last Backup:</span> <?php echo e($backups[0]['created_at']); ?>

                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <form action="<?php echo e(route('settings.database-backup.create')); ?>" method="POST" onsubmit="return confirm('Create a new database backup? This may take a few moments for large databases.');">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium rounded-lg transition-colors flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Create Backup Now</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Notice -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-blue-700 dark:text-blue-300">
                        <p class="font-semibold mb-1">Important Information:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Backups are stored as uncompressed SQL files on the server</li>
                            <li>Large databases may take several minutes to backup</li>
                            <li>Backups include all tables and data</li>
                            <li>Deleted backups cannot be recovered</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Restore from Upload -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Restore from Upload</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Upload a SQL backup file to restore your database</p>
                
                <form id="restoreForm" action="<?php echo e(route('settings.database-backup.upload-restore')); ?>" method="POST" enctype="multipart/form-data" onsubmit="return confirmRestore()">
                    <?php echo csrf_field(); ?>
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Select SQL File
                            </label>
                            <input type="file" 
                                   id="backupFile"
                                   name="backup_file" 
                                   accept=".sql"
                                   required
                                   class="block w-full text-sm text-gray-900 dark:text-white border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload a .sql backup file (max 100MB)</p>
                        </div>
                        <button type="submit" id="restoreButton" class="px-6 py-3 bg-orange-600 hover:bg-orange-700 dark:bg-orange-500 dark:hover:bg-orange-600 text-white font-medium rounded-lg transition-colors flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <span>Upload & Restore</span>
                        </button>
                    </div>
                </form>

                <!-- Progress Indicator -->
                <div id="restoreProgress" class="hidden mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded">
                    <div class="flex items-center space-x-3">
                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-sm text-blue-700 dark:text-blue-300">Restoring database... This may take a few minutes for large databases.</span>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">
                        <strong>Warning:</strong> Restoring will replace all current database data with the backup. This action cannot be undone.
                    </p>
                </div>
            </div>

            <!-- Backup History -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Backup History</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Total backups: <?php echo e(count($backups)); ?>

                    </p>
                </div>

                <?php if(count($backups) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Filename
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Size
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Created
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $backup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-gray-400 dark:text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($backup['filename']); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($backup['size_formatted']); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($backup['created_at']); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Restore Button -->
                                        <button type="button"
                                                onclick="showRestoreBackupModal('<?php echo e(route('settings.database-backup.restore', $backup['filename'])); ?>', '<?php echo e($backup['filename']); ?>')"
                                                class="inline-flex items-center px-3 py-1.5 bg-green-100 hover:bg-green-200 dark:bg-green-900/30 dark:hover:bg-green-900/50 text-green-700 dark:text-green-300 rounded-md transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                            </svg>
                                            Restore
                                        </button>

                                        <!-- Download Button -->
                                        <a href="<?php echo e(route('settings.database-backup.download', $backup['filename'])); ?>" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-md transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            Download
                                        </a>
                                        
                                        <!-- Delete Button -->
                                        <button type="button"
                                                onclick="showDeleteBackupModal('<?php echo e(route('settings.database-backup.delete', $backup['filename'])); ?>', '<?php echo e($backup['filename']); ?>')"
                                                class="inline-flex items-center px-3 py-1.5 bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:hover:bg-red-900/50 text-red-700 dark:text-red-300 rounded-md transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No backups yet</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Get started by creating your first database backup.
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Restore Backup Confirmation Modal -->
<div id="restoreBackupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-orange-600 dark:text-orange-400 mb-4">⚠️ Restore Database</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to restore from:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1 break-all" id="backupNameToRestore"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300 font-semibold mb-1">Critical Warning:</p>
            <p class="text-sm text-red-700 dark:text-red-300">This will replace ALL current database data with the backup. All current data will be lost. This action cannot be undone!</p>
        </div>

        <form id="restoreBackupForm" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideRestoreBackupModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmRestoreBackup()" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                    Yes, Restore Database
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Backup Confirmation Modal -->
<div id="deleteBackupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete Database Backup</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1 break-all" id="backupNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this backup file. You cannot recover it after deletion.</p>
        </div>

        <form id="deleteBackupForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteBackupModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteBackup()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete Backup
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Restore Modal Functions
function showRestoreBackupModal(action, backupName) {
    document.getElementById('restoreBackupForm').action = action;
    document.getElementById('backupNameToRestore').textContent = backupName;
    document.getElementById('restoreBackupModal').classList.remove('hidden');
}

function hideRestoreBackupModal() {
    document.getElementById('restoreBackupModal').classList.add('hidden');
}

function confirmRestoreBackup() {
    if (confirm('FINAL CONFIRMATION: This will REPLACE ALL current database data with the backup. Are you absolutely sure you want to continue? This action cannot be undone!')) {
        // Hide modal
        hideRestoreBackupModal();
        // Show progress indicator
        document.getElementById('restoreProgress').classList.remove('hidden');
        // Scroll to progress
        document.getElementById('restoreProgress').scrollIntoView({ behavior: 'smooth', block: 'center' });
        // Submit form
        document.getElementById('restoreBackupForm').submit();
    }
}

// Delete Modal Functions
function showDeleteBackupModal(action, backupName) {
    document.getElementById('deleteBackupForm').action = action;
    document.getElementById('backupNameToDelete').textContent = backupName;
    document.getElementById('deleteBackupModal').classList.remove('hidden');
}

function hideDeleteBackupModal() {
    document.getElementById('deleteBackupModal').classList.add('hidden');
}

function confirmDeleteBackup() {
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this database backup? This action cannot be undone!')) {
        document.getElementById('deleteBackupForm').submit();
    }
}

// Upload Restore Confirmation
function confirmRestore() {
    const fileInput = document.getElementById('backupFile');
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Please select a SQL backup file first.');
        return false;
    }

    const fileName = fileInput.files[0].name;
    const fileSize = (fileInput.files[0].size / (1024 * 1024)).toFixed(2);
    
    if (confirm(`WARNING: This will replace ALL current database data with the uploaded backup file.\n\nFile: ${fileName} (${fileSize} MB)\n\nAll current data will be lost!\n\nAre you absolutely sure you want to continue?`)) {
        // Show progress indicator
        document.getElementById('restoreProgress').classList.remove('hidden');
        // Disable the button to prevent double submission
        const button = document.getElementById('restoreButton');
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        button.querySelector('span').textContent = 'Restoring...';
        return true;
    }
    return false;
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteBackupModal();
        hideRestoreBackupModal();
    }
});

// Auto-download backup after creation
<?php if(session('download_backup')): ?>
    window.location.href = "<?php echo e(route('settings.database-backup.download', session('download_backup'))); ?>";
<?php endif; ?>

// Scroll to and highlight success/error messages
document.addEventListener('DOMContentLoaded', function() {
    const successMsg = document.getElementById('successMessage');
    const errorMsg = document.getElementById('errorMessage');
    
    if (successMsg) {
        successMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // Add animation
        successMsg.classList.add('animate-pulse');
        setTimeout(() => {
            successMsg.classList.remove('animate-pulse');
        }, 2000);
    }
    
    if (errorMsg) {
        errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // Add animation
        errorMsg.classList.add('animate-pulse');
        setTimeout(() => {
            errorMsg.classList.remove('animate-pulse');
        }, 2000);
    }
});
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.settings', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/settings/database-backup.blade.php ENDPATH**/ ?>