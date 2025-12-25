@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Most Active Recruitment University')
@section('page-description', 'Select the university you recruit most actively from')

@section('page-content')
<div class="space-y-6">
    {{-- Question --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <label class="block text-base font-medium text-gray-900 dark:text-white italic mb-4">
            {{ $pageData['question'] ?? 'Please select the university which you recruit most actively from:' }}
        </label>
        
        {{-- Help Text --}}
        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 mb-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ $pageData['help_text'] ?? 'Typing in the box should return a number of matching institutions - click on the one you are looking for to define your choice. Try and choose a unique part of the name for best results. If no match is found, hit [Enter] to add your institution.' }}
            </p>
        </div>
        
        {{-- Selected University Display --}}
        @php
            $selectedUniversity = $pageData['selected_university'] ?? null;
        @endphp
        
        @if($selectedUniversity)
            <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg mb-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Selected University</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $selectedUniversity->name }}</p>
                            @if($selectedUniversity->country)
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $selectedUniversity->country }}</p>
                            @endif
                        </div>
                    </div>
                    <button type="button" 
                            onclick="copyField('{{ $selectedUniversity->name }}')"
                            class="px-4 py-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        Copy
                    </button>
                </div>
            </div>
        @else
            <div class="p-4 bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-lg">
                <p class="text-gray-500 dark:text-gray-400 italic">No university selected yet.</p>
            </div>
        @endif
    </div>

    {{-- Info about this field --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">About This Selection</h4>
                <ul class="text-sm text-amber-700 dark:text-amber-300 mt-1 list-disc list-inside space-y-1">
                    <li>This is the university the employer recruits from most actively</li>
                    <li>Only ONE university can be selected</li>
                    <li>This selection is used for skills satisfaction rating on the next page</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
