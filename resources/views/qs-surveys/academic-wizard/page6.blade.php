@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Influence Factors')
@section('page-description', 'Rate factors that influenced your university nominations')

@section('page-content')
<div class="space-y-6">
    <!-- Introduction Text -->
    <div class="text-gray-700 dark:text-gray-300">
        For universities you have nominated in <strong class="text-gray-900 dark:text-white">{{ $pageData['country'] ?? 'your country' }}</strong>, please mention to what extent the following factors influenced your decision:
                    </div>
    
    <div class="text-sm text-gray-600 dark:text-gray-400 italic">
        Where 1 means <em>No Influence</em>, and 5 means <em>Strong Influence</em>.
    </div>

    <!-- Disclaimer -->
    <div class="text-sm text-red-700 dark:text-red-400 font-semibold">
        This question will not be considered in rankings analysis.
    </div>

    <!-- Rating Factors -->
    <div class="space-y-1">
            @foreach($pageData['factors'] as $key => $factor)
            @php
                // Random 4 or 5 stars for demonstration
                $randomRating = rand(4, 5);
            @endphp
            <div class="flex items-center justify-between px-4 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700 transition-colors">
                <div class="text-gray-700 dark:text-gray-300 flex-1">
                    {{ $factor }}
                </div>
                
                <div class="flex items-center gap-1 ml-8">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" 
                                class="star-rating text-3xl transition-all duration-200 focus:outline-none hover:scale-110 {{ $i <= $randomRating ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}"
                                data-factor="{{ $key }}"
                                data-rating="{{ $i }}"
                                onclick="setRating(this, '{{ $key }}', {{ $i }})">
                            ★
                        </button>
                    @endfor
    </div>

                @if($key === 'other')
                    <div class="ml-4">
                        <input type="text" 
                               class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               placeholder="Specify other factor..."
                               style="min-width: 200px;">
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
    const ratings = {};

    function setRating(element, factor, rating) {
        // Find all stars for this factor
        const factorRow = element.closest('.flex');
        const stars = factorRow.querySelectorAll('.star-rating[data-factor="' + factor + '"]');
        
        // Update visual state
        stars.forEach((star, index) => {
            const starRating = parseInt(star.getAttribute('data-rating'));
            if (starRating <= rating) {
                star.classList.remove('text-gray-300', 'dark:text-gray-600');
                star.classList.add('text-yellow-400');
            } else {
                star.classList.remove('text-yellow-400');
                star.classList.add('text-gray-300', 'dark:text-gray-600');
            }
        });
        
        // Store rating
        ratings[factor] = rating;
        console.log('Rating updated:', factor, rating);
    }
</script>
@endsection
