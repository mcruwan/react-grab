@extends('layouts.app')

@section('title', $plan->name . ' - Plan Overview')

@section('content')
@php
    $isAcademic = $qsSurvey->type === 'academic';
    $gradientFrom = $isAcademic ? 'from-blue-500' : 'from-purple-500';
    $gradientTo = $isAcademic ? 'to-cyan-500' : 'to-pink-500';
    $accentColor = 'purple';
    $totalTarget = $plan->total_target_quota;
    $percentage = $totalTarget > 0 ? round(($totalProgress / $totalTarget) * 100) : 0;
@endphp

<div class="flex h-full overflow-hidden min-h-0">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $plan->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ ucfirst($qsSurvey->type) }} Plan for {{ $qsSurvey->year }}
                    </p>
                    @if($plan->copiedFrom)
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2"/>
                            </svg>
                            Copied from: {{ $plan->copiedFrom->name }} ({{ $plan->copiedFrom->survey?->year ?? 'N/A' }})
                        </p>
                    @endif
                </div>
                <a href="{{ route('qs-surveys.plan.edit', $qsSurvey) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Plan
                </a>
            </div>

            {{-- Status Badge --}}
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    {{ $plan->status === 'draft' ? 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' : '' }}
                    {{ $plan->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : '' }}
                    {{ $plan->status === 'completed' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : '' }}">
                    {{ ucfirst($plan->status) }}
                </span>
            </div>

            {{-- Overall Progress Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Overall Progress</h2>
                    
                    <div class="flex items-center gap-8">
                        {{-- Progress Circle --}}
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none" class="text-gray-200 dark:text-gray-700"/>
                                <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none" stroke-linecap="round" stroke-dasharray="351.86" stroke-dashoffset="{{ 351.86 - (351.86 * min($percentage, 100) / 100) }}" class="text-purple-500"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $percentage }}%</span>
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="grid grid-cols-2 gap-6 flex-1">
                            <div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Target</div>
                                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalTarget) }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Current Progress</div>
                                <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{ number_format($totalProgress) }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Regions</div>
                                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $plan->regions->count() }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Universities</div>
                                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $plan->universities->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Progress by Region --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Progress by Region</h2>
                    
                    @if(count($progressByRegion) > 0)
                        <div class="space-y-4">
                            @foreach($progressByRegion as $slug => $data)
                                <div class="p-4 bg-gray-50 dark:bg-gray-900/30 rounded-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-medium text-gray-900 dark:text-white">{{ $data['region']->region_name }}</span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $data['progress'] }} / {{ $data['target'] }} ({{ $data['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                        <div class="h-2.5 rounded-full bg-purple-500" style="width: {{ min($data['percentage'], 100) }}%"></div>
                                    </div>
                                    <div class="mt-2 flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                                        <span>{{ $data['region']->countries->count() }} countries</span>
                                        @if($data['region']->hasQuotaMismatch())
                                            <span class="text-amber-600 dark:text-amber-400 flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                Country quotas exceed region target
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400 mb-4">No countries added yet</p>
                            <a href="{{ route('qs-surveys.plan.countries', $qsSurvey) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add Countries
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Plan Notes --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden" x-data="{ editing: false, notes: @js($plan->notes ?? '') }">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Plan Notes</h2>
                        <button @click="editing = !editing" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                            <span x-show="!editing">Edit</span>
                            <span x-show="editing">Cancel</span>
                        </button>
                    </div>
                    
                    <div x-show="!editing">
                        @if($plan->notes)
                            <div class="prose dark:prose-invert max-w-none text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ $plan->notes }}</div>
                        @else
                            <p class="text-sm text-gray-500 dark:text-gray-400 italic">No notes yet. Click "Edit" to add notes.</p>
                        @endif
                    </div>
                    
                    <form x-show="editing" @submit.prevent="
                        fetch('{{ route('qs-surveys.plan.update-notes', $qsSurvey) }}', {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ notes: notes })
                        }).then(() => {
                            editing = false;
                            location.reload();
                        })
                    ">
                        <textarea x-model="notes" rows="5" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-400 focus:border-transparent transition-colors resize-none" placeholder="Add notes about this plan..."></textarea>
                        <div class="mt-3 flex justify-end">
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors">
                                Save Notes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Description --}}
            @if($plan->description)
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Description</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $plan->description }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
