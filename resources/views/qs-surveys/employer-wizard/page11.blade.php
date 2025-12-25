@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Disciplines & Specializations')
@section('page-description', 'Select disciplines your company prefers to recruit from')

@section('page-content')
<div class="space-y-6">
    {{-- Additional Universities Display --}}
    @php
        $additionalUnisValue = $pageData['additional_universities']['current_value'] ?? '';
    @endphp
    @if(!empty($additionalUnisValue))
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-start justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ $pageData['additional_universities']['question'] ?? 'Additional universities listed by respondent' }}
                </label>
                <button type="button" 
                        onclick="copyField('{{ addslashes($additionalUnisValue) }}')"
                        class="flex-shrink-0 px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors text-sm">
                    Copy
                </button>
            </div>
            <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $additionalUnisValue }}</p>
        </div>
    @else
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">
                No additional universities listed by respondent.
            </p>
        </div>
    @endif

    {{-- Primary Disciplines - Only show selected --}}
    @php
        $selectedDisciplines = $pageData['disciplines']['current_value'] ?? [];
        $disciplineOptions = $pageData['disciplines']['options'] ?? [];
    @endphp
    
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Disciplines</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    {{ $pageData['disciplines']['question'] ?? 'From which of the following disciplines does your company prefer to recruit?' }}
                </p>
            </div>
            @if(!empty($selectedDisciplines))
                <button type="button" 
                        onclick="copyAllDisciplines()"
                        class="flex-shrink-0 px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors text-sm">
                    Copy All
                </button>
            @endif
        </div>
        
        @if(!empty($selectedDisciplines))
            <div class="space-y-2">
                @foreach($selectedDisciplines as $slug)
                    @php
                        $label = $disciplineOptions[$slug] ?? $slug;
                        $hasConditional = in_array($slug, ['engineering', 'performing_arts', 'art_design', 'computer_science', 'business_management']);
                    @endphp
                    <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                            @if($hasConditional)
                                <span class="text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded">Has Specializations</span>
                            @endif
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                {{ count($selectedDisciplines) }} discipline(s) selected
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">No disciplines selected.</p>
        @endif
    </div>

    {{-- Conditional: Engineering Specializations - Only show if discipline selected AND has selections --}}
    @php 
        $selectedEngineering = $pageData['engineering_specializations']['current_value'] ?? [];
        $engineeringOptions = $pageData['engineering_specializations']['options'] ?? [];
    @endphp
    @if(($pageData['engineering_specializations']['show'] ?? false) && !empty($selectedEngineering))
        <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-blue-200 dark:border-blue-800 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded">Engineering</span>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Specializations</h3>
                    </div>
                </div>
                <button type="button" 
                        onclick="copyAllSpecializations('engineering')"
                        class="flex-shrink-0 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                    Copy All
                </button>
            </div>
            
            <div class="space-y-2">
                @foreach($selectedEngineering as $slug)
                    @php $label = $engineeringOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg engineering-spec" data-label="{{ $label }}">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Conditional: Performing Arts Fields - Only show if discipline selected AND has selections --}}
    @php 
        $selectedPerformingArts = $pageData['performing_arts_fields']['current_value'] ?? [];
        $performingArtsOptions = $pageData['performing_arts_fields']['options'] ?? [];
    @endphp
    @if(($pageData['performing_arts_fields']['show'] ?? false) && !empty($selectedPerformingArts))
        <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-purple-200 dark:border-purple-800 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded">Performing Arts</span>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Fields</h3>
                    </div>
                </div>
                <button type="button" 
                        onclick="copyAllSpecializations('performing_arts')"
                        class="flex-shrink-0 px-3 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm">
                    Copy All
                </button>
            </div>
            
            <div class="space-y-2">
                @foreach($selectedPerformingArts as $slug)
                    @php $label = $performingArtsOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg performing-arts-field" data-label="{{ $label }}">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded hover:bg-purple-200 dark:hover:bg-purple-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Conditional: Art & Design Fields - Only show if discipline selected AND has selections --}}
    @php 
        $selectedArtDesign = $pageData['art_design_fields']['current_value'] ?? [];
        $artDesignOptions = $pageData['art_design_fields']['options'] ?? [];
    @endphp
    @if(($pageData['art_design_fields']['show'] ?? false) && !empty($selectedArtDesign))
        <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-pink-200 dark:border-pink-800 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs font-medium bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 rounded">Art & Design</span>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Fields</h3>
                    </div>
                </div>
                <button type="button" 
                        onclick="copyAllSpecializations('art_design')"
                        class="flex-shrink-0 px-3 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors text-sm">
                    Copy All
                </button>
            </div>
            
            <div class="space-y-2">
                @foreach($selectedArtDesign as $slug)
                    @php $label = $artDesignOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-pink-50 dark:bg-pink-900/20 border border-pink-200 dark:border-pink-800 rounded-lg art-design-field" data-label="{{ $label }}">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 rounded hover:bg-pink-200 dark:hover:bg-pink-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Conditional: Computer Science Specializations - Only show if discipline selected AND has selections --}}
    @php 
        $selectedCS = $pageData['computer_science_specializations']['current_value'] ?? [];
        $csOptions = $pageData['computer_science_specializations']['options'] ?? [];
    @endphp
    @if(($pageData['computer_science_specializations']['show'] ?? false) && !empty($selectedCS))
        <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-cyan-200 dark:border-cyan-800 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs font-medium bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300 rounded">Computer Science</span>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Specializations</h3>
                    </div>
                </div>
                <button type="button" 
                        onclick="copyAllSpecializations('computer_science')"
                        class="flex-shrink-0 px-3 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition-colors text-sm">
                    Copy All
                </button>
            </div>
            
            <div class="space-y-2">
                @foreach($selectedCS as $slug)
                    @php $label = $csOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-200 dark:border-cyan-800 rounded-lg cs-spec" data-label="{{ $label }}">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300 rounded hover:bg-cyan-200 dark:hover:bg-cyan-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Conditional: Business & Administration Fields - Only show if discipline selected AND has selections --}}
    @php 
        $selectedBusiness = $pageData['business_admin_fields']['current_value'] ?? [];
        $businessOptions = $pageData['business_admin_fields']['options'] ?? [];
    @endphp
    @if(($pageData['business_admin_fields']['show'] ?? false) && !empty($selectedBusiness))
        <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-amber-200 dark:border-amber-800 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded">Business & Administration</span>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Fields</h3>
                    </div>
                </div>
                <button type="button" 
                        onclick="copyAllSpecializations('business')"
                        class="flex-shrink-0 px-3 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors text-sm">
                    Copy All
                </button>
            </div>
            
            <div class="space-y-2">
                @foreach($selectedBusiness as $slug)
                    @php $label = $businessOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg business-field" data-label="{{ $label }}">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
                        </div>
                        <button type="button" 
                                onclick="copyField('{{ $label }}')"
                                class="px-3 py-1 text-sm bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded hover:bg-amber-200 dark:hover:bg-amber-900/50 transition-colors">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

@push('scripts')
<script>
    function copyAllDisciplines() {
        const disciplines = [];
        @foreach($selectedDisciplines as $slug)
            disciplines.push('{{ $disciplineOptions[$slug] ?? $slug }}');
        @endforeach
        
        if (disciplines.length > 0) {
            navigator.clipboard.writeText(disciplines.join('\n')).then(() => {
                showToast(`Copied ${disciplines.length} disciplines!`);
            });
        } else {
            showToast('No disciplines selected');
        }
    }
    
    function copyAllSpecializations(type) {
        const classMap = {
            'engineering': 'engineering-spec',
            'performing_arts': 'performing-arts-field',
            'art_design': 'art-design-field',
            'computer_science': 'cs-spec',
            'business': 'business-field'
        };
        
        const className = classMap[type];
        if (!className) return;
        
        const items = [];
        document.querySelectorAll(`.${className}`).forEach(el => {
            items.push(el.dataset.label);
        });
        
        if (items.length > 0) {
            navigator.clipboard.writeText(items.join('\n')).then(() => {
                showToast(`Copied ${items.length} items!`);
            });
        } else {
            showToast('No items to copy');
        }
    }
</script>
@endpush
@endsection
