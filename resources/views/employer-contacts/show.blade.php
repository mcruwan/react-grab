@extends('layouts.app')

@section('title', $contact->full_name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
            <a href="{{ route('employers.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">Employers</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('employers.show', $contact->employer) }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ $contact->employer->name }}</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 dark:text-white">{{ $contact->full_name }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $contact->full_name }}</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    {{ $contact->status === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                    {{ $contact->status === 'inactive' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}
                    {{ $contact->status === 'do_not_contact' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : '' }}">
                    {{ config("employer_options.statuses.{$contact->status}", ucfirst($contact->status)) }}
                </span>
            </div>
            <div class="flex items-center gap-2">
                @php
                    $activeEmployerSurvey = \App\Models\QsSurvey::employer()->active()->first();
                @endphp
                @if($activeEmployerSurvey)
                    <a href="{{ route('qs-surveys.employer.start', $contact) }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        Start QS Survey
                    </a>
                @endif
                <a href="{{ route('employer-contacts.edit', $contact) }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Contact Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Contact Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contact->full_name }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Employer</dt>
                            <dd class="mt-1 text-sm">
                                <a href="{{ route('employers.show', $contact->employer) }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ $contact->employer->name }}
                                </a>
                            </dd>
                        </div>

                        @if($contact->country)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contact->country_label }}</dd>
                            </div>
                        @endif

                        @if($contact->gender)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ config("employer_options.genders.{$contact->gender}", $contact->gender) }}</dd>
                            </div>
                        @endif

                        @if($contact->highest_education)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Highest Education</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ config("employer_options.education_levels.{$contact->highest_education}", $contact->highest_education) }}</dd>
                            </div>
                        @endif

                        @if($contact->graduatedFromUniversity)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Graduated From</dt>
                                <dd class="mt-1 text-sm">
                                    <a href="{{ route('universities.show', $contact->graduatedFromUniversity) }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                        {{ $contact->graduatedFromUniversity->name }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if($contact->linkedin_url)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">LinkedIn</dt>
                                <dd class="mt-1 text-sm">
                                    <a href="{{ $contact->linkedin_url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">
                                        View Profile
                                    </a>
                                </dd>
                            </div>
                        @endif

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Manages Staff</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contact->manages_staff ? 'Yes' : 'No' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Consent Status</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ config("employer_options.consent_statuses.{$contact->consent_status}", $contact->consent_status) }}</dd>
                        </div>
                    </dl>

                    @if($contact->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white whitespace-pre-line">{{ $contact->notes }}</dd>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Survey Participations -->
            @if($contact->qsSurveyParticipations->count() > 0)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Survey Participations</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Survey</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Added</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($contact->qsSurveyParticipations as $participation)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('qs-surveys.show', $participation->qsSurvey) }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                                {{ $participation->qsSurvey->name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $participation->status === 'completed' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : '' }}
                                                {{ $participation->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : '' }}
                                                {{ $participation->status === 'in_progress' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $participation->created_at->format('M d, Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Email Management Sidebar -->
        <div class="lg:col-span-1">
            @include('employer-contacts.partials.emails', ['contact' => $contact])
        </div>
    </div>
</div>
@endsection
