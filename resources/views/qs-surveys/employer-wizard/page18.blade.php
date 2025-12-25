@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Occupational Categories Selection')
@section('page-description', 'Select occupational categories relevant to your recruitment')

@section('page-content')
<div class="space-y-6">
    {{-- Intro Section --}}
    <div class="p-5 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 rounded-r-lg">
        <p class="text-gray-700 dark:text-gray-300">
            {{ $pageData['intro_text'] ?? "In this final section, you are invited to share which roles matter most to your company and how they connect to skills demands." }}
            <strong class="text-blue-600 dark:text-blue-400">exclusive access to a benchmark report</strong>,
            allowing you to compare your results with those of peers across your industry.
        </p>
    </div>

    @php
        $categories = $pageData['categories'] ?? [];
        $selectedCategories = $pageData['selected_categories'] ?? [];
    @endphp

    {{-- Occupational Categories --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <div>
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ $pageData['question'] ?? 'From the list below, please select all the occupational categories relevant to your recruitment:' }}
                </h3>
                @if(!empty($selectedCategories))
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">
                        {{ count($selectedCategories) }} category(ies) selected
                    </p>
                @endif
            </div>
            @if(!empty($selectedCategories))
                <button type="button" 
                        onclick="copyAllCategories()"
                        class="px-3 py-1 text-sm bg-emerald-600 text-white rounded hover:bg-emerald-700 transition-colors">
                    Copy All
                </button>
            @endif
        </div>
        
        @if(!empty($selectedCategories))
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach($selectedCategories as $slug)
                        @php $label = $categories[$slug] ?? $slug; @endphp
                        <div class="flex items-center justify-between p-2 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $label }}</span>
                            </div>
                            <button type="button" 
                                    onclick="copyField('{{ $label }}')"
                                    class="px-2 py-1 text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors flex-shrink-0">
                                Copy
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="p-6">
                <p class="text-gray-500 dark:text-gray-400 italic">No occupational categories selected.</p>
            </div>
        @endif
    </div>

    {{-- Conditional Logic Note --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Critical Conditional Logic</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    The selections made here determine which skills appear on Page 19. Different occupations result in different skill lists being displayed.
                </p>
            </div>
        </div>
    </div>

    {{-- Benchmark Report Note --}}
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-purple-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200">Benchmark Report Incentive</h4>
                <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                    Users who complete this section receive exclusive access to a benchmark report comparing their results with industry peers.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyAllCategories() {
        const categories = [];
        @foreach($selectedCategories as $slug)
            categories.push('{{ $categories[$slug] ?? $slug }}');
        @endforeach
        
        if (categories.length > 0) {
            navigator.clipboard.writeText(categories.join('\n')).then(() => {
                showToast(`Copied ${categories.length} occupational categories!`);
            });
        } else {
            showToast('No categories to copy');
        }
    }
</script>
@endpush
@endsection
