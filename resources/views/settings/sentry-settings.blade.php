@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0" x-data="sentrySettings()">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-4xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Error Reporting Settings</h1>
                    <p class="mt-1 text-gray-600 dark:text-gray-400">Configure Sentry error reporting and monitoring</p>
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

                <form action="{{ route('settings.sentry.save') }}" method="POST">
                    @csrf

                    <!-- Enable/Disable Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6" x-data="{ enabled: {{ $sentryEnabled ? 'true' : 'false' }} }">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Sentry Error Reporting</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Monitor and track application errors</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="text-sm font-medium" :class="enabled ? 'text-green-600 dark:text-green-400' : 'text-gray-500 dark:text-gray-400'" x-text="enabled ? 'Enabled' : 'Disabled'"></span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="sentry_enabled" value="1" class="sr-only peer" :checked="enabled" @change="enabled = $event.target.checked">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Enable this to start reporting errors and exceptions to Sentry. Make sure to configure your DSN below before enabling.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Sentry DSN Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Sentry DSN</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Data Source Name from your Sentry project</p>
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
                            <label for="sentry_dsn" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Sentry DSN (Data Source Name)
                            </label>
                            <div class="flex gap-2" x-data="dsnFieldComponent()">
                                <div class="relative flex-1">
                                    <input 
                                        :type="showKey ? 'text' : 'password'"
                                        id="sentry_dsn"
                                        name="sentry_dsn"
                                        :value="showMasked ? '••••••••••••••••••••••••••••••••' : dsnValue"
                                        @focus="handleFocus()"
                                        @input="handleInput($event)"
                                        placeholder="https://...@o0.ingest.sentry.io/0"
                                        class="block w-full px-3 py-2 pr-10 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                        autocomplete="off"
                                    >
                                    <button type="button" @click="toggleShow()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors" :disabled="loadingReal">
                                        <svg x-show="loadingReal" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <svg x-show="!loadingReal && !showKey" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="!loadingReal && showKey" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                                @if($isConfigured)
                                <button type="button" @click="copyToClipboard($el)" 
                                    class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    title="Copy DSN to clipboard">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                            @if($isConfigured)
                                <p class="mt-2 text-sm text-green-600 dark:text-green-400">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        DSN is configured. Leave empty to keep current DSN, or enter a new one to replace it.
                                    </span>
                                </p>
                            @endif
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Get your DSN from your Sentry project settings at <a href="https://sentry.io" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">sentry.io</a>
                            </p>

                            @if($isConfigured)
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                                    <button type="button" @click="testConnection()" 
                                        class="inline-flex items-center px-4 py-2 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-sm font-medium rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        :disabled="testingConnection"
                                        :class="{ 'opacity-50 cursor-not-allowed': testingConnection }">
                                        <svg x-show="!testingConnection" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <svg x-show="testingConnection" class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <span x-text="testingConnection ? 'Sending Test Events...' : 'Test Connection'"></span>
                                    </button>
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        <strong>What happens:</strong> Sends a test message and exception to Sentry. Check your 
                                        <a href="https://sentry.io" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">Sentry dashboard</a> 
                                        in "Issues" to see the test events (they should appear within a few seconds).
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Configuration Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Configuration Options</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Fine-tune Sentry behavior</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Environment -->
                            <div>
                                <label for="sentry_environment" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Environment
                                </label>
                                <select 
                                    id="sentry_environment"
                                    name="sentry_environment" 
                                    class="block w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="production" {{ $sentryEnvironment === 'production' ? 'selected' : '' }}>Production</option>
                                    <option value="staging" {{ $sentryEnvironment === 'staging' ? 'selected' : '' }}>Staging</option>
                                    <option value="development" {{ $sentryEnvironment === 'development' ? 'selected' : '' }}>Development</option>
                                    <option value="testing" {{ $sentryEnvironment === 'testing' ? 'selected' : '' }}>Testing</option>
                                </select>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Helps organize errors by environment in Sentry
                                </p>
                            </div>

                            <!-- Traces Sample Rate -->
                            <div x-data="{ displayRate: {{ $sentryTracesSampleRate }} }">
                                <label for="sentry_traces_sample_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Performance Monitoring Sample Rate: <span x-text="displayRate" class="font-semibold text-blue-600 dark:text-blue-400"></span>
                                </label>
                                <input 
                                    type="range" 
                                    id="sentry_traces_sample_rate"
                                    name="sentry_traces_sample_rate" 
                                    min="0" 
                                    max="1" 
                                    step="0.1" 
                                    value="{{ $sentryTracesSampleRate }}"
                                    x-model="displayRate"
                                    class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    <span>0.0 (Off)</span>
                                    <span>0.5 (50%)</span>
                                    <span>1.0 (All)</span>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Percentage of transactions to monitor for performance. Higher values increase costs.
                                </p>
                            </div>

                            <!-- Log Level -->
                            <div>
                                <label for="sentry_log_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Minimum Log Level
                                </label>
                                <select 
                                    id="sentry_log_level"
                                    name="sentry_log_level" 
                                    class="block w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="debug" {{ $sentryLogLevel === 'debug' ? 'selected' : '' }}>Debug</option>
                                    <option value="info" {{ $sentryLogLevel === 'info' ? 'selected' : '' }}>Info</option>
                                    <option value="notice" {{ $sentryLogLevel === 'notice' ? 'selected' : '' }}>Notice</option>
                                    <option value="warning" {{ $sentryLogLevel === 'warning' ? 'selected' : '' }}>Warning</option>
                                    <option value="error" {{ $sentryLogLevel === 'error' ? 'selected' : '' }}>Error</option>
                                    <option value="critical" {{ $sentryLogLevel === 'critical' ? 'selected' : '' }}>Critical</option>
                                    <option value="alert" {{ $sentryLogLevel === 'alert' ? 'selected' : '' }}>Alert</option>
                                    <option value="emergency" {{ $sentryLogLevel === 'emergency' ? 'selected' : '' }}>Emergency</option>
                                </select>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Only logs at this level or higher will be sent to Sentry
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Frontend JavaScript SDK Section -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Frontend JavaScript SDK</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Track errors in the browser</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3" x-data="{ frontendEnabled: {{ $sentryFrontendEnabled ? 'true' : 'false' }} }">
                                <span class="text-sm font-medium" :class="frontendEnabled ? 'text-green-600 dark:text-green-400' : 'text-gray-500 dark:text-gray-400'" x-text="frontendEnabled ? 'Enabled' : 'Disabled'"></span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="sentry_frontend_enabled" value="1" class="sr-only peer" :checked="frontendEnabled" @change="frontendEnabled = $event.target.checked">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-yellow-300 dark:peer-focus:ring-yellow-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-yellow-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Loader Script URL -->
                            <div>
                                <label for="sentry_frontend_loader_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Loader Script URL
                                </label>
                                <div class="flex gap-2">
                                    <input 
                                        type="text"
                                        id="sentry_frontend_loader_url"
                                        name="sentry_frontend_loader_url"
                                        value="{{ $sentryFrontendLoaderUrl }}"
                                        placeholder="https://js.sentry-cdn.com/[your-key].min.js"
                                        class="block w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
                                    >
                                    @if($isFrontendConfigured)
                                    <button type="button" onclick="copyFrontendLoaderUrl(this)" 
                                        class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        title="Copy Loader URL to clipboard">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Get this from your Sentry project → Client Keys (DSN) → Loader Script
                                </p>
                            </div>

                            <!-- Frontend Traces Sample Rate -->
                            <div x-data="{ frontendTracesRate: {{ $sentryFrontendTracesSampleRate }} }">
                                <label for="sentry_frontend_traces_sample_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Frontend Traces Sample Rate: <span x-text="frontendTracesRate" class="font-semibold text-yellow-600 dark:text-yellow-400"></span>
                                </label>
                                <input 
                                    type="range" 
                                    id="sentry_frontend_traces_sample_rate"
                                    name="sentry_frontend_traces_sample_rate" 
                                    min="0" 
                                    max="1" 
                                    step="0.1" 
                                    value="{{ $sentryFrontendTracesSampleRate }}"
                                    x-model="frontendTracesRate"
                                    class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-yellow-600">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    <span>0.0 (Off)</span>
                                    <span>0.5 (50%)</span>
                                    <span>1.0 (All)</span>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Capture performance traces. 1.0 = 100% of transactions monitored.
                                </p>
                            </div>

                            <!-- Session Replay Sample Rate -->
                            <div x-data="{ sessionRate: {{ $sentryFrontendReplaysSessionSampleRate }} }">
                                <label for="sentry_frontend_replays_session_sample_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Session Replay Sample Rate: <span x-text="sessionRate" class="font-semibold text-yellow-600 dark:text-yellow-400"></span>
                                </label>
                                <input 
                                    type="range" 
                                    id="sentry_frontend_replays_session_sample_rate"
                                    name="sentry_frontend_replays_session_sample_rate" 
                                    min="0" 
                                    max="1" 
                                    step="0.1" 
                                    value="{{ $sentryFrontendReplaysSessionSampleRate }}"
                                    x-model="sessionRate"
                                    class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-yellow-600">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    <span>0.0 (Off)</span>
                                    <span>0.5 (50%)</span>
                                    <span>1.0 (All)</span>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Record video replays of regular sessions. 0.1 = 10% of sessions recorded.
                                </p>
                            </div>

                            <!-- Error Replay Sample Rate -->
                            <div x-data="{ errorRate: {{ $sentryFrontendReplaysOnErrorSampleRate }} }">
                                <label for="sentry_frontend_replays_on_error_sample_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Error Session Replay Rate: <span x-text="errorRate" class="font-semibold text-yellow-600 dark:text-yellow-400"></span>
                                </label>
                                <input 
                                    type="range" 
                                    id="sentry_frontend_replays_on_error_sample_rate"
                                    name="sentry_frontend_replays_on_error_sample_rate" 
                                    min="0" 
                                    max="1" 
                                    step="0.1" 
                                    value="{{ $sentryFrontendReplaysOnErrorSampleRate }}"
                                    x-model="errorRate"
                                    class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-yellow-600">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    <span>0.0 (Off)</span>
                                    <span>0.5 (50%)</span>
                                    <span>1.0 (All)</span>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Record video replays when errors occur. 1.0 = 100% of error sessions recorded.
                                </p>
                            </div>

                            @if($isFrontendConfigured)
                                <!-- Frontend Test Button -->
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                                    <button type="button" @click="testFrontendConnection()" 
                                        class="inline-flex items-center px-4 py-2 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 text-sm font-medium rounded-lg hover:bg-yellow-100 dark:hover:bg-yellow-900/30 transition-colors focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        :disabled="testingFrontendConnection"
                                        :class="{ 'opacity-50 cursor-not-allowed': testingFrontendConnection }">
                                        <svg x-show="!testingFrontendConnection" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <svg x-show="testingFrontendConnection" class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <span x-text="testingFrontendConnection ? 'Testing Frontend...' : 'Test Frontend Connection'"></span>
                                    </button>
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        <strong>What happens:</strong> Opens a test page that triggers JavaScript errors and sends them to Sentry. Check your Sentry dashboard for frontend events.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Settings
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Floating Test Result -->
    <div x-show="testResult" x-cloak
         class="fixed top-4 right-4 z-50 w-full max-w-md"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-8">
        
        <!-- Success State -->
        <div x-show="testResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-green-200 dark:border-green-700 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Test Successful</span>
                </div>
                <button type="button" @click="testResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-700 dark:text-gray-300" x-text="testResult?.message"></p>
            </div>
        </div>

        <!-- Error State -->
        <div x-show="!testResult?.success" 
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-red-200 dark:border-red-700 overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-rose-500 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-white">Test Failed</span>
                </div>
                <button type="button" @click="testResult = null" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-sm text-red-600 dark:text-red-400" x-text="testResult?.message"></p>
            </div>
        </div>
    </div>
</div>

<script>
function dsnFieldComponent() {
    return {
        showKey: false, 
        dsnValue: '', 
        realDsnValue: '',
        hasExistingKey: {{ $isConfigured ? 'true' : 'false' }},
        showMasked: {{ $isConfigured ? 'true' : 'false' }},
        loadingReal: false,
        
        async toggleShow() {
            if (!this.showKey && this.showMasked && this.hasExistingKey) {
                // Fetch real value from server
                if (!this.realDsnValue) {
                    this.loadingReal = true;
                    try {
                        const response = await fetch('{{ route("settings.sentry") }}?reveal_dsn=1', {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const data = await response.json();
                        if (data.dsn) {
                            this.realDsnValue = data.dsn;
                            this.dsnValue = data.dsn;
                            this.showMasked = false;
                        }
                    } catch (e) {
                        console.error('Failed to load DSN:', e);
                    } finally {
                        this.loadingReal = false;
                    }
                } else {
                    this.dsnValue = this.realDsnValue;
                    this.showMasked = false;
                }
            }
            this.showKey = !this.showKey;
        },
        
        handleFocus() {
            if (this.showMasked) {
                this.showMasked = false;
                this.dsnValue = '';
            }
        },
        
        handleInput(e) {
            this.showMasked = false;
            this.dsnValue = e.target.value;
            this.realDsnValue = e.target.value;
        },
        
        async copyToClipboard(btn) {
            // Make sure we have the real value
            if (!this.realDsnValue && this.hasExistingKey) {
                this.loadingReal = true;
                try {
                    const response = await fetch('{{ route("settings.sentry") }}?reveal_dsn=1', {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json();
                    if (data.dsn) {
                        this.realDsnValue = data.dsn;
                    }
                } catch (e) {
                    console.error('Failed to load DSN:', e);
                    alert('Failed to load DSN from server');
                    this.loadingReal = false;
                    return;
                } finally {
                    this.loadingReal = false;
                }
            }
            
            const textToCopy = this.realDsnValue || this.dsnValue;
            if (textToCopy && textToCopy !== '••••••••••••••••••••••••••••••••') {
                try {
                    await navigator.clipboard.writeText(textToCopy);
                    // Show temporary success message
                    const originalHTML = btn.innerHTML;
                    btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
                    setTimeout(() => {
                        btn.innerHTML = originalHTML;
                    }, 2000);
                } catch (e) {
                    alert('Failed to copy to clipboard');
                }
            }
        }
    };
}

function sentrySettings() {
    return {
        testingConnection: false,
        testResult: null,
        testingFrontendConnection: false,

        async testConnection() {
            this.testingConnection = true;
            this.testResult = null;

            try {
                const response = await fetch('{{ route("settings.sentry.test") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();

                this.testResult = {
                    success: data.success,
                    message: data.message
                };

                // Auto-hide after 5 seconds on success
                if (data.success) {
                    setTimeout(() => {
                        this.testResult = null;
                    }, 5000);
                }
            } catch (error) {
                this.testResult = {
                    success: false,
                    message: 'Request failed: ' + error.message
                };
            } finally {
                this.testingConnection = false;
            }
        },

        testFrontendConnection() {
            this.testingFrontendConnection = true;
            this.testResult = null;

            // Open the test page in a new window
            const testUrl = '{{ route("settings.sentry.test-frontend") }}';
            const testWindow = window.open(testUrl, '_blank', 'width=600,height=700');
            
            if (!testWindow) {
                this.testResult = {
                    success: false,
                    message: 'Popup blocked. Please allow popups for this site and try again.'
                };
                this.testingFrontendConnection = false;
                return;
            }

            // Show success message
            this.testResult = {
                success: true,
                message: 'Frontend test window opened! Check the popup window and your Sentry dashboard.'
            };
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                this.testResult = null;
            }, 5000);
            
            this.testingFrontendConnection = false;
        }
    };
}

async function copyFrontendLoaderUrl(btn) {
    const input = document.getElementById('sentry_frontend_loader_url');
    if (input && input.value) {
        try {
            await navigator.clipboard.writeText(input.value);
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 2000);
        } catch (e) {
            alert('Failed to copy to clipboard');
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection

