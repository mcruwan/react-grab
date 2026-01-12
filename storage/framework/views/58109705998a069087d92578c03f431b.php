<?php $__env->startSection('content'); ?>
<div class="flex h-full overflow-hidden min-h-0" x-data="nameGenerator()">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('settings.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Breadcrumb -->
            <div class="mb-4">
                <a href="<?php echo e(route('settings.names.index')); ?>" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    ← Back to Names Database
                </a>
            </div>

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-7 h-7 mr-2 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    AI Name Generator
                </h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Generate culturally-appropriate names using AI, review them, and save only the ones you want</p>
            </div>

            <!-- Error/Success Messages -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                <span x-text="error"></span>
            </div>

            <div x-show="successMessage" x-cloak class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                <span x-text="successMessage"></span>
            </div>

            <?php if(!$isApiConfigured): ?>
                <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <strong>API Not Configured</strong>
                            <p class="text-sm mt-1">OpenRouter API key is not configured. Please go to <a href="<?php echo e(route('settings.api')); ?>" class="underline font-medium">Settings → API Settings</a> to add your API key.</p>
                        </div>
                    </div>
                </div>
            <?php elseif(empty($enabledModels)): ?>
                <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <strong>No AI Models Enabled</strong>
                            <p class="text-sm mt-1">No AI models are enabled. Please go to <a href="<?php echo e(route('settings.api')); ?>" class="underline font-medium">Settings → API Settings</a> to enable some models.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form & Results -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Generation Form -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Step 1: Generate Names</h3>
                        
                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                            <div class="text-xs text-blue-700 dark:text-blue-300 space-y-1">
                                <p><strong>💡 Tips:</strong></p>
                                <ul class="list-disc list-inside ml-2 space-y-0.5">
                                    <li><strong>Search Online</strong> now works with all models via prompt instructions</li>
                                    <li>Models marked with <strong>★</strong> have native search capability for best results</li>
                                    <li>Use name style controls to customize given/surname structure</li>
                                    <li>Your prompt should include <code class="px-1 bg-blue-100 dark:bg-blue-800 rounded">{nameStyle}</code> placeholder</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- AI Model Selection -->
                            <div>
                                <label for="model" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    AI Model
                                </label>
                                <select x-model="formData.model" id="model" @change="checkSearchCapability()"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="">Auto-select best model</option>
                                    <?php if(is_array($enabledModels)): ?>
                                        <?php $__currentLoopData = $enabledModels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $modelId = is_array($model) ? ($model['id'] ?? '') : $model;
                                                $modelName = is_array($model) ? ($model['name'] ?? $modelId) : $model;
                                                $provider = is_array($model) ? ($model['provider'] ?? explode('/', $modelId)[0] ?? '') : explode('/', $modelId)[0] ?? '';
                                                // Check if model has native search capability
                                                $hasNativeSearch = str_contains(strtolower($modelId), 'perplexity') || 
                                                                  str_contains(strtolower($modelId), 'sonar') ||
                                                                  str_contains(strtolower($modelId), 'search');
                                                // All models can use search via OpenRouter's search parameter
                                                $isSearchModel = true; // OpenRouter supports search for all models
                                            ?>
                                            <option value="<?php echo e($modelId); ?>" data-has-search="true" data-native-search="<?php echo e($hasNativeSearch ? 'true' : 'false'); ?>">
                                                <?php echo e($modelName); ?> (<?php echo e(ucfirst($provider)); ?>)<?php echo e($hasNativeSearch ? ' ★' : ''); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Generation Mode -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Generation Mode
                                </label>
                                <div class="flex space-x-2">
                                    <button type="button" @click="formData.use_search = false"
                                        :class="!formData.use_search ? 'bg-purple-600 text-white border-purple-600' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600'"
                                        class="flex-1 px-3 py-2 text-sm font-medium rounded-lg border transition-colors">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                        Generate
                                    </button>
                                    <button type="button" @click="formData.use_search = true"
                                        :disabled="!hasSearchCapability"
                                        :class="formData.use_search ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600'"
                                        class="flex-1 px-3 py-2 text-sm font-medium rounded-lg border transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                        Search Online
                                    </button>
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    <span x-show="!formData.use_search">
                                        AI will generate names from its training data
                                    </span>
                                    <span x-show="formData.use_search" class="text-blue-600 dark:text-blue-400">
                                        <strong>★ models have native search.</strong> Others will search based on prompt instructions.
                                    </span>
                                </p>
                            </div>

                            <!-- Country Selection -->
                            <div>
                                <label for="country_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Country <span class="text-red-500">*</span>
                                </label>
                                <select x-model="formData.country_code" id="country_code" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="">Select a country</option>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country->code); ?>">
                                            <?php echo e($country->name); ?> (<?php echo e($country->code); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Gender Selection -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Gender <span class="text-red-500">*</span>
                                </label>
                                <select x-model="formData.gender" id="gender" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="">Select gender</option>
                                    <option value="male">Male Names</option>
                                    <option value="female">Female Names</option>
                                    <option value="unisex">Unisex Names</option>
                                </select>
                            </div>

                            <!-- Count Selection -->
                            <div>
                                <label for="count" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Number of Names
                                </label>
                                <select x-model="formData.count" id="count"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="10">10 names</option>
                                    <option value="20">20 names</option>
                                    <option value="30">30 names</option>
                                    <option value="50">50 names</option>
                                    <option value="auto" x-show="formData.use_search">As many as available (Search Mode)</option>
                                </select>
                                <p x-show="formData.count === 'auto' && formData.use_search" class="mt-1 text-xs text-blue-600 dark:text-blue-400">
                                    AI will return all names it finds online (typically 20-100+)
                                </p>
                            </div>

                            <!-- Given Name Style -->
                            <div>
                                <label for="given_name_style" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Given Name Style
                                    <span x-show="formData.given_name_style !== 'mixed'" 
                                          class="ml-2 px-2 py-0.5 text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded">
                                        Custom
                                    </span>
                                </label>
                                <select x-model="formData.given_name_style" id="given_name_style"
                                    :class="formData.given_name_style !== 'mixed' ? 'ring-2 ring-purple-500 dark:ring-purple-400' : ''"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="mixed">Mixed (60% single, 40% two-part) - Recommended</option>
                                    <option value="mostly_single">Mostly single (90% single, 10% two-part)</option>
                                    <option value="mostly_two">Mostly two-part (20% single, 80% two-part)</option>
                                    <option value="all_single">All single names only</option>
                                    <option value="all_two">All two-part names only</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    e.g., "Maria" vs "María José"
                                </p>
                            </div>

                            <!-- Family Name Style -->
                            <div>
                                <label for="family_name_style" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Family Name Style
                                    <span x-show="formData.family_name_style !== 'mixed'" 
                                          class="ml-2 px-2 py-0.5 text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded">
                                        Custom
                                    </span>
                                </label>
                                <select x-model="formData.family_name_style" id="family_name_style"
                                    :class="formData.family_name_style !== 'mixed' ? 'ring-2 ring-purple-500 dark:ring-purple-400' : ''"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="mixed">Mixed (70% single, 30% two-part) - Recommended</option>
                                    <option value="mostly_single">Mostly single (95% single, 5% two-part)</option>
                                    <option value="mostly_two">Mostly two-part (30% single, 70% two-part)</option>
                                    <option value="all_single">All single surnames only</option>
                                    <option value="all_two">All two-part surnames only</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    e.g., "Silva" vs "García López"
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <button @click="generateNames()" 
                                :disabled="generating || !formData.country_code || !formData.gender"
                                class="px-6 py-2 bg-purple-600 dark:bg-purple-500 text-white rounded-lg hover:bg-purple-700 dark:hover:bg-purple-600 font-medium flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                                <template x-if="generating">
                                    <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!generating">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </template>
                                <span x-text="generating ? 'Generating...' : 'Generate Names'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Generated Names Review -->
                    <div x-show="generatedNames.length > 0" x-cloak 
                         class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Step 2: Review & Select Names</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        Generated <span x-text="generatedNames.length"></span> names for 
                                        <span class="font-medium" x-text="generationInfo.country_name"></span>
                                        (<span x-text="generationInfo.gender"></span>)
                                    </p>
                                    <p x-show="duplicateIndices.length > 0" class="text-sm text-yellow-600 dark:text-yellow-400 mt-1 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        <span x-text="duplicateIndices.length"></span> duplicate names found (already in database)
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button @click="selectAll()" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                        Select All
                                    </button>
                                    <span class="text-gray-300 dark:text-gray-600">|</span>
                                    <button @click="selectNone()" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                        Select None
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Names Table -->
                        <div class="max-h-96 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                                            <input type="checkbox" 
                                                   :checked="selectedNames.length === generatedNames.length && generatedNames.length > 0"
                                                   @change="toggleAllSelection($event)"
                                                   class="w-4 h-4 text-purple-600 rounded focus:ring-purple-500">
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Given Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Family Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Full Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="(name, index) in generatedNames" :key="index">
                                        <tr :class="[
                                            isDuplicate(index) ? 'bg-yellow-50 dark:bg-yellow-900/10' : (selectedNames.includes(index) ? 'bg-purple-50 dark:bg-purple-900/20' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50')
                                        ]">
                                            <td class="px-4 py-3">
                                                <input type="checkbox" 
                                                       :checked="selectedNames.includes(index)"
                                                       @change="toggleSelection(index)"
                                                       :disabled="isDuplicate(index)"
                                                       class="w-4 h-4 text-purple-600 rounded focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400" x-text="index + 1"></td>
                                            <td class="px-4 py-3 text-sm font-medium" :class="isDuplicate(index) ? 'text-gray-400 dark:text-gray-500' : 'text-gray-900 dark:text-white'" x-text="name.given_name"></td>
                                            <td class="px-4 py-3 text-sm" :class="isDuplicate(index) ? 'text-gray-400 dark:text-gray-500' : 'text-gray-700 dark:text-gray-300'" x-text="name.family_name"></td>
                                            <td class="px-4 py-3 text-sm" :class="isDuplicate(index) ? 'text-gray-400 dark:text-gray-500' : 'text-gray-600 dark:text-gray-400'" x-text="name.given_name + ' ' + name.family_name"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span x-show="isDuplicate(index)" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300">
                                                    Duplicate
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- Save Actions -->
                        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium text-purple-600 dark:text-purple-400" x-text="selectedNames.length"></span>
                                    of <span x-text="generatedNames.length"></span> names selected
                                </div>
                                <div class="flex items-center space-x-3">
                                    <button @click="clearResults()" 
                                        class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 font-medium">
                                        Clear & Start Over
                                    </button>
                                    <button @click="saveSelectedNames()" 
                                        :disabled="selectedNames.length === 0 || saving"
                                        class="px-6 py-2 bg-green-600 dark:bg-green-500 text-white rounded-lg hover:bg-green-700 dark:hover:bg-green-600 font-medium flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                                        <template x-if="saving">
                                            <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="!saving">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </template>
                                        <span x-text="saving ? 'Saving...' : 'Save ' + selectedNames.length + ' Selected Names'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Sidebar -->
                <div class="space-y-6">
                    <!-- Edit Prompt -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                        <button @click="showPromptEditor = !showPromptEditor" 
                                class="w-full px-6 py-4 flex items-center justify-between text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                                <h3 class="font-medium text-gray-900 dark:text-white">Edit AI Prompts</h3>
                            </div>
                            <svg class="w-5 h-5 text-gray-400 transition-transform" :class="showPromptEditor ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="showPromptEditor" x-collapse>
                            <div class="px-6 pb-4 space-y-3">
                                <!-- Mode Tabs -->
                                <div class="flex space-x-2 border-b border-gray-200 dark:border-gray-700 pb-2">
                                    <button @click="promptMode = 'generate'"
                                            :class="promptMode === 'generate' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                                            class="px-3 py-1 text-xs font-medium rounded transition-colors">
                                        Generate Mode
                                    </button>
                                    <button @click="promptMode = 'search'"
                                            :class="promptMode === 'search' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                                            class="px-3 py-1 text-xs font-medium rounded transition-colors">
                                        Search Mode
                                    </button>
                                </div>
                                
                                <!-- Editable Textarea -->
                                <div>
                                    <textarea x-show="promptMode === 'generate'" x-model="prompts.generate"
                                              class="w-full h-96 px-3 py-2 text-xs font-mono border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none"
                                              placeholder="Enter generate mode prompt..."></textarea>
                                    <textarea x-show="promptMode === 'search'" x-model="prompts.search"
                                              class="w-full h-96 px-3 py-2 text-xs font-mono border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                              placeholder="Enter search mode prompt..."></textarea>
                                </div>

                                <!-- Info -->
                                <div class="text-xs text-gray-500 dark:text-gray-400 space-y-2">
                                    <p><strong>Available Placeholders:</strong></p>
                                    <ul class="list-disc list-inside ml-2 space-y-1">
                                        <li><code class="px-1 bg-gray-200 dark:bg-gray-700 rounded">{count}</code> - Number of names:
                                            <ul class="ml-6 mt-1">
                                                <li>• <strong>Number selected:</strong> "exactly 20" (Generate) or "20" (Search)</li>
                                                <li>• <strong>"As many as available":</strong> "between 50 and 100" (Generate) or "as many as you can find" (Search)</li>
                                            </ul>
                                        </li>
                                        <li><code class="px-1 bg-gray-200 dark:bg-gray-700 rounded">{nameStyle}</code> - Name structure instructions based on your "Given Name Style" and "Family Name Style" selections:
                                            <ul class="ml-6 mt-1">
                                                <li>• Example: "60-70% single given names, 30-40% two-part" and "70-80% single surnames, 20-30% two-part"</li>
                                            </ul>
                                        </li>
                                        <li><code class="px-1 bg-gray-200 dark:bg-gray-700 rounded">{countryName}</code> - Full country name (e.g., "Brazil")</li>
                                        <li><code class="px-1 bg-gray-200 dark:bg-gray-700 rounded">{countryCode}</code> - ISO code (e.g., "BR")</li>
                                        <li><code class="px-1 bg-gray-200 dark:bg-gray-700 rounded">{gender}</code> - "male", "female", or "unisex/gender-neutral"</li>
                                    </ul>
                                </div>

                                <!-- Preview with Current Values -->
                                <div x-show="formData.country_code && formData.gender" 
                                     class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded p-3">
                                    <p class="text-xs font-semibold text-yellow-800 dark:text-yellow-300 mb-2">Preview with your current selections:</p>
                                    <ul class="text-xs text-yellow-700 dark:text-yellow-400 space-y-1">
                                        <li><code>{count}</code> → <strong x-text="getCountText()"></strong></li>
                                        <li><code>{nameStyle}</code> → <strong class="text-xs" x-html="getNameStyleText()"></strong></li>
                                        <li><code>{countryName}</code> → <strong x-text="getCountryName()"></strong></li>
                                        <li><code>{countryCode}</code> → <strong x-text="formData.country_code || 'select a country'"></strong></li>
                                        <li><code>{gender}</code> → <strong x-text="getGenderText()"></strong></li>
                                    </ul>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-700">
                                    <button @click="resetPrompts()" 
                                            :disabled="savingPrompts"
                                            class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                        Reset to Default
                                    </button>
                                    <button @click="savePrompts()" 
                                            :disabled="savingPrompts"
                                            class="px-4 py-2 text-sm bg-blue-600 dark:bg-blue-500 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 font-medium flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                                        <template x-if="savingPrompts">
                                            <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <span x-text="savingPrompts ? 'Saving...' : 'Save Prompts'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- How it works -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            How It Works
                        </h3>
                        <ol class="text-sm text-gray-600 dark:text-gray-400 space-y-2 list-decimal list-inside">
                            <li>Select country, gender, and count</li>
                            <li>Click "Generate Names"</li>
                            <li><strong>Review</strong> the generated names</li>
                            <li><strong>Select</strong> only the names you want</li>
                            <li>Click "Save Selected Names"</li>
                        </ol>
                    </div>

                    <!-- Tips -->
                    <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800 p-6">
                        <h3 class="font-medium text-purple-900 dark:text-purple-200 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            Tips
                        </h3>
                        <ul class="text-sm text-purple-800 dark:text-purple-300 space-y-2">
                            <li>• <strong>Search Online</strong> works with all models (★ = native search capability)</li>
                            <li>• Use name style controls to customize given/surname structure</li>
                            <li>• Review each name for authenticity</li>
                            <li>• Deselect any unusual or inappropriate names</li>
                            <li>• Run multiple times for variety</li>
                        </ul>
                    </div>

                    <!-- Current Stats -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Top Countries</h3>
                        <div class="space-y-2">
                            <?php
                                $topCountries = collect($countsByCountry)->sortDesc()->take(5);
                            ?>
                            <?php $__empty_1 = true; $__currentLoopData = $topCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">
                                        <?php echo e($countries->firstWhere('code', $code)?->name ?? $code); ?>

                                    </span>
                                    <span class="font-medium text-gray-900 dark:text-white"><?php echo e(number_format($count)); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-500 dark:text-gray-400">No names in database yet</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function nameGenerator() {
    return {
        formData: {
            model: '',
            country_code: '',
            gender: '',
            count: 20,
            use_search: false,
            given_name_style: 'mixed',
            family_name_style: 'mixed'
        },
        generating: false,
        saving: false,
        error: null,
        successMessage: null,
        generatedNames: [],
        selectedNames: [],
        duplicateIndices: [],
        generationInfo: {
            country_code: '',
            country_name: '',
            gender: ''
        },
        hasSearchCapability: false,
        showPromptEditor: false,
        promptMode: 'generate',
        savingPrompts: false,
        prompts: {
            generate: <?php echo json_encode($generatePrompt, 15, 512) ?>,
            search: <?php echo json_encode($searchPrompt, 15, 512) ?>
        },

        checkSearchCapability() {
            const select = document.getElementById('model');
            const selectedOption = select.options[select.selectedIndex];
            this.hasSearchCapability = selectedOption?.dataset?.hasSearch === 'true';
            
            // If model has search capability, automatically enable search mode
            if (this.hasSearchCapability) {
                this.formData.use_search = true;
            } else {
                // If model doesn't have search, disable search mode
                this.formData.use_search = false;
                // Reset count if it was 'auto'
                if (this.formData.count === 'auto') {
                    this.formData.count = 20;
                }
            }
        },

        async generateNames() {
            if (!this.formData.country_code || !this.formData.gender) {
                this.error = 'Please select a country and gender';
                return;
            }

            this.generating = true;
            this.error = null;
            this.successMessage = null;
            this.generatedNames = [];
            this.selectedNames = [];

            try {
                // Prepare the data with proper types
                const requestData = {
                    country_code: this.formData.country_code,
                    gender: this.formData.gender,
                    count: this.formData.count === 'auto' ? 'auto' : parseInt(this.formData.count, 10),
                    model: this.formData.model || null,
                    use_search: Boolean(this.formData.use_search),
                    given_name_style: this.formData.given_name_style,
                    family_name_style: this.formData.family_name_style
                };

                console.log('Sending request:', requestData);

                const response = await fetch('<?php echo e(route("settings.names.generate.store")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(requestData),
                });

                const data = await response.json();
                console.log('Response:', data);

                if (!response.ok) {
                    // Handle validation errors
                    if (data.errors) {
                        const errorMessages = Object.values(data.errors).flat().join(', ');
                        this.error = errorMessages;
                    } else if (data.error) {
                        this.error = data.error;
                    } else if (data.message) {
                        this.error = data.message;
                    } else {
                        this.error = 'Server error: ' + response.status;
                    }
                    return;
                }

                if (data.success) {
                    this.generatedNames = data.names;
                    this.generationInfo = {
                        country_code: data.country_code,
                        country_name: data.country_name,
                        gender: data.gender
                    };
                    // Check for duplicates
                    await this.checkForDuplicates();
                    // Select all non-duplicates by default
                    this.selectedNames = data.names.map((_, index) => index).filter(i => !this.duplicateIndices.includes(i));
                } else {
                    this.error = data.error || 'Failed to generate names';
                }
            } catch (err) {
                console.error('Generation error:', err);
                this.error = 'An error occurred while generating names';
            } finally {
                this.generating = false;
            }
        },

        async checkForDuplicates() {
            try {
                const response = await fetch('<?php echo e(route("settings.names.check-duplicates")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        names: this.generatedNames,
                        country_code: this.generationInfo.country_code,
                        gender: this.generationInfo.gender
                    }),
                });

                const data = await response.json();
                if (data.success) {
                    this.duplicateIndices = data.duplicates;
                }
            } catch (err) {
                console.error('Duplicate check error:', err);
                // Continue even if duplicate check fails
            }
        },

        toggleSelection(index) {
            const pos = this.selectedNames.indexOf(index);
            if (pos > -1) {
                this.selectedNames.splice(pos, 1);
            } else {
                this.selectedNames.push(index);
            }
        },

        toggleAllSelection(event) {
            if (event.target.checked) {
                this.selectedNames = this.generatedNames.map((_, index) => index);
            } else {
                this.selectedNames = [];
            }
        },

        selectAll() {
            this.selectedNames = this.generatedNames.map((_, index) => index);
        },

        selectNone() {
            this.selectedNames = [];
        },

        clearResults() {
            this.generatedNames = [];
            this.selectedNames = [];
            this.duplicateIndices = [];
            this.generationInfo = { country_code: '', country_name: '', gender: '' };
        },

        isDuplicate(index) {
            return this.duplicateIndices.includes(index);
        },

        async saveSelectedNames() {
            if (this.selectedNames.length === 0) {
                this.error = 'Please select at least one name to save';
                return;
            }

            this.saving = true;
            this.error = null;

            try {
                const namesToSave = this.selectedNames.map(index => ({
                    given_name: this.generatedNames[index].given_name,
                    family_name: this.generatedNames[index].family_name,
                    country_code: this.generationInfo.country_code,
                    gender: this.generationInfo.gender
                }));

                const response = await fetch('<?php echo e(route("settings.names.save-selected")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ names: namesToSave }),
                });

                const data = await response.json();

                if (data.success) {
                    this.successMessage = `Successfully saved ${data.created} names! (${data.duplicates} duplicates skipped)`;
                    this.clearResults();
                    
                    // Scroll to top to show success message
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    this.error = data.error || 'Failed to save names';
                }
            } catch (err) {
                console.error('Save error:', err);
                this.error = 'An error occurred while saving names';
            } finally {
                this.saving = false;
            }
        },

        async savePrompts() {
            this.savingPrompts = true;
            this.error = null;
            this.successMessage = null;

            try {
                const response = await fetch('<?php echo e(route("settings.names.update-prompts")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        generate_prompt: this.prompts.generate,
                        search_prompt: this.prompts.search
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    this.successMessage = 'Prompts updated successfully!';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    this.error = data.error || 'Failed to update prompts';
                }
            } catch (err) {
                console.error('Save prompts error:', err);
                this.error = 'An error occurred while saving prompts';
            } finally {
                this.savingPrompts = false;
            }
        },

        async resetPrompts() {
            if (!confirm('Are you sure you want to reset prompts to their default values? This will overwrite your current customizations.')) {
                return;
            }

            this.savingPrompts = true;
            this.error = null;
            this.successMessage = null;

            try {
                const response = await fetch('<?php echo e(route("settings.names.reset-prompts")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();

                if (data.success) {
                    this.prompts.generate = data.generate_prompt;
                    this.prompts.search = data.search_prompt;
                    this.successMessage = 'Prompts reset to defaults successfully!';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    this.error = data.error || 'Failed to reset prompts';
                }
            } catch (err) {
                console.error('Reset prompts error:', err);
                this.error = 'An error occurred while resetting prompts';
            } finally {
                this.savingPrompts = false;
            }
        },

        // Helper functions for preview
        getCountText() {
            if (this.formData.count === 'auto') {
                return this.formData.use_search 
                    ? 'as many as you can find (aim for 50-100+)'
                    : 'between 50 and 100';
            }
            return this.formData.use_search 
                ? this.formData.count
                : 'exactly ' + this.formData.count;
        },

        getCountryName() {
            if (!this.formData.country_code) return 'select a country';
            const select = document.getElementById('country_code');
            const option = select.options[select.selectedIndex];
            return option?.text.split(' (')[0] || this.formData.country_code;
        },

        getGenderText() {
            if (!this.formData.gender) return 'select gender';
            const genderMap = {
                'male': 'male',
                'female': 'female',
                'unisex': 'unisex/gender-neutral'
            };
            return genderMap[this.formData.gender] || this.formData.gender;
        },

        getNameStyleText() {
            const givenNameMap = {
                'mixed': '60-70% single, 30-40% two-part',
                'mostly_single': '90% single, 10% two-part',
                'mostly_two': '20% single, 80% two-part',
                'all_single': 'ALL single names',
                'all_two': 'ALL two-part names'
            };
            const familyNameMap = {
                'mixed': '70-80% single, 20-30% two-part',
                'mostly_single': '95% single, 5% two-part',
                'mostly_two': '30% single, 70% two-part',
                'all_single': 'ALL single surnames',
                'all_two': 'ALL two-part surnames'
            };
            
            const givenStyle = givenNameMap[this.formData.given_name_style] || givenNameMap['mixed'];
            const familyStyle = familyNameMap[this.formData.family_name_style] || familyNameMap['mixed'];
            
            return `<strong>Given:</strong> ${givenStyle}<br><strong>Surnames:</strong> ${familyStyle}`;
        }
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.settings', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/settings/names/generate.blade.php ENDPATH**/ ?>