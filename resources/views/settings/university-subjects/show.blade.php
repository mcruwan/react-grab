@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-2">
                    <a href="{{ route('settings.university-subjects.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">University Subject Tags</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span>Edit Tags</span>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $university->name }}</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            {{ $university->city ?? '' }}{{ $university->city && $university->country ? ', ' : '' }}{{ $university->country ?? '' }}
                        </p>
                    </div>
                    <a href="{{ route('universities.show', $university) }}" 
                        class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        View University
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: AI Suggestions -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- AI Suggestion Card -->
                    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-lg border border-purple-200 dark:border-purple-700 p-6" x-data="aiSuggester()">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">AI Suggestions</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Get AI-powered subject recommendations</p>
                            </div>
                        </div>

                        <button @click="getSuggestions()" :disabled="loading"
                            class="w-full px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 disabled:from-gray-400 disabled:to-gray-500 text-white rounded-lg font-medium flex items-center justify-center">
                            <template x-if="!loading">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                    Get AI Suggestions
                                </span>
                            </template>
                            <template x-if="loading">
                                <span class="flex items-center">
                                    <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Analyzing...
                                </span>
                            </template>
                        </button>

                        <!-- Suggestions List -->
                        <div x-show="suggestions.length > 0" class="mt-4 space-y-2" x-cloak>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Suggested Subjects:</h4>
                            <template x-for="suggestion in suggestions" :key="suggestion.subject_id">
                                <div class="flex items-center justify-between bg-white dark:bg-gray-800 rounded-lg p-3 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center space-x-3">
                                        <input type="checkbox" :value="suggestion.subject_id" 
                                            x-model="selectedSuggestions"
                                            class="rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="suggestion.name"></span>
                                            <div class="flex items-center space-x-2 mt-0.5">
                                                <span class="text-xs px-1.5 py-0.5 rounded"
                                                    :class="{
                                                        'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': suggestion.strength === 'strong',
                                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': suggestion.strength === 'moderate',
                                                        'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': suggestion.strength === 'weak'
                                                    }"
                                                    x-text="suggestion.strength"></span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400" x-text="Math.round(suggestion.confidence * 100) + '% confidence'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <button @click="applySelected()" :disabled="selectedSuggestions.length === 0"
                                class="w-full mt-3 px-4 py-2 bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white rounded-lg font-medium">
                                Apply Selected (<span x-text="selectedSuggestions.length"></span>)
                            </button>
                        </div>

                        <div x-show="error" class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3" x-cloak>
                            <p class="text-sm text-red-700 dark:text-red-300" x-text="error"></p>
                        </div>
                    </div>

                    <!-- Parse Existing -->
                    @if($university->subject_strengths)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6" x-data="strengthParser()">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Parse Existing Text</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            Current value: <span class="italic">{{ $university->subject_strengths }}</span>
                        </p>
                        <button @click="parseStrengths()" :disabled="loading"
                            class="w-full px-4 py-2 bg-orange-600 hover:bg-orange-700 disabled:bg-gray-400 text-white rounded-lg font-medium">
                            <span x-show="!loading">Parse & Match Subjects</span>
                            <span x-show="loading">Parsing...</span>
                        </button>

                        <div x-show="matches.length > 0" class="mt-4" x-cloak>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Matched Subjects:</h4>
                            <div class="space-y-2">
                                <template x-for="match in matches" :key="match.subject_id">
                                    <div class="flex items-center space-x-2 text-sm">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span x-text="match.name" class="text-gray-900 dark:text-white"></span>
                                    </div>
                                </template>
                            </div>
                            <button @click="applyMatches()" 
                                class="w-full mt-3 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                                Apply All Matches
                            </button>
                        </div>
                    </div>
                    @endif

                    <!-- University Info Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-4">University Info</h3>
                        <dl class="space-y-3 text-sm">
                            @if($university->type)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">Type</dt>
                                <dd class="font-medium text-gray-900 dark:text-white">{{ ucfirst($university->type) }}</dd>
                            </div>
                            @endif
                            @if($university->research_output)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">Research Output</dt>
                                <dd class="font-medium text-gray-900 dark:text-white">{{ ucfirst(str_replace('_', ' ', $university->research_output)) }}</dd>
                            </div>
                            @endif
                            @if($university->total_students)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">Total Students</dt>
                                <dd class="font-medium text-gray-900 dark:text-white">{{ number_format($university->total_students) }}</dd>
                            </div>
                            @endif
                            @if($university->description)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">Description</dt>
                                <dd class="text-gray-900 dark:text-white">{{ Str::limit($university->description, 200) }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>

                <!-- Right Column: Subject Selection Form -->
                <div class="lg:col-span-2">
                    <form action="{{ route('settings.university-subjects.store', $university) }}" method="POST" id="subject-form">
                        @csrf
                        <input type="hidden" name="source" value="manual">

                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Subject Tags</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Select subjects this university is known for</p>
                            </div>

                            <div class="p-6 space-y-6 max-h-[600px] overflow-y-auto">
                                @foreach($subjectCategories as $category)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg" x-data="{ open: {{ $category->subjects->pluck('id')->intersect($currentTagIds)->isNotEmpty() ? 'true' : 'false' }} }">
                                        <button type="button" @click="open = !open" 
                                            class="w-full flex items-center justify-between px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                            <div class="flex items-center space-x-3">
                                                <span class="font-medium text-gray-900 dark:text-white">{{ $category->name }}</span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">({{ $category->subjects->count() }} subjects)</span>
                                                @php
                                                    $selectedInCategory = $category->subjects->pluck('id')->intersect($currentTagIds)->count();
                                                @endphp
                                                @if($selectedInCategory > 0)
                                                    <span class="px-2 py-0.5 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full">
                                                        {{ $selectedInCategory }} selected
                                                    </span>
                                                @endif
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </button>
                                        <div x-show="open" x-collapse class="px-4 pb-4">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2">
                                                @foreach($category->subjects as $subject)
                                                    <label class="flex items-center space-x-3 p-2 rounded hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer">
                                                        <input type="checkbox" 
                                                            name="subject_ids[]" 
                                                            value="{{ $subject->id }}"
                                                            {{ in_array($subject->id, $currentTagIds) ? 'checked' : '' }}
                                                            class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                                                        <div class="flex-1">
                                                            <span class="text-sm text-gray-900 dark:text-white">{{ $subject->name }}</span>
                                                        </div>
                                                        @if(in_array($subject->id, $currentTagIds))
                                                            @php
                                                                $existingTag = $university->subjects->find($subject->id);
                                                            @endphp
                                                            @if($existingTag)
                                                                <select name="strengths[{{ $subject->id }}]" 
                                                                    class="text-xs border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                                                    <option value="strong" {{ $existingTag->pivot->strength === 'strong' ? 'selected' : '' }}>Strong</option>
                                                                    <option value="moderate" {{ $existingTag->pivot->strength === 'moderate' ? 'selected' : '' }}>Moderate</option>
                                                                    <option value="weak" {{ $existingTag->pivot->strength === 'weak' ? 'selected' : '' }}>Weak</option>
                                                                </select>
                                                            @endif
                                                        @else
                                                            <select name="strengths[{{ $subject->id }}]" 
                                                                class="text-xs border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                                                <option value="strong">Strong</option>
                                                                <option value="moderate">Moderate</option>
                                                                <option value="weak">Weak</option>
                                                            </select>
                                                        @endif
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-between">
                                <a href="{{ route('settings.university-subjects.index') }}" 
                                    class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 font-medium">
                                    Cancel
                                </a>
                                <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                                    Save Subject Tags
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function aiSuggester() {
    return {
        loading: false,
        suggestions: [],
        selectedSuggestions: [],
        error: null,

        async getSuggestions() {
            this.loading = true;
            this.error = null;
            this.suggestions = [];

            try {
                const response = await fetch('{{ route("settings.university-subjects.suggest", $university) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.suggestions = data.suggestions;
                    // Pre-select all suggestions
                    this.selectedSuggestions = this.suggestions.map(s => s.subject_id);
                } else {
                    this.error = data.error || 'Failed to get suggestions';
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        async applySelected() {
            const suggestionsToApply = this.suggestions.filter(s => 
                this.selectedSuggestions.includes(s.subject_id)
            );

            try {
                const response = await fetch('{{ route("settings.university-subjects.apply-suggestions", $university) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ suggestions: suggestionsToApply })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.reload();
                } else {
                    this.error = data.error || 'Failed to apply suggestions';
                }
            } catch (e) {
                this.error = e.message;
            }
        }
    };
}

function strengthParser() {
    return {
        loading: false,
        matches: [],

        async parseStrengths() {
            this.loading = true;

            try {
                const response = await fetch('{{ route("settings.university-subjects.parse-strengths", $university) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.matches = data.matches;
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },

        async applyMatches() {
            // Check the checkboxes in the form for matched subjects
            this.matches.forEach(match => {
                const checkbox = document.querySelector(`input[name="subject_ids[]"][value="${match.subject_id}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });

            // Submit the form
            document.getElementById('subject-form').submit();
        }
    };
}
</script>
@endsection
