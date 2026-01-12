<?php $__env->startSection('title', $qsSurvey->name . ' - Add Survey Link'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0" x-data="addLinkPage()">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add Survey Link</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Search for a participant by email and add their survey link to <?php echo e($qsSurvey->name); ?>

                    </p>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Main Card -->
                <div class="lg:col-span-2">
                <!-- Main Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    <!-- STEP 1: Email Search -->
                    <div x-show="addLinkStep === 'search'" class="p-6 space-y-5">
                        <div>
                            <label for="add_link_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-3">
                                <input type="email"
                                       id="add_link_email"
                                       x-model="addLinkEmail"
                                       @keyup.enter="searchByEmail()"
                                       placeholder="<?php echo e($qsSurvey->type === 'employer' ? 'contact@company.com' : 'professor@university.edu'); ?>"
                                       class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                       :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': addLinkEmailError }">
                                <button type="button"
                                        @click="searchByEmail()"
                                        :disabled="addLinkSearching || !addLinkEmail"
                                        class="px-6 py-2.5 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg transition-colors inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                                    <template x-if="addLinkSearching">
                                        <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <template x-if="!addLinkSearching">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </template>
                                    <span x-text="addLinkSearching ? 'Searching...' : 'Search'"></span>
                                </button>
                            </div>
                            <p x-show="addLinkEmailError" x-text="addLinkEmailError" class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
                            <?php if($qsSurvey->type === 'employer'): ?>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    We'll search employer contact email addresses
                                </p>
                            <?php else: ?>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    We'll search both current academics and legacy data
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- STEP 2A: Academic Found -->
                    <div x-show="addLinkStep === 'academic'" class="p-6 space-y-5">
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-green-800 dark:text-green-300">Academic Found</h4>
                                    <p class="text-xs text-green-700 dark:text-green-400 mt-0.5">Academic found in the current system</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                            <div class="space-y-3 text-sm">
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Name:</span>
                                    <span class="text-gray-900 dark:text-white font-semibold" x-text="addLinkAcademic?.full_name"></span>
                                </div>
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Email:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkAcademic?.email"></span>
                                </div>
                                <div x-show="addLinkAcademic?.university_name" class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">University:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkAcademic?.university_name"></span>
                                </div>
                            </div>
                        </div>

                        <div x-show="addLinkExistingParticipation" class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Already in Survey</h4>
                                    <p class="text-xs text-blue-700 dark:text-blue-400 mt-1">
                                        This academic already has <span class="font-semibold" x-text="addLinkExistingParticipation?.url_count || 0"></span> URL(s) for this survey. Adding another URL.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Survey URL Details</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Survey URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="url" 
                                           x-model="addLinkUrl"
                                           required
                                           placeholder="https://qsnetwork.az1.qualtrics.com/jfe/form/..."
                                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                           :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': addLinkUrlError }">
                                    <p x-show="addLinkUrlError" x-html="addLinkUrlError" class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Date Received
                                        </label>
                                        <input type="date" 
                                               x-model="addLinkReceivedDate"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Status
                                        </label>
                                        <select x-model="addLinkStatus"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                            <option value="active">Active</option>
                                            <option value="broken">Broken</option>
                                            <option value="expired">Expired</option>
                                            <option value="used">Used</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Notes <span class="text-gray-400 text-xs font-normal">(optional)</span>
                                    </label>
                                    <input type="text" 
                                           x-model="addLinkNotes"
                                           placeholder="e.g., First link sent"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" 
                                    @click="goBackToSearch()"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Search Again
                            </button>
                            <button type="button" 
                                    @click="submitAddLink()"
                                    :disabled="!addLinkUrl || addLinkSubmitting"
                                    class="px-6 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors inline-flex items-center">
                                <template x-if="addLinkSubmitting">
                                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!addLinkSubmitting">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </template>
                                <span x-text="addLinkSubmitting ? 'Adding...' : 'Add Survey Link'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2A-E: Employer Contact Found -->
                    <div x-show="addLinkStep === 'employer'" class="p-6 space-y-5">
                        <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">Employer Contact Found</h4>
                                    <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">Employer contact found in the system</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                            <div class="space-y-3 text-sm">
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Name:</span>
                                    <span class="text-gray-900 dark:text-white font-semibold" x-text="addLinkEmployerContact?.full_name"></span>
                                </div>
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Email:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkEmployerContact?.email"></span>
                                </div>
                                <div x-show="addLinkEmployerContact?.employer_name" class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Employer:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkEmployerContact?.employer_name"></span>
                                </div>
                                <div x-show="addLinkEmployerContact?.country" class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-24 flex-shrink-0">Country:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkEmployerContact?.country"></span>
                                </div>
                            </div>
                        </div>

                        <div x-show="addLinkExistingParticipation" class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Already in Survey</h4>
                                    <p class="text-xs text-blue-700 dark:text-blue-400 mt-1">
                                        This contact already has <span class="font-semibold" x-text="addLinkExistingParticipation?.url_count || 0"></span> URL(s) for this survey. Adding another URL.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Survey URL Details</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Survey URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="url"
                                           x-model="addLinkUrl"
                                           required
                                           placeholder="https://qsnetwork.az1.qualtrics.com/jfe/form/..."
                                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                           :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': addLinkUrlError }">
                                    <p x-show="addLinkUrlError" x-html="addLinkUrlError" class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Date Received
                                        </label>
                                        <input type="date"
                                               x-model="addLinkReceivedDate"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Status
                                        </label>
                                        <select x-model="addLinkStatus"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                            <option value="active">Active</option>
                                            <option value="broken">Broken</option>
                                            <option value="expired">Expired</option>
                                            <option value="used">Used</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Notes <span class="text-gray-400 text-xs font-normal">(optional)</span>
                                    </label>
                                    <input type="text"
                                           x-model="addLinkNotes"
                                           placeholder="e.g., First link sent"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button"
                                    @click="goBackToSearch()"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Search Again
                            </button>
                            <button type="button"
                                    @click="submitAddLink()"
                                    :disabled="!addLinkUrl || addLinkSubmitting"
                                    class="px-6 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors inline-flex items-center">
                                <template x-if="addLinkSubmitting">
                                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!addLinkSubmitting">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </template>
                                <span x-text="addLinkSubmitting ? 'Adding...' : 'Add Survey Link'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2B: Legacy Data Found -->
                    <div x-show="addLinkStep === 'legacy'" class="p-6 space-y-5">
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-yellow-800 dark:text-yellow-300">Found in Legacy Data</h4>
                                    <p class="text-xs text-yellow-700 dark:text-yellow-400 mt-0.5">This academic needs to be imported into the current system first</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                            <div class="space-y-2 text-sm">
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-28 flex-shrink-0">Name:</span>
                                    <span class="text-gray-900 dark:text-white font-semibold" x-text="addLinkLegacy?.full_name"></span>
                                </div>
                                <div class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-28 flex-shrink-0">Email:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkLegacy?.email"></span>
                                </div>
                                <div x-show="addLinkLegacy?.university_name" class="flex">
                                    <span class="text-gray-500 dark:text-gray-400 w-28 flex-shrink-0">University:</span>
                                    <span class="text-gray-900 dark:text-white" x-text="addLinkLegacy?.university_name"></span>
                                </div>
                            </div>
                        </div>

                        <div x-show="addLinkSimilarUniversities.length > 0">
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">University Matching</h4>
                            <div class="space-y-4 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <label class="flex items-start cursor-pointer">
                                    <input type="radio" 
                                           x-model="addLinkUniversityAction" 
                                           value="select"
                                           class="mt-1 text-teal-600 focus:ring-teal-500 cursor-pointer">
                                    <div class="ml-3 flex-1">
                                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select existing university</span>
                                        <select x-model="addLinkUniversityId"
                                                :disabled="addLinkUniversityAction !== 'select'"
                                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:opacity-50 disabled:cursor-not-allowed focus:ring-2 focus:ring-teal-500">
                                            <template x-for="uni in addLinkSimilarUniversities" :key="uni.id">
                                                <option :value="uni.id" x-text="`${uni.name} (${uni.country})${uni.has_qs_ranking ? ' [QS ✓]' : ''}`"></option>
                                            </template>
                                        </select>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            <span class="font-medium">[QS ✓]</span> indicates this university has ranking data in the system
                                        </p>
                                    </div>
                                </label>
                                
                                <div class="border-t border-gray-200 dark:border-gray-700"></div>
                                
                                <label class="flex items-start cursor-pointer">
                                    <input type="radio" 
                                           x-model="addLinkUniversityAction" 
                                           value="create"
                                           class="mt-1 text-teal-600 focus:ring-teal-500 cursor-pointer">
                                    <div class="ml-3 flex-1">
                                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Create new university</span>
                                        <input type="text" 
                                               x-model="addLinkUniversityName"
                                               :disabled="addLinkUniversityAction !== 'create'"
                                               :placeholder="addLinkLegacy?.university_name"
                                               class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 disabled:opacity-50 disabled:cursor-not-allowed focus:ring-2 focus:ring-teal-500">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Survey URL Details</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Survey URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="url" 
                                           x-model="addLinkUrl"
                                           required
                                           placeholder="https://qsnetwork.az1.qualtrics.com/jfe/form/..."
                                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                           :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': addLinkUrlError }">
                                    <p x-show="addLinkUrlError" x-html="addLinkUrlError" class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Date Received
                                        </label>
                                        <input type="date" 
                                               x-model="addLinkReceivedDate"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Status
                                        </label>
                                        <select x-model="addLinkStatus"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                            <option value="active">Active</option>
                                            <option value="broken">Broken</option>
                                            <option value="expired">Expired</option>
                                            <option value="used">Used</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Notes <span class="text-gray-400 text-xs font-normal">(optional)</span>
                                    </label>
                                    <input type="text" 
                                           x-model="addLinkNotes"
                                           placeholder="e.g., Imported from legacy data"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" 
                                    @click="goBackToSearch()"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Search Again
                            </button>
                            <button type="button" 
                                    @click="submitAddLink()"
                                    :disabled="!addLinkUrl || addLinkSubmitting"
                                    class="px-6 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors inline-flex items-center">
                                <template x-if="addLinkSubmitting">
                                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!addLinkSubmitting">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </template>
                                <span x-text="addLinkSubmitting ? 'Importing...' : 'Import & Add Survey Link'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2C: Not Found -->
                    <div x-show="addLinkStep === 'not_found'" class="p-6">
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6 text-center">
                            <svg class="w-12 h-12 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <h4 class="text-lg font-semibold text-red-800 dark:text-red-300 mb-3">No Record Found</h4>
                            <p class="text-sm text-red-700 dark:text-red-400 mb-2">
                                <?php if($qsSurvey->type === 'employer'): ?>
                                    No employer contact found with the email address:
                                <?php else: ?>
                                    No academic or legacy record found with the email address:
                                <?php endif; ?>
                            </p>
                            <div class="bg-red-100 dark:bg-red-900/40 rounded px-3 py-2 inline-block mb-4">
                                <p class="text-sm font-mono text-red-900 dark:text-red-200" x-text="addLinkEmail"></p>
                            </div>
                            <button type="button" 
                                    @click="goBackToSearch()"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                Search Again
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: Success -->
                    <div x-show="addLinkStep === 'success'" class="p-6 space-y-5">
                        <!-- Success Header -->
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-6 text-center">
                            <div class="w-16 h-16 bg-green-100 dark:bg-green-900/40 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-2">Survey Link Added Successfully!</h4>
                            <p class="text-sm text-green-700 dark:text-green-400" x-text="addLinkSuccessMessage"></p>
                        </div>

                        <!-- Confirmation Report -->
                        <div class="space-y-4">
                            <!-- Survey Information -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-5">
                                <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Survey Details
                                </h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Survey Name</span>
                                        <span class="text-gray-900 dark:text-white font-semibold"><?php echo e($qsSurvey->name); ?></span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Survey Year</span>
                                        <span class="text-gray-900 dark:text-white font-semibold"><?php echo e($qsSurvey->year); ?></span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Survey Type</span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo e($qsSurvey->type === 'academic' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300'); ?>">
                                            <?php echo e(ucfirst($qsSurvey->type)); ?>

                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Survey Status</span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo e($qsSurvey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'); ?>">
                                            <?php echo e(ucfirst($qsSurvey->status)); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Information -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-5">
                                <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Academic Information
                                </h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Full Name</span>
                                        <span class="text-gray-900 dark:text-white font-semibold" x-text="addLinkSuccessData?.academic?.full_name"></span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Email Address</span>
                                        <span class="text-gray-900 dark:text-white" x-text="addLinkSuccessData?.academic?.email"></span>
                                    </div>
                                    <div x-show="addLinkSuccessData?.academic?.country">
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Country</span>
                                        <span class="text-gray-900 dark:text-white" x-text="addLinkSuccessData?.academic?.country"></span>
                                    </div>
                                    <div x-show="addLinkSuccessData?.academic?.job_title">
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Job Title</span>
                                        <span class="text-gray-900 dark:text-white" x-text="addLinkSuccessData?.academic?.job_title"></span>
                                    </div>
                                    <div x-show="addLinkSuccessData?.academic?.department" class="md:col-span-2">
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Department</span>
                                        <span class="text-gray-900 dark:text-white" x-text="addLinkSuccessData?.academic?.department"></span>
                                    </div>
                                    <div x-show="addLinkSuccessData?.academic?.university_name" class="md:col-span-2">
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">University</span>
                                        <span class="text-gray-900 dark:text-white font-semibold" x-text="addLinkSuccessData?.academic?.university_name"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Survey Link Details -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 p-5">
                                <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    Survey Link Details
                                </h5>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Survey URL</span>
                                        <div class="flex items-center gap-2">
                                            <a :href="addLinkUrl" target="_blank" 
                                               class="text-teal-600 dark:text-teal-400 hover:underline font-mono text-xs break-all flex-1"
                                               x-text="addLinkUrl"></a>
                                            <a :href="addLinkUrl" target="_blank" 
                                               class="p-1.5 text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors flex-shrink-0"
                                               title="Open URL">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Date Received</span>
                                            <span class="text-gray-900 dark:text-white" x-text="addLinkReceivedDate"></span>
                                        </div>
                                        <div>
                                            <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Link Status</span>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300" 
                                                  x-text="addLinkStatus.charAt(0).toUpperCase() + addLinkStatus.slice(1)"></span>
                                        </div>
                                        <div>
                                            <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Participation ID</span>
                                            <span class="text-gray-900 dark:text-white font-mono" x-text="addLinkSuccessData?.participation_id"></span>
                                        </div>
                                    </div>
                                    <div x-show="addLinkNotes">
                                        <span class="block text-gray-500 dark:text-gray-400 text-xs font-medium mb-1">Notes</span>
                                        <span class="text-gray-900 dark:text-white" x-text="addLinkNotes"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Legacy Import Status -->
                            <div x-show="addLinkSuccessData?.legacy_imported" 
                                 class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-5">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/40 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h5 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">Legacy Data Import</h5>
                                        <p class="text-sm text-blue-800 dark:text-blue-400 mb-3">
                                            This academic was imported from legacy survey data and has been added to <strong>two surveys</strong>:
                                        </p>
                                        <div class="space-y-2">
                                            <div class="flex items-center gap-2 text-sm">
                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-blue-900 dark:text-blue-300">
                                                    <strong><?php echo e($qsSurvey->name); ?></strong> (<?php echo e($qsSurvey->year); ?>) - Current survey with the survey link you provided
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-2 text-sm">
                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-blue-900 dark:text-blue-300">
                                                    <strong>QS AR 2026</strong> (2026) - Historical participation record (marked as completed)
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mt-3 pt-3 border-t border-blue-200 dark:border-blue-800">
                                            <p class="text-xs text-blue-700 dark:text-blue-400 flex items-start gap-1.5">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                </svg>
                                                <span>The 2026 entry preserves the historical participation data from the legacy system and maintains continuity in your survey records.</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Status Badges -->
                            <div x-show="addLinkSuccessData?.university_created" 
                                 class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                    </svg>
                                    <div>
                                        <h5 class="text-sm font-semibold text-purple-900 dark:text-purple-300 mb-1">New University Created</h5>
                                        <p class="text-xs text-purple-800 dark:text-purple-400">
                                            A new university record was created in the system: <strong x-text="addLinkSuccessData?.academic?.university_name"></strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>" 
                               class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Done
                            </a>
                            <button type="button" 
                                    @click="addAnotherLink()"
                                    class="px-6 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Add Another Link
                            </button>
                        </div>
                    </div>
                </div>
                </div>
                <!-- End Left Column -->
                
                <!-- Right Column: Documentation -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm sticky top-6">
                        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                                <svg class="w-5 h-5 mr-2 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                How It Works
                            </h2>
                        </div>
                        
                        <div class="p-5 space-y-6 text-sm overflow-y-auto max-h-[calc(100vh-8rem)]">
                            <!-- Overview -->
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs font-bold mr-2">i</span>
                                    Overview
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 text-xs leading-relaxed">
                                    This feature allows you to add survey links for academics by searching their email. The system handles both existing academics and legacy data import automatically.
                                </p>
                            </div>

                            <!-- Process Flow -->
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Process Flow</h3>
                                <div class="space-y-3">
                                    <!-- Step 1 -->
                                    <div class="relative pl-8">
                                        <div class="absolute left-0 top-0 flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold">1</div>
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-white text-xs mb-1">Email Search</h4>
                                            <p class="text-gray-600 dark:text-gray-400 text-xs">System searches in academic_emails table first, then checks legacy_survey_data if not found.</p>
                                        </div>
                                    </div>

                                    <!-- Step 2 -->
                                    <div class="relative pl-8">
                                        <div class="absolute left-0 top-0 flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold">2</div>
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-white text-xs mb-1">Result Classification</h4>
                                            <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1 mt-2">
                                                <li class="flex items-start">
                                                    <svg class="w-3 h-3 mr-1.5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span><strong>Found in Academics:</strong> Academic exists, ready to add URL</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <svg class="w-3 h-3 mr-1.5 text-amber-600 dark:text-amber-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span><strong>Found in Legacy:</strong> Requires university matching and import</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <svg class="w-3 h-3 mr-1.5 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span><strong>Not Found:</strong> Email doesn't exist in either database</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Step 3 -->
                                    <div class="relative pl-8">
                                        <div class="absolute left-0 top-0 flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold">3</div>
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-white text-xs mb-1">University Matching (Legacy Only)</h4>
                                            <p class="text-gray-600 dark:text-gray-400 text-xs">Smart matching finds universities by name + country (handles both ISO codes like "IN" and full names like "India").</p>
                                            <div class="mt-2 p-2 bg-teal-50 dark:bg-teal-900/20 rounded border border-teal-200 dark:border-teal-800">
                                                <p class="text-xs text-teal-700 dark:text-teal-300 flex items-start">
                                                    <svg class="w-3 h-3 mr-1 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span><strong>[QS ✓]</strong> indicates university has ranking data</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 4 -->
                                    <div class="relative pl-8">
                                        <div class="absolute left-0 top-0 flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold">4</div>
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-white text-xs mb-1">Data Import</h4>
                                            <p class="text-gray-600 dark:text-gray-400 text-xs">Creates academic record, adds to 2026 survey (historical), then adds to current survey.</p>
                                        </div>
                                    </div>

                                    <!-- Step 5 -->
                                    <div class="relative pl-8">
                                        <div class="absolute left-0 top-0 flex items-center justify-center w-6 h-6 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-bold">✓</div>
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-white text-xs mb-1">Survey URL Added</h4>
                                            <p class="text-gray-600 dark:text-gray-400 text-xs">URL is saved with status, date received, and optional notes.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Key Features -->
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Key Features</h3>
                                <div class="space-y-2">
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 mr-2 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-xs text-gray-600 dark:text-gray-400"><strong>Duplicate Prevention:</strong> Checks for existing emails and participations</span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 mr-2 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-xs text-gray-600 dark:text-gray-400"><strong>Orphaned Email Recovery:</strong> Fixes emails without valid academics</span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 mr-2 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-xs text-gray-600 dark:text-gray-400"><strong>Intelligent Matching:</strong> Prioritizes universities with QS ranking data</span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 mr-2 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-xs text-gray-600 dark:text-gray-400"><strong>Transaction Safety:</strong> All operations wrapped in database transactions</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Technical Details -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Technical Details</h3>
                                <div class="space-y-3 text-xs">
                                    <div>
                                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-1">Database Tables</h4>
                                        <ul class="space-y-1 text-gray-600 dark:text-gray-400 ml-4">
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">academics</code> - Main academic records</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">academic_emails</code> - Email addresses</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">legacy_survey_data</code> - Historical survey data</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">universities</code> - University records</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">qs_survey_participations</code> - Survey participations</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">participation_survey_urls</code> - Survey URLs</li>
                                        </ul>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-1">API Endpoints</h4>
                                        <ul class="space-y-1 text-gray-600 dark:text-gray-400 ml-4">
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">POST /search-by-email</code> - Search for academic</li>
                                            <li>• <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs">POST /add-survey-link</code> - Add URL to academic</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Right Column -->
                
                </div>
                <!-- End Grid -->
            </div>
        </div>
    </div>
</div>

<script>
function addLinkPage() {
    return {
        addLinkStep: 'search',
        addLinkSearching: false,
        addLinkSubmitting: false,
        addLinkEmail: '',
        addLinkEmailError: '',
        addLinkSource: null,
        addLinkAcademic: null,
        addLinkEmployerContact: null,
        addLinkLegacy: null,
        addLinkSimilarUniversities: [],
        addLinkExistingParticipation: null,
        addLinkUrl: '',
        addLinkUrlError: '',
        addLinkReceivedDate: new Date().toISOString().split('T')[0],
        addLinkStatus: 'active',
        addLinkNotes: '',
        addLinkUniversityAction: 'select',
        addLinkUniversityId: '',
        addLinkUniversityName: '',
        addLinkSuccessMessage: '',
        addLinkSuccessData: null,
        participantType: '<?php echo e($qsSurvey->type); ?>',

        resetAddLinkModal() {
            this.addLinkStep = 'search';
            this.addLinkSearching = false;
            this.addLinkSubmitting = false;
            this.addLinkEmail = '';
            this.addLinkEmailError = '';
            this.addLinkSource = null;
            this.addLinkAcademic = null;
            this.addLinkEmployerContact = null;
            this.addLinkLegacy = null;
            this.addLinkSimilarUniversities = [];
            this.addLinkExistingParticipation = null;
            this.addLinkUrl = '';
            this.addLinkUrlError = '';
            this.addLinkReceivedDate = new Date().toISOString().split('T')[0];
            this.addLinkStatus = 'active';
            this.addLinkNotes = '';
            this.addLinkUniversityAction = 'select';
            this.addLinkUniversityId = '';
            this.addLinkUniversityName = '';
            this.addLinkSuccessMessage = '';
            this.addLinkSuccessData = null;
            // Keep participantType as is (don't reset)
        },

        async searchByEmail() {
            if (!this.addLinkEmail || !this.addLinkEmail.includes('@')) {
                this.addLinkEmailError = 'Please enter a valid email address';
                return;
            }

            this.addLinkEmailError = '';
            this.addLinkSearching = true;

            try {
                const response = await fetch('<?php echo e(route("qs-surveys.search-by-email", $qsSurvey)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        email: this.addLinkEmail,
                        participant_type: this.participantType
                    }),
                });

                const data = await response.json();

                if (data.found) {
                    this.addLinkSource = data.source;

                    if (data.source === 'academic') {
                        this.addLinkAcademic = data.academic;
                        this.addLinkExistingParticipation = data.existing_participation;
                        this.addLinkStep = 'academic';
                    } else if (data.source === 'employer') {
                        this.addLinkEmployerContact = data.employer_contact;
                        this.addLinkExistingParticipation = data.existing_participation;
                        this.addLinkStep = 'employer';
                    } else if (data.source === 'legacy') {
                        this.addLinkLegacy = data.legacy;
                        this.addLinkSimilarUniversities = data.similar_universities || [];
                        this.addLinkUniversityAction = this.addLinkSimilarUniversities.length > 0 ? 'select' : 'create';
                        if (this.addLinkSimilarUniversities.length > 0) {
                            this.addLinkUniversityId = this.addLinkSimilarUniversities[0].id.toString();
                        }
                        this.addLinkStep = 'legacy';
                    }
                } else {
                    this.addLinkStep = 'not_found';
                }
            } catch (error) {
                console.error('Search error:', error);
                this.addLinkEmailError = 'An error occurred. Please try again.';
            } finally {
                this.addLinkSearching = false;
            }
        },

        goBackToSearch() {
            this.addLinkStep = 'search';
        },

        async submitAddLink() {
            if (!this.addLinkUrl) {
                return;
            }

            if (this.addLinkSubmitting) {
                return; // Prevent multiple submissions
            }

            this.addLinkSubmitting = true;
            this.addLinkUrlError = ''; // Clear previous errors

            const payload = {
                source: this.addLinkSource,
                url: this.addLinkUrl,
                received_at: this.addLinkReceivedDate || new Date().toISOString().split('T')[0],
                status: this.addLinkStatus,
                notes: this.addLinkNotes,
            };

            if (this.addLinkSource === 'academic') {
                payload.academic_id = this.addLinkAcademic.id;
            } else if (this.addLinkSource === 'employer') {
                payload.employer_contact_id = this.addLinkEmployerContact.id;
            } else if (this.addLinkSource === 'legacy') {
                payload.legacy_id = this.addLinkLegacy.id;
                payload.university_action = this.addLinkUniversityAction;
                if (this.addLinkUniversityAction === 'select') {
                    payload.university_id = this.addLinkUniversityId;
                } else {
                    payload.university_name = this.addLinkUniversityName;
                }
            }

            try {
                const response = await fetch('<?php echo e(route("qs-surveys.add-survey-link", $qsSurvey)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.addLinkSuccessMessage = data.message || 'Survey link added successfully!';
                    this.addLinkSuccessData = data;
                    this.addLinkStep = 'success';
                } else {
                    // Handle validation errors (422) or other errors
                    if (data.errors) {
                        // Display validation errors
                        let errorMessage = '';
                        for (const [field, messages] of Object.entries(data.errors)) {
                            errorMessage += messages.join('\n') + '\n';
                        }
                        alert(errorMessage.trim());
                    } else {
                        alert(data.message || 'An error occurred. Please try again.');
                    }
                }
            } catch (error) {
                console.error('Submit error:', error);
                alert('An error occurred. Please try again.');
            } finally {
                this.addLinkSubmitting = false;
            }
        },

        addAnotherLink() {
            this.resetAddLinkModal();
            this.addLinkStep = 'search';
        }
    };
}
</script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/add-link.blade.php ENDPATH**/ ?>