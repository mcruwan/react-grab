@props([
    'promptKey' => null,
    'showDescription' => false,
    'size' => 'sm', // sm, md, lg
    'position' => 'inline', // inline, corner
])

@php
    $prompt = null;
    if ($promptKey) {
        $prompt = \App\Models\AiPrompt::where('key', $promptKey)->first();
    }
    
    $sizeClasses = [
        'sm' => 'text-xs px-2 py-0.5',
        'md' => 'text-sm px-2.5 py-1',
        'lg' => 'text-base px-3 py-1.5',
    ];
    
    $positionClasses = [
        'inline' => '',
        'corner' => 'absolute top-2 right-2',
    ];
@endphp

@if($prompt)
    <div class="{{ $positionClasses[$position] ?? '' }} inline-flex items-center gap-1.5 {{ $sizeClasses[$size] ?? $sizeClasses['sm'] }} bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full border border-purple-200 dark:border-purple-700 hover:bg-purple-100 dark:hover:bg-purple-900/50 transition-colors"
         title="This feature uses the '{{ $prompt->name }}' AI prompt. Click to view/edit.">
        {{-- AI Icon --}}
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        
        <a href="{{ route('settings.ai-prompts.show', $prompt) }}" 
           class="font-medium hover:underline whitespace-nowrap">
            {{ $prompt->name }}
        </a>
        
        {{-- Edit link --}}
        <a href="{{ route('settings.ai-prompts.edit', $prompt) }}" 
           class="text-purple-500 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-200"
           title="Edit this prompt">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </a>
    </div>
    
    @if($showDescription && $prompt->description)
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ $prompt->description }}
        </p>
    @endif
@elseif($promptKey)
    {{-- Prompt not found warning --}}
    <div class="inline-flex items-center gap-1.5 {{ $sizeClasses[$size] ?? $sizeClasses['sm'] }} bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 rounded-full border border-yellow-200 dark:border-yellow-700"
         title="AI prompt '{{ $promptKey }}' not found in database">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span class="font-medium">{{ $promptKey }}</span>
        <span class="text-yellow-600 dark:text-yellow-400">(not found)</span>
    </div>
@endif
