@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Management, Location & Education')
@section('page-description', 'Demographics and educational background')

@section('page-content')
<div class="space-y-6">

    {{-- Conditional: Management Question (Path B roles only) --}}
    @if($pageData['show_management_question'])
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">{{ $pageData['management_question'] }}</label>
            
            @if($pageData['manages_staff_label'])
                <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg mb-3">
                    <span class="text-lg font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['manages_staff_label'] }}</span>
                    <button onclick="copyField('{{ $pageData['manages_staff_label'] }}', this)" 
                            class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors text-sm">
                        Copy
                    </button>
                </div>
            @endif
            
            <div class="space-y-2">
                @foreach(['Yes', 'No'] as $option)
                    @php $isSelected = $pageData['manages_staff_label'] === $option; @endphp
                    <div class="flex items-center p-2 rounded {{ $isSelected ? 'bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-500' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600' }}">
                        <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center mr-3 {{ $isSelected ? 'border-emerald-500 bg-emerald-500' : 'border-gray-400' }}">
                            @if($isSelected)<div class="w-2 h-2 bg-white rounded-full"></div>@endif
                        </div>
                        <span class="{{ $isSelected ? 'text-emerald-800 dark:text-emerald-200 font-medium' : 'text-gray-700 dark:text-gray-300' }}">{{ $option }}</span>
                    </div>
                @endforeach
            </div>
        </div>
                    @endif

    {{-- Location --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Location <span class="text-red-500">*</span></label>
        <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-2">{{ $pageData['location_question'] }}</p>
        
        @if($pageData['country_label'])
            <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg">
                <span class="text-lg font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['country_label'] }}</span>
                <button onclick="copyField('{{ addslashes($pageData['country_label']) }}', this)" 
                        class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors text-sm">
                    Copy
                        </button>
            </div>
                    @else
            <p class="text-gray-500 dark:text-gray-400 italic">Not set</p>
        @endif
        
        {{-- Conditional: State/Province --}}
        @if($pageData['show_state_province'] && $pageData['state_province_label'])
            <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-300 dark:border-blue-700 rounded-lg">
                <label class="block text-sm font-medium text-blue-600 dark:text-blue-400 mb-1">State/Province</label>
                <div class="flex items-center justify-between">
                    <span class="text-lg font-medium text-blue-800 dark:text-blue-200">{{ $pageData['state_province_label'] }}</span>
                    <button onclick="copyField('{{ addslashes($pageData['state_province_label']) }}', this)" 
                            class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-sm">
                        Copy
                        </button>
                </div>
            </div>
                    @endif
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Gender --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $pageData['gender_question'] }}</label>
        <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-3">{{ $pageData['gender_help'] }}</p>
        
        @if($pageData['gender_label'])
            <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg mb-3">
                <span class="text-lg font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['gender_label'] }}</span>
                <button onclick="copyField('{{ addslashes($pageData['gender_label']) }}', this)" 
                        class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors text-sm">
                    Copy
                </button>
            </div>
        @endif
        
        <div class="space-y-2">
            @foreach($pageData['gender_options'] as $key => $label)
                @php $isSelected = $pageData['gender'] === $key; @endphp
                <div class="flex items-center p-2 rounded {{ $isSelected ? 'bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-500' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600' }}">
                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center mr-3 {{ $isSelected ? 'border-emerald-500 bg-emerald-500' : 'border-gray-400' }}">
                        @if($isSelected)<div class="w-2 h-2 bg-white rounded-full"></div>@endif
                    </div>
                    <span class="{{ $isSelected ? 'text-emerald-800 dark:text-emerald-200 font-medium' : 'text-gray-700 dark:text-gray-300' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Educational Attainment --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">{{ $pageData['education_question'] }}</label>
        
        @if($pageData['highest_education_label'])
            <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg mb-3">
                <span class="text-lg font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['highest_education_label'] }}</span>
                <button onclick="copyField('{{ addslashes($pageData['highest_education_label']) }}', this)" 
                        class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors text-sm">
                    Copy
                </button>
            </div>
            @endif

        <div class="space-y-2">
            @foreach($pageData['education_options'] as $key => $label)
                @php $isSelected = $pageData['highest_education'] === $key; @endphp
                <div class="flex items-center p-2 rounded {{ $isSelected ? 'bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-500' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600' }}">
                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center mr-3 {{ $isSelected ? 'border-emerald-500 bg-emerald-500' : 'border-gray-400' }}">
                        @if($isSelected)<div class="w-2 h-2 bg-white rounded-full"></div>@endif
                    </div>
                    <span class="{{ $isSelected ? 'text-emerald-800 dark:text-emerald-200 font-medium' : 'text-gray-700 dark:text-gray-300' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Institution Graduated From --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $pageData['institution_question'] }}</label>
        <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-3">{{ $pageData['institution_help'] }}</p>
        
        @if($pageData['graduated_from_university'])
            <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-500 rounded-lg">
                <span class="text-lg font-bold text-emerald-800 dark:text-emerald-200">{{ $pageData['graduated_from_university'] }}</span>
                <button onclick="copyField('{{ addslashes($pageData['graduated_from_university']) }}', this)" 
                        class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors text-sm">
                    Copy
                </button>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Not set (skip in QS survey if no degree completed)</p>
        @endif
    </div>
</div>

<div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
    <div class="flex">
        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Education Level Impact</h4>
            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                If "Secondary" is selected, the next page (Graduation Timing) will be skipped in the QS survey.
            </p>
        </div>
    </div>
</div>
@endsection
