

<?php $__env->startSection('title', $qsSurvey->name . ' - Check IP'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0" x-data="checkIpPage()">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-2xl">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Check IP Address</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Check if an IP address has already been used for <?php echo e($qsSurvey->name); ?>

                    </p>
                </div>

                <!-- Main Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="px-6 py-5 space-y-4">
                        <!-- IP Address Input -->
                        <div>
                            <label for="check_ip_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                IP Address
                            </label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="check_ip_address" 
                                           x-model="checkIpAddress"
                                           @input="checkIpError = ''; checkIpResult = null;"
                                           @keyup.enter="performIpCheck()"
                                           placeholder="e.g., 192.168.1.100"
                                           class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <!-- Detect IP Button -->
                                <button type="button" 
                                        @click="detectCheckIp()"
                                        :disabled="checkIpDetecting"
                                        class="px-3 py-2.5 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
                                        title="Detect current IP address">
                                    <template x-if="checkIpDetecting">
                                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <template x-if="!checkIpDetecting">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                        </svg>
                                    </template>
                                </button>
                            </div>
                            <!-- Error -->
                            <p x-show="checkIpError" x-text="checkIpError" class="mt-1 text-xs text-red-500"></p>
                        </div>

                        <!-- Result Display -->
                        <div x-show="checkIpResult !== null" x-cloak>
                            <!-- IP is Used -->
                            <template x-if="checkIpResult && checkIpResult.used">
                                <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">IP Already Used</h4>
                                            <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                                                This IP has been used by: <span class="font-semibold" x-text="checkIpResult?.participant_name || 'Unknown'"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- IP is Available -->
                            <template x-if="checkIpResult && !checkIpResult.used">
                                <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-lg p-4">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-green-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <h4 class="text-sm font-medium text-green-800 dark:text-green-200">IP Available</h4>
                                            <p class="mt-1 text-sm text-green-700 dark:text-green-300">
                                                This IP address has not been used for this survey yet.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Loading State -->
                        <div x-show="checkIpChecking" class="flex items-center justify-center py-2">
                            <svg class="animate-spin h-5 w-5 text-purple-500 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Checking IP address...</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" 
                                    @click="performIpCheck()"
                                    :disabled="!checkIpAddress || checkIpChecking"
                                    class="px-6 py-2.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                                <template x-if="checkIpChecking">
                                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!checkIpChecking">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </template>
                                Check IP
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkIpPage() {
    return {
        checkIpAddress: '',
        checkIpError: '',
        checkIpResult: null,
        checkIpChecking: false,
        checkIpDetecting: false,
        
        async detectCheckIp() {
            this.checkIpDetecting = true;
            this.checkIpError = '';
            
            try {
                const response = await fetch('https://api.ipify.org?format=json');
                const data = await response.json();
                
                if (data.ip) {
                    this.checkIpAddress = data.ip;
                } else {
                    this.checkIpError = 'Could not detect IP address';
                }
            } catch (error) {
                console.error('Error detecting IP:', error);
                try {
                    const altResponse = await fetch('https://api.ip.sb/ip');
                    const ip = await altResponse.text();
                    if (ip && ip.trim()) {
                        this.checkIpAddress = ip.trim();
                    } else {
                        this.checkIpError = 'Could not detect IP address. Please enter manually.';
                    }
                } catch (altError) {
                    this.checkIpError = 'Could not detect IP address. Please enter manually.';
                }
            } finally {
                this.checkIpDetecting = false;
            }
        },
        
        async performIpCheck() {
            if (!this.checkIpAddress) {
                this.checkIpError = 'Please enter an IP address';
                return;
            }
            
            // Validate IP format
            const ipv4Pattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            if (!ipv4Pattern.test(this.checkIpAddress)) {
                this.checkIpError = 'Please enter a valid IP address (e.g., 192.168.1.100)';
                return;
            }
            
            this.checkIpError = '';
            this.checkIpChecking = true;
            this.checkIpResult = null;
            
            try {
                const response = await fetch('<?php echo e(route("qs-surveys.check-ip", $qsSurvey)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ ip_address: this.checkIpAddress }),
                });
                
                const data = await response.json();
                this.checkIpResult = data;
            } catch (error) {
                console.error('Error checking IP:', error);
                this.checkIpError = 'An error occurred. Please try again.';
            } finally {
                this.checkIpChecking = false;
            }
        }
    };
}
</script>
<?php $__env->stopSection(); ?>





























<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/check-ip.blade.php ENDPATH**/ ?>