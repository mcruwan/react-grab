@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Page 10A: Social Engagement')
@section('page-description', 'Your university social engagement ratings')

@section('page-content')
<div class="space-y-6">
    <!-- Intro Text -->
    <div class="text-gray-700 dark:text-gray-300 text-base leading-relaxed">
        Please indicate to what extent you agree with the following statements about your university:
    </div>

    <!-- Skip Note -->
    <div class="text-sm text-red-700 dark:text-red-400 italic">
        Please skip this question if you would prefer not to comment
    </div>

    <!-- Likert Scale Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left w-1/2"></th>
                    @foreach($pageData['scale'] as $label)
                        <th class="text-center px-2 py-2 text-xs text-gray-500 dark:text-gray-400 font-normal" style="min-width: 70px;">
                            {{ $label }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($pageData['statements'] as $key => $statement)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="py-4 pr-4 text-sm text-gray-700 dark:text-gray-300">
                            {{ $statement['text'] }}
                        </td>
                        @for($i = 1; $i <= 5; $i++)
                            <td class="text-center py-4">
                                @if($statement['value'] === $i)
                                    {{-- Selected value - prominent green checkmark --}}
                                    <div class="w-8 h-8 mx-auto rounded-full bg-emerald-500 flex items-center justify-center shadow-lg ring-4 ring-emerald-200 dark:ring-emerald-900">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                @else
                                    {{-- Unselected - show empty circle --}}
                                    <div class="w-5 h-5 mx-auto rounded-full border-2 border-gray-300 dark:border-gray-600"></div>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Purpose</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    These responses contribute to <strong>QS Sustainability Rankings (5% weight)</strong>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
