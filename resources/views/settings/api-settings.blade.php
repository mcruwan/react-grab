@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0" x-data="apiSettings()">
    <!-- Left Sidebar Navigation -->
    <div class="w-64 h-full bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 overflow-y-auto">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
                <a href="{{ route('settings.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Settings</a>
            </h2>
            
            <nav class="space-y-2">
                <a href="{{ route('settings.users.index') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>User Management</span>
                    </div>
                </a>

                <a href="{{ route('settings.dropdown-data') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <span>Dropdown Data</span>
                    </div>
                </a>

                <a href="{{ route('settings.api') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                        <span>API Settings</span>
                    </div>
                </a>

                <a href="{{ route('settings.database-backup') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                        </svg>
                        <span>Database Backup</span>
                    </div>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-4xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">API Settings</h1>
                    <p class="mt-1 text-gray-600 dark:text-gray-400">Configure AI services for generating academic profiles</p>
                </div>

                @if(session('success'))
                    <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="ml-3 text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.api.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="enabled_models" :value="JSON.stringify(enabledModels)">

                    <!-- OpenRouter API Key Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">OpenRouter API Key</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Required to use AI features</p>
                                </div>
                            </div>
                            @if($isConfigured)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                                    <span class="w-2 h-2 mr-1.5 bg-green-400 rounded-full"></span>
                                    Configured
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300">
                                    <span class="w-2 h-2 mr-1.5 bg-yellow-400 rounded-full"></span>
                                    Not Configured
                                </span>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="relative" x-data="{ 
                                showKey: false, 
                                apiKeyValue: '', 
                                hasExistingKey: {{ $isConfigured ? 'true' : 'false' }},
                                showMasked: {{ $isConfigured ? 'true' : 'false' }},
                                handleFocus() {
                                    if (this.showMasked) {
                                        this.showMasked = false;
                                        this.apiKeyValue = '';
                                    }
                                },
                                handleInput(e) {
                                    this.showMasked = false;
                                    this.apiKeyValue = e.target.value;
                                }
                            }">
                                <input 
                                    :type="showKey ? 'text' : 'password'"
                                    name="openrouter_api_key"
                                    :value="showMasked ? '••••••••••••••••••••••••••••••••' : apiKeyValue"
                                    @focus="handleFocus()"
                                    @input="handleInput($event)"
                                    placeholder="sk-or-v1-..."
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500 pr-10"
                                    autocomplete="off"
                                >
                                <button type="button" @click="showKey = !showKey" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                    <svg x-show="!showKey" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showKey" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            @if($isConfigured)
                                <p class="mt-2 text-sm text-green-600 dark:text-green-400">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        API key is saved. Leave empty to keep current key, or enter a new key to replace it.
                                    </span>
                                </p>
                            @endif
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Get your API key from <a href="https://openrouter.ai/keys" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">openrouter.ai/keys</a>
                            </p>

                            @if($isConfigured)
                                <div class="mt-4 flex items-center space-x-3">
                                    <button type="button" @click="testConnection()" 
                                        class="text-sm text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center"
                                        :disabled="testingConnection"
                                        :class="{ 'opacity-50 cursor-wait': testingConnection }">
                                        <svg x-show="testingConnection" class="animate-spin h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <span x-text="testingConnection ? 'Testing...' : 'Test Connection'"></span>
                                    </button>
                                    <span class="text-gray-300 dark:text-gray-600">|</span>
                                    <button type="button" onclick="confirmDeleteKey()" class="text-sm text-red-600 dark:text-red-400 hover:underline">
                                        Delete API Key
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Enabled Models Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Enabled AI Models</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <span x-text="enabledModels.length"></span> model(s) enabled
                                    </p>
                                </div>
                            </div>
                            @if($isConfigured)
                                <button type="button" @click="openModelSelector()" 
                                    class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Add Models
                                </button>
                            @endif
                        </div>

                        <div class="p-6">
                            <!-- Enabled Models List -->
                            <template x-if="enabledModels.length === 0">
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No models enabled</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        @if($isConfigured)
                                            Click "Add Models" to browse and enable AI models.
                                        @else
                                            Add your API key first to enable models.
                                        @endif
                                    </p>
                                </div>
                            </template>

                            <div x-show="enabledModels.length > 0" class="space-y-3">
                                <template x-for="(model, index) in enabledModels" :key="model.id">
                                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="model.name"></span>
                                                <span class="px-2 py-0.5 text-xs bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-300 rounded" x-text="model.provider"></span>
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                <span x-text="model.id"></span>
                                                <span class="mx-2">•</span>
                                                <span x-text="model.pricing?.prompt || 'N/A'"></span>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2 ml-4">
                                            <button type="button" @click="testModel(model)" 
                                                class="px-2.5 py-1 text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 rounded-md transition-colors"
                                                :disabled="testingModelId === model.id"
                                                :class="{ 'opacity-50 cursor-wait': testingModelId === model.id }">
                                                <span x-show="testingModelId !== model.id">Test</span>
                                                <span x-show="testingModelId === model.id" class="flex items-center">
                                                    <svg class="animate-spin h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                                    </svg>
                                                    Testing...
                                                </span>
                                            </button>
                                            <button type="button" @click="removeModel(index)" 
                                                class="p-1.5 text-gray-400 hover:text-red-500 dark:hover:text-red-400 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                            Save Settings
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Floating Connection Test Result -->
    <div x-show="connectionTestResult" x-cloak
         class="fixed top-4 right-4 z-50 w-full max-w-md"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-8">
        
        <!-- Success State -->
        <div x-show="connectionTestResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-green-200 dark:border-green-700 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Connection Successful</span>
                </div>
                <button type="button" @click="connectionTestResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-700 dark:text-gray-300" x-text="connectionTestResult?.message"></p>
                <div x-show="connectionTestResult?.data" class="mt-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 border border-gray-200 dark:border-gray-600">
                    <div class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                        <p>Credits: <span class="text-gray-700 dark:text-gray-300" x-text="connectionTestResult?.data?.credits"></span></p>
                        <p>Usage: <span class="text-gray-700 dark:text-gray-300" x-text="connectionTestResult?.data?.usage"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error State -->
        <div x-show="!connectionTestResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-red-200 dark:border-red-700 overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-rose-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Connection Failed</span>
                </div>
                <button type="button" @click="connectionTestResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-sm text-red-600 dark:text-red-400" x-text="connectionTestResult?.message"></p>
            </div>
        </div>
    </div>

    <!-- Floating Model Test Result -->
    <div x-show="modelTestResult" x-cloak
         class="fixed top-4 right-4 z-50 w-full max-w-md"
         :class="{ 'top-40': connectionTestResult }"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-8">
        
        <!-- Success State -->
        <div x-show="modelTestResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-green-200 dark:border-green-700 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Test Successful</span>
                </div>
                <button type="button" @click="modelTestResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2" x-text="modelTestResult?.model"></p>
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 border border-gray-200 dark:border-gray-600">
                    <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed" x-text="modelTestResult?.response"></p>
                </div>
            </div>
        </div>

        <!-- Error State -->
        <div x-show="!modelTestResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-red-200 dark:border-red-700 overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-rose-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Test Failed</span>
                </div>
                <button type="button" @click="modelTestResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2" x-text="modelTestResult?.model"></p>
                <p class="text-sm text-red-600 dark:text-red-400" x-text="modelTestResult?.message"></p>
            </div>
        </div>
    </div>

    <!-- Model Selector Modal -->
    <div x-show="showModelModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75" @click="showModelModal = false"></div>

            <div class="relative inline-block w-full max-w-3xl bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Browse AI Models</h3>
                        <button @click="showModelModal = false" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Search and Filters -->
                    <div class="mt-4 flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 relative">
                            <input type="text" x-model="searchQuery" @input="filterModels()"
                                placeholder="Search models by name, provider, or ID..."
                                class="w-full pl-10 pr-4 py-2 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <select x-model="providerFilter" @change="filterModels()"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Providers</option>
                            <template x-for="provider in providers" :key="provider">
                                <option :value="provider" x-text="provider"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-4 max-h-96 overflow-y-auto">
                    <template x-if="loadingModels">
                        <div class="flex items-center justify-center py-12">
                            <svg class="animate-spin h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="ml-3 text-gray-600 dark:text-gray-400">Loading models from OpenRouter...</span>
                        </div>
                    </template>

                    <template x-if="!loadingModels && modelError">
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400" x-text="modelError"></p>
                            <button @click="loadModels()" class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline">Try again</button>
                        </div>
                    </template>

                    <template x-if="!loadingModels && !modelError">
                        <div class="space-y-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                Showing <span x-text="filteredModels.length"></span> of <span x-text="allModels.length"></span> models
                            </p>
                            <template x-for="model in filteredModels" :key="model.id">
                                <div class="flex items-center justify-between p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                     :class="{ 'bg-blue-50 dark:bg-blue-900/20 border-blue-300 dark:border-blue-700': isModelEnabled(model.id) }">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="model.name"></span>
                                            <span class="px-2 py-0.5 text-xs bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-300 rounded" x-text="model.provider"></span>
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 truncate" x-text="model.id"></div>
                                        <div class="mt-1 flex items-center space-x-3 text-xs text-gray-500 dark:text-gray-400">
                                            <span x-text="'Input: ' + model.pricing.prompt"></span>
                                            <span x-text="'Output: ' + model.pricing.completion"></span>
                                            <span x-text="'Context: ' + (model.context_length ? model.context_length.toLocaleString() : 'N/A')"></span>
                                        </div>
                                    </div>
                                    <button type="button" 
                                        @click="toggleModel(model)"
                                        class="ml-4 px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
                                        :class="isModelEnabled(model.id) 
                                            ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 hover:bg-red-200 dark:hover:bg-red-900/50' 
                                            : 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-900/50'">
                                        <span x-text="isModelEnabled(model.id) ? 'Remove' : 'Add'"></span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                    <button @click="showModelModal = false" 
                        class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Key Confirmation Form (hidden) -->
<form id="deleteKeyForm" action="{{ route('settings.api.delete-key') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function apiSettings() {
    return {
        enabledModels: @json($enabledModels ?? []),
        showModelModal: false,
        loadingModels: false,
        modelError: null,
        allModels: [],
        filteredModels: [],
        providers: [],
        searchQuery: '',
        providerFilter: '',
        testingModelId: null,
        modelTestResult: null,
        connectionTestResult: null,
        testingConnection: false,

        openModelSelector() {
            this.showModelModal = true;
            if (this.allModels.length === 0) {
                this.loadModels();
            }
        },

        async loadModels() {
            this.loadingModels = true;
            this.modelError = null;

            try {
                const response = await fetch('{{ route("settings.api.models") }}');
                const data = await response.json();

                if (data.success) {
                    this.allModels = data.models;
                    this.filteredModels = data.models;
                    
                    // Extract unique providers
                    this.providers = [...new Set(data.models.map(m => m.provider))].sort();
                } else {
                    this.modelError = data.message;
                }
            } catch (error) {
                this.modelError = 'Failed to load models: ' + error.message;
            } finally {
                this.loadingModels = false;
            }
        },

        filterModels() {
            let filtered = this.allModels;

            if (this.searchQuery) {
                const query = this.searchQuery.toLowerCase();
                filtered = filtered.filter(m => 
                    m.name.toLowerCase().includes(query) ||
                    m.id.toLowerCase().includes(query) ||
                    m.provider.toLowerCase().includes(query)
                );
            }

            if (this.providerFilter) {
                filtered = filtered.filter(m => m.provider === this.providerFilter);
            }

            this.filteredModels = filtered;
        },

        isModelEnabled(modelId) {
            return this.enabledModels.some(m => m.id === modelId);
        },

        toggleModel(model) {
            if (this.isModelEnabled(model.id)) {
                this.enabledModels = this.enabledModels.filter(m => m.id !== model.id);
            } else {
                this.enabledModels.push(model);
            }
        },

        removeModel(index) {
            this.enabledModels.splice(index, 1);
        },

        async testConnection() {
            this.testingConnection = true;
            this.connectionTestResult = null;

            try {
                const response = await fetch('{{ route("settings.api.test") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();

                this.connectionTestResult = {
                    success: data.success,
                    message: data.message,
                    data: data.data || null
                };
            } catch (error) {
                this.connectionTestResult = {
                    success: false,
                    message: 'Request failed: ' + error.message
                };
            } finally {
                this.testingConnection = false;
            }
        },

        async testModel(model) {
            this.testingModelId = model.id;
            this.modelTestResult = null;

            try {
                const response = await fetch('{{ route("settings.api.test-model") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ model_id: model.id })
                });
                const data = await response.json();

                this.modelTestResult = {
                    success: data.success,
                    model: model.name,
                    message: data.message,
                    response: data.response || null
                };
            } catch (error) {
                this.modelTestResult = {
                    success: false,
                    model: model.name,
                    message: 'Request failed: ' + error.message
                };
            } finally {
                this.testingModelId = null;
            }
        }
    };
}

function confirmDeleteKey() {
    if (confirm('Are you sure you want to delete the API key? This will disable all AI features.')) {
        document.getElementById('deleteKeyForm').submit();
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
