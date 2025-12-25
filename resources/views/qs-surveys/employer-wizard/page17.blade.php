@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'International Study Experience')
@section('page-description', 'Value of international study experience in recruitment')

@section('page-content')
<div class="space-y-6">
    {{-- Question --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">
            {{ $pageData['question'] ?? 'Do you actively seek or attribute value to an international study experience when recruiting graduates?' }}
        </h3>
        
        @php
            $currentValue = $pageData['current_value'] ?? null;
        @endphp
        
        {{-- Options --}}
        <div class="space-y-3">
            {{-- Yes Option --}}
            <div class="flex items-center justify-between p-4 rounded-lg border-2 transition-colors
                {{ $currentValue === true ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-400 dark:border-emerald-600' : 'bg-gray-50 dark:bg-gray-700/50 border-gray-200 dark:border-gray-700' }}">
                <div class="flex items-center gap-3">
                    @if($currentValue === true)
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-emerald-500 text-white rounded-full">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex items-center justify-center w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded-full">
                        </span>
                    @endif
                    <span class="text-base font-medium {{ $currentValue === true ? 'text-emerald-800 dark:text-emerald-200' : 'text-gray-700 dark:text-gray-300' }}">
                        Yes
                    </span>
                </div>
                @if($currentValue === true)
                    <button type="button" 
                            onclick="copyField('Yes')"
                            class="px-3 py-1 text-sm bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        Copy
                    </button>
                @endif
            </div>
            
            {{-- No Option --}}
            <div class="flex items-center justify-between p-4 rounded-lg border-2 transition-colors
                {{ $currentValue === false ? 'bg-gray-100 dark:bg-gray-700 border-gray-400 dark:border-gray-500' : 'bg-gray-50 dark:bg-gray-700/50 border-gray-200 dark:border-gray-700' }}">
                <div class="flex items-center gap-3">
                    @if($currentValue === false)
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-gray-500 text-white rounded-full">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex items-center justify-center w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded-full">
                        </span>
                    @endif
                    <span class="text-base font-medium {{ $currentValue === false ? 'text-gray-800 dark:text-gray-200' : 'text-gray-700 dark:text-gray-300' }}">
                        No
                    </span>
                </div>
                @if($currentValue === false)
                    <button type="button" 
                            onclick="copyField('No')"
                            class="px-3 py-1 text-sm bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                        Copy
                    </button>
                @endif
            </div>
        </div>
        
        {{-- No Selection Message --}}
        @if($currentValue === null)
            <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                <p class="text-sm text-amber-700 dark:text-amber-300 italic">No selection recorded.</p>
            </div>
        @endif
    </div>

    {{-- Summary --}}
    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm text-gray-600 dark:text-gray-400">
                This question helps understand if employers value candidates with international educational experience.
            </span>
        </div>
    </div>
</div>
@endsection
