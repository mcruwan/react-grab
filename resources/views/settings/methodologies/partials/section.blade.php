@php
    $title = $section['_title'] ?? ucwords(str_replace('_', ' ', $sectionKey));
    $description = $section['_description'] ?? null;
@endphp

<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $title }}</h2>
        @if($description)
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ $description }}</p>
        @endif
    </div>

    <div class="p-6">
        @switch($sectionKey)
            @case('overview')
                @include('settings.methodologies.partials.overview', ['data' => $section])
                @break
            
            @case('lenses')
                @include('settings.methodologies.partials.lenses', ['data' => $section])
                @break
            
            @case('indicators')
                @include('settings.methodologies.partials.indicators', ['data' => $section])
                @break
            
            @case('surveys')
                @include('settings.methodologies.partials.surveys', ['data' => $section])
                @break
            
            @case('qs_hub')
                @include('settings.methodologies.partials.qs-hub', ['data' => $section])
                @break
            
            @case('calculation_methodology')
                @include('settings.methodologies.partials.calculation', ['data' => $section])
                @break
            
            @case('strategic_insights')
                @include('settings.methodologies.partials.insights', ['data' => $section])
                @break
            
            @default
                @include('settings.methodologies.partials.generic', ['data' => $section])
        @endswitch
    </div>
</div>

