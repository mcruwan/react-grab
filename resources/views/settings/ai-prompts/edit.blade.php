@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-6">
                    <a href="{{ route('settings.ai-prompts.index') }}" class="hover:text-purple-600 dark:hover:text-purple-400">AI Prompts</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <a href="{{ route('settings.ai-prompts.show', $prompt) }}" class="hover:text-purple-600 dark:hover:text-purple-400">{{ $prompt->name }}</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white">Edit</span>
                </nav>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="promptEditor()">
                    <!-- Main Form (2/3) -->
                    <div class="lg:col-span-2 space-y-6">
                        <form action="{{ route('settings.ai-prompts.update', $prompt) }}" method="POST" id="prompt-form" @submit="isDirty = false">
                            @csrf
                            @method('PUT')

                            <!-- Header -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Edit: {{ $prompt->name }}</h1>
                                <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                                    <div><strong>Key:</strong> <span class="font-mono">{{ $prompt->key }}</span></div>
                                    @if($prompt->usage_location)
                                    <div><strong>Used in:</strong> {{ $prompt->usage_location }}</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Default Model -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Default AI Model</label>
                                <select name="default_model_id" @change="isDirty = true"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="">Auto-select (best available model)</option>
                                    @foreach($enabledModels as $model)
                                        <option value="{{ $model['id'] }}" {{ $prompt->default_model_id === $model['id'] ? 'selected' : '' }}>
                                            {{ $model['name'] ?? $model['id'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">This model will be pre-selected when users access this feature</p>
                            </div>

                            <!-- System Message -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    System Message
                                    <span class="text-xs text-gray-500 dark:text-gray-400 ml-2" x-text="systemLength + ' characters'"></span>
                                </label>
                                <textarea name="system_message" x-model="systemMessage" @input="isDirty = true; systemLength = $event.target.value.length"
                                    rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono text-sm"
                                    required>{{ old('system_message', $prompt->system_message) }}</textarea>
                            </div>

                            <!-- User Prompt -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    User Prompt
                                    <span class="text-xs text-gray-500 dark:text-gray-400 ml-2" x-text="userLength + ' characters'"></span>
                                </label>
                                <textarea name="user_prompt" x-model="userPrompt" @input="isDirty = true; userLength = $event.target.value.length"
                                    rows="12"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono text-sm"
                                    required>{{ old('user_prompt', $prompt->user_prompt) }}</textarea>
                            </div>

                            <!-- Variables -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Variables</label>
                                    <button type="button" @click="addVariable()" 
                                        class="inline-flex items-center px-3 py-1.5 text-sm text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Add Variable
                                    </button>
                                </div>
                                <div class="space-y-3">
                                    <template x-for="(variable, index) in variables" :key="index">
                                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-1 space-y-3">
                                                    <div>
                                                        <input type="text" :name="'variables[' + index + '][name]'" x-model="variable.name" @input="isDirty = true"
                                                            placeholder="Variable name (e.g., university_name)"
                                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                                            required>
                                                    </div>
                                                    <div>
                                                        <input type="text" :name="'variables[' + index + '][description]'" x-model="variable.description" @input="isDirty = true"
                                                            placeholder="Description"
                                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                                                    </div>
                                                    <div class="flex items-center">
                                                        <input type="checkbox" :name="'variables[' + index + '][required]'" x-model="variable.required" @change="isDirty = true" :value="1"
                                                            class="rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500">
                                                        <label class="ml-2 text-sm text-gray-700 dark:text-gray-300">Required</label>
                                                    </div>
                                                </div>
                                                <button type="button" @click="removeVariable(index)"
                                                    class="flex-shrink-0 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 p-2 rounded transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                    <p x-show="variables.length === 0" class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No variables defined</p>
                                </div>
                            </div>

                            <!-- Change Notes -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Change Notes (Optional)</label>
                                <textarea name="change_notes" @input="isDirty = true"
                                    rows="3"
                                    placeholder="Describe what you changed and why..."
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-purple-500 dark:focus:border-purple-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm">{{ old('change_notes') }}</textarea>
                            </div>

                            <!-- Unsaved Changes Warning -->
                            <div x-show="isDirty" x-cloak class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-6">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm text-yellow-700 dark:text-yellow-300">You have unsaved changes</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('settings.ai-prompts.show', $prompt) }}" 
                                    @click="if (isDirty && !confirm('You have unsaved changes. Are you sure you want to leave?')) { $event.preventDefault(); }"
                                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors">
                                    Cancel
                                </a>
                                <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                    </svg>
                                    Save Prompt
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Version History Sidebar (1/3) -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 sticky top-8">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Version History</h3>
                            <div class="space-y-3 max-h-[600px] overflow-y-auto">
                                @forelse($prompt->versions as $version)
                                <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start justify-between mb-2">
                                        <span class="text-sm font-semibold text-gray-900 dark:text-white">v{{ $version->version_number }}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $version->relative_time }}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">by {{ $version->changed_by_name }}</p>
                                    @if($version->change_notes)
                                    <p class="text-xs text-gray-700 dark:text-gray-300 italic mb-2">"{{ Str::limit($version->change_notes, 60) }}"</p>
                                    @endif
                                    <form action="{{ route('settings.ai-prompts.rollback', [$prompt, $version->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Rollback to version {{ $version->version_number }}? This will create a new version with these settings.')"
                                            class="text-xs text-purple-600 dark:text-purple-400 hover:underline">
                                            Restore
                                        </button>
                                    </form>
                                </div>
                                @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No versions yet</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function promptEditor() {
    return {
        isDirty: false,
        systemMessage: @json(old('system_message', $prompt->system_message)),
        userPrompt: @json(old('user_prompt', $prompt->user_prompt)),
        systemLength: @json(strlen(old('system_message', $prompt->system_message))),
        userLength: @json(strlen(old('user_prompt', $prompt->user_prompt))),
        variables: @json(old('variables', $prompt->variables ?? [])),
        
        init() {
            // Warn before leaving if there are unsaved changes
            window.addEventListener('beforeunload', (e) => {
                if (this.isDirty) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            // Keyboard shortcut: Ctrl+S to save
            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    document.getElementById('prompt-form').submit();
                }
            });
        },
        
        addVariable() {
            this.variables.push({
                name: '',
                description: '',
                required: false
            });
            this.isDirty = true;
        },
        
        removeVariable(index) {
            this.variables.splice(index, 1);
            this.isDirty = true;
        }
    };
}
</script>

<style>
[x-cloak] { display: none !important; }
.line-clamp-6 {
    display: -webkit-box;
    -webkit-line-clamp: 6;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
