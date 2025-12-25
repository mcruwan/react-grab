@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Page 10B: Business Schools')
@section('page-description', 'Nominate business schools for academic excellence')

@section('page-content')
<div class="space-y-6">
    <!-- Intro Text -->
    <div class="text-gray-700 dark:text-gray-300 text-base leading-relaxed">
        Please identify up to <strong class="text-gray-900 dark:text-white">10 business schools</strong> that demonstrate academic excellence in your field(s) of expertise:
    </div>

        <!-- Universities List -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-4">
            <h3 class="font-medium text-gray-900 dark:text-white">
                Universities to Copy
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">{{ $pageData['universities']->count() }} available</span>
                </h3>
                @if($pageData['universities']->count() > 0)
                <button onclick="copyAllUniversities()" class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors text-sm font-medium">
                        Copy All
                    </button>
                @endif
            </div>
            
            @if($pageData['universities']->count() > 0)
                <div class="space-y-2" id="university-list">
                    @foreach($pageData['universities'] as $index => $university)
                    <div class="university-row data-field flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 hover:border-blue-400 dark:hover:border-blue-500 transition-all duration-300"
                             data-university-name="{{ $university->name }}">
                            <div class="flex items-center min-w-0 flex-1">
                                <span class="number-badge w-6 h-6 flex-shrink-0 flex items-center justify-center bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full text-xs font-bold mr-3">{{ $index + 1 }}</span>
                                <span class="copied-badge hidden w-6 h-6 flex-shrink-0 flex items-center justify-center bg-emerald-500 text-white rounded-full mr-3">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="university-name font-medium text-gray-900 dark:text-white block truncate">{{ $university->name }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $university->country }}</span>
                                </div>
                            </div>
                            <button onclick="copyUniversity(this)" 
                                    class="copy-btn flex-shrink-0 ml-2 px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-all duration-300 text-sm">
                                <span class="copy-text">Copy</span>
                                <span class="copied-text hidden">✓ Copied</span>
                            </button>
                </div>
            @endforeach
        </div>
            @else
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">No universities found in the database.</p>
            @endif
    </div>

        <!-- Progress -->
        <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm text-purple-700 dark:text-purple-300">Copied:</span>
            <span class="text-sm font-medium text-purple-700 dark:text-purple-300">
                    <span id="copied-count">0</span> / {{ $pageData['universities']->count() }}
                </span>
            </div>
            <div class="w-full bg-purple-200 dark:bg-purple-900 rounded-full h-2 mt-2">
                <div id="progress-bar" class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
    </div>

        <!-- QS Business Rankings Info -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">QS Business Rankings</h4>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    Your nominations contribute to QS Global MBA Rankings, QS Business Masters Rankings, and QS Executive MBA Rankings.
                </p>
            </div>
            </div>
        </div>
    </div>

@push('styles')
<style>
    .university-row.copied {
        background-color: #d1fae5 !important;
        border-color: #10b981 !important;
    }
    .dark .university-row.copied {
        background-color: rgba(16, 185, 129, 0.15) !important;
        border-color: #10b981 !important;
    }
    .university-row.copied .university-name { color: #047857 !important; }
    .dark .university-row.copied .university-name { color: #6ee7b7 !important; }
    .university-row.copied .copy-btn { background-color: #10b981 !important; color: white !important; }
</style>
@endpush

@push('scripts')
<script>
    const totalUniversities = {{ $pageData['universities']->count() }};
    
    function updateProgress() {
        const copied = document.querySelectorAll('#university-list .university-row.copied').length;
        document.getElementById('copied-count').textContent = copied;
        document.getElementById('progress-bar').style.width = (totalUniversities > 0 ? (copied / totalUniversities) * 100 : 0) + '%';
    }
    
    function copyUniversity(button) {
        const row = button.closest('.university-row');
        const name = row.dataset.universityName;
        
        navigator.clipboard.writeText(name).then(() => {
            row.classList.add('copied');
            row.querySelector('.number-badge')?.classList.add('hidden');
            row.querySelector('.copied-badge')?.classList.remove('hidden');
            button.querySelector('.copy-text')?.classList.add('hidden');
            button.querySelector('.copied-text')?.classList.remove('hidden');
            showToast('Copied: ' + (name.length > 40 ? name.substring(0, 40) + '...' : name));
            updateProgress();
        });
    }
    
    function copyAllUniversities() {
        const items = document.querySelectorAll('#university-list .university-row');
        const names = Array.from(items).map(el => el.dataset.universityName).join('\n');
        navigator.clipboard.writeText(names).then(() => {
            items.forEach(row => {
                row.classList.add('copied');
                row.querySelector('.number-badge')?.classList.add('hidden');
                row.querySelector('.copied-badge')?.classList.remove('hidden');
                row.querySelector('.copy-text')?.classList.add('hidden');
                row.querySelector('.copied-text')?.classList.remove('hidden');
            });
            showToast('All business schools copied!');
            updateProgress();
        });
    }
    
    document.addEventListener('DOMContentLoaded', updateProgress);
</script>
@endpush
@endsection
