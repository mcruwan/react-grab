@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Survey Completion')
@section('page-description', 'Review your survey responses')

@section('page-content')
<div class="space-y-6">
    {{-- Completion Message --}}
    <div class="p-6 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg text-center">
        <svg class="w-16 h-16 mx-auto text-emerald-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <h3 class="text-xl font-bold text-emerald-800 dark:text-emerald-200 mb-2">
            {{ $pageData['completion_message'] ?? 'Thank you for completing the QS Global Employer Survey!' }}
        </h3>
        <p class="text-emerald-700 dark:text-emerald-300">
            Your responses have been recorded and will help universities understand what employers value when hiring graduates.
        </p>
    </div>

    {{-- Survey Summary --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b border-gray-200 dark:border-gray-600 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Survey Summary</h3>
            <button type="button" 
                    onclick="copySummary()"
                    class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs rounded-lg hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Copy Summary
            </button>
        </div>
        
        <div class="p-4 space-y-3">
            {{-- Basic Info --}}
            <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                <span class="text-sm text-gray-600 dark:text-gray-400">Contact</span>
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['contact_name'] ?? 'N/A' }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                <span class="text-sm text-gray-600 dark:text-gray-400">Company</span>
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['company'] ?? 'N/A' }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                <span class="text-sm text-gray-600 dark:text-gray-400">Country</span>
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['country'] ?? 'N/A' }}</span>
            </div>

            {{-- Counts --}}
            @if(($pageData['summary']['domestic_universities_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Domestic Universities Nominated</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['domestic_universities_count'] }}</span>
                </div>
            @endif
            
            @if(($pageData['summary']['international_universities_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">International Universities Nominated</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['international_universities_count'] }}</span>
                </div>
            @endif
            
            @if(($pageData['summary']['disciplines_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Disciplines Selected</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['disciplines_count'] }}</span>
                </div>
            @endif
            
            @if(($pageData['summary']['hiring_functions_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Hiring Functions Selected</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['hiring_functions_count'] }}</span>
                </div>
            @endif
            
            @if(($pageData['summary']['occupational_categories_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Occupational Categories Selected</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['occupational_categories_count'] }}</span>
                </div>
            @endif
            
            @if(($pageData['summary']['occupation_skills_count'] ?? 0) > 0)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Skills Rated</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $pageData['summary']['occupation_skills_count'] }}</span>
                </div>
            @endif

            {{-- Primary University --}}
            @if(!empty($pageData['summary']['primary_recruitment_university']))
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Primary Recruitment University</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['primary_recruitment_university'] }}</span>
                </div>
            @endif

            {{-- International Experience --}}
            <div class="flex justify-between items-center py-2">
                <span class="text-sm text-gray-600 dark:text-gray-400">Values International Experience</span>
                <span class="text-sm font-medium {{ ($pageData['summary']['values_international_experience'] ?? null) === true ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-900 dark:text-white' }}">
                    @if(($pageData['summary']['values_international_experience'] ?? null) === true)
                        Yes
                    @elseif(($pageData['summary']['values_international_experience'] ?? null) === false)
                        No
                    @else
                        Not specified
                    @endif
                </span>
            </div>
        </div>
    </div>

    {{-- Benchmark Report Note --}}
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-purple-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm2 10a1 1 0 10-2 0v3a1 1 0 102 0v-3zm2-3a1 1 0 011 1v5a1 1 0 11-2 0v-5a1 1 0 011-1zm4-1a1 1 0 10-2 0v7a1 1 0 102 0V8z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-purple-800 dark:text-purple-200">
                    Benchmark Report
                </p>
                <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                    {{ $pageData['benchmark_note'] ?? 'Based on your selections, you will receive a personalized benchmark report comparing your organization\'s hiring practices with industry peers.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Thank You Note --}}
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Thank You!</h4>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                    Your participation helps QS and universities around the world better understand employer needs and improve graduate employability.
                </p>
            </div>
        </div>
    </div>

    {{-- Final Page Indicator --}}
    <div class="text-center py-4">
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            This is the final page of the survey
        </span>
    </div>
</div>

@push('scripts')
<script>
    const summaryData = @json($pageData['summary'] ?? []);
    
    function copySummary() {
        const lines = [];
        
        if (summaryData.contact_name) lines.push(`Contact: ${summaryData.contact_name}`);
        if (summaryData.company) lines.push(`Company: ${summaryData.company}`);
        if (summaryData.country) lines.push(`Country: ${summaryData.country}`);
        if (summaryData.domestic_universities_count > 0) lines.push(`Domestic Universities: ${summaryData.domestic_universities_count}`);
        if (summaryData.international_universities_count > 0) lines.push(`International Universities: ${summaryData.international_universities_count}`);
        if (summaryData.disciplines_count > 0) lines.push(`Disciplines: ${summaryData.disciplines_count}`);
        if (summaryData.hiring_functions_count > 0) lines.push(`Hiring Functions: ${summaryData.hiring_functions_count}`);
        if (summaryData.occupational_categories_count > 0) lines.push(`Occupational Categories: ${summaryData.occupational_categories_count}`);
        if (summaryData.occupation_skills_count > 0) lines.push(`Skills Rated: ${summaryData.occupation_skills_count}`);
        if (summaryData.primary_recruitment_university) lines.push(`Primary University: ${summaryData.primary_recruitment_university}`);
        
        const intlExp = summaryData.values_international_experience;
        lines.push(`Values Intl Experience: ${intlExp === true ? 'Yes' : (intlExp === false ? 'No' : 'Not specified')}`);
        
        const text = lines.join('\n');
        navigator.clipboard.writeText(text).then(() => {
            showToast('Summary copied!');
        });
    }
</script>
@endpush
@endsection

