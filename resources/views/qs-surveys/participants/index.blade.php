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
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-700 dark:text-gray-300 font-medium">Participants</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Survey Participants</h1>
                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    {{ $qsSurvey->name }} ({{ $qsSurvey->year }})
                </p>
            </div>
            <a href="{{ $qsSurvey->type === 'employer' ? route('qs-surveys.participants.add-employers', $qsSurvey) : route('qs-surveys.participants.add-academics', $qsSurvey) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add Participants
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        @php
            $total = $participations->total();
            $pending = $qsSurvey->participations()->where('status', 'pending')->count();
            $inProgress = $qsSurvey->participations()->where('status', 'in_progress')->count();
            $completed = $qsSurvey->participations()->where('status', 'completed')->count();
        @endphp
        
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $total }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Total Participants</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $pending }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Pending</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $inProgress }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">In Progress</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $completed }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Completed</div>
        </div>
    </div>

    <!-- Participants Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Participant
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Institution
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Country
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Progress
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Survey URL
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($participations as $participation)
                    @php 
                        $participant = $participation->participant;
                        $isAcademic = $participation->participant_type === \App\Models\Academic::class;
                        $isEmployerContact = $participation->participant_type === \App\Models\EmployerContact::class;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 {{ $isAcademic ? 'bg-blue-100 dark:bg-blue-900' : 'bg-purple-100 dark:bg-purple-900' }} rounded-full flex items-center justify-center">
                                    <span class="{{ $isAcademic ? 'text-blue-600 dark:text-blue-400' : 'text-purple-600 dark:text-purple-400' }} font-medium">
                                        {{ strtoupper(substr($participant->given_name ?? '', 0, 1) . substr($participant->family_name ?? '', 0, 1)) }}
                                    </span>
                                </div>
                                <div class="ml-4">
                                    @if($isAcademic)
                                        <a href="{{ route('academics.show', $participant) }}" 
                                           class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                            {{ $participant->given_name }} {{ $participant->family_name }}
                                        </a>
                                    @else
                                        <a href="{{ route('employer-contacts.show', $participant) }}" 
                                           class="text-sm font-medium text-gray-900 dark:text-white hover:text-purple-600 dark:hover:text-purple-400">
                                            {{ $participant->given_name }} {{ $participant->family_name }}
                                        </a>
                                    @endif
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $participant->primary_email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            @if($isAcademic)
                                {{ $participant->university?->name ?? 'N/A' }}
                            @else
                                {{ $participant->employer?->name ?? 'N/A' }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            @if($isAcademic)
                                {{ $participant->university?->country ? (academic_options('countries')[$participant->university->country] ?? $participant->university->country) : 'N/A' }}
                            @else
                                {{ $participant->country ? (academic_options('countries')[$participant->country] ?? $participant->country) : 'N/A' }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                    'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                    'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$participation->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($participation->status !== 'pending')
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 dark:bg-gray-600 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $participation->getProgressPercentage() }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $participation->current_page }}/10
                                    </span>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">Not started</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($participation->unique_survey_url)
                                <div class="flex items-center space-x-2">
                                    <a href="{{ $participation->unique_survey_url }}" target="_blank" 
                                       class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 truncate max-w-[150px]"
                                       title="{{ $participation->unique_survey_url }}">
                                        View Survey
                                    </a>
                                    <button onclick="copyToClipboard('{{ $participation->unique_survey_url }}')" 
                                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">Not set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- Start Wizard -->
                                @if($isAcademic)
                                    <a href="{{ route('qs-surveys.academic.page', ['academic' => $participant, 'page' => $participation->current_page ?: 1]) }}" 
                                       class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                       title="Open Survey Wizard">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                @else
                                    <a href="{{ route('qs-surveys.employer.page', ['employerContact' => $participant, 'page' => $participation->current_page ?: 1]) }}" 
                                       class="text-purple-600 hover:text-purple-900 dark:text-purple-400 dark:hover:text-purple-300"
                                       title="Open Survey Wizard">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                @endif
                                
                                <!-- Status Dropdown -->
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg z-10 border border-gray-200 dark:border-gray-700">
                                        <div class="py-1">
                                            <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="pending">
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    Mark as Pending
                                                </button>
                                            </form>
                                            <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="in_progress">
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    Mark as In Progress
                                                </button>
                                            </form>
                                            <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    Mark as Completed
                                                </button>
                                            </form>
                                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                                            <button type="button"
                                                    onclick="showDeleteParticipantModal('{{ route('qs-surveys.participants.remove', [$qsSurvey, $participation]) }}', '{{ $participant->full_name ?? 'this participant' }}')"
                                                    class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                                Remove Participant
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No participants yet</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by adding {{ $qsSurvey->type === 'employer' ? 'employer contacts' : 'academics' }} to this survey.</p>
                            <div class="mt-6">
                                <a href="{{ $qsSurvey->type === 'employer' ? route('qs-surveys.participants.add-employers', $qsSurvey) : route('qs-surveys.participants.add-academics', $qsSurvey) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Add Participants
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($participations->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $participations->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show toast notification
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        toast.textContent = 'URL copied to clipboard!';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    });
}
</script>

<!-- Delete Participant Confirmation Modal -->
<div id="deleteParticipantModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Remove Participant</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to remove:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="participantNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will remove the participant from this survey.</p>
        </div>

        <form id="deleteParticipantForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteParticipantModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteParticipant()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Remove Participant
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteParticipantModal(action, participantName) {
    document.getElementById('deleteParticipantForm').action = action;
    document.getElementById('participantNameToDelete').textContent = participantName;
    document.getElementById('deleteParticipantModal').classList.remove('hidden');
}

function hideDeleteParticipantModal() {
    document.getElementById('deleteParticipantModal').classList.add('hidden');
}

function confirmDeleteParticipant() {
    // Second confirmation
    if (confirm('FINAL CONFIRMATION: Are you sure you want to remove this participant? This action cannot be undone!')) {
        document.getElementById('deleteParticipantForm').submit();
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteParticipantModal();
    }
});
</script>

@endsection

