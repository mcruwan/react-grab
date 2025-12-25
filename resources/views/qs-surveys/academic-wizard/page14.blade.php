@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Page 14: Final Thank You')
@section('page-description', 'Survey Complete')

@section('page-content')
<div class="space-y-6">
    <!-- Completion Icon & Message -->
    <div class="text-center py-8">
        <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Thank You!</h2>
        <p class="text-gray-600 dark:text-gray-400 max-w-lg mx-auto">
            Thank you for taking the time to complete the QS Global Academic Survey.
        </p>
        <p class="text-gray-600 dark:text-gray-400 max-w-lg mx-auto mt-4">
            Your responses will contribute to the QS World University Rankings, QS Sustainability Rankings and other analytical outputs that we publish throughout the year.
        </p>
    </div>

    <!-- Contribution Info -->
    <div class="p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-800 dark:border-red-600 rounded-r-lg">
        <p class="text-sm text-gray-700 dark:text-gray-300">
            <strong class="text-red-800 dark:text-red-400">Your Contribution:</strong> Academic Reputation surveys account for <strong>30%</strong> of the QS World University Rankings methodology.
        </p>
    </div>

    <!-- Summary Card -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-4">Survey Summary</h4>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Academic:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['academic_name'] ?? 'N/A' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Institution:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['institution'] ?? 'Not specified' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Broad Categories:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['broad_categories_count'] ?? 0 }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Specific Subjects:</dt>
                <dd class="font-medium text-gray-900 dark:text-white">{{ $pageData['summary']['specific_subjects_count'] ?? 0 }}</dd>
            </div>
        </dl>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-3 pt-4">
        <a href="{{ route('academics.show', ['academic' => $academic ?? 0]) }}" 
           class="flex-1 px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-center font-medium">
            Back to Academic Profile
        </a>
        <button type="button" 
                onclick="markAsComplete()"
                class="flex-1 px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-center font-medium">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Mark as Complete
        </button>
    </div>

    <!-- Page Indicator -->
    <div class="text-center text-sm text-gray-500 dark:text-gray-400 pt-4 border-t border-gray-200 dark:border-gray-700">
        Survey Complete • Page 14 of 14
    </div>
</div>

@push('scripts')
<script>
    function markAsComplete() {
        if (!confirm('Are you sure you want to mark this survey as complete?')) {
            return;
        }
        
        fetch('{{ route("qs-surveys.academic.complete", $academic ?? 0) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Survey marked as complete!');
                setTimeout(() => {
                    window.location.href = '{{ route("academics.show", ["academic" => $academic ?? 0]) }}';
                }, 1000);
            } else {
                showToast(data.message || 'Error marking survey as complete');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error marking survey as complete');
        });
    }
</script>
@endpush
@endsection
