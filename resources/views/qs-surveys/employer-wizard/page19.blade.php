@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Occupation-Specific Skills Selection')
@section('page-description', 'Select skills important for your hiring needs')

@section('page-content')
<div class="space-y-6">
    {{-- Question --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
            {{ $pageData['question'] ?? 'Based on the occupations you selected, please identify the skills which you consider the most important when hiring graduates' }}
        </h3>
    </div>

    {{-- Skills Note --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-400 rounded-r-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-amber-800 dark:text-amber-200">
                {{ $pageData['note'] ?? 'The skills shown below are filtered based on your occupational category selections from the previous page. You may select multiple skills.' }}
            </p>
        </div>
    </div>

    {{-- Selected Categories Reference --}}
    @if(!empty($pageData['selected_category_labels']))
    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
        <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
            Your Selected Occupational Categories (from Page 18):
        </h4>
        <div class="flex flex-wrap gap-2">
            @foreach($pageData['selected_category_labels'] as $slug => $label)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                    {{ $label }}
                </span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Skills Selection Grid --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                Available Skills
            </h3>
            @if(!empty($pageData['selected_skills']))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                    {{ count($pageData['selected_skills']) }} skill(s) selected
                </span>
            @endif
        </div>

        @if(!empty($pageData['available_skills']))
            {{-- Copy All Button --}}
            <div class="mb-4">
                <button type="button" 
                        onclick="copyAllSkills()"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Copy All Selected Skills
                </button>
            </div>

            {{-- Skills Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-2 max-h-[500px] overflow-y-auto p-2 border border-gray-200 dark:border-gray-600 rounded-lg">
                @foreach($pageData['available_skills'] as $skillSlug => $skillName)
                    @php
                        $isSelected = in_array($skillSlug, $pageData['selected_skills'] ?? []) || in_array($skillName, $pageData['selected_skills'] ?? []);
                    @endphp
                    <div class="flex items-start p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors {{ $isSelected ? 'bg-emerald-50 dark:bg-emerald-900/20' : '' }}">
                        <div class="flex items-center h-5 mr-3">
                            @if($isSelected)
                                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <div class="w-4 h-4 border-2 border-gray-300 dark:border-gray-500 rounded"></div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="text-sm text-gray-700 dark:text-gray-300 {{ $isSelected ? 'font-medium' : '' }}">
                                {{ $skillName }}
                            </span>
                        </div>
                        <button type="button" 
                                onclick="copyToClipboard('{{ addslashes($skillName) }}')"
                                class="ml-2 p-1 text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 rounded transition-colors flex-shrink-0"
                                title="Copy">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Skills Summary --}}
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                    <span>Total available skills: {{ count($pageData['available_skills']) }}</span>
                    <span>Selected: {{ count($pageData['selected_skills'] ?? []) }}</span>
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500 dark:text-gray-400">
                    No occupational categories selected on Page 18.
                </p>
                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">
                    Please go back to Page 18 and select at least one occupational category to see relevant skills.
                </p>
            </div>
        @endif
    </div>

    {{-- Impact Note --}}
    <div class="p-4 bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-rose-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-rose-800 dark:text-rose-200">
                    Critical: Skills Impact on Next Pages
                </p>
                <p class="text-sm text-rose-700 dark:text-rose-300 mt-1">
                    The skills selected here determine which skills appear on Pages 20-21 for satisfaction ratings.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const allSkills = @json(array_values($pageData['available_skills'] ?? []));
    const selectedSkills = @json($pageData['selected_skills'] ?? []);
    
    function copyAllSkills() {
        // Copy only selected skills, or all if none selected
        const skillsToCopy = selectedSkills.length > 0 ? selectedSkills : allSkills;
        
        if (skillsToCopy.length > 0) {
            const text = skillsToCopy.join('\n');
            navigator.clipboard.writeText(text).then(() => {
                showToast(`Copied ${skillsToCopy.length} skill(s)!`);
            });
        } else {
            showToast('No skills to copy');
        }
    }
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied: ' + text);
        });
    }
</script>
@endpush
@endsection
