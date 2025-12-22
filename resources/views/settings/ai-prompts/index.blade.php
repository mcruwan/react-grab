@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl mx-auto">
                <!-- Header -->
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-lg border border-purple-200 dark:border-purple-700 shadow-sm p-6 mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">AI Prompt Manager</h1>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage AI prompts used throughout the system</p>
                        </div>
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['total'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Total</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['active'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Active</div>
                            </div>
                            @if($stats['inactive'] > 0)
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ $stats['inactive'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Inactive</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="mb-6" x-data="{ search: '' }">
                    <input type="text" 
                        x-model="search" 
                        placeholder="🔍 Search prompts..."
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                </div>

                <!-- Categories and Prompts -->
                <div class="space-y-4" x-data="{ 
                    search: '', 
                    expandedCategories: [{{ $categories->pluck('id')->implode(',') }}] 
                }">
                    @forelse($categories as $category)
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                            <!-- Category Header -->
                            <button type="button"
                                @click="expandedCategories.includes({{ $category->id }}) ? expandedCategories = expandedCategories.filter(id => id !== {{ $category->id }}) : expandedCategories.push({{ $category->id }})"
                                class="w-full flex items-center justify-between p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5 text-purple-500 transition-transform" 
                                        :class="{ 'rotate-90': expandedCategories.includes({{ $category->id }}) }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $category->name }}</h2>
                                    <span class="px-2 py-1 text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full">
                                        {{ $category->prompts->count() }} {{ Str::plural('prompt', $category->prompts->count()) }}
                                    </span>
                                </div>
                            </button>

                            <!-- Prompts List -->
                            <div x-show="expandedCategories.includes({{ $category->id }})" 
                                x-collapse
                                class="border-t border-gray-200 dark:border-gray-700">
                                @forelse($category->prompts as $prompt)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors border-b border-gray-100 dark:border-gray-700/50 last:border-b-0">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <div class="w-2 h-2 rounded-full {{ $prompt->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></div>
                                                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $prompt->name }}</h3>
                                                </div>
                                                <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                                    <div class="flex items-center space-x-2">
                                                        <span class="font-mono text-xs bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">{{ $prompt->key }}</span>
                                                        <span>•</span>
                                                        <span>Updated {{ $prompt->updated_at->diffForHumans() }}</span>
                                                    </div>
                                                    @if($prompt->usage_location)
                                                    <div class="flex items-center space-x-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        <span>{{ $prompt->usage_location }}</span>
                                                    </div>
                                                    @endif
                                                    <div class="flex items-center space-x-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                                        </svg>
                                                        <span>{{ $prompt->default_model_id ? 'Default: ' . $prompt->default_model_id : 'Auto-select' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2 ml-4">
                                                <a href="{{ route('settings.ai-prompts.show', $prompt) }}" 
                                                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    View
                                                </a>
                                                <a href="{{ route('settings.ai-prompts.edit', $prompt) }}" 
                                                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    Edit
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                                        No prompts in this category
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400">No prompt categories found</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
