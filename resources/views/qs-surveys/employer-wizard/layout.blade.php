@extends('layouts.app')

@section('title', 'QS Employer Survey - Page ' . $currentPage)

@push('styles')
<style>
    .copy-btn {
        transition: all 0.2s ease;
    }
    .copy-btn:hover {
        transform: scale(1.05);
    }
    /* Temporary flash state when clicked */
    .copy-btn.copying {
        background-color: #10b981 !important;
        color: white !important;
        transform: scale(1.1);
    }
    /* Persistent state to show item was copied */
    .copy-btn.was-copied {
        background-color: #d1fae5 !important;
        color: #047857 !important;
        border: 1px solid #6ee7b7 !important;
    }
    .dark .copy-btn.was-copied {
        background-color: rgba(16, 185, 129, 0.2) !important;
        color: #6ee7b7 !important;
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
    }
    .copy-btn.was-copied:hover {
        background-color: #a7f3d0 !important;
    }
    .dark .copy-btn.was-copied:hover {
        background-color: rgba(16, 185, 129, 0.3) !important;
    }
    /* Copyable spans (like multi-select items) */
    .copyable-item.was-copied {
        background-color: #d1fae5 !important;
        color: #047857 !important;
        border-color: #6ee7b7 !important;
    }
    .dark .copyable-item.was-copied {
        background-color: rgba(16, 185, 129, 0.2) !important;
        color: #6ee7b7 !important;
        border-color: rgba(16, 185, 129, 0.4) !important;
    }
    .data-field {
        transition: background-color 0.2s ease;
    }
    .data-field:hover {
        background-color: rgba(59, 130, 246, 0.1);
    }
    .progress-step {
        transition: all 0.3s ease;
    }
    .progress-step.active {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-emerald-50 dark:from-gray-900 dark:to-slate-900">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">QS Employer Survey</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $contact->full_name }} 
                        &bull; {{ $employer->name ?? 'No Employer' }}
                        @if($contact->country) 
                            &bull; {{ config("academic_options.countries.{$contact->country}") ?? $contact->country }}
                        @endif
                    </p>
                </div>
                <a href="{{ route('employer-contacts.show', $contact) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>

            <!-- IP Address & Survey URL Info Bar -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 border border-gray-200 dark:border-gray-700 mb-4">
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <!-- IP Address -->
                    @if($participation->ip_address)
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                            <span class="text-gray-500 dark:text-gray-400">IP:</span>
                            <span class="font-mono font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">{{ $participation->ip_address }}</span>
                        </div>
                    @endif

                    <!-- Survey URL -->
                    @if($participation->hasSurveyUrls())
                        <div class="flex items-center gap-2 flex-1 min-w-0">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            <span class="text-gray-500 dark:text-gray-400 flex-shrink-0">Survey URL:</span>
                            <span class="font-mono text-xs text-gray-600 dark:text-gray-400 truncate max-w-[300px]" title="{{ $participation->primary_survey_url }}">{{ $participation->primary_survey_url }}</span>
                            <button type="button" 
                                    onclick="copySurveyUrl('{{ $participation->primary_survey_url }}')"
                                    class="flex-shrink-0 p-1.5 text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded transition-colors"
                                    title="Copy Survey URL">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-gray-400 dark:text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            <span class="text-sm italic">No survey URL assigned</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Progress</span>
                    <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ $currentPage }} / {{ $totalPages }}</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 h-2 rounded-full transition-all duration-500" 
                         style="width: {{ ($currentPage / $totalPages) * 100 }}%"></div>
                </div>
                
                <!-- Step Indicators -->
                <div class="flex justify-between mt-4">
                    @for($i = 1; $i <= $totalPages; $i++)
                        <div class="flex flex-col items-center progress-step {{ $i == $currentPage ? 'active' : '' }}">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $i < $currentPage ? 'bg-green-500 text-white' : '' }}
                                {{ $i == $currentPage ? 'bg-emerald-600 text-white ring-4 ring-emerald-200 dark:ring-emerald-900' : '' }}
                                {{ $i > $currentPage ? 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400' : '' }}">
                                @if($i < $currentPage)
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    {{ $i }}
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <!-- Page Title -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">@yield('page-title')</h2>
                <p class="text-emerald-100 text-sm mt-1">@yield('page-description')</p>
            </div>

            <!-- Page Body -->
            <div class="p-6">
                @yield('page-content')
            </div>

            <!-- Navigation -->
            <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    @if(isset($previousPage) && $previousPage < $currentPage)
                        <a href="{{ route('qs-surveys.employer.page', ['employerContact' => $contact, 'page' => $previousPage]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Previous
                        </a>
                    @elseif($currentPage > 1)
                        <a href="{{ route('qs-surveys.employer.page', ['employerContact' => $contact, 'page' => $currentPage - 1]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Previous
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if(isset($nextPage) && $nextPage > $currentPage && $nextPage <= $totalPages)
                        <a id="next-page-btn" href="{{ route('qs-surveys.employer.page', ['employerContact' => $contact, 'page' => $nextPage]) }}" 
                           class="inline-flex items-center px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-medium">
                            Next
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @elseif($currentPage >= $totalPages)
                        <form action="{{ route('qs-surveys.employer.complete', $contact) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Mark as Complete
                            </button>
                        </form>
                    @else
                        <a id="next-page-btn" href="{{ route('qs-surveys.employer.page', ['employerContact' => $contact, 'page' => $currentPage + 1]) }}" 
                           class="inline-flex items-center px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-medium">
                            Next
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copy All Button -->
        <div class="mt-4 text-center">
            <button onclick="copyAllFields()" class="inline-flex items-center px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                </svg>
                Copy All Fields (Alt+C)
            </button>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed bottom-4 right-4 transform translate-y-20 opacity-0 transition-all duration-300 z-50">
    <div class="bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toast-message">Copied to clipboard!</span>
    </div>
</div>

@push('scripts')
<script>
    // Copy survey URL
    function copySurveyUrl(url) {
        navigator.clipboard.writeText(url).then(() => {
            showToast('Survey URL copied!');
        });
    }

    // Copy single field
    function copyField(value, button) {
        // Fallback function for older browsers or HTTP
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
            showToast('Copied: ' + (value.length > 30 ? value.substring(0, 30) + '...' : value));
            
            // Check if this is a copyable-item (span) or a copy-btn (button)
            const isCopyableItem = button.classList.contains('copyable-item');
            
            if (isCopyableItem) {
                // For copyable items (spans), toggle icons and add was-copied class
                button.classList.add('was-copied');
                const copyIcon = button.querySelector('.copy-icon');
                const checkIcon = button.querySelector('.check-icon');
                if (copyIcon) copyIcon.classList.add('hidden');
                if (checkIcon) checkIcon.classList.remove('hidden');
            } else {
                // Store original content if not already stored
                if (!button.dataset.originalHtml) {
                    button.dataset.originalHtml = button.innerHTML;
                }
                
                // Flash effect - show checkmark briefly
                button.classList.add('copying');
                button.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
                
                setTimeout(() => {
                    button.classList.remove('copying');
                    // Add persistent "was copied" indicator
                    button.classList.add('was-copied');
                    // Restore original content with a small checkmark
                    const originalHtml = button.dataset.originalHtml;
                    if (originalHtml.includes('Copy')) {
                        button.innerHTML = '<svg class="w-3 h-3 mr-1 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Copied';
                    } else {
                        // For icon-only buttons, show checkmark icon
                        button.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                    }
                }, 800);
            }
        }

        // Try modern clipboard API first, fallback to execCommand
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value).then(onSuccess).catch(() => {
                if (fallbackCopy(value)) {
                    onSuccess();
                } else {
                    showToast('Failed to copy');
                }
            });
        } else {
            if (fallbackCopy(value)) {
                onSuccess();
            } else {
                showToast('Failed to copy');
            }
        }
    }

    // Copy all fields
    function copyAllFields() {
        const fields = document.querySelectorAll('[data-copy-value]');
        let text = '';
        
        fields.forEach(field => {
            const label = field.dataset.copyLabel || '';
            const value = field.dataset.copyValue || '';
            if (value) {
                text += label + ': ' + value + '\n';
            }
        });

        if (text) {
            navigator.clipboard.writeText(text.trim()).then(() => {
                showToast('All fields copied!');
            });
        }
    }

    // Show toast notification
    function showToast(message) {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        
        toastMessage.textContent = message;
        toast.classList.remove('translate-y-20', 'opacity-0');
        
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 2000);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Alt+C: Copy all
        if (e.altKey && e.key === 'c') {
            e.preventDefault();
            copyAllFields();
        }
        // Alt+N: Next page
        if (e.altKey && e.key === 'n') {
            e.preventDefault();
            const nextBtn = document.querySelector('a[href*="page={{ $currentPage + 1 }}"]');
            if (nextBtn) nextBtn.click();
        }
        // Alt+P: Previous page
        if (e.altKey && e.key === 'p') {
            e.preventDefault();
            const prevBtn = document.querySelector('a[href*="page={{ $currentPage - 1 }}"]');
            if (prevBtn) prevBtn.click();
        }
    });
</script>
@endpush
@endsection
