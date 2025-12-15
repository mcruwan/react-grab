@extends('layouts.app')

@section('title', 'Edit ' . $academic->full_name)

@section('content')
<div class="flex min-h-screen">
    <!-- Left Sidebar Navigation -->
    @include('academics.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex items-start justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                @if(request('ai_generated'))
                                    Review AI-Generated Profile
                                @else
                                    Edit Information
                                @endif
                            </h1>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                @if(request('ai_generated'))
                                    Review and edit the AI-generated profile for {{ $academic->full_name }}
                                @else
                                    Update {{ $academic->full_name }}'s profile information
                                @endif
                            </p>
                        </div>
                        
                        {{-- Complete Profile with AI Button --}}
                        @if(!request('ai_generated'))
                        <div x-data>
                            <button type="button" 
                                    @click="$dispatch('open-ai-completion')"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition-all">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                </svg>
                                Complete Profile with AI
                            </button>
                        </div>
                        @endif
                    </div>
                </div>

        {{-- AI Generated Banner with Discard Option --}}
        @if(request('ai_generated') || $academic->source_recruitment_method === 'ai_generated' && $academic->status === 'draft')
        @php
            $promptData = session('ai_generation_prompt_' . $academic->id);
        @endphp
        <div class="mb-6 p-4 bg-gradient-to-r from-violet-50 to-purple-50 dark:from-violet-900/20 dark:to-purple-900/20 rounded-lg border border-violet-200 dark:border-violet-800" x-data="{ showPrompt: false }">
            <div class="flex items-start justify-between">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-violet-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-violet-700 dark:text-violet-300">AI-Generated Profile</h3>
                        <p class="text-xs text-violet-600 dark:text-violet-400 mt-0.5">
                            This profile was created by AI. Review the data below, make any necessary corrections, then save or discard.
                        </p>
                    </div>
                </div>
                <form action="{{ route('academics.discard-ai', $academic) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to discard this AI-generated profile? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center px-3 py-1.5 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-700 dark:text-red-300 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Discard Profile
                    </button>
                </form>
            </div>
            <div class="mt-3 p-3 bg-white/60 dark:bg-gray-800/60 rounded-md">
                <p class="text-xs text-gray-600 dark:text-gray-400">
                    <strong>Tips:</strong> Check that the name, university, subjects, and regional knowledge are correct. 
                    The status is set to "Draft" - change it to "Active" when ready. Click "Update Academic" to save your changes.
                </p>
            </div>

            {{-- View Prompt Button --}}
            @if($promptData)
            <div class="mt-3">
                <button type="button" @click="showPrompt = !showPrompt" 
                    class="flex items-center text-xs text-violet-600 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300 transition-colors">
                    <svg class="w-4 h-4 mr-1 transition-transform" :class="{ 'rotate-90': showPrompt }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span x-text="showPrompt ? 'Hide AI Prompt' : 'View AI Prompt'"></span>
                </button>
                
                <div x-show="showPrompt" x-collapse x-cloak class="mt-3">
                    <div class="bg-gray-900 dark:bg-gray-950 rounded-lg p-4 text-xs font-mono overflow-x-auto">
                        <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-700">
                            <div class="flex items-center space-x-4 text-gray-400">
                                <span>
                                    <span class="text-gray-500">Model:</span> 
                                    <span class="text-emerald-400">{{ $promptData['model'] ?? 'Unknown' }}</span>
                                </span>
                                <span>
                                    <span class="text-gray-500">University:</span> 
                                    <span class="text-blue-400">{{ $promptData['university'] ?? 'Unknown' }}</span>
                                </span>
                                <span>
                                    <span class="text-gray-500">Generated:</span> 
                                    <span class="text-amber-400">{{ $promptData['generated_at'] ?? 'Unknown' }}</span>
                                </span>
                            </div>
                            <button type="button" onclick="copyPromptToClipboard()" 
                                class="px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded text-xs transition-colors">
                                Copy
                            </button>
                        </div>
                        <pre id="ai-prompt-content" class="text-gray-300 whitespace-pre-wrap break-words leading-relaxed">{{ $promptData['prompt'] ?? 'Prompt not available' }}</pre>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        {{-- Display All Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-red-800 dark:text-red-300">Validation Errors</h3>
                        <ul class="mt-2 text-sm text-red-700 dark:text-red-400 list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('academics.update', $academic) }}" method="POST" enctype="multipart/form-data" 
            x-data="{ 
                emails: {{ json_encode($academic->emails->map(fn($e) => ['id' => $e->id, 'email' => $e->email, 'status' => $e->status])->values()) }},
                addEmail() {
                    this.emails.push({ email: '', status: 'active' });
                },
                removeEmail(index) {
                    this.emails.splice(index, 1);
                }
            }">
            @csrf
            @method('PUT')

            @include('academics.form-fields', ['academic' => $academic])

            <!-- Form Actions -->
            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    @if(request('ai_generated'))
                        Save Profile
                    @else
                        Update Academic
                    @endif
                </button>
                @if(request('ai_generated'))
                    <a href="{{ route('academics.index') }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                        Review Later
                    </a>
                @else
                    <a href="{{ route('academics.show', $academic) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </a>
                @endif
            </div>
        </form>
            </div>
        </div>
    </div>
</div>

{{-- Include AI Completion Modal --}}
@include('academics.partials.ai-completion-modal', ['academic' => $academic])

@if(request('ai_generated') || (isset($academic) && $academic->source_recruitment_method === 'ai_generated' && $academic->status === 'draft'))
<script>
function copyPromptToClipboard() {
    const promptContent = document.getElementById('ai-prompt-content');
    if (promptContent) {
        navigator.clipboard.writeText(promptContent.textContent).then(() => {
            // Show brief feedback
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = 'Copied!';
            btn.classList.add('bg-green-600');
            setTimeout(() => {
                btn.textContent = originalText;
                btn.classList.remove('bg-green-600');
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy:', err);
        });
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endif
@endsection

