@extends('layouts.app')

@section('title', 'Edit Metadata - ' . $academic->full_name)

@section('content')
<div class="flex min-h-screen">
    <!-- Left Sidebar Navigation -->
    @include('academics.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Metadata</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage system information and audit trail</p>
                </div>

                <form action="{{ route('academics.update', $academic) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Recruitment & Source Information -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Source Information</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Source Recruitment Method</label>
                                <input type="text" name="source_recruitment_method" id="field_source_recruitment_method" 
                                    value="{{ old('source_recruitment_method', $academic->source_recruitment_method ?? '') }}" 
                                    placeholder="e.g., direct_invitation, referral, ai_generated"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">How this academic was recruited or added to the system</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Contacted Date</label>
                                <input type="date" name="last_contacted_date" id="field_last_contacted_date" 
                                    value="{{ old('last_contacted_date', $academic->last_contacted_date ? $academic->last_contacted_date->format('Y-m-d') : '') }}" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Internal Notes</h2>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                            <textarea name="notes" id="field_notes" rows="4" 
                                placeholder="Internal notes about this academic (not visible to the academic)"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('notes', $academic->notes ?? '') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Add any internal notes or comments about this academic</p>
                        </div>
                    </div>

                    <!-- System Information (Read-only) -->
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">System Information</h2>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Record ID</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ $academic->id }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                <dd class="mt-1">
                                    <span class="px-3 py-1 {{ $academic->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : '' }}
                                        {{ $academic->status === 'inactive' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}
                                        {{ $academic->status === 'do_not_contact' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : '' }}
                                        {{ $academic->status === 'draft' ? 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300' : '' }} text-xs font-semibold rounded-full">
                                        {{ str_replace('_', ' ', ucwords($academic->status, '_')) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created At</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->created_at->format('M d, Y g:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->updated_at->format('M d, Y g:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Consent Status</dt>
                                <dd class="mt-1">
                                    <span class="px-3 py-1 {{ $academic->consent_status === 'consent_given' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : ($academic->consent_status === 'withdrawn' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300') }} text-xs font-semibold rounded-full">
                                        {{ str_replace('_', ' ', ucwords($academic->consent_status, '_')) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Survey Participation Count</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->survey_participation_count ?? 0 }} times</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Activity Logs -->
                    @if($academic->activityLogs && $academic->activityLogs->count() > 0)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Activity Log</h2>
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @foreach($academic->activityLogs as $log)
                                <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div class="flex-shrink-0 mr-3">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-gray-900 dark:text-white">
                                            <span class="font-medium">{{ $log->user->name ?? 'System' }}</span>
                                            <span class="text-gray-600 dark:text-gray-400">{{ $log->description }}</span>
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            {{ $log->created_at->format('M d, Y g:i A') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Form Actions -->
                    <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Update Metadata
                        </button>
                        <a href="{{ route('academics.show', $academic) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

