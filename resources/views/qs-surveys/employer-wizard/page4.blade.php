@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Graduation Timing')
@section('page-description', 'When did you complete your last degree course?')

@section('page-content')
<div class="space-y-6">

    {{-- Conditional Page Notice --}}
    @if($pageData['is_conditional'] ?? false)
        <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-300 dark:border-amber-700 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-amber-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span class="text-sm font-medium text-amber-700 dark:text-amber-300">Conditional Page</span>
            </div>
            <p class="text-sm text-amber-600 dark:text-amber-400 mt-1">{{ $pageData['skip_condition'] }}</p>
        </div>
    @endif

    {{-- Question --}}
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $pageData['question'] }}</h3>
            </div>
            
    {{-- Selected Value Display --}}
    @if($pageData['current_label'])
        <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                    </div>
                    <div>
                        <p class="text-sm text-emerald-600 dark:text-emerald-400 font-medium">Select this option in QS Survey:</p>
                        <p class="text-xl font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['current_label'] }}</p>
                    </div>
                </div>
                <button onclick="copyField('{{ addslashes($pageData['current_label']) }}', this)" 
                        class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Copy
                </button>
            </div>
                </div>
            @else
        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
            <p class="text-gray-500 dark:text-gray-400 italic">Graduation timing not set in profile</p>
        </div>
            @endif

    {{-- All Options Reference --}}
    <div class="mt-6">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">All Available Options:</h4>
        <div class="space-y-2">
            @foreach($pageData['options'] as $key => $label)
                @php
                    $isSelected = $pageData['current_value'] === $key;
                @endphp
                <div class="flex items-center p-3 rounded-lg {{ $isSelected ? 'bg-emerald-100 dark:bg-emerald-900/30 border-2 border-emerald-500' : 'bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600' }}">
                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center mr-3 {{ $isSelected ? 'border-emerald-500 bg-emerald-500' : 'border-gray-400 dark:border-gray-500' }}">
                        @if($isSelected)
                            <div class="w-2 h-2 bg-white rounded-full"></div>
                        @endif
                    </div>
                    <span class="{{ $isSelected ? 'text-emerald-800 dark:text-emerald-200 font-medium' : 'text-gray-700 dark:text-gray-300' }}">{{ $label }}</span>
                    @if($isSelected)
                        <span class="ml-auto text-xs bg-emerald-500 text-white px-2 py-1 rounded">SELECTED</span>
            @endif
        </div>
    @endforeach
        </div>
    </div>
</div>

<div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Next Step</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                After graduation timing, you'll proceed to Main Industry Selection.
            </p>
        </div>
    </div>
</div>
@endsection
