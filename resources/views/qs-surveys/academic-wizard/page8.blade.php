@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Subject Voting #2')
@section('page-description', 'Nominate universities for your second specific subject')

@section('page-content')
<div class="space-y-6">
    @if($pageData['has_subject'] ?? false)
    <!-- Page Title - Matches QS Survey -->
    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
        <h3 class="font-bold text-lg text-indigo-800 dark:text-indigo-200">
            Institutional Strength in {{ $pageData['subject_label'] }}
        </h3>
    </div>

    <!-- QS Survey Prompt -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200 dark:border-amber-800">
        <h4 class="font-medium text-amber-800 dark:text-amber-200 mb-2">
            Leading Institutions - {{ $pageData['subject_label'] }}
        </h4>
        <p class="text-sm text-amber-700 dark:text-amber-300">
            {{ $pageData['instructions'] }}
        </p>
    </div>

    <!-- University List (Single list of 10) -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-medium text-gray-900 dark:text-white">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Universities to Copy
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">{{ $pageData['universities']->count() }} available</span>
            </h3>
            @if($pageData['universities']->count() > 0)
                <button onclick="copyAllUniversities()" class="px-3 py-1.5 bg-indigo-200 dark:bg-indigo-800 text-indigo-800 dark:text-indigo-200 rounded hover:bg-indigo-300 dark:hover:bg-indigo-700 transition-colors text-sm font-medium">
                    Copy All
                </button>
            @endif
        </div>
        
        @if($pageData['universities']->count() > 0)
            <div class="space-y-2" id="university-list">
                @foreach($pageData['universities'] as $index => $university)
                    <div class="university-row data-field flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 hover:border-indigo-400 dark:hover:border-indigo-500 transition-all duration-300"
                         data-university-name="{{ $university->name }}">
                        <div class="flex items-center min-w-0 flex-1">
                            <span class="number-badge w-6 h-6 flex-shrink-0 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-bold mr-3">{{ $index + 1 }}</span>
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
                                class="copy-btn flex-shrink-0 ml-2 px-3 py-1.5 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded hover:bg-indigo-200 dark:hover:bg-indigo-900/50 transition-all duration-300 text-sm">
                            <span class="copy-text">Copy</span>
                            <span class="copied-text hidden">✓ Copied</span>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">No institutions found.</p>
        @endif
    </div>

    <!-- Progress Tracker -->
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg" id="progress-tracker">
        <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200 mb-3">
            Voting Progress for {{ $pageData['subject_label'] }}
        </h4>
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-sm text-purple-700 dark:text-purple-300">Institutions:</span>
                <span class="text-sm font-medium">
                    <span id="copied-count">0</span> / {{ $pageData['universities']->count() }} copied
                </span>
            </div>
            <div class="w-full bg-purple-200 dark:bg-purple-900 rounded-full h-2">
                <div id="progress-bar" class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            
            <div id="progress-status" class="mt-3 p-3 rounded-lg bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-700 dark:text-red-300 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span id="progress-message">Please copy all institutions before proceeding.</span>
                </p>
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
        const copiedCount = document.querySelectorAll('#university-list .university-row.copied').length;
        
        document.getElementById('copied-count').textContent = copiedCount;
        document.getElementById('progress-bar').style.width = (totalUniversities > 0 ? (copiedCount / totalUniversities) * 100 : 100) + '%';
        
        const allCopied = copiedCount >= totalUniversities;
        const statusDiv = document.getElementById('progress-status');
        const progressMessage = document.getElementById('progress-message');
        const nextBtn = document.getElementById('next-page-btn');
        
        if (allCopied) {
            statusDiv.className = 'mt-3 p-3 rounded-lg bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-800';
            statusDiv.querySelector('p').className = 'text-sm text-green-700 dark:text-green-300 flex items-center';
            progressMessage.textContent = 'All institutions copied! You can now proceed.';
            if (nextBtn) {
                nextBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                nextBtn.style.pointerEvents = 'auto';
            }
        } else {
            statusDiv.className = 'mt-3 p-3 rounded-lg bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800';
            statusDiv.querySelector('p').className = 'text-sm text-red-700 dark:text-red-300 flex items-center';
            progressMessage.textContent = 'Please copy ' + (totalUniversities - copiedCount) + ' more institution(s).';
            if (nextBtn) {
                nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
                nextBtn.style.pointerEvents = 'none';
            }
        }
        return allCopied;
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
            showToast('All institutions copied!');
            updateProgress();
        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        updateProgress();
        const nextBtn = document.getElementById('next-page-btn');
        if (nextBtn) {
            const nextUrl = nextBtn.href;
            nextBtn.removeAttribute('href');
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (!updateProgress()) {
                    showToast('Please copy all institutions first!');
                    return;
                }
                window.location.href = nextUrl;
            });
        }
    });
</script>
@endpush
    @else
    <!-- No Subject Selected -->
    <div class="p-6 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 text-center">
        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <h3 class="font-medium text-gray-900 dark:text-white mb-2">No Second Subject Selected</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $pageData['message'] ?? 'Only one specific subject was selected. This page can be skipped.' }}
        </p>
    </div>
    @endif
</div>
@endsection
