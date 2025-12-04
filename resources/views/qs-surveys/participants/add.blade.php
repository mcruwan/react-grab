@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('qs-surveys.index') }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                        QS Surveys
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('qs-surveys.show', $qsSurvey) }}" class="ml-1 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                            {{ $qsSurvey->name }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('qs-surveys.participants', $qsSurvey) }}" class="ml-1 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                            Participants
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-700 dark:text-gray-300 font-medium">Add Participants</span>
                    </div>
                </li>
            </ol>
        </nav>

        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add Participants</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">
            Select academics to add to {{ $qsSurvey->name }}
        </p>
    </div>

    <form action="{{ route('qs-surveys.participants.store', $qsSurvey) }}" method="POST" x-data="participantSelector()">
        @csrf

        <!-- Search and Filter -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Academics</label>
                    <input type="text" x-model="search" placeholder="Search by name, email, or university..."
                           class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="flex items-end gap-2">
                    <button type="button" @click="selectAll()" 
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        Select All Visible
                    </button>
                    <button type="button" @click="clearSelection()" 
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        Clear Selection
                    </button>
                </div>
            </div>

            <!-- Selection Summary -->
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    <span x-text="selectedCount"></span> academic(s) selected
                </span>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $availableAcademics->count() }} available academics
                </span>
            </div>
        </div>

        <!-- Academics List -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden mb-6">
            <div class="max-h-[500px] overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-12">
                                <input type="checkbox" x-model="allSelected" @change="toggleAll()"
                                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Academic
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Institution
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Survey URL (Optional)
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($availableAcademics as $academic)
                            <tr x-show="matchesSearch('{{ addslashes($academic->given_name . ' ' . $academic->family_name) }}', '{{ addslashes($academic->primary_email) }}', '{{ addslashes($academic->university?->name ?? '') }}')"
                                class="hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                :class="{ 'bg-blue-50 dark:bg-blue-900/20': selected.includes({{ $academic->id }}) }">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" name="academic_ids[]" value="{{ $academic->id }}"
                                           x-model.number="selected"
                                           class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                            <span class="text-blue-600 dark:text-blue-400 font-medium text-sm">
                                                {{ strtoupper(substr($academic->given_name ?? '', 0, 1) . substr($academic->family_name ?? '', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $academic->given_name }} {{ $academic->family_name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $academic->primary_email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $academic->university?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    <input type="url" name="unique_survey_url[{{ $academic->id }}]" 
                                           placeholder="https://survey.qualtrics.com/..."
                                           x-bind:disabled="!selected.includes({{ $academic->id }})"
                                           class="w-full text-sm rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No academics available</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">All academics are already in this survey.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('qs-surveys.participants', $qsSurvey) }}" 
               class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Cancel
            </a>
            <button type="submit" x-bind:disabled="selectedCount === 0"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition-colors">
                Add <span x-text="selectedCount"></span> Participant(s)
            </button>
        </div>
    </form>
</div>

<script>
function participantSelector() {
    return {
        search: '',
        selected: [],
        allSelected: false,
        academicIds: @json($availableAcademics->pluck('id')),
        
        get selectedCount() {
            return this.selected.length;
        },
        
        matchesSearch(name, email, university) {
            if (!this.search) return true;
            const searchLower = this.search.toLowerCase();
            return name.toLowerCase().includes(searchLower) ||
                   email.toLowerCase().includes(searchLower) ||
                   university.toLowerCase().includes(searchLower);
        },
        
        selectAll() {
            this.selected = [...this.academicIds];
            this.allSelected = true;
        },
        
        clearSelection() {
            this.selected = [];
            this.allSelected = false;
        },
        
        toggleAll() {
            if (this.allSelected) {
                this.selected = [...this.academicIds];
            } else {
                this.selected = [];
            }
        }
    };
}
</script>
@endsection

