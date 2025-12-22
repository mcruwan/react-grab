@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Broad Category Voting #1')
@section('page-description', 'Nominate universities for your first broad subject category')

@section('page-content')
<div class="space-y-6">
    @if($pageData['has_category'] ?? false)
    <!-- Current Category -->
    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
        <h3 class="font-medium text-indigo-800 dark:text-indigo-200 mb-2">
            Category {{ $pageData['category_number'] }}: {{ $pageData['category_label'] }}
        </h3>
        <p class="text-sm text-indigo-700 dark:text-indigo-300">
            Please nominate universities that demonstrate academic excellence in this category.
        </p>
    </div>

    <!-- Instructions -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-3">Voting Instructions</h3>
        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-green-200 dark:bg-green-800 text-green-700 dark:text-green-300 rounded-full text-xs font-bold mr-3 mt-0.5">1</span>
                <span><strong>Domestic Institutions:</strong> {{ $pageData['instructions']['domestic'] }} ({{ $pageData['country'] }})</span>
            </li>
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-blue-200 dark:bg-blue-800 text-blue-700 dark:text-blue-300 rounded-full text-xs font-bold mr-3 mt-0.5">2</span>
                <span><strong>International Institutions:</strong> {{ $pageData['instructions']['international'] }}</span>
            </li>
            <li class="flex items-start">
                <span class="w-6 h-6 flex items-center justify-center bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-full text-xs font-bold mr-3 mt-0.5">3</span>
                <span><strong>Other Commended:</strong> {{ $pageData['instructions']['other'] }}</span>
            </li>
        </ul>
    </div>

    <!-- Domestic Universities -->
    <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-medium text-green-800 dark:text-green-200">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Domestic Institutions ({{ $pageData['country'] }})
                <span class="text-sm font-normal text-green-600 dark:text-green-400 ml-2">{{ $pageData['domestic_universities']->count() }} available</span>
            </h3>
            @if($pageData['domestic_universities']->count() > 0)
                <button onclick="copyAllDomestic()" class="px-3 py-1.5 bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200 rounded hover:bg-green-300 dark:hover:bg-green-700 transition-colors text-sm font-medium">
                    Copy All
                </button>
            @endif
        </div>
        
        @if($pageData['domestic_universities']->count() > 0)
            <div class="space-y-2" id="domestic-list">
                @foreach($pageData['domestic_universities'] as $index => $university)
                    <div class="university-row data-field flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-green-200 dark:border-green-700 hover:border-green-400 dark:hover:border-green-500 transition-all duration-300"
                         data-copy-label="Domestic #{{ $index + 1 }}"
                         data-copy-value="{{ $university->name }}"
                         data-university-name="{{ $university->name }}">
                        <div class="flex items-center min-w-0 flex-1">
                            <!-- Number badge (shown when not copied) -->
                            <span class="number-badge w-6 h-6 flex-shrink-0 flex items-center justify-center bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300 rounded-full text-xs font-bold mr-3">{{ $index + 1 }}</span>
                            <!-- Checkmark badge (shown when copied) -->
                            <span class="copied-badge hidden w-6 h-6 flex-shrink-0 flex items-center justify-center bg-emerald-500 text-white rounded-full mr-3">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="university-name font-medium text-gray-900 dark:text-white block truncate">{{ $university->name }}</span>
                                @if($university->qs_world_ranking)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">QS Rank #{{ $university->qs_world_ranking }}</span>
                                @endif
                            </div>
                        </div>
                        <button onclick="copyUniversity(this)" 
                                class="copy-btn flex-shrink-0 ml-2 px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded hover:bg-green-200 dark:hover:bg-green-900/50 transition-all duration-300 text-sm">
                            <span class="copy-text">Copy</span>
                            <span class="copied-text hidden">✓ Copied</span>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-green-700 dark:text-green-300 italic">No domestic institutions found in the database for {{ $pageData['country'] }}.</p>
        @endif
    </div>

    <!-- International Universities -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-medium text-blue-800 dark:text-blue-200">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                International Institutions
                <span class="text-sm font-normal text-blue-600 dark:text-blue-400 ml-2">{{ $pageData['international_universities']->count() }} available (randomized)</span>
            </h3>
            @if($pageData['international_universities']->count() > 0)
                <button onclick="copyAllInternational()" class="px-3 py-1.5 bg-blue-200 dark:bg-blue-800 text-blue-800 dark:text-blue-200 rounded hover:bg-blue-300 dark:hover:bg-blue-700 transition-colors text-sm font-medium">
                    Copy All
                </button>
            @endif
        </div>
        
        @if($pageData['international_universities']->count() > 0)
            <div class="space-y-2" id="international-list">
                @foreach($pageData['international_universities'] as $index => $university)
                    <div class="university-row data-field flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-blue-200 dark:border-blue-700 hover:border-blue-400 dark:hover:border-blue-500 transition-all duration-300"
                         data-copy-label="International #{{ $index + 1 }}"
                         data-copy-value="{{ $university->name }}"
                         data-university-name="{{ $university->name }}">
                        <div class="flex items-center min-w-0 flex-1">
                            <!-- Number badge (shown when not copied) -->
                            <span class="number-badge w-6 h-6 flex-shrink-0 flex items-center justify-center bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full text-xs font-bold mr-3">{{ $index + 1 }}</span>
                            <!-- Checkmark badge (shown when copied) -->
                            <span class="copied-badge hidden w-6 h-6 flex-shrink-0 flex items-center justify-center bg-emerald-500 text-white rounded-full mr-3">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="university-name font-medium text-gray-900 dark:text-white block truncate">{{ $university->name }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $university->country }}
                                    @if($university->qs_world_ranking)
                                        &bull; QS Rank #{{ $university->qs_world_ranking }}
                                    @endif
                                </span>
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
            <p class="text-sm text-blue-700 dark:text-blue-300 italic">No international institutions found in the database.</p>
        @endif
    </div>

    <!-- Progress Tracker -->
    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg" id="progress-tracker">
        <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200 mb-3">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Voting Progress
        </h4>
        <div class="space-y-3">
            <!-- Domestic Progress -->
            <div class="flex items-center justify-between">
                <span class="text-sm text-purple-700 dark:text-purple-300">Domestic Institutions:</span>
                <span id="domestic-progress" class="text-sm font-medium">
                    <span id="domestic-copied-count">0</span> / <span id="domestic-total-count">{{ $pageData['domestic_universities']->count() }}</span> copied
                </span>
            </div>
            <div class="w-full bg-purple-200 dark:bg-purple-900 rounded-full h-2">
                <div id="domestic-progress-bar" class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            
            <!-- International Progress -->
            <div class="flex items-center justify-between mt-2">
                <span class="text-sm text-purple-700 dark:text-purple-300">International Institutions:</span>
                <span id="international-progress" class="text-sm font-medium">
                    <span id="international-copied-count">0</span> / <span id="international-total-count">{{ $pageData['international_universities']->count() }}</span> copied
                </span>
            </div>
            <div class="w-full bg-purple-200 dark:bg-purple-900 rounded-full h-2">
                <div id="international-progress-bar" class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            
            <!-- Status Message -->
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

    <!-- Note -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-amber-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-200">Important Notes</h4>
                <ul class="text-sm text-amber-700 dark:text-amber-300 mt-1 space-y-1">
                    <li>• Your own institution will NOT appear in the selection</li>
                    <li>• You must copy ALL institutions to proceed</li>
                    <li>• You'll vote for each broad category separately</li>
                    <li>• Click "Copy" or "Copy All" to select institutions</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Copied state for university rows */
    .university-row.copied {
        background-color: #d1fae5 !important; /* green-100 */
        border-color: #10b981 !important; /* emerald-500 */
    }
    .dark .university-row.copied {
        background-color: rgba(16, 185, 129, 0.15) !important;
        border-color: #10b981 !important;
    }
    .university-row.copied .university-name {
        color: #047857 !important; /* emerald-700 */
    }
    .dark .university-row.copied .university-name {
        color: #6ee7b7 !important; /* emerald-300 */
    }
    .university-row.copied .copy-btn {
        background-color: #10b981 !important; /* emerald-500 */
        color: white !important;
    }
    .dark .university-row.copied .copy-btn {
        background-color: #059669 !important; /* emerald-600 */
    }
</style>
@endpush

@push('scripts')
<script>
    // Store all displayed universities for saving
    const displayedDomestic = @json($pageData['domestic_universities']->pluck('name')->toArray());
    const displayedInternational = @json($pageData['international_universities']->pluck('name')->toArray());
    
    // Total counts
    const totalDomestic = {{ $pageData['domestic_universities']->count() }};
    const totalInternational = {{ $pageData['international_universities']->count() }};
    
    // Update progress UI
    function updateProgress() {
        const domesticCopied = document.querySelectorAll('#domestic-list .university-row.copied').length;
        const internationalCopied = document.querySelectorAll('#international-list .university-row.copied').length;
        
        // Update counters
        document.getElementById('domestic-copied-count').textContent = domesticCopied;
        document.getElementById('international-copied-count').textContent = internationalCopied;
        
        // Update progress bars
        const domesticPercent = totalDomestic > 0 ? (domesticCopied / totalDomestic) * 100 : 100;
        const internationalPercent = totalInternational > 0 ? (internationalCopied / totalInternational) * 100 : 100;
        
        document.getElementById('domestic-progress-bar').style.width = domesticPercent + '%';
        document.getElementById('international-progress-bar').style.width = internationalPercent + '%';
        
        // Check if all are copied
        const allDomesticCopied = domesticCopied >= totalDomestic;
        const allInternationalCopied = internationalCopied >= totalInternational;
        const allCopied = allDomesticCopied && allInternationalCopied;
        
        // Update status message and Next button
        const statusDiv = document.getElementById('progress-status');
        const progressMessage = document.getElementById('progress-message');
        const nextBtn = document.getElementById('next-page-btn');
        
        if (allCopied) {
            statusDiv.classList.remove('bg-red-100', 'dark:bg-red-900/30', 'border-red-200', 'dark:border-red-800');
            statusDiv.classList.add('bg-green-100', 'dark:bg-green-900/30', 'border-green-200', 'dark:border-green-800');
            statusDiv.querySelector('p').classList.remove('text-red-700', 'dark:text-red-300');
            statusDiv.querySelector('p').classList.add('text-green-700', 'dark:text-green-300');
            statusDiv.querySelector('svg').innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>';
            progressMessage.textContent = 'All institutions copied! You can now proceed to the next page.';
            
            // Enable Next button - remove disabled state
            if (nextBtn) {
                nextBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                nextBtn.style.pointerEvents = 'auto';
                nextBtn.style.cursor = 'pointer';
                nextBtn.classList.add('hover:bg-blue-700');
            }
        } else {
            statusDiv.classList.add('bg-red-100', 'dark:bg-red-900/30', 'border-red-200', 'dark:border-red-800');
            statusDiv.classList.remove('bg-green-100', 'dark:bg-green-900/30', 'border-green-200', 'dark:border-green-800');
            statusDiv.querySelector('p').classList.add('text-red-700', 'dark:text-red-300');
            statusDiv.querySelector('p').classList.remove('text-green-700', 'dark:text-green-300');
            statusDiv.querySelector('svg').innerHTML = '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>';
            
            // Build message
            let remaining = [];
            if (!allDomesticCopied) {
                remaining.push((totalDomestic - domesticCopied) + ' domestic');
            }
            if (!allInternationalCopied) {
                remaining.push((totalInternational - internationalCopied) + ' international');
            }
            progressMessage.textContent = 'Please copy ' + remaining.join(' and ') + ' institution(s) to proceed.';
            
            // Disable Next button - use pointer-events and visual styling
            if (nextBtn) {
                nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
                nextBtn.style.pointerEvents = 'none';
                nextBtn.classList.remove('hover:bg-blue-700');
            }
        }
        
        return allCopied;
    }
    
    function copyUniversity(button) {
        const row = button.closest('.university-row');
        const universityName = row.dataset.universityName;
        
        // Fallback for older browsers or HTTP
        function fallbackCopy(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-9999px';
            textArea.style.top = '-9999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand('copy');
                return true;
            } catch (err) {
                return false;
            } finally {
                document.body.removeChild(textArea);
            }
        }
        
        function onSuccess() {
            // Mark row as copied
            row.classList.add('copied');
            
            // Toggle number badge to checkmark badge
            const numberBadge = row.querySelector('.number-badge');
            const copiedBadge = row.querySelector('.copied-badge');
            if (numberBadge) numberBadge.classList.add('hidden');
            if (copiedBadge) copiedBadge.classList.remove('hidden');
            
            // Toggle button text
            const copyText = button.querySelector('.copy-text');
            const copiedText = button.querySelector('.copied-text');
            if (copyText) copyText.classList.add('hidden');
            if (copiedText) copiedText.classList.remove('hidden');
            
            // Show toast
            showToast('Copied: ' + (universityName.length > 40 ? universityName.substring(0, 40) + '...' : universityName));
            
            // Update progress
            updateProgress();
        }
        
        // Try modern clipboard API first, fallback to execCommand
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(universityName).then(onSuccess).catch(() => {
                if (fallbackCopy(universityName)) {
                    onSuccess();
                } else {
                    showToast('Failed to copy');
                }
            });
        } else {
            if (fallbackCopy(universityName)) {
                onSuccess();
            } else {
                showToast('Failed to copy');
            }
        }
    }
    
    function copyAllDomestic() {
        const items = document.querySelectorAll('#domestic-list .university-row');
        const names = Array.from(items).map(el => el.dataset.universityName).join('\n');
        
        navigator.clipboard.writeText(names).then(() => {
            // Mark all as copied
            items.forEach(row => {
                row.classList.add('copied');
                const numberBadge = row.querySelector('.number-badge');
                const copiedBadge = row.querySelector('.copied-badge');
                const copyText = row.querySelector('.copy-text');
                const copiedText = row.querySelector('.copied-text');
                if (numberBadge) numberBadge.classList.add('hidden');
                if (copiedBadge) copiedBadge.classList.remove('hidden');
                if (copyText) copyText.classList.add('hidden');
                if (copiedText) copiedText.classList.remove('hidden');
            });
            showToast('All domestic institutions copied! (' + items.length + ' items)');
            updateProgress();
        });
    }
    
    function copyAllInternational() {
        const items = document.querySelectorAll('#international-list .university-row');
        const names = Array.from(items).map(el => el.dataset.universityName).join('\n');
        
        navigator.clipboard.writeText(names).then(() => {
            // Mark all as copied
            items.forEach(row => {
                row.classList.add('copied');
                const numberBadge = row.querySelector('.number-badge');
                const copiedBadge = row.querySelector('.copied-badge');
                const copyText = row.querySelector('.copy-text');
                const copiedText = row.querySelector('.copied-text');
                if (numberBadge) numberBadge.classList.add('hidden');
                if (copiedBadge) copiedBadge.classList.remove('hidden');
                if (copyText) copyText.classList.add('hidden');
                if (copiedText) copiedText.classList.remove('hidden');
            });
            showToast('All international institutions copied! (' + items.length + ' items)');
            updateProgress();
        });
    }
    
    // Get voted universities (those that were copied)
    function getVotedUniversities() {
        const domesticVoted = [];
        const internationalVoted = [];
        
        document.querySelectorAll('#domestic-list .university-row.copied').forEach(row => {
            domesticVoted.push(row.dataset.universityName);
        });
        
        document.querySelectorAll('#international-list .university-row.copied').forEach(row => {
            internationalVoted.push(row.dataset.universityName);
        });
        
        return { domesticVoted, internationalVoted };
    }
    
    // Save voting data before navigating to next page
    async function saveAndNavigate(nextUrl) {
        // Check if all universities are copied
        if (!updateProgress()) {
            showToast('Please copy all institutions before proceeding!');
            return;
        }
        
        const { domesticVoted, internationalVoted } = getVotedUniversities();
        
        // Show saving indicator
        const nextBtn = document.getElementById('next-page-btn');
        if (nextBtn) {
            nextBtn.innerHTML = '<svg class="animate-spin w-5 h-5 mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Saving...';
            nextBtn.style.pointerEvents = 'none';
        }
        
        try {
            const response = await fetch('{{ route("qs-surveys.academic.save-voting", $academic) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    page: {{ $currentPage }},
                    voting_type: 'broad_subject',
                    domestic_voted: domesticVoted,
                    international_voted: internationalVoted,
                    displayed_domestic: displayedDomestic,
                    displayed_international: displayedInternational,
                }),
            });
            
            const data = await response.json();
            
            if (data.success) {
                showToast('Voting data saved! (' + domesticVoted.length + ' domestic, ' + internationalVoted.length + ' international)');
                // Navigate to next page
                setTimeout(() => {
                    window.location.href = nextUrl;
                }, 500);
            } else {
                showToast('Error saving voting data');
                if (nextBtn) {
                    nextBtn.innerHTML = 'Next <svg class="w-5 h-5 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>';
                    nextBtn.style.pointerEvents = 'auto';
                }
            }
        } catch (error) {
            console.error('Error saving voting data:', error);
            showToast('Error saving voting data');
            if (nextBtn) {
                nextBtn.innerHTML = 'Next <svg class="w-5 h-5 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>';
                nextBtn.style.pointerEvents = 'auto';
            }
        }
    }
    
    // Intercept Next button click and initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize progress (this will disable Next button initially)
        updateProgress();
        
        const nextBtn = document.getElementById('next-page-btn');
        if (nextBtn) {
            const nextUrl = nextBtn.href;
            
            // Remove the href to prevent default navigation
            nextBtn.removeAttribute('href');
            nextBtn.style.cursor = 'not-allowed';
            
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Check if all are copied
                if (!updateProgress()) {
                    showToast('Please copy all institutions before proceeding!');
                    return;
                }
                
                saveAndNavigate(nextUrl);
            });
        }
    });
</script>
@endpush
    @else
    <!-- No Category Selected -->
    <div class="p-6 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 text-center">
        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <h3 class="font-medium text-gray-900 dark:text-white mb-2">No Broad Categories Selected</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $pageData['message'] ?? 'Please go back and select at least one broad subject category.' }}
        </p>
    </div>
    @endif
</div>
@endsection

