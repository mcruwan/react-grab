@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Hiring Functions')
@section('page-description', 'Functions you are engaged in hiring decisions')

@section('page-content')
<div class="space-y-6">
    {{-- Hiring Functions Section --}}
    @php
        $selectedFunctions = $pageData['hiring_functions']['current_value'] ?? [];
        $functionOptions = $pageData['hiring_functions']['options'] ?? [];
    @endphp
    
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Selected Hiring Functions</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    {{ $pageData['hiring_functions']['question'] ?? 'Please specify the functions which you are engaged in hiring decisions:' }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1 italic">
                    {{ $pageData['hiring_functions']['help_text'] ?? 'Select all that apply' }}
                </p>
            </div>
            @if(!empty($selectedFunctions))
                <button type="button" 
                        onclick="copyAllFunctions()"
                        class="flex-shrink-0 px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors text-sm">
                    Copy All
                </button>
            @endif
        </div>
        
        @if(!empty($selectedFunctions))
            <div class="space-y-2">
                @foreach($selectedFunctions as $slug)
                    @php $label = $functionOptions[$slug] ?? $slug; @endphp
                    <div class="flex items-center justify-between p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $label }}</span>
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
                {{ count($selectedFunctions) }} function(s) selected
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">No hiring functions selected.</p>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function copyAllFunctions() {
        const functions = [];
        @foreach($selectedFunctions as $slug)
            functions.push('{{ $functionOptions[$slug] ?? $slug }}');
        @endforeach
        
        if (functions.length > 0) {
            navigator.clipboard.writeText(functions.join('\n')).then(() => {
                showToast(`Copied ${functions.length} functions!`);
            });
        } else {
            showToast('No functions selected');
        }
    }
</script>
@endpush
@endsection
