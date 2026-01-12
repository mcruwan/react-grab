@props(['field'])

@php
    $help = config("academic_field_help.{$field}");
    
    // Define importance colors and icons
    $importanceConfig = [
        'critical' => [
            'color' => 'text-red-600 dark:text-red-400',
            'bg' => 'bg-red-100 dark:bg-red-900/20',
            'border' => 'border-red-300 dark:border-red-700',
            'icon' => '⚠',
            'label' => 'CRITICAL'
        ],
        'high' => [
            'color' => 'text-orange-600 dark:text-orange-400',
            'bg' => 'bg-orange-100 dark:bg-orange-900/20',
            'border' => 'border-orange-300 dark:border-orange-700',
            'icon' => '●',
            'label' => 'HIGH'
        ],
        'medium' => [
            'color' => 'text-blue-600 dark:text-blue-400',
            'bg' => 'bg-blue-100 dark:bg-blue-900/20',
            'border' => 'border-blue-300 dark:border-blue-700',
            'icon' => '●',
            'label' => 'MEDIUM'
        ],
        'low' => [
            'color' => 'text-gray-600 dark:text-gray-400',
            'bg' => 'bg-gray-100 dark:bg-gray-700',
            'border' => 'border-gray-300 dark:border-gray-600',
            'icon' => '○',
            'label' => 'LOW'
        ],
    ];
    
    $config = $help ? $importanceConfig[$help['importance']] : null;
@endphp

@if($help && $config)
<div class="inline-flex items-center ml-1.5 group relative">
    <!-- Info icon with importance indicator -->
    <button type="button" 
        class="inline-flex items-center justify-center w-5 h-5 rounded-full {{ $config['bg'] }} {{ $config['color'] }} hover:scale-110 transition-transform cursor-help"
        tabindex="-1">
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
        </svg>
    </button>
    
    <!-- Tooltip popup on hover -->
    <div class="invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all duration-200 absolute z-50 left-0 top-full mt-2 w-80 {{ $config['bg'] }} {{ $config['border'] }} border-2 rounded-lg shadow-xl p-4">
        <!-- Arrow pointer -->
        <div class="absolute -top-2 left-3 w-4 h-4 {{ $config['bg'] }} {{ $config['border'] }} border-t-2 border-l-2 transform rotate-45"></div>
        
        <!-- Content -->
        <div class="relative space-y-2.5">
            <!-- Header with importance badge -->
            <div class="flex items-start justify-between gap-2 pb-2 border-b {{ $config['border'] }}">
                <h4 class="font-bold text-sm text-gray-900 dark:text-white flex-1">
                    {{ $help['title'] }}
                </h4>
                <span class="text-xs font-bold px-2 py-0.5 rounded {{ $config['bg'] }} {{ $config['color'] }} whitespace-nowrap">
                    {{ $config['icon'] }} {{ $config['label'] }}
                </span>
            </div>
            
            @if($help['qs_page'])
            <div class="text-xs font-medium text-gray-600 dark:text-gray-300">
                📋 QS Survey Page {{ $help['qs_page'] }}
            </div>
            @endif
            
            <!-- Description -->
            <div class="text-sm text-gray-700 dark:text-gray-300">
                {{ $help['description'] }}
            </div>
            
            <!-- QS Impact -->
            <div class="text-sm {{ $config['color'] }} font-medium bg-white dark:bg-gray-800 rounded px-2 py-1.5">
                <div class="font-bold text-xs mb-0.5">QS RANKING IMPACT:</div>
                {{ $help['qs_impact'] }}
            </div>
            
            <!-- Best Practice Tip -->
            <div class="text-sm text-green-700 dark:text-green-400 bg-green-50 dark:bg-green-900/20 rounded px-2 py-1.5">
                <div class="font-bold text-xs mb-0.5">💡 TIP:</div>
                {{ $help['tip'] }}
            </div>
        </div>
    </div>
</div>
@endif

























