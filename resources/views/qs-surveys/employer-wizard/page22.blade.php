@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'Contact Preferences & Consent')
@section('page-description', 'Choose how you would like QS to contact you')

@section('page-content')
<div class="space-y-6">
    {{-- Introduction --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
            {{ $pageData['question'] ?? 'Would you like QS to contact you about any of the following?' }}
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $pageData['description'] ?? 'Select all that apply. You can unsubscribe at any time.' }}
        </p>
    </div>

    {{-- Contact Preferences --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                Contact Preferences
            </h3>
            @php
                $selectedCount = count($pageData['selected'] ?? []);
            @endphp
            @if($selectedCount > 0)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                    {{ $selectedCount }} preference(s) selected
                </span>
            @endif
        </div>

        <div class="space-y-3">
            @foreach($pageData['options'] as $key => $label)
                @php
                    $isSelected = in_array($key, $pageData['selected'] ?? []);
                @endphp
                <div class="flex items-start p-4 rounded-lg border transition-colors
                    {{ $isSelected 
                        ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-300 dark:border-emerald-700' 
                        : 'bg-gray-50 dark:bg-gray-700/50 border-gray-200 dark:border-gray-600' }}">
                    <div class="flex items-center h-5 mr-3">
                        @if($isSelected)
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        @else
                            <div class="w-5 h-5 border-2 border-gray-300 dark:border-gray-500 rounded"></div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <span class="text-sm text-gray-700 dark:text-gray-300 {{ $isSelected ? 'font-medium' : '' }}">
                            {{ $label }}
                        </span>
                    </div>
                    <button type="button" 
                            onclick="copyToClipboard('{{ addslashes($label) }}')"
                            class="ml-2 p-1 text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 rounded transition-colors"
                            title="Copy">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>

        @if($selectedCount > 0)
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="button" 
                        onclick="copyAllPreferences()"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Copy All Selected
                </button>
            </div>
        @endif
    </div>

    {{-- Privacy Note --}}
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-blue-800 dark:text-blue-200">
                    Privacy Notice
                </p>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                    Your information will be handled in accordance with QS's privacy policy. You can update your preferences at any time.
                </p>
            </div>
        </div>
    </div>

    {{-- Almost Done Note --}}
    <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">
                    Almost Done!
                </p>
                <p class="text-sm text-emerald-700 dark:text-emerald-300 mt-1">
                    This is the second to last page. Click "Next" to view your survey summary and complete the survey.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const selectedPreferences = @json($pageData['selected'] ?? []);
    const preferenceLabels = @json($pageData['options'] ?? []);
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied: ' + text);
        });
    }
    
    function copyAllPreferences() {
        const selected = selectedPreferences.map(key => preferenceLabels[key] || key);
        if (selected.length > 0) {
            const text = selected.join('\n');
            navigator.clipboard.writeText(text).then(() => {
                showToast(`Copied ${selected.length} preference(s)!`);
            });
        } else {
            showToast('No preferences selected');
        }
    }
</script>
@endpush
@endsection

