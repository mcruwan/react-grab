@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0" x-data="nameGenerator()">
    <!-- Left Sidebar Navigation -->
    <div class="w-64 h-full bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 overflow-y-auto flex-shrink-0">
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

                <a href="{{ route('settings.names.index') }}" 
                    class="block px-4 py-2.5 text-sm rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-medium">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Names Database</span>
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

                @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <a href="{{ route('settings.ui-examples') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                        </svg>
                        <span>UI Examples</span>
                    </div>
                </a>
                @endif
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Breadcrumb -->
            <div class="mb-4">
                <a href="{{ route('settings.names.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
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

            @if(!$isApiConfigured)
                <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <strong>API Not Configured</strong>
                            <p class="text-sm mt-1">OpenRouter API key is not configured. Please go to <a href="{{ route('settings.api') }}" class="underline font-medium">Settings → API Settings</a> to add your API key.</p>
                        </div>
                    </div>
                </div>
            @elseif(empty($enabledModels))
                <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <strong>No AI Models Enabled</strong>
                            <p class="text-sm mt-1">No AI models are enabled. Please go to <a href="{{ route('settings.api') }}" class="underline font-medium">Settings → API Settings</a> to enable some models.</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form & Results -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Generation Form -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Step 1: Generate Names</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- AI Model Selection -->
                            <div>
                                <label for="model" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    AI Model
                                </label>
                                <select x-model="formData.model" id="model" @change="checkSearchCapability()"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                                    <option value="">Auto-select best model</option>
                                    @if(is_array($enabledModels))
                                        @foreach($enabledModels as $model)
                                            @php
                                                $modelId = is_array($model) ? ($model['id'] ?? '') : $model;
                                                $modelName = is_array($model) ? ($model['name'] ?? $modelId) : $model;
                                                $provider = is_array($model) ? ($model['provider'] ?? explode('/', $modelId)[0] ?? '') : explode('/', $modelId)[0] ?? '';
                                                $isSearchModel = str_contains(strtolower($modelId), 'perplexity') || str_contains(strtolower($modelId), 'sonar');
                                            @endphp
                                            <option value="{{ $modelId }}" data-has-search="{{ $isSearchModel ? 'true' : 'false' }}">
                                                {{ $modelName }} ({{ ucfirst($provider) }}){{ $isSearchModel ? ' ★' : '' }}
                                            </option>
                                        @endforeach
                                    @endif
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
                                    <span x-show="!hasSearchCapability" class="text-yellow-600 dark:text-yellow-400">
                                        Select a model with ★ to enable online search
                                    </span>
                                    <span x-show="hasSearchCapability && !formData.use_search">
                                        AI will generate names from its training data
                                    </span>
                                    <span x-show="hasSearchCapability && formData.use_search" class="text-blue-600 dark:text-blue-400">
                                        AI will search online for real names from that country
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
                                    @foreach($countries as $country)
                                        <option value="{{ $country->code }}">
                                            {{ $country->name }} ({{ $country->code }})
                                        </option>
                                    @endforeach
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
                                </select>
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
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="(name, index) in generatedNames" :key="index">
                                        <tr :class="selectedNames.includes(index) ? 'bg-purple-50 dark:bg-purple-900/20' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'">
                                            <td class="px-4 py-3">
                                                <input type="checkbox" 
                                                       :checked="selectedNames.includes(index)"
                                                       @change="toggleSelection(index)"
                                                       class="w-4 h-4 text-purple-600 rounded focus:ring-purple-500">
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400" x-text="index + 1"></td>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white" x-text="name.given_name"></td>
                                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300" x-text="name.family_name"></td>
                                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400" x-text="name.given_name + ' ' + name.family_name"></td>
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
                            <li>• Models marked with <strong>★</strong> can search online</li>
                            <li>• Review each name for authenticity</li>
                            <li>• Deselect any unusual or inappropriate names</li>
                            <li>• Run multiple times for variety</li>
                        </ul>
                    </div>

                    <!-- Current Stats -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Top Countries</h3>
                        <div class="space-y-2">
                            @php
                                $topCountries = collect($countsByCountry)->sortDesc()->take(5);
                            @endphp
                            @forelse($topCountries as $code => $count)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">
                                        {{ $countries->firstWhere('code', $code)?->name ?? $code }}
                                    </span>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ number_format($count) }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400">No names in database yet</p>
                            @endforelse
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
            use_search: false
        },
        generating: false,
        saving: false,
        error: null,
        successMessage: null,
        generatedNames: [],
        selectedNames: [],
        generationInfo: {
            country_code: '',
            country_name: '',
            gender: ''
        },
        hasSearchCapability: false,

        checkSearchCapability() {
            const select = document.getElementById('model');
            const selectedOption = select.options[select.selectedIndex];
            this.hasSearchCapability = selectedOption?.dataset?.hasSearch === 'true';
            
            // If model doesn't have search, disable search mode
            if (!this.hasSearchCapability) {
                this.formData.use_search = false;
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
                    count: parseInt(this.formData.count, 10),
                    model: this.formData.model || null,
                    use_search: Boolean(this.formData.use_search)
                };

                console.log('Sending request:', requestData);

                const response = await fetch('{{ route("settings.names.generate.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
                    // Select all by default
                    this.selectedNames = data.names.map((_, index) => index);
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
            this.generationInfo = { country_code: '', country_name: '', gender: '' };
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

                const response = await fetch('{{ route("settings.names.save-selected") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
        }
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
