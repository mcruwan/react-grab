@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Education Level Focus')
@section('page-description', 'Tell us about your education level focus')

@section('page-content')
<div class="space-y-6">
    <!-- Question Text -->
    <div class="text-gray-700 dark:text-gray-300 text-base leading-relaxed">
        In your role as <strong class="text-gray-900 dark:text-white">{{ $pageData['job_classification'] }}</strong>, what level of education are you primarily focused on?
    </div>

    <!-- Selected Value Display with Copy Button -->
    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg border-2 border-gray-300 dark:border-gray-600 p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Your Education Level Focus:</div>
                <div class="text-lg font-semibold text-gray-900 dark:text-white" id="educationLevelValue">
                    {{ $pageData['current_label'] ?? 'Not specified' }}
                </div>
            </div>
            <button type="button"
                    onclick="copyToClipboard('{{ $pageData['current_label'] ?? 'Not specified' }}', 'Education Level')"
                    class="ml-4 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Copy
            </button>
        </div>
    </div>

    <!-- All Available Options (For Reference) -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 p-6">
        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-4">All Available Options:</h4>
        <div class="grid grid-cols-2 gap-3">
            @foreach($pageData['options'] as $key => $label)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg {{ $pageData['current_value'] === $key ? 'ring-2 ring-blue-500 bg-blue-50 dark:bg-blue-900/20' : '' }}">
                        @if($pageData['current_value'] === $key)
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    <span class="text-sm text-gray-700 dark:text-gray-300 {{ $pageData['current_value'] === $key ? 'font-semibold' : '' }}">
                        {{ $label }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Important Note -->
    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div class="text-sm text-amber-700 dark:text-amber-300">
                <strong>Note:</strong> This information is from your academic profile. Use the copy button above to paste this value when filling out the QS Survey.
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text, fieldName) {
        navigator.clipboard.writeText(text).then(function() {
            // Show success feedback
            const button = event.currentTarget;
            const originalContent = button.innerHTML;
            
            button.innerHTML = `
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Copied!
            `;
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-green-600');
            
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.classList.remove('bg-green-600');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }, 2000);
        }).catch(function(err) {
            console.error('Failed to copy:', err);
            alert('Failed to copy. Please copy manually: ' + text);
        });
    }
</script>
@endsection
