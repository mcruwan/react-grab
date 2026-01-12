<!-- AI Lookup Section -->
<div class="bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-lg border border-purple-200 dark:border-purple-700 shadow-sm p-6 mb-6" x-data="universityAiLookup()">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">AI-Powered Lookup</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Search online for university information</p>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <!-- Model Selector -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">AI Model</label>
                <button type="button" @click="showPrompt = true"
                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    View Prompt
                </button>
            </div>
            <select x-model="selectedModel" id="ai_model_selector"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                :disabled="loading">
                <template x-if="loadingModels">
                    <option value="">Loading models...</option>
                </template>
                <template x-if="!loadingModels && models.length === 0">
                    <option value="">No models enabled - configure in Settings</option>
                </template>
                <template x-for="model in models" :key="model.id">
                    <option :value="model.id" x-text="model.name"></option>
                </template>
            </select>
        </div>

        <!-- Find Information Button -->
        <div class="flex items-center space-x-3">
            <button type="button" @click="findInformation()" 
                :disabled="loading || !selectedModel || !canSearch()"
                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 disabled:from-gray-400 disabled:to-gray-500 text-white text-sm font-medium rounded-lg transition-all shadow-sm disabled:cursor-not-allowed">
                <template x-if="!loading">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Find Information
                    </span>
                </template>
                <template x-if="loading">
                    <span class="flex items-center">
                        <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Searching...
                    </span>
                </template>
            </button>
            <p class="text-sm text-gray-500 dark:text-gray-400" x-show="!canSearch()">
                Enter university name first
            </p>
        </div>

        <!-- Status Messages -->
        <div x-show="error" x-cloak class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="ml-3 text-sm text-red-700 dark:text-red-300" x-text="error"></p>
            </div>
        </div>

        <div x-show="success" x-cloak class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-green-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm text-green-700 dark:text-green-300" x-text="success"></p>
                    <!-- API Cost Display -->
                    <div x-show="usageInfo && usageInfo.cost !== undefined" class="mt-2 flex items-center space-x-3 text-xs text-green-600 dark:text-green-400">
                        <span class="flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="usageInfo ? formatCost(usageInfo.cost) : ''"></span>
                        </span>
                        <span class="text-green-400 dark:text-green-600">•</span>
                        <span x-text="usageInfo ? usageInfo.total_tokens + ' tokens' : ''"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prompt Viewer Modal -->
    <div x-show="showPrompt" x-cloak @click.self="showPrompt = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
        style="margin: 0;">
        <div @click.stop class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">AI Prompt Used for Lookup</h3>
                <button type="button" @click="showPrompt = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4" x-data="{ promptData: null }" x-init="
                fetch('<?php echo e(route('api.ai-prompts.info', 'university_lookup')); ?>')
                    .then(r => r.json())
                    .then(data => { if (data.success) promptData = data.data; })
                    .catch(e => console.error('Failed to load prompt:', e));
            ">
                <template x-if="!promptData">
                    <div class="text-center py-8">
                        <svg class="animate-spin h-8 w-8 mx-auto text-purple-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Loading prompt...</p>
                    </div>
                </template>
                
                <template x-if="promptData">
                    <div>
                        <!-- System Message -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-purple-700 dark:text-purple-400 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                System Message
                            </h4>
                            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                <pre class="text-xs text-gray-700 dark:text-gray-300 whitespace-pre-wrap font-mono" x-text="promptData.system_message"></pre>
                            </div>
                        </div>

                        <!-- User Prompt -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-blue-700 dark:text-blue-400 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                User Prompt
                            </h4>
                            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                <pre class="text-xs text-gray-700 dark:text-gray-300 whitespace-pre-wrap font-mono" x-text="promptData.user_prompt"></pre>
                            </div>
                        </div>

                        <!-- Variables -->
                        <template x-if="promptData.variables && promptData.variables.length > 0">
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                                <h5 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">Variables</h5>
                                <div class="space-y-2">
                                    <template x-for="variable in promptData.variables" :key="variable.name">
                                        <div class="text-xs text-blue-800 dark:text-blue-200">
                                            <code class="bg-blue-100 dark:bg-blue-800 px-1 py-0.5 rounded" x-text="'{' + variable.name + '}'"></code>
                                            <span class="mx-1">-</span>
                                            <span x-text="variable.description"></span>
                                            <span x-show="variable.required" class="ml-1 text-red-600 dark:text-red-400">(Required)</span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Note -->
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                            <p class="text-xs text-blue-700 dark:text-blue-300">
                                <strong>Note:</strong> This prompt is managed in <a href="<?php echo e(route('settings.ai-prompts.index')); ?>" target="_blank" class="underline hover:text-blue-900 dark:hover:text-blue-100">Settings > AI Prompts</a>. Placeholders like <code>{university_name}</code> are replaced with actual values when the AI is called.
                            </p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end p-6 border-t border-gray-200 dark:border-gray-700">
                <button type="button" @click="showPrompt = false"
                    class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Section 1: Basic Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">University Name *</label>
            <input type="text" name="name" id="field_name" value="<?php echo e(old('name', $university->name ?? '')); ?>" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country *</label>
            <?php
                $preselectCountryCode = $preselectContext['country_code'] ?? null;
                $currentCountry = old('country', $preselectCountryCode ?? ($university->country ?? ''));
            ?>
            <?php if($preselectCountryCode): ?>
                
                <input type="hidden" name="country" value="<?php echo e($preselectCountryCode); ?>">
                <select id="field_country" disabled class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 cursor-not-allowed">
                    <?php $__currentLoopData = academic_options('countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php echo e($code == $preselectCountryCode ? 'selected' : ''); ?>>
                            <?php echo e($name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Country is locked based on the plan selection.</p>
            <?php else: ?>
                <select name="country" id="field_country" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Select Country</option>
                    <?php $__currentLoopData = academic_options('countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" 
                            <?php echo e($currentCountry == $code || strtolower($currentCountry) == strtolower($name) ? 'selected' : ''); ?>>
                            <?php echo e($name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            <?php endif; ?>
            <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City</label>
            <input type="text" name="city" id="field_city" value="<?php echo e(old('city', $university->city ?? '')); ?>" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Established Year</label>
            <input type="number" name="established_year" id="field_established_year" value="<?php echo e(old('established_year', $university->established_year ?? '')); ?>" min="1000" max="<?php echo e(date('Y') + 10); ?>" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Official Website URL</label>
            <div class="flex gap-2">
                <input type="url" name="website_url" id="field_website_url" value="<?php echo e(old('website_url', $university->website_url ?? '')); ?>" 
                    class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                <?php if(isset($university) && $university->exists): ?>
                <button type="button" 
                    onclick="window.dispatchEvent(new CustomEvent('open-internal-websites-modal'))"
                    class="px-3 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/40 border border-purple-200 dark:border-purple-700 rounded-lg transition-colors whitespace-nowrap"
                    title="Manage Internal Websites">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Internal URLs
                    </span>
                </button>
                <?php endif; ?>
            </div>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">The official public website of the university</p>
            <?php if(isset($university) && $university->exists): ?>
                <?php
                    $defaultInternal = $university->defaultInternalWebsite;
                ?>
                <?php if($defaultInternal): ?>
                <div class="mt-2 p-2.5 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-purple-900 dark:text-purple-200 mb-0.5">Default Internal URL</p>
                            <a href="<?php echo e($defaultInternal->url); ?>" target="_blank" class="text-xs text-purple-700 dark:text-purple-300 hover:underline break-all">
                                <?php echo e($defaultInternal->url); ?>

                            </a>
                            <?php if($defaultInternal->label || $defaultInternal->year): ?>
                            <p class="text-xs text-purple-600 dark:text-purple-400 mt-0.5">
                                <?php if($defaultInternal->label): ?>
                                    <?php echo e($defaultInternal->label); ?>

                                <?php endif; ?>
                                <?php if($defaultInternal->label && $defaultInternal->year): ?>
                                    •
                                <?php endif; ?>
                                <?php if($defaultInternal->year): ?>
                                    <?php echo e($defaultInternal->year); ?>

                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
            <select name="type" id="field_type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Type</option>
                <?php $__currentLoopData = academic_options('university_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('type', $university->type ?? '') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
            <select name="status" id="field_status" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <?php $__currentLoopData = academic_options('university_status'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('status', $university->status ?? 'active') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

    </div>
</div>


<!-- Section 3: Statistics -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Statistics</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Students</label>
            <input type="number" name="total_students" id="field_total_students" value="<?php echo e(old('total_students', $university->total_students ?? '')); ?>" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Faculty</label>
            <input type="number" name="total_faculty" id="field_total_faculty" value="<?php echo e(old('total_faculty', $university->total_faculty ?? '')); ?>" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Students Count</label>
            <input type="number" name="international_students_count" id="field_international_students_count" value="<?php echo e(old('international_students_count', $university->international_students_count ?? '')); ?>" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Faculty Count</label>
            <input type="number" name="international_faculty_count" id="field_international_faculty_count" value="<?php echo e(old('international_faculty_count', $university->international_faculty_count ?? '')); ?>" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        </div>
    </div>
</div>

<!-- Section 4: Additional Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Additional Information</h2>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Research Output</label>
            <select name="research_output" id="field_research_output" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Level</option>
                <?php $__currentLoopData = academic_options('research_output'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('research_output', $university->research_output ?? '') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subject Strengths</label>
            <textarea name="subject_strengths" id="field_subject_strengths" rows="3" placeholder="e.g., Engineering, Computer Science, Medicine" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"><?php echo e(old('subject_strengths', $university->subject_strengths ?? '')); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Affiliations</label>
            <textarea name="affiliations" id="field_affiliations" rows="2" placeholder="Academic associations and memberships" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"><?php echo e(old('affiliations', $university->affiliations ?? '')); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Accreditations</label>
            <textarea name="accreditations" id="field_accreditations" rows="2" placeholder="Official accreditations" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"><?php echo e(old('accreditations', $university->accreditations ?? '')); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
            <textarea name="description" id="field_description" rows="3" placeholder="Brief description of the university" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"><?php echo e(old('description', $university->description ?? '')); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
            <textarea name="notes" id="field_notes" rows="3" placeholder="Internal notes" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"><?php echo e(old('notes', $university->notes ?? '')); ?></textarea>
        </div>
    </div>
</div>

<!-- Section 5: Subject Tags -->
<?php if(isset($university) && $university->exists): ?>
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6" x-data="subjectTagger()">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Subject Tags</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Tag this university with subjects for QS Survey voting</p>
        </div>
        <button type="button" @click="suggestWithAI()" :disabled="loading"
            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 text-white text-sm rounded-lg font-medium flex items-center">
            <template x-if="!loading">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    Suggest with AI
                </span>
            </template>
            <template x-if="loading">
                <span class="flex items-center">
                    <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Analyzing...
                </span>
            </template>
        </button>
    </div>

    <!-- Current Tags -->
    <?php
        $currentSubjects = $university->subjects ?? collect();
        $subjectCategories = \App\Models\SubjectCategory::where('is_active', true)
            ->with(['subjects' => function($q) { $q->where('is_active', true)->orderBy('name'); }])
            ->orderBy('sort_order')->orderBy('name')->get();
        $currentTagIds = $currentSubjects->pluck('id')->toArray();
    ?>

    <?php if($currentSubjects->isNotEmpty()): ?>
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Tags (<?php echo e($currentSubjects->count()); ?>)</label>
        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = $currentSubjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                    <?php echo e($subject->pivot->strength === 'strong' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : ''); ?>

                    <?php echo e($subject->pivot->strength === 'moderate' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : ''); ?>

                    <?php echo e($subject->pivot->strength === 'weak' ? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' : ''); ?>">
                    <?php echo e($subject->name); ?>

                    <span class="ml-1 text-xs opacity-75">(<?php echo e($subject->pivot->strength); ?>)</span>
                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- AI Suggestions Panel -->
    <div x-show="suggestions.length > 0" x-cloak class="mb-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 rounded-lg p-4">
        <h4 class="text-sm font-medium text-purple-900 dark:text-purple-200 mb-2">AI Suggestions</h4>
        <div class="flex flex-wrap gap-2 mb-3">
            <template x-for="s in suggestions" :key="s.subject_id">
                <label class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 dark:bg-purple-800/50 text-purple-800 dark:text-purple-200 cursor-pointer hover:bg-purple-200 dark:hover:bg-purple-700/50">
                    <input type="checkbox" :value="s.subject_id" x-model="selectedSuggestions" class="mr-2 rounded border-purple-300 text-purple-600 focus:ring-purple-500">
                    <span x-text="s.name"></span>
                    <span class="ml-1 text-xs opacity-75" x-text="'(' + Math.round(s.confidence * 100) + '%)'"></span>
                </label>
            </template>
        </div>
        <button type="button" @click="applySuggestions()" :disabled="selectedSuggestions.length === 0"
            class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 text-white text-sm rounded font-medium">
            Apply Selected (<span x-text="selectedSuggestions.length"></span>)
        </button>
    </div>

    <!-- Subject Selection -->
    <div class="space-y-3 max-h-96 overflow-y-auto border border-gray-200 dark:border-gray-600 rounded-lg p-3">
        <?php $__currentLoopData = $subjectCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div x-data="{ open: <?php echo e($category->subjects->pluck('id')->intersect($currentTagIds)->isNotEmpty() ? 'true' : 'false'); ?> }">
            <button type="button" @click="open = !open" class="w-full flex items-center justify-between py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 rounded px-2">
                <span class="font-medium text-gray-900 dark:text-white text-sm"><?php echo e($category->name); ?></span>
                <div class="flex items-center space-x-2">
                    <?php $selectedInCategory = $category->subjects->pluck('id')->intersect($currentTagIds)->count(); ?>
                    <?php if($selectedInCategory > 0): ?>
                        <span class="px-2 py-0.5 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full"><?php echo e($selectedInCategory); ?></span>
                    <?php endif; ?>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </button>
            <div x-show="open" x-collapse class="pl-2 pb-2">
                <div class="grid grid-cols-2 gap-1">
                    <?php $__currentLoopData = $category->subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center space-x-2 p-1.5 rounded hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer text-sm">
                        <input type="checkbox" name="subject_ids[]" value="<?php echo e($subject->id); ?>" 
                            <?php echo e(in_array($subject->id, $currentTagIds) ? 'checked' : ''); ?>

                            class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-700 dark:text-gray-300"><?php echo e($subject->name); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div x-show="error" x-cloak class="mt-3 text-sm text-red-600 dark:text-red-400" x-text="error"></div>
    <div x-show="success" x-cloak class="mt-3 text-sm text-green-600 dark:text-green-400" x-text="success"></div>
</div>

<script>
function subjectTagger() {
    return {
        loading: false,
        suggestions: [],
        selectedSuggestions: [],
        error: null,
        success: null,

        async suggestWithAI() {
            this.loading = true;
            this.error = null;
            this.suggestions = [];

            try {
                const response = await fetch('<?php echo e(route("settings.university-subjects.suggest", $university)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.suggestions = data.suggestions;
                    this.selectedSuggestions = this.suggestions.map(s => s.subject_id);
                } else {
                    this.error = data.error || 'Failed to get suggestions';
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        async applySuggestions() {
            const checkboxes = document.querySelectorAll('input[name="subject_ids[]"]');
            this.selectedSuggestions.forEach(id => {
                const checkbox = document.querySelector(`input[name="subject_ids[]"][value="${id}"]`);
                if (checkbox) checkbox.checked = true;
            });
            this.success = `Selected ${this.selectedSuggestions.length} subjects. Save the form to apply.`;
            this.suggestions = [];
            this.selectedSuggestions = [];
        }
    };
}
</script>
<?php endif; ?>

<!-- AI Lookup JavaScript -->
<script>
function universityAiLookup() {
    return {
        models: [],
        selectedModel: '',
        loadingModels: true,
        loading: false,
        error: null,
        success: null,
        usageInfo: null,
        universityName: '',
        showPrompt: false,

        init() {
            this.loadModels();
            this.setupNameWatcher();
        },

        setupNameWatcher() {
            const nameField = document.getElementById('field_name');
            if (nameField) {
                // Get initial value
                this.universityName = nameField.value.trim();
                
                // Watch for changes
                nameField.addEventListener('input', (e) => {
                    this.universityName = e.target.value.trim();
                });
            }
        },

        async loadModels() {
            try {
                // Load enabled models
                const modelsResponse = await fetch('<?php echo e(route("settings.api.enabled-models")); ?>');
                const modelsData = await modelsResponse.json();
                
                if (modelsData.success && modelsData.models) {
                    this.models = modelsData.models;
                    
                    // Try to get the default model from the prompt
                    try {
                        const promptResponse = await fetch('<?php echo e(route("api.ai-prompts.info", "university_lookup")); ?>');
                        const promptData = await promptResponse.json();
                        
                        if (promptData.success && promptData.data.default_model_id) {
                            // Use the default model from the prompt
                            this.selectedModel = promptData.data.default_model_id;
                        } else {
                            // Fall back to Perplexity/Sonar or first model
                            const perplexityModel = this.models.find(m => 
                                m.id.toLowerCase().includes('sonar') || 
                                m.id.toLowerCase().includes('perplexity')
                            );
                            
                            if (perplexityModel) {
                                this.selectedModel = perplexityModel.id;
                            } else if (this.models.length > 0) {
                                this.selectedModel = this.models[0].id;
                            }
                        }
                    } catch (promptError) {
                        console.warn('Failed to load prompt default model, using fallback:', promptError);
                        // Fall back to Perplexity/Sonar or first model
                        const perplexityModel = this.models.find(m => 
                            m.id.toLowerCase().includes('sonar') || 
                            m.id.toLowerCase().includes('perplexity')
                        );
                        
                        if (perplexityModel) {
                            this.selectedModel = perplexityModel.id;
                        } else if (this.models.length > 0) {
                            this.selectedModel = this.models[0].id;
                        }
                    }
                }
            } catch (error) {
                console.error('Failed to load models:', error);
            } finally {
                this.loadingModels = false;
            }
        },

        canSearch() {
            return this.universityName.length >= 3;
        },

        formatCost(cost) {
            if (cost === null || cost === undefined) return 'Cost: N/A';
            // Cost is typically in dollars from OpenRouter
            if (cost < 0.01) {
                return 'Cost: $' + cost.toFixed(6);
            } else if (cost < 0.10) {
                return 'Cost: $' + cost.toFixed(4);
            }
            return 'Cost: $' + cost.toFixed(2);
        },

        async findInformation() {
            this.loading = true;
            this.error = null;
            this.success = null;
            this.usageInfo = null;

            const nameField = document.getElementById('field_name');
            const countryField = document.getElementById('field_country');

            const universityName = nameField ? nameField.value.trim() : '';
            const country = countryField ? countryField.value : '';

            if (!universityName) {
                this.error = 'Please enter a university name first.';
                this.loading = false;
                return;
            }

            if (!this.selectedModel) {
                this.error = 'Please select an AI model.';
                this.loading = false;
                return;
            }

            try {
                const response = await fetch('<?php echo e(route("universities.ai-lookup")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        university_name: universityName,
                        country: country,
                        model_id: this.selectedModel,
                    }),
                });

                const data = await response.json();
                
                // Debug logging
                console.log('AI Lookup Response:', data);
                if (data.data && data.data.research_output !== undefined) {
                    console.log('Research Output in response:', data.data.research_output);
                } else {
                    console.warn('No research_output in AI response');
                }

                if (data.success && data.data) {
                    this.populateForm(data.data);
                    this.success = 'Information found and populated! Please review the data.';
                    
                    // Set data source to AI generated
                    const dataSourceField = document.getElementById('field_data_source');
                    if (dataSourceField) {
                        dataSourceField.value = 'ai-generated';
                    }
                    
                    // Store usage info for display
                    if (data.usage) {
                        this.usageInfo = data.usage;
                    }
                } else {
                    this.error = data.message || 'Failed to fetch university information.';
                }
            } catch (error) {
                console.error('AI lookup failed:', error);
                this.error = 'An error occurred while searching. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        populateForm(data) {
            console.log('=== Starting populateForm ===');
            console.log('All data received:', data);
            
            const fields = [
                'city', 'established_year', 'website_url', 'type', 'status',
                'total_students', 'total_faculty',
                'international_students_count', 'international_faculty_count',
                'research_output', 'subject_strengths', 'affiliations',
                'accreditations', 'description'
            ];

            // Also handle country if provided
            if (data.country) {
                const countryField = document.getElementById('field_country');
                if (countryField && !countryField.value) {
                    // Try to find matching country code
                    const options = countryField.querySelectorAll('option');
                    for (const option of options) {
                        if (option.text.toLowerCase() === data.country.toLowerCase() ||
                            option.value.toLowerCase() === data.country.toLowerCase()) {
                            countryField.value = option.value;
                            break;
                        }
                    }
                }
            }

            fields.forEach(field => {
                const value = data[field];
                
                // Special logging for research_output
                if (field === 'research_output') {
                    console.log(`Processing research_output: value="${value}", type=${typeof value}`);
                }
                
                if (value !== null && value !== undefined && value !== '') {
                    const element = document.getElementById('field_' + field);
                    
                    if (field === 'research_output') {
                        console.log(`research_output element found:`, element);
                        if (element) {
                            console.log(`research_output element tagName: ${element.tagName}`);
                            console.log(`research_output available options:`, Array.from(element.querySelectorAll('option')).map(o => o.value));
                        }
                    }
                    
                    if (element) {
                        // Handle select elements
                        if (element.tagName === 'SELECT') {
                            const options = element.querySelectorAll('option');
                            let matched = false;
                            
                            // Try exact match first
                            for (const option of options) {
                                if (option.value.toLowerCase() === String(value).toLowerCase()) {
                                    element.value = option.value;
                                    matched = true;
                                    if (field === 'research_output') {
                                        console.log(`✓ Exact match found for research_output: ${option.value}`);
                                    }
                                    break;
                                }
                            }
                            
                            // If no exact match, try partial match for specific fields
                            if (!matched && field === 'type') {
                                const valueStr = String(value).toLowerCase();
                                if (valueStr.includes('public')) {
                                    element.value = 'public';
                                } else if (valueStr.includes('private') && valueStr.includes('non')) {
                                    element.value = 'private_non_profit';
                                } else if (valueStr.includes('private')) {
                                    element.value = 'private';
                                }
                            }
                            
                            // If no exact match, try partial match for research_output field
                            if (!matched && field === 'research_output') {
                                console.log(`Trying partial match for research_output...`);
                                const valueStr = String(value).toLowerCase().replace(/[_\s-]+/g, '');
                                console.log(`Normalized value: "${valueStr}"`);
                                
                                // Map various AI response formats to enum values
                                if (valueStr.includes('veryhigh') || valueStr === 'veryhigh') {
                                    element.value = 'very_high';
                                    matched = true;
                                    console.log(`✓ Matched as very_high`);
                                } else if (valueStr.includes('high') && !valueStr.includes('very')) {
                                    element.value = 'high';
                                    matched = true;
                                    console.log(`✓ Matched as high`);
                                } else if (valueStr.includes('medium') || valueStr.includes('moderate')) {
                                    element.value = 'medium';
                                    matched = true;
                                    console.log(`✓ Matched as medium`);
                                } else if (valueStr.includes('low')) {
                                    element.value = 'low';
                                    matched = true;
                                    console.log(`✓ Matched as low`);
                                }
                            }
                            
                            // Log for debugging if it's research_output and we still didn't match
                            if (field === 'research_output') {
                                if (matched) {
                                    console.log(`✓ Research output FINAL value set to: ${element.value}`);
                                } else {
                                    console.error(`✗ Could not match research_output value: "${value}"`);
                                }
                            }
                        } else {
                            element.value = value;
                        }
                        
                        // Trigger change event for any listeners
                        element.dispatchEvent(new Event('change', { bubbles: true }));
                        element.dispatchEvent(new Event('input', { bubbles: true }));
                    } else if (field === 'research_output') {
                        console.error(`✗ research_output element NOT FOUND with id: field_research_output`);
                    }
                } else if (field === 'research_output') {
                    console.warn(`research_output value is empty/null: value="${value}"`);
                }
            });
            
            console.log('=== Finished populateForm ===');
        }
    };
}

</script>


<?php if(isset($university) && $university->exists): ?>
<div x-data="internalWebsitesManager()" 
     x-show="isOpen" 
     x-cloak
     @open-internal-websites-modal.window="openModal()"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="margin: 0;">
    
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="closeModal()"></div>
    
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden" @click.stop>
            
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Internal Websites</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Manage internal website URLs for this university</p>
                </div>
                <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            
            <div class="p-6 overflow-y-auto max-h-[60vh]">
                
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3" x-text="editingId ? 'Edit Internal Website' : 'Add New Internal Website'"></h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">URL *</label>
                            <input type="url" x-model="form.url" placeholder="https://internal.university.edu" 
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Label</label>
                                <input type="text" x-model="form.label" placeholder="e.g., Staff Directory 2024" 
                                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Year</label>
                                <input type="number" x-model="form.year" placeholder="<?php echo e(date('Y')); ?>" min="1990" max="<?php echo e(date('Y') + 5); ?>"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Notes</label>
                            <textarea x-model="form.notes" rows="2" placeholder="Optional notes about this URL"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white resize-none"></textarea>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" x-model="form.is_default" id="is_default_checkbox"
                                class="rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500">
                            <label for="is_default_checkbox" class="text-sm text-gray-700 dark:text-gray-300">Set as default (latest used URL)</label>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" @click="saveWebsite()" :disabled="saving || !form.url"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 rounded-lg transition-colors">
                                <span x-show="!saving" x-text="editingId ? 'Update' : 'Add Website'"></span>
                                <span x-show="saving" class="flex items-center gap-2">
                                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                    Saving...
                                </span>
                            </button>
                            <button type="button" x-show="editingId" @click="cancelEdit()"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>

                
                <div x-show="message" x-cloak class="mb-4 p-3 rounded-lg text-sm" 
                    :class="messageType === 'success' ? 'bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800'">
                    <span x-text="message"></span>
                </div>

                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                        Saved Internal Websites 
                        <span class="text-gray-500 dark:text-gray-400 font-normal" x-text="'(' + websites.length + ')'"></span>
                    </h4>
                    
                    
                    <div x-show="loading" class="text-center py-8">
                        <svg class="animate-spin h-8 w-8 mx-auto text-purple-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </div>

                    
                    <div x-show="!loading && websites.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <p class="text-sm">No internal websites added yet</p>
                    </div>

                    
                    <div x-show="!loading && websites.length > 0" class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">URL</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <template x-for="website in websites" :key="website.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/30">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <span x-show="website.is_default" class="px-1.5 py-0.5 text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded">Default</span>
                                                <div class="min-w-0">
                                                    <a :href="website.url" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline truncate block max-w-xs" x-text="website.url"></a>
                                                    <p x-show="website.label" class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="website.label"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400" x-text="website.year || '-'"></td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-1">
                                                <button type="button" x-show="!website.is_default" @click="setAsDefault(website)"
                                                    class="p-1.5 text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded transition-colors"
                                                    title="Set as Default">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </button>
                                                <button type="button" @click="editWebsite(website)"
                                                    class="p-1.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded transition-colors"
                                                    title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </button>
                                                <button type="button" @click="deleteWebsite(website)"
                                                    class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded transition-colors"
                                                    title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="flex items-center justify-end p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/30">
                <button type="button" @click="closeModal()"
                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 border border-gray-300 dark:border-gray-600 rounded-lg transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function internalWebsitesManager() {
    return {
        isOpen: false,
        loading: false,
        saving: false,
        websites: [],
        editingId: null,
        message: '',
        messageType: 'success',
        form: {
            url: '',
            label: '',
            year: '',
            notes: '',
            is_default: false
        },
        
        universityId: <?php echo e($university->id); ?>,
        baseUrl: '<?php echo e(route("universities.internal-websites.index", $university)); ?>',
        csrfToken: '<?php echo e(csrf_token()); ?>',

        openModal() {
            this.isOpen = true;
            this.loadWebsites();
        },

        closeModal() {
            this.isOpen = false;
            this.resetForm();
        },

        resetForm() {
            this.form = { url: '', label: '', year: '', notes: '', is_default: false };
            this.editingId = null;
            this.message = '';
        },

        async loadWebsites() {
            this.loading = true;
            try {
                const response = await fetch(this.baseUrl);
                const data = await response.json();
                if (data.success) {
                    this.websites = data.data;
                }
            } catch (error) {
                console.error('Failed to load internal websites:', error);
                this.showMessage('Failed to load internal websites', 'error');
            } finally {
                this.loading = false;
            }
        },

        async saveWebsite() {
            if (!this.form.url) return;
            
            this.saving = true;
            try {
                const url = this.editingId 
                    ? `<?php echo e(url('universities/' . $university->id . '/internal-websites')); ?>/${this.editingId}`
                    : this.baseUrl;
                
                const method = this.editingId ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();
                
                if (data.success) {
                    this.showMessage(data.message, 'success');
                    this.resetForm();
                    await this.loadWebsites();
                } else {
                    this.showMessage(data.message || 'Failed to save', 'error');
                }
            } catch (error) {
                console.error('Failed to save internal website:', error);
                this.showMessage('Failed to save internal website', 'error');
            } finally {
                this.saving = false;
            }
        },

        editWebsite(website) {
            this.editingId = website.id;
            this.form = {
                url: website.url,
                label: website.label || '',
                year: website.year || '',
                notes: website.notes || '',
                is_default: website.is_default
            };
        },

        cancelEdit() {
            this.resetForm();
        },

        async setAsDefault(website) {
            try {
                const response = await fetch(`<?php echo e(url('universities/' . $university->id . '/internal-websites')); ?>/${website.id}/set-default`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    this.showMessage('Default updated successfully', 'success');
                    await this.loadWebsites();
                } else {
                    this.showMessage(data.message || 'Failed to set default', 'error');
                }
            } catch (error) {
                console.error('Failed to set default:', error);
                this.showMessage('Failed to set default', 'error');
            }
        },

        async deleteWebsite(website) {
            if (!confirm('Are you sure you want to delete this internal website?')) return;
            
            try {
                const response = await fetch(`<?php echo e(url('universities/' . $university->id . '/internal-websites')); ?>/${website.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    this.showMessage('Internal website deleted', 'success');
                    await this.loadWebsites();
                } else {
                    this.showMessage(data.message || 'Failed to delete', 'error');
                }
            } catch (error) {
                console.error('Failed to delete internal website:', error);
                this.showMessage('Failed to delete internal website', 'error');
            }
        },

        showMessage(msg, type = 'success') {
            this.message = msg;
            this.messageType = type;
            setTimeout(() => { this.message = ''; }, 4000);
        }
    };
}
</script>
<?php endif; ?>

<style>
[x-cloak] { display: none !important; }
</style>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/universities/form-fields.blade.php ENDPATH**/ ?>