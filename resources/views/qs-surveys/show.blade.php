@extends('layouts.app')

@section('title', $qsSurvey->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->name }}</h1>
            <div class="mt-2 flex items-center gap-3">
                <span class="px-2 py-1 text-xs font-medium rounded-full 
                    {{ $qsSurvey->type === 'academic' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300' }}">
                    {{ ucfirst($qsSurvey->type) }}
                </span>
                <span class="px-2 py-1 text-xs font-medium rounded-full 
                    {{ $qsSurvey->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                    {{ $qsSurvey->status === 'draft' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : '' }}
                    {{ $qsSurvey->status === 'closed' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}">
                    {{ ucfirst($qsSurvey->status) }}
                </span>
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $qsSurvey->year }}</span>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('qs-surveys.participants.add', $qsSurvey) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add Participants
            </a>
            <a href="{{ route('qs-surveys.edit', $qsSurvey) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Edit
            </a>
            <a href="{{ route('qs-surveys.index') }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Back
            </a>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Participants</dt>
                <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->participations->count() }}</dd>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completed</dt>
                <dd class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $qsSurvey->participations->where('status', 'completed')->count() }}</dd>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">In Progress</dt>
                <dd class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $qsSurvey->participations->where('status', 'in_progress')->count() }}</dd>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">Completion Rate</dt>
                <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $qsSurvey->completion_rate }}%</dd>
            </div>
        </div>

        <!-- Description -->
        @if($qsSurvey->description)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ $qsSurvey->description }}</p>
            </div>
        @endif

        <!-- Participations -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden" x-data="{ 
            search: '', 
            statusFilter: 'all',
            get filteredRows() {
                return Array.from(document.querySelectorAll('tbody tr[data-participant]')).filter(row => {
                    const name = row.dataset.participant.toLowerCase();
                    const university = row.dataset.university.toLowerCase();
                    const status = row.dataset.status;
                    const matchesSearch = this.search === '' || name.includes(this.search.toLowerCase()) || university.includes(this.search.toLowerCase());
                    const matchesStatus = this.statusFilter === 'all' || status === this.statusFilter;
                    return matchesSearch && matchesStatus;
                });
            }
        }" x-init="$watch('search', () => {
            document.querySelectorAll('tbody tr[data-participant]').forEach(row => {
                const name = row.dataset.participant.toLowerCase();
                const university = row.dataset.university.toLowerCase();
                const status = row.dataset.status;
                const matchesSearch = search === '' || name.includes(search.toLowerCase()) || university.includes(search.toLowerCase());
                const matchesStatus = statusFilter === 'all' || status === statusFilter;
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }); $watch('statusFilter', () => {
            document.querySelectorAll('tbody tr[data-participant]').forEach(row => {
                const name = row.dataset.participant.toLowerCase();
                const university = row.dataset.university.toLowerCase();
                const status = row.dataset.status;
                const matchesSearch = search === '' || name.includes(search.toLowerCase()) || university.includes(search.toLowerCase());
                const matchesStatus = statusFilter === 'all' || status === statusFilter;
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        });">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Participations</h2>
                    
                    <!-- Filters -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <!-- Search -->
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" x-model="search" placeholder="Search participant..." class="pl-9 pr-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64">
                        </div>
                        
                        <!-- Status Filter -->
                        <select 
                            x-model="statusFilter" 
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
            </div>
                
            @if($qsSurvey->participations->count() > 0)
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Participant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Started</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Survey</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($qsSurvey->participations as $participation)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50" 
                                data-participant="{{ $participation->participant?->full_name ?? 'Unknown' }}"
                                data-university="{{ $participation->participant?->university?->name ?? '' }}"
                                data-status="{{ $participation->status }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ $participation->participant ? route('academics.show', $participation->participant) : '#' }}" class="group">
                                        <div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                            {{ $participation->participant?->full_name ?? 'Unknown' }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $participation->participant?->university?->name ?? '' }}
                                        </div>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        {{ $participation->status === 'completed' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                                        {{ $participation->status === 'in_progress' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : '' }}
                                        {{ $participation->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-2">
                                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $participation->getProgressPercentage() }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $participation->current_page }}/10
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $participation->started_at?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($participation->participant && $participation->status !== 'completed')
                                        <a href="{{ route('qs-surveys.academic.start', $participation->participant) }}" class="bg-amber-400 hover:bg-amber-500 text-black px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shadow-sm hover:shadow-md inline-flex items-center border border-amber-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            {{ $participation->status === 'in_progress' ? 'Continue' : 'Start' }}
                                        </a>
                                    @elseif($participation->status === 'completed')
                                        <span class="text-green-600 dark:text-green-400 text-xs font-medium flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Done
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end space-x-2" x-data="{ open: false }">
                                        <!-- More Actions Dropdown -->
                                        <div class="relative">
                                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                                </svg>
                                            </button>
                                            <div x-show="open" @click.away="open = false" x-cloak
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="transform opacity-100 scale-100"
                                                 x-transition:leave-end="transform opacity-0 scale-95"
                                                 class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-20 border border-gray-200 dark:border-gray-700 py-1">
                                                
                                                <div class="px-3 py-2 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase">Change Status</div>
                                                
                                                <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="pending">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center {{ $participation->status === 'pending' ? 'bg-yellow-50 dark:bg-yellow-900/20' : '' }}">
                                                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>
                                                        Pending
                                                    </button>
                                                </form>
                                                <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="in_progress">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center {{ $participation->status === 'in_progress' ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                                                        <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                                                        In Progress
                                                    </button>
                                                </form>
                                                <form action="{{ route('qs-surveys.participants.status', [$qsSurvey, $participation]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center {{ $participation->status === 'completed' ? 'bg-green-50 dark:bg-green-900/20' : '' }}">
                                                        <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                                        Completed
                                                    </button>
                                                </form>
                                                
                                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                                
                                                <form action="{{ route('qs-surveys.participants.remove', [$qsSurvey, $participation]) }}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to remove this participant from the survey?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400">No participations yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

