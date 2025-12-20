@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Skills Assessment')
@section('page-description', 'Rate the importance of various skills for your hiring decisions')

@section('page-content')
<div class="space-y-6">
    {{-- Skills Rating Grid --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rate Skill Importance</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                1 = Not Important, 2 = Slightly Important, 3 = Moderately Important, 4 = Very Important, 5 = Extremely Important
            </p>
        </div>
        
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($pageData['skills'] as $key => $skill)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $skill }}</p>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            {{-- Rating Buttons --}}
                            <div class="flex gap-1">
                                @for($rating = 1; $rating <= 5; $rating++)
                                    <button type="button"
                                            onclick="setSkillRating('{{ $key }}', {{ $rating }}, this)"
                                            class="skill-rating-btn w-8 h-8 rounded-lg border text-sm font-medium transition-colors
                                                   {{ $rating <= 2 ? 'border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 hover:bg-red-100 dark:hover:bg-red-900/30' : '' }}
                                                   {{ $rating == 3 ? 'border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 hover:bg-yellow-100 dark:hover:bg-yellow-900/30' : '' }}
                                                   {{ $rating >= 4 ? 'border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 hover:bg-green-100 dark:hover:bg-green-900/30' : '' }}"
                                            data-skill="{{ $key }}"
                                            data-rating="{{ $rating }}">
                                        {{ $rating }}
                                    </button>
                                @endfor
                            </div>
                            {{-- Copy Button --}}
                            <button onclick="copyField('{{ addslashes($skill) }}', this)" 
                                    class="copy-btn px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Rating Scale Reference --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-3">Rating Scale Reference</h4>
        <div class="grid grid-cols-5 gap-2 text-center text-xs">
            @foreach($pageData['rating_scale'] as $value => $label)
                <div class="p-2 rounded {{ $value <= 2 ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' : '' }}
                            {{ $value == 3 ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300' : '' }}
                            {{ $value >= 4 ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : '' }}">
                    <div class="font-bold text-lg">{{ $value }}</div>
                    <div>{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Copy All Skills Button --}}
    <div class="flex justify-center">
        <button type="button" 
                onclick="copyAllSkills()"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
            </svg>
            Copy All Skill Names
        </button>
    </div>
</div>

@push('scripts')
<script>
    const skillRatings = {};

    function setSkillRating(skill, rating, button) {
        // Store the rating
        skillRatings[skill] = rating;
        
        // Update button states
        const buttons = document.querySelectorAll(`[data-skill="${skill}"]`);
        buttons.forEach(btn => {
            const btnRating = parseInt(btn.dataset.rating);
            btn.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500', 'text-white', 'ring-2', 'ring-offset-2');
            
            if (btnRating <= rating) {
                if (btnRating <= 2) {
                    btn.classList.add('bg-red-500', 'text-white');
                } else if (btnRating == 3) {
                    btn.classList.add('bg-yellow-500', 'text-white');
                } else {
                    btn.classList.add('bg-green-500', 'text-white');
                }
            }
            
            if (btnRating === rating) {
                btn.classList.add('ring-2', 'ring-offset-2');
            }
        });

        showToast(`Set "${skill}" importance to ${rating}`);
    }

    function copyAllSkills() {
        const skills = @json(array_values($pageData['skills']));
        const text = skills.join('\n');
        navigator.clipboard.writeText(text).then(() => {
            showToast(`Copied ${skills.length} skills!`);
        });
    }
</script>
@endpush
@endsection
