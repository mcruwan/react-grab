@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Skills Satisfaction by University')
@section('page-description', 'Rate satisfaction with graduate skills from your most active recruitment university')

@section('page-content')
<div class="space-y-6">
    {{-- Context Text with University Name --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <p class="text-gray-700 dark:text-gray-300">
            {{ $pageData['question'] ?? 'Rate your satisfaction level with each of the skills below based on the university you most actively recruit from:' }}
        </p>
        
        @if($pageData['selected_university'] ?? null)
            <div class="mt-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg inline-flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                    <path d="M3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
                </svg>
                <span class="font-medium text-emerald-800 dark:text-emerald-200">{{ $pageData['university_name'] }}</span>
            </div>
        @endif
    </div>

    @php
        $skills = $pageData['skills'] ?? [];
        $scale = $pageData['scale'] ?? [];
        $ratings = $pageData['ratings'] ?? [];
    @endphp

    {{-- Skills Satisfaction Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Skills Satisfaction Ratings</span>
            <button type="button" 
                    onclick="copyAllRatings()"
                    class="px-3 py-1 text-sm bg-emerald-600 text-white rounded hover:bg-emerald-700 transition-colors">
                Copy All
            </button>
        </div>
        
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700/50">
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 w-2/5">
                            Skill
                        </th>
                        @foreach($scale as $scaleKey => $scaleLabel)
                            <th class="text-center px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                {{ $scaleLabel }}
                            </th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 w-20">
                            Copy
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($skills as $skillKey => $skillLabel)
                        @php
                            $currentRating = $ratings[$skillKey] ?? null;
                            $ratingLabel = $currentRating ? ($scale[$currentRating] ?? $currentRating) : 'Not rated';
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 {{ $loop->even ? 'bg-gray-50/50 dark:bg-gray-800/50' : '' }}">
                            {{-- Skill Name --}}
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $skillLabel }}
                            </td>
                            
                            {{-- Rating Options --}}
                            @foreach($scale as $scaleKey => $scaleLabel)
                                @php $isSelected = $currentRating === $scaleKey; @endphp
                                <td class="text-center px-4 py-3">
                                    @if($isSelected)
                                        <span class="inline-flex items-center justify-center w-5 h-5 bg-emerald-500 text-white rounded-full">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center w-5 h-5 border-2 border-gray-300 dark:border-gray-600 rounded-full">
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                            
                            {{-- Copy Button --}}
                            <td class="text-center px-4 py-3">
                                <button type="button" 
                                        onclick="copyField('{{ $skillLabel }}: {{ $ratingLabel }}')"
                                        class="px-2 py-1 text-xs bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                    Copy
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Summary --}}
        <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-600">
            @php
                $ratedCount = count(array_filter($ratings, fn($r) => !empty($r)));
                $totalSkills = count($skills);
                $verySatisfiedCount = count(array_filter($ratings, fn($r) => $r === 'very_satisfied'));
                $satisfiedCount = count(array_filter($ratings, fn($r) => $r === 'satisfied'));
                $notSatisfiedCount = count(array_filter($ratings, fn($r) => $r === 'not_satisfied'));
            @endphp
            <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
                <span>{{ $ratedCount }} of {{ $totalSkills }} skills rated</span>
                <span class="text-emerald-600 dark:text-emerald-400">Very Satisfied: {{ $verySatisfiedCount }}</span>
                <span class="text-blue-600 dark:text-blue-400">Satisfied: {{ $satisfiedCount }}</span>
                <span class="text-gray-500 dark:text-gray-500">Not Satisfied: {{ $notSatisfiedCount }}</span>
            </div>
        </div>
    </div>

    {{-- Difference Note --}}
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Difference from Page 14</h4>
                <ul class="text-sm text-amber-700 dark:text-amber-300 mt-1 list-disc list-inside">
                    <li><strong>Page 14:</strong> Rates satisfaction for graduates from all universities in a country/region</li>
                    <li><strong>This page:</strong> Rates satisfaction for graduates from the single most active recruitment university</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyAllRatings() {
        const ratings = [
            @foreach($skills as $skillKey => $skillLabel)
                '{{ $skillLabel }}: {{ $scale[$ratings[$skillKey] ?? ''] ?? 'Not rated' }}',
            @endforeach
        ];
        
        navigator.clipboard.writeText(ratings.join('\n')).then(() => {
            showToast(`Copied ${ratings.length} skill satisfaction ratings!`);
        });
    }
</script>
@endpush
@endsection
