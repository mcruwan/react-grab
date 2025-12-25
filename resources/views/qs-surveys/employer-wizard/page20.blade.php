@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Skills Satisfaction by Country')
@section('page-description', 'Rate your satisfaction with graduate skills')

@section('page-content')
<div class="space-y-6">
    {{-- Context Text --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
            {!! $pageData['context_text'] ?? 'Please rate your satisfaction level with each of the skills below:' !!}
        </p>
    </div>

    {{-- Conditional Note --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-400 rounded-r-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-amber-800 dark:text-amber-200">
                <strong>Conditional Page:</strong> The skills shown below are filtered based on your selections from Page 19.
            </p>
        </div>
    </div>

    {{-- Skills Satisfaction Matrix --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b border-gray-200 dark:border-gray-600 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                Skills Satisfaction Rating - {{ $pageData['country_name'] ?? 'Country' }}
            </h3>
            <button type="button" 
                    onclick="copyAllRatings()"
                    class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs rounded-lg hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Copy All
            </button>
        </div>
        
        @if(!empty($pageData['skills']))
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 w-2/5">
                                Skill
                            </th>
                            @foreach($pageData['satisfaction_scale'] as $key => $label)
                                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    {{ $label }}
                                </th>
                            @endforeach
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200 w-16">
                                Copy
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                        @foreach($pageData['skills'] as $skill)
                            @php
                                $currentRating = $pageData['skills_ratings'][$skill] ?? null;
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 {{ $loop->even ? 'bg-gray-50/50 dark:bg-gray-800/50' : '' }}">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $skill }}
                                </td>
                                @foreach($pageData['satisfaction_scale'] as $key => $label)
                                    <td class="px-4 py-3 text-center">
                                        @if($currentRating === $key)
                                            <div class="inline-flex items-center justify-center w-6 h-6 rounded-full 
                                                {{ $key === 'not_satisfied' ? 'bg-red-100 dark:bg-red-900/30' : '' }}
                                                {{ $key === 'satisfied' ? 'bg-yellow-100 dark:bg-yellow-900/30' : '' }}
                                                {{ $key === 'very_satisfied' ? 'bg-emerald-100 dark:bg-emerald-900/30' : '' }}">
                                                <svg class="w-4 h-4 
                                                    {{ $key === 'not_satisfied' ? 'text-red-600 dark:text-red-400' : '' }}
                                                    {{ $key === 'satisfied' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                                                    {{ $key === 'very_satisfied' ? 'text-emerald-600 dark:text-emerald-400' : '' }}" 
                                                    fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        @else
                                            <div class="w-4 h-4 mx-auto rounded-full border-2 border-gray-300 dark:border-gray-500"></div>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-4 py-3 text-center">
                                    <button type="button" 
                                            onclick="copySkillRating('{{ addslashes($skill) }}', '{{ $pageData['satisfaction_scale'][$currentRating] ?? 'Not rated' }}')"
                                            class="p-1.5 text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 rounded transition-colors"
                                            title="Copy">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Summary --}}
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                @php
                    $ratings = $pageData['skills_ratings'] ?? [];
                    $notSatisfiedCount = count(array_filter($ratings, fn($r) => $r === 'not_satisfied'));
                    $satisfiedCount = count(array_filter($ratings, fn($r) => $r === 'satisfied'));
                    $verySatisfiedCount = count(array_filter($ratings, fn($r) => $r === 'very_satisfied'));
                @endphp
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">
                        Total skills rated: {{ count($pageData['skills']) }}
                    </span>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center text-red-600 dark:text-red-400">
                            <span class="w-3 h-3 rounded-full bg-red-100 dark:bg-red-900/30 mr-1"></span>
                            Not satisfied: {{ $notSatisfiedCount }}
                        </span>
                        <span class="inline-flex items-center text-yellow-600 dark:text-yellow-400">
                            <span class="w-3 h-3 rounded-full bg-yellow-100 dark:bg-yellow-900/30 mr-1"></span>
                            Satisfied: {{ $satisfiedCount }}
                        </span>
                        <span class="inline-flex items-center text-emerald-600 dark:text-emerald-400">
                            <span class="w-3 h-3 rounded-full bg-emerald-100 dark:bg-emerald-900/30 mr-1"></span>
                            Very satisfied: {{ $verySatisfiedCount }}
                        </span>
                    </div>
                </div>
            </div>
        @else
            <div class="p-8 text-center">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500 dark:text-gray-400">
                    No skills selected on Page 19.
                </p>
                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">
                    Please go back to Page 19 and select skills to rate.
                </p>
            </div>
        @endif
    </div>

    {{-- Info Note --}}
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm text-blue-700 dark:text-blue-300">
                    This page evaluates satisfaction with graduates from <strong>{{ $pageData['country_name'] ?? 'your country' }}</strong>.
                    The next page will evaluate satisfaction at the university level.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const skillsData = @json($pageData['skills_ratings'] ?? []);
    const scaleLabels = @json($pageData['satisfaction_scale'] ?? []);
    
    function copySkillRating(skill, rating) {
        const text = `${skill}: ${rating}`;
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied: ' + text);
        });
    }
    
    function copyAllRatings() {
        const lines = [];
        for (const [skill, ratingKey] of Object.entries(skillsData)) {
            const ratingLabel = scaleLabels[ratingKey] || ratingKey;
            lines.push(`${skill}: ${ratingLabel}`);
        }
        
        if (lines.length > 0) {
            const text = lines.join('\n');
            navigator.clipboard.writeText(text).then(() => {
                showToast(`Copied ${lines.length} skill ratings!`);
            });
        } else {
            showToast('No ratings to copy');
        }
    }
</script>
@endpush
@endsection
