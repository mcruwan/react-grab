@extends('qs-surveys.employer-wizard.layout')

@section('page-title', 'University Nominations')
@section('page-description', 'This is the CORE VOTING page - identify top universities for hiring')

@section('page-content')
<div class="space-y-6">
    {{-- Important Instruction --}}
    <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <div class="flex">
            <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-bold text-red-800 dark:text-red-200 uppercase">Critical Voting Section</h4>
                <p class="text-sm text-red-700 dark:text-red-300 mt-1">
                    {{ $pageData['instruction'] ?? 'Please identify up to 10 universities/institutions from anywhere in the world which you consider to produce the best graduates.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- University Nomination Input Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            Top Universities (Up to {{ $pageData['max_nominations'] ?? 10 }})
        </h3>
        
        <div class="space-y-3">
            @for($i = 1; $i <= ($pageData['max_nominations'] ?? 10); $i++)
                <div class="flex items-center gap-3">
                    <span class="flex-shrink-0 w-8 h-8 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex items-center justify-center text-sm font-bold">
                        {{ $i }}
                    </span>
                    <div class="flex-1 relative">
                        <input type="text" 
                               id="university_{{ $i }}"
                               class="university-search w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                               placeholder="Search for university..."
                               autocomplete="off">
                        <div class="university-results hidden absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                    </div>
                    <button type="button" 
                            onclick="copyUniversityValue({{ $i }})"
                            class="copy-btn px-3 py-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
            @endfor
        </div>

        {{-- Copy All Universities Button --}}
        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="button" 
                    onclick="copyAllUniversities()"
                    class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                </svg>
                Copy All Nominated Universities
            </button>
        </div>
    </div>

    {{-- Tips Section --}}
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Tips for University Nominations</h4>
                <ul class="text-sm text-blue-700 dark:text-blue-300 mt-1 list-disc list-inside space-y-1">
                    <li>Consider universities from which you've successfully hired graduates</li>
                    <li>Think about institutions known for excellence in your industry</li>
                    <li>Include both domestic and international universities</li>
                    <li>Type university names as they appear in the QS survey for best matching</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // University search functionality
    document.querySelectorAll('.university-search').forEach(input => {
        const resultsDiv = input.nextElementSibling;
        let debounceTimer;

        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            
            if (query.length < 2) {
                resultsDiv.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`{{ route('api.universities.search') }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            resultsDiv.innerHTML = data.map(uni => `
                                <div class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer text-gray-900 dark:text-white"
                                     onclick="selectUniversity(this, '${uni.name.replace(/'/g, "\\'")}')">
                                    <div class="font-medium">${uni.name}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">${uni.country_label || uni.country || ''}</div>
                                </div>
                            `).join('');
                            resultsDiv.classList.remove('hidden');
                        } else {
                            resultsDiv.innerHTML = `
                                <div class="px-4 py-2 text-gray-500 dark:text-gray-400 italic">
                                    No universities found. You can type the name manually.
                                </div>
                            `;
                            resultsDiv.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                    });
            }, 300);
        });

        input.addEventListener('blur', function() {
            setTimeout(() => resultsDiv.classList.add('hidden'), 200);
        });

        input.addEventListener('focus', function() {
            if (this.value.length >= 2) {
                resultsDiv.classList.remove('hidden');
            }
        });
    });

    function selectUniversity(element, name) {
        const input = element.closest('.relative').querySelector('.university-search');
        input.value = name;
        element.closest('.university-results').classList.add('hidden');
    }

    function copyUniversityValue(index) {
        const input = document.getElementById('university_' + index);
        const value = input.value.trim();
        if (value) {
            copyField(value, event.currentTarget);
        } else {
            showToast('No university entered');
        }
    }

    function copyAllUniversities() {
        const universities = [];
        for (let i = 1; i <= {{ $pageData['max_nominations'] ?? 10 }}; i++) {
            const input = document.getElementById('university_' + i);
            const value = input.value.trim();
            if (value) {
                universities.push((i) + '. ' + value);
            }
        }
        
        if (universities.length > 0) {
            const text = universities.join('\n');
            navigator.clipboard.writeText(text).then(() => {
                showToast(`Copied ${universities.length} universities!`);
            });
        } else {
            showToast('No universities entered');
        }
    }
</script>
@endpush
@endsection
