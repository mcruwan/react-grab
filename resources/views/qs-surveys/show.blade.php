@extends('layouts.app')

@section('title', $qsSurvey->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8" x-data="surveyParticipants()">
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
            <!-- Check IP Button -->
            <button type="button"
                    @click="openCheckIpModal()"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
                Check IP
            </button>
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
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
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-4">
                <dt class="text-xs text-gray-500 dark:text-gray-400 mb-1">With Survey URL</dt>
                <dd class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $qsSurvey->participations->filter(fn($p) => $p->surveyUrls->count() > 0)->count() }}</dd>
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
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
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

                        <!-- URL Filter -->
                        <select 
                            x-model="urlFilter" 
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all">All URLs</option>
                            <option value="with_url">With URL</option>
                            <option value="without_url">Without URL</option>
                        </select>
                    </div>
                </div>
            </div>
                
            @if($qsSurvey->participations->count() > 0)
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Participant</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Subject & Rank</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                    IP Address
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider min-w-[280px]">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    Survey URL
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Progress</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Wizard</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($qsSurvey->participations as $participation)
                            @php
                                $academic = $participation->participant;
                                $subjectCategories = $academic?->broad_subject_categories ?? [];
                                $primarySubject = count($subjectCategories) > 0 ? config("academic_options.broad_subject_categories.{$subjectCategories[0]}", $subjectCategories[0]) : null;
                                $rankLabel = $academic?->academic_rank ? config("academic_options.academic_ranks.{$academic->academic_rank}", $academic->academic_rank) : null;
                                $countryLabel = $academic?->country ? config("academic_options.countries.{$academic->country}", $academic->country) : null;
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50" 
                                x-show="matchesFilters('{{ $academic?->full_name ?? 'Unknown' }}', '{{ $academic?->university?->name ?? '' }}', '{{ $participation->status }}', {{ $participation->surveyUrls->count() > 0 ? 'true' : 'false' }})"
                                data-participant="{{ $academic?->full_name ?? 'Unknown' }}"
                                data-university="{{ $academic?->university?->name ?? '' }}"
                                data-status="{{ $participation->status }}"
                                data-has-url="{{ $participation->surveyUrls->count() > 0 ? '1' : '0' }}">
                                <td class="px-4 py-3">
                                    <a href="{{ $academic ? route('academics.show', $academic) : '#' }}" class="group">
                                        <div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                            {{ $academic?->title ? config("academic_options.titles.{$academic->title}", $academic->title) . ' ' : '' }}{{ $academic?->full_name ?? 'Unknown' }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $academic?->university?->name ?? '' }}
                                        </div>
                                        @if($academic?->primary_email)
                                            <div class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[180px]" title="{{ $academic->primary_email }}">
                                                {{ $academic->primary_email }}
                                            </div>
                                        @endif
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    @if($primarySubject)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300 mb-1">
                                            {{ Str::limit($primarySubject, 18) }}
                                        </span>
                                    @endif
                                    @if($rankLabel)
                                        <div class="text-xs text-gray-600 dark:text-gray-400">{{ $rankLabel }}</div>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($academic?->university?->country)
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $countryLabel ?? $academic->university->country }}</span>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        {{ $participation->status === 'completed' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                                        {{ $participation->status === 'in_progress' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : '' }}
                                        {{ $participation->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                                    </span>
                                </td>
                                <!-- IP Address Cell -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($participation->ip_address)
                                        <span class="font-mono text-xs text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">
                                            {{ $participation->ip_address }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-500">—</span>
                                    @endif
                                </td>
                                <!-- Survey URL Cell -->
                                <td class="px-4 py-3">
                                    @php
                                        $surveyUrls = $participation->surveyUrls;
                                        $urlCount = $surveyUrls->count();
                                        $latestUrl = $surveyUrls->first();
                                        $urlsJson = $surveyUrls->map(fn($u) => [
                                            'id' => $u->id, 
                                            'url' => $u->url, 
                                            'received_at' => $u->received_at ? $u->received_at->format('Y-m-d') : '', 
                                            'status' => $u->status, 
                                            'notes' => $u->notes ?? '', 
                                            'sequence' => $u->sequence
                                        ])->values()->toArray();
                                    @endphp
                                    
                                    @if($urlCount > 0)
                                        <div class="space-y-1">
                                            <!-- Latest URL (always shown) -->
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        <!-- Status indicator -->
                                                        <span class="inline-flex w-2 h-2 rounded-full flex-shrink-0
                                                            {{ $latestUrl->status === 'active' ? 'bg-green-500' : '' }}
                                                            {{ $latestUrl->status === 'broken' ? 'bg-red-500' : '' }}
                                                            {{ $latestUrl->status === 'expired' ? 'bg-gray-400' : '' }}
                                                            {{ $latestUrl->status === 'used' ? 'bg-blue-500' : '' }}"
                                                            title="{{ ucfirst($latestUrl->status) }}"></span>
                                                        <!-- URL displayed as non-clickable text (DO NOT make this a link - QS tracks clicks) -->
                                                        <div class="text-sm text-gray-700 dark:text-gray-300 truncate max-w-[180px] font-mono bg-gray-50 dark:bg-gray-900/50 px-2 py-1 rounded select-all cursor-text"
                                                             title="{{ $latestUrl->url }}">
                                                            {{ Str::limit($latestUrl->url, 35) }}
                                                        </div>
                                                    </div>
                                                    @if($latestUrl->received_at)
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 ml-3.5">
                                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                            </svg>
                                                            Received: {{ $latestUrl->received_at->format('M d, Y') }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-1 flex-shrink-0">
                                                    <!-- Copy Button -->
                                                    <button type="button" 
                                                            @click="copyToClipboard('{{ $latestUrl->url }}')"
                                                            class="p-1.5 text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/30 rounded transition-colors"
                                                            title="Copy URL to clipboard">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                        </svg>
                                                    </button>
                                                    <!-- Manage URLs Button -->
                                                    <button type="button" 
                                                            @click="openUrlsModal({{ $participation->id }}, JSON.parse(atob('{{ base64_encode(json_encode($urlsJson)) }}')))"
                                                            class="p-1.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                            title="Manage Survey URLs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Additional URLs count badge -->
                                            @if($urlCount > 1)
                                                <div class="ml-3.5">
                                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 rounded-full">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                                        </svg>
                                                        +{{ $urlCount - 1 }} more URL{{ $urlCount > 2 ? 's' : '' }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <button type="button"
                                                @click="openUrlsModal({{ $participation->id }}, [])"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Add URL
                                        </button>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-14 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-2">
                                            <div class="h-2 rounded-full {{ $participation->status === 'completed' ? 'bg-green-500' : 'bg-blue-500' }}" style="width: {{ $participation->getProgressPercentage() }}%"></div>
                                        </div>
                                        <span class="text-xs text-gray-600 dark:text-gray-400">
                                            {{ $participation->current_page }}/10
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($academic && $participation->status !== 'completed')
                                        <button type="button" 
                                                @click="openIpModal({{ $academic->id }}, '{{ addslashes($academic->given_name . ' ' . $academic->family_name) }}', '{{ $participation->ip_address ?? '' }}')"
                                                class="bg-amber-400 hover:bg-amber-500 text-black px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shadow-sm hover:shadow-md inline-flex items-center border border-amber-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            {{ $participation->status === 'in_progress' ? 'Continue' : 'Start' }}
                                        </button>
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
                                                
                                                <!-- Manage Survey URLs -->
                                                <button type="button" 
                                                        @click="open = false; $nextTick(() => openUrlsModal({{ $participation->id }}, JSON.parse(atob('{{ base64_encode(json_encode($urlsJson)) }}'))))"
                                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                                    </svg>
                                                    Manage Survey URLs
                                                </button>

                                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                                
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
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400">No participations yet.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Manage Survey URLs Modal -->
    <div x-show="showUrlsModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeUrlsModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-2xl sm:w-full mx-4 max-h-[90vh] overflow-hidden flex flex-col"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            Survey URLs
                            <span class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400" x-text="'(' + urlsList.length + ' link' + (urlsList.length !== 1 ? 's' : '') + ')'"></span>
                        </h3>
                        <button type="button" @click="closeUrlsModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Track all survey links sent to this participant. Latest link is shown first.
                    </p>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-4 overflow-y-auto flex-1">
                    <!-- Existing URLs List -->
                    <div class="space-y-3" x-show="urlsList.length > 0">
                        <template x-for="(urlItem, index) in urlsList" :key="urlItem.id || index">
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-2">
                                            <!-- Status Badge -->
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                  :class="{
                                                      'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300': urlItem.status === 'active',
                                                      'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300': urlItem.status === 'broken',
                                                      'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300': urlItem.status === 'expired',
                                                      'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300': urlItem.status === 'used'
                                                  }">
                                                <span x-text="urlItem.status.charAt(0).toUpperCase() + urlItem.status.slice(1)"></span>
                                            </span>
                                            <!-- Sequence Badge -->
                                            <span class="text-xs text-gray-400 dark:text-gray-500">
                                                #<span x-text="urlItem.sequence"></span>
                                            </span>
                                            <!-- Latest Badge -->
                                            <span x-show="index === 0" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                                Latest
                                            </span>
                                        </div>
                                        <!-- URL -->
                                        <div class="font-mono text-sm text-gray-700 dark:text-gray-300 break-all bg-white dark:bg-gray-800 px-3 py-2 rounded border border-gray-200 dark:border-gray-600 select-all cursor-text" x-text="urlItem.url"></div>
                                        <!-- Meta info -->
                                        <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                            <span x-show="urlItem.received_at" class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                Received: <span x-text="urlItem.received_at ? new Date(urlItem.received_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : ''"></span>
                                            </span>
                                            <span x-show="urlItem.notes" class="flex items-center text-gray-400">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                                </svg>
                                                <span x-text="urlItem.notes"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Actions -->
                                    <div class="flex items-center gap-1 flex-shrink-0">
                                        <button type="button" 
                                                @click="copyToClipboard(urlItem.url)"
                                                class="p-1.5 text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 rounded transition-colors"
                                                title="Copy URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="editUrlItem(index)"
                                                class="p-1.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                title="Edit URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="deleteUrlItem(urlItem.id)"
                                                class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                title="Delete URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Empty State -->
                    <div x-show="urlsList.length === 0" class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400">No survey URLs yet</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500">Add a URL below to start tracking</p>
                    </div>

                    <!-- Add New URL Section -->
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            <span x-text="editingUrlIndex !== null ? 'Edit URL' : 'Add New URL'"></span>
                        </h4>
                        
                        <form :action="getUrlFormAction()" method="POST" @submit="handleUrlSubmit">
                            @csrf
                            <input type="hidden" name="_method" :value="editingUrlIndex !== null ? 'PATCH' : 'POST'">
                            
                            <div class="space-y-4">
                                <!-- URL Field -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Survey URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="url" 
                                           name="url" 
                                           x-model="newUrl"
                                           required
                                           placeholder="https://qsnetwork.az1.qualtrics.com/jfe/..."
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Received Date -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Date Received
                                        </label>
                                        <div class="flex gap-2">
                                            <input type="date" 
                                                   name="received_at" 
                                                   x-model="newReceivedDate"
                                                   class="flex-1 px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <button type="button" 
                                                    @click="newReceivedDate = new Date().toISOString().split('T')[0]"
                                                    class="px-3 py-2 text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap">
                                                Today
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Status -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Status
                                        </label>
                                        <select name="status" 
                                                x-model="newStatus"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="active">Active</option>
                                            <option value="broken">Broken</option>
                                            <option value="expired">Expired</option>
                                            <option value="used">Used</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Notes -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Notes <span class="text-gray-400 font-normal">(optional)</span>
                                    </label>
                                    <input type="text" 
                                           name="notes" 
                                           x-model="newNotes"
                                           placeholder="e.g., Replacement link sent after original expired"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" 
                                        x-show="editingUrlIndex !== null"
                                        @click="cancelEditUrl()"
                                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                    Cancel Edit
                                </button>
                                <button type="submit" 
                                        :disabled="!newUrl"
                                        class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    <span x-text="editingUrlIndex !== null ? 'Update URL' : 'Add URL'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 flex-shrink-0 flex justify-end">
                    <button type="button" 
                            @click="closeUrlsModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete URL Confirmation Form (hidden) -->
    <form id="deleteUrlForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- IP Address Entry Modal -->
    <div x-show="showIpModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeIpModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-md sm:w-full mx-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                            Enter IP Address
                        </h3>
                        <button type="button" @click="closeIpModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-5 space-y-4">
                    <!-- Academic Name Display -->
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-3 flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300" x-text="ipAcademicName"></span>
                    </div>

                    <!-- IP Address Input -->
                    <div>
                        <label for="survey_ip_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            IP Address <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="survey_ip_address" 
                                       x-model="ipAddress"
                                       @input="validateIpFormat()"
                                       placeholder="e.g., 192.168.1.100"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                       :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': ipError && ipAddress }">
                            </div>
                            <!-- Detect IP Button -->
                            <button type="button" 
                                    @click="detectMyIp()"
                                    :disabled="ipDetecting"
                                    class="px-3 py-2.5 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
                                    title="Detect current IP address">
                                <template x-if="ipDetecting">
                                    <svg class="animate-spin h-4 w-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!ipDetecting">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </template>
                                <span x-text="ipDetecting ? 'Detecting...' : 'My IP'"></span>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Enter the IP address or click "My IP" to auto-detect
                        </p>
                        <!-- IP Format Error -->
                        <p x-show="ipError && ipAddress" x-text="ipError" class="mt-1 text-xs text-red-500"></p>
                    </div>

                    <!-- Warning Banner (shown when IP is used by someone else) -->
                    <div x-show="ipWarning" 
                         x-cloak
                         class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">IP Address Already Used</h4>
                                <p class="mt-1 text-xs text-yellow-700 dark:text-yellow-300" x-text="ipWarningMessage"></p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-xl flex justify-end gap-3">
                    <button type="button" 
                            @click="closeIpModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Cancel
                    </button>
                    <button type="button" 
                            @click="startSurveyWithIp()"
                            :disabled="!ipAddress || ipError || ipSubmitting"
                            class="px-4 py-2 text-sm font-medium text-black bg-amber-400 hover:bg-amber-500 rounded-lg transition-colors inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed border border-amber-500">
                        <template x-if="ipSubmitting">
                            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <template x-if="!ipSubmitting">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </template>
                        <span x-text="ipWarning ? 'Proceed Anyway' : 'Start Survey'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Check IP Modal (Standalone IP Check) -->
    <div x-show="showCheckIpModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeCheckIpModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-md sm:w-full mx-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Check IP Address
                        </h3>
                        <button type="button" @click="closeCheckIpModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-5 space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Check if an IP address has already been used for this survey.
                    </p>

                    <!-- IP Address Input -->
                    <div>
                        <label for="check_ip_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            IP Address
                        </label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="check_ip_address" 
                                       x-model="checkIpAddress"
                                       @input="checkIpError = ''; checkIpResult = null;"
                                       @keyup.enter="performIpCheck()"
                                       placeholder="e.g., 192.168.1.100"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            </div>
                            <!-- Detect IP Button -->
                            <button type="button" 
                                    @click="detectCheckIp()"
                                    :disabled="checkIpDetecting"
                                    class="px-3 py-2.5 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
                                    title="Detect current IP address">
                                <template x-if="checkIpDetecting">
                                    <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!checkIpDetecting">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </template>
                            </button>
                        </div>
                        <!-- Error -->
                        <p x-show="checkIpError" x-text="checkIpError" class="mt-1 text-xs text-red-500"></p>
                    </div>

                    <!-- Result Display -->
                    <div x-show="checkIpResult !== null" x-cloak>
                        <!-- IP is Used -->
                        <template x-if="checkIpResult && checkIpResult.used">
                            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">IP Already Used</h4>
                                        <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                                            This IP has been used by: <span class="font-semibold" x-text="checkIpResult?.participant_name || 'Unknown'"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- IP is Available -->
                        <template x-if="checkIpResult && !checkIpResult.used">
                            <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-lg p-4">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-green-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-medium text-green-800 dark:text-green-200">IP Available</h4>
                                        <p class="mt-1 text-sm text-green-700 dark:text-green-300">
                                            This IP address has not been used for this survey yet.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Loading State -->
                    <div x-show="checkIpChecking" class="flex items-center justify-center py-2">
                        <svg class="animate-spin h-5 w-5 text-purple-500 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Checking IP address...</span>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-xl flex justify-between">
                    <button type="button" 
                            @click="closeCheckIpModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Close
                    </button>
                    <button type="button" 
                            @click="performIpCheck()"
                            :disabled="!checkIpAddress || checkIpChecking"
                            class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                        <template x-if="checkIpChecking">
                            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <template x-if="!checkIpChecking">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </template>
                        Check IP
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification for Copy -->
    <div x-show="showCopyToast" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-4 right-4 bg-gray-900 dark:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-lg flex items-center z-50">
        <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        URL copied to clipboard!
    </div>
</div>

<script>
function surveyParticipants() {
    return {
        search: '',
        statusFilter: 'all',
        urlFilter: 'all',
        showCopyToast: false,
        
        // URLs Modal state
        showUrlsModal: false,
        urlsParticipationId: null,
        urlsList: [],
        newUrl: '',
        newReceivedDate: '',
        newStatus: 'active',
        newNotes: '',
        editingUrlIndex: null,
        editingUrlId: null,
        
        // IP Modal state (for starting survey)
        showIpModal: false,
        ipAcademicId: null,
        ipAcademicName: '',
        ipAddress: '',
        ipError: '',
        ipWarning: false,
        ipWarningMessage: '',
        ipSubmitting: false,
        ipDetecting: false,
        
        // Check IP Modal state (standalone check)
        showCheckIpModal: false,
        checkIpAddress: '',
        checkIpError: '',
        checkIpResult: null,
        checkIpChecking: false,
        checkIpDetecting: false,
        
        matchesFilters(name, university, status, hasUrl) {
            // Search filter
            if (this.search) {
                const searchLower = this.search.toLowerCase();
                const nameMatch = name.toLowerCase().includes(searchLower);
                const universityMatch = university.toLowerCase().includes(searchLower);
                if (!nameMatch && !universityMatch) return false;
            }
            
            // Status filter
            if (this.statusFilter !== 'all' && status !== this.statusFilter) {
                return false;
            }
            
            // URL filter
            if (this.urlFilter === 'with_url' && !hasUrl) {
                return false;
            }
            if (this.urlFilter === 'without_url' && hasUrl) {
                return false;
            }
            
            return true;
        },
        
        // URLs Modal Functions
        openUrlsModal(participationId, urls) {
            this.urlsParticipationId = participationId;
            this.urlsList = urls || [];
            this.resetUrlForm();
            this.showUrlsModal = true;
        },
        
        closeUrlsModal() {
            this.showUrlsModal = false;
            this.urlsParticipationId = null;
            this.urlsList = [];
            this.resetUrlForm();
        },
        
        resetUrlForm() {
            this.newUrl = '';
            this.newReceivedDate = '';
            this.newStatus = 'active';
            this.newNotes = '';
            this.editingUrlIndex = null;
            this.editingUrlId = null;
        },
        
        getUrlFormAction() {
            if (this.editingUrlId !== null) {
                return `{{ url('qs-surveys/' . $qsSurvey->id . '/participants') }}/${this.urlsParticipationId}/urls/${this.editingUrlId}`;
            }
            return `{{ url('qs-surveys/' . $qsSurvey->id . '/participants') }}/${this.urlsParticipationId}/urls`;
        },
        
        editUrlItem(index) {
            const urlItem = this.urlsList[index];
            this.editingUrlIndex = index;
            this.editingUrlId = urlItem.id;
            this.newUrl = urlItem.url;
            this.newReceivedDate = urlItem.received_at || '';
            this.newStatus = urlItem.status || 'active';
            this.newNotes = urlItem.notes || '';
        },
        
        cancelEditUrl() {
            this.resetUrlForm();
        },
        
        handleUrlSubmit(event) {
            // Form will submit normally, page will reload
            return true;
        },
        
        deleteUrlItem(urlId) {
            if (!confirm('Are you sure you want to delete this URL?')) {
                return;
            }
            
            const form = document.getElementById('deleteUrlForm');
            form.action = `{{ url('qs-surveys/' . $qsSurvey->id . '/participants') }}/${this.urlsParticipationId}/urls/${urlId}`;
            form.submit();
        },
        
        // IP Modal functions
        openIpModal(academicId, academicName, existingIp) {
            this.ipAcademicId = academicId;
            this.ipAcademicName = academicName;
            this.ipAddress = existingIp || '';
            this.ipError = '';
            this.ipWarning = false;
            this.ipWarningMessage = '';
            this.ipSubmitting = false;
            this.ipDetecting = false;
            this.showIpModal = true;
        },
        
        closeIpModal() {
            this.showIpModal = false;
            this.ipAcademicId = null;
            this.ipAcademicName = '';
            this.ipAddress = '';
            this.ipError = '';
            this.ipWarning = false;
            this.ipWarningMessage = '';
        },
        
        validateIpFormat() {
            // Reset warning when IP changes
            this.ipWarning = false;
            this.ipWarningMessage = '';
            
            if (!this.ipAddress) {
                this.ipError = '';
                return false;
            }
            
            // IPv4 pattern
            const ipv4Pattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            
            if (!ipv4Pattern.test(this.ipAddress)) {
                this.ipError = 'Please enter a valid IP address (e.g., 192.168.1.100)';
                return false;
            }
            
            this.ipError = '';
            return true;
        },
        
        async detectMyIp() {
            this.ipDetecting = true;
            this.ipError = '';
            
            try {
                // Use ipify API to detect public IP address
                const response = await fetch('https://api.ipify.org?format=json');
                const data = await response.json();
                
                if (data.ip) {
                    this.ipAddress = data.ip;
                    this.validateIpFormat();
                } else {
                    this.ipError = 'Could not detect IP address';
                }
            } catch (error) {
                console.error('Error detecting IP:', error);
                // Try alternative API
                try {
                    const altResponse = await fetch('https://api.ip.sb/ip');
                    const ip = await altResponse.text();
                    if (ip && ip.trim()) {
                        this.ipAddress = ip.trim();
                        this.validateIpFormat();
                    } else {
                        this.ipError = 'Could not detect IP address. Please enter manually.';
                    }
                } catch (altError) {
                    this.ipError = 'Could not detect IP address. Please enter manually.';
                }
            } finally {
                this.ipDetecting = false;
            }
        },
        
        async startSurveyWithIp() {
            if (!this.validateIpFormat()) {
                return;
            }
            
            this.ipSubmitting = true;
            
            try {
                const response = await fetch(`{{ url('qs-surveys/academic') }}/${this.ipAcademicId}/start-with-ip`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        ip_address: this.ipAddress,
                        confirmed: this.ipWarning, // true if warning was shown and user clicks again
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Redirect to the survey
                    window.location.href = data.redirect_url;
                } else if (data.warning) {
                    // Show warning - IP is used by someone else
                    this.ipWarning = true;
                    this.ipWarningMessage = data.message;
                    this.ipSubmitting = false;
                } else {
                    // Error
                    this.ipError = data.message || 'An error occurred';
                    this.ipSubmitting = false;
                }
            } catch (error) {
                console.error('Error starting survey:', error);
                this.ipError = 'An error occurred. Please try again.';
                this.ipSubmitting = false;
            }
        },
        
        async copyToClipboard(text) {
            try {
                await navigator.clipboard.writeText(text);
                this.showCopyToast = true;
                setTimeout(() => {
                    this.showCopyToast = false;
                }, 2000);
            } catch (err) {
                console.error('Failed to copy:', err);
            }
        },
        
        // Check IP Modal functions
        openCheckIpModal() {
            this.checkIpAddress = '';
            this.checkIpError = '';
            this.checkIpResult = null;
            this.checkIpChecking = false;
            this.checkIpDetecting = false;
            this.showCheckIpModal = true;
        },
        
        closeCheckIpModal() {
            this.showCheckIpModal = false;
            this.checkIpAddress = '';
            this.checkIpError = '';
            this.checkIpResult = null;
        },
        
        async detectCheckIp() {
            this.checkIpDetecting = true;
            this.checkIpError = '';
            this.checkIpResult = null;
            
            try {
                const response = await fetch('https://api.ipify.org?format=json');
                const data = await response.json();
                
                if (data.ip) {
                    this.checkIpAddress = data.ip;
                } else {
                    this.checkIpError = 'Could not detect IP address';
                }
            } catch (error) {
                console.error('Error detecting IP:', error);
                try {
                    const altResponse = await fetch('https://api.ip.sb/ip');
                    const ip = await altResponse.text();
                    if (ip && ip.trim()) {
                        this.checkIpAddress = ip.trim();
                    } else {
                        this.checkIpError = 'Could not detect IP address';
                    }
                } catch (altError) {
                    this.checkIpError = 'Could not detect IP address';
                }
            } finally {
                this.checkIpDetecting = false;
            }
        },
        
        async performIpCheck() {
            if (!this.checkIpAddress) {
                this.checkIpError = 'Please enter an IP address';
                return;
            }
            
            // Basic IP validation
            const ipv4Pattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            if (!ipv4Pattern.test(this.checkIpAddress)) {
                this.checkIpError = 'Please enter a valid IP address';
                return;
            }
            
            this.checkIpChecking = true;
            this.checkIpError = '';
            this.checkIpResult = null;
            
            try {
                const response = await fetch('{{ route("qs-surveys.check-ip", $qsSurvey) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        ip_address: this.checkIpAddress,
                    }),
                });
                
                const data = await response.json();
                this.checkIpResult = data;
            } catch (error) {
                console.error('Error checking IP:', error);
                this.checkIpError = 'An error occurred. Please try again.';
            } finally {
                this.checkIpChecking = false;
            }
        }
    };
}
</script>
@endsection
