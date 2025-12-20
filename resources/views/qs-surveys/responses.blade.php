@extends('layouts.app')

@section('title', $qsSurvey->name . ' - Responses')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Responses</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    View and analyze completed survey submissions
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <form method="GET" action="{{ route('qs-surveys.responses', $qsSurvey) }}" class="flex flex-col md:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Search by name, email, or IP address..."
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Status -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select 
                            name="status" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <!-- Date From -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">From Date</label>
                        <input 
                            type="date" 
                            name="date_from" 
                            value="{{ request('date_from') }}"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Date To -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">To Date</label>
                        <input 
                            type="date" 
                            name="date_to" 
                            value="{{ request('date_to') }}"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-end gap-2">
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Filter
                        </button>
                        @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                            <a 
                                href="{{ route('qs-surveys.responses', $qsSurvey) }}"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors"
                            >
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                Showing {{ $responses->count() }} of {{ $responses->total() }} completed responses
            </div>

            <!-- Responses Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                @if($responses->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Participant
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Country
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Completed
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        IP Address
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($responses as $response)
                                    @php
                                        $participant = $response->participant;
                                        $isAcademic = $response->participant_type === \App\Models\Academic::class;
                                        $isEmployerContact = $response->participant_type === \App\Models\EmployerContact::class;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-start">
                                                <div class="min-w-0">
                                                    @if($isAcademic)
                                                        <a href="{{ route('academics.show', $participant) }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline block truncate">
                                                            {{ $participant->full_name }}
                                                        </a>
                                                        <div class="text-sm text-gray-900 dark:text-white truncate">
                                                            {{ $participant->university?->name ?? 'N/A' }}
                                                        </div>
                                                    @else
                                                        <a href="{{ route('employer-contacts.show', $participant) }}" class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline block truncate">
                                                            {{ $participant->full_name }}
                                                        </a>
                                                        <div class="text-sm text-gray-900 dark:text-white truncate">
                                                            {{ $participant->employer?->name ?? 'N/A' }}
                                                        </div>
                                                    @endif
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        {{ $participant->primary_email }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                @if($isAcademic)
                                                    {{ $participant->country ? (academic_options('countries')[$participant->country] ?? $participant->country) : 'N/A' }}
                                                @else
                                                    {{ $participant->country ? (academic_options('countries')[$participant->country] ?? $participant->country) : 'N/A' }}
                                                @endif
                                            </div>
                                            @if($isAcademic && $participant->expertise_region)
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ academic_options('expertise_regions')[$participant->expertise_region] ?? $participant->expertise_region }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ $response->completed_at?->format('M d, Y') }}
                                                @if($response->total_duration_seconds)
                                                    @php
                                                        $hours = floor($response->total_duration_seconds / 3600);
                                                        $minutes = floor(($response->total_duration_seconds % 3600) / 60);
                                                        $seconds = $response->total_duration_seconds % 60;
                                                    @endphp
                                                    <span class="text-gray-400 dark:text-gray-500 mx-1">•</span>
                                                    <span class="text-gray-600 dark:text-gray-400">
                                                        @if($hours > 0)
                                                            {{ sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds) }}
                                                        @else
                                                            {{ sprintf('%02d:%02d', $minutes, $seconds) }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $response->completed_at?->format('h:i A') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                {{ $response->conductedBy?->name ?? 'System' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900 dark:text-white font-mono">
                                                {{ $response->ip_address ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button 
                                                onclick="viewResponseDetails({{ $response->id }})"
                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $responses->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No responses found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            @if(request()->hasAny(['search', 'date_from', 'date_to']))
                                Try adjusting your filters.
                            @else
                                No surveys have been completed yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Response Detail Modal -->
@include('qs-surveys.partials.response-detail-modal')

<script>
    function viewResponseDetails(participationId) {
        // Open modal with loading state
        const modal = document.getElementById('responseDetailModal');
        const modalContent = document.getElementById('modalContent');
        const modalLoading = document.getElementById('modalLoading');
        
        modal.classList.remove('hidden');
        modalLoading.classList.remove('hidden');
        modalContent.classList.add('hidden');
        
        // Fetch response details
        fetch(`{{ route('qs-surveys.responses', $qsSurvey) }}/${participationId}/details`)
            .then(response => response.json())
            .then(data => {
                // Populate modal with data
                populateModal(data);
                
                // Show content, hide loading
                modalLoading.classList.add('hidden');
                modalContent.classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load response details');
                closeModal();
            });
    }

    function populateModal(data) {
        // This function will be completed in the modal partial
        window.currentResponseData = data;
        
        // Populate overview tab (default active)
        populateOverviewTab(data.overview);
    }

    function closeModal() {
        document.getElementById('responseDetailModal').classList.add('hidden');
        window.currentResponseData = null;
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
@endsection

