@extends('layouts.app')

@section('title', 'QS Academic Survey - Page ' . $currentPage)

@push('styles')
<style>
    .copy-btn {
        transition: all 0.2s ease;
    }
    .copy-btn:hover {
        transform: scale(1.05);
    }
    .copy-btn.copied {
        background-color: #10b981 !important;
        color: white !important;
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
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 dark:from-gray-900 dark:to-slate-900">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">QS Academic Survey</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $academic->full_name }} &bull; {{ $academic->university?->name ?? 'No University' }}</p>
                </div>
                <a href="{{ route('academics.show', $academic) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>

            <!-- Progress Bar -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Progress</span>
                    <span class="text-sm font-medium text-blue-600 dark:text-blue-400">{{ $currentPage }} / {{ $totalPages }}</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-2 rounded-full transition-all duration-500" 
                         style="width: {{ ($currentPage / $totalPages) * 100 }}%"></div>
                </div>
                
                <!-- Step Indicators -->
                <div class="flex justify-between mt-4">
                    @for($i = 1; $i <= $totalPages; $i++)
                        <div class="flex flex-col items-center progress-step {{ $i == $currentPage ? 'active' : '' }}">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $i < $currentPage ? 'bg-green-500 text-white' : '' }}
                                {{ $i == $currentPage ? 'bg-blue-600 text-white ring-4 ring-blue-200 dark:ring-blue-900' : '' }}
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
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">@yield('page-title')</h2>
                <p class="text-blue-100 text-sm mt-1">@yield('page-description')</p>
            </div>

            <!-- Page Body -->
            <div class="p-6">
                @yield('page-content')
            </div>

            <!-- Navigation -->
            <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    @if($currentPage > 1)
                        <a href="{{ route('qs-surveys.academic.page', ['academic' => $academic, 'page' => $currentPage - 1]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Previous
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($currentPage < $totalPages)
                        <a href="{{ route('qs-surveys.academic.page', ['academic' => $academic, 'page' => $currentPage + 1]) }}" 
                           class="inline-flex items-center px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Next
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <form action="{{ route('qs-surveys.academic.complete', $academic) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Mark as Complete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copy All Button -->
        <div class="mt-4 text-center">
            <button onclick="copyAllFields()" class="inline-flex items-center px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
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
    // Copy single field
    function copyField(value, button) {
        navigator.clipboard.writeText(value).then(() => {
            showToast('Copied: ' + (value.length > 30 ? value.substring(0, 30) + '...' : value));
            
            // Visual feedback on button
            const originalText = button.innerHTML;
            button.classList.add('copied');
            button.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
            
            setTimeout(() => {
                button.classList.remove('copied');
                button.innerHTML = originalText;
            }, 1500);
        });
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

