@extends('layouts.app')

@section('title', $academic->full_name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex items-start">
                @if($academic->profile_photo)
                    <img src="{{ asset('storage/' . $academic->profile_photo) }}" alt="{{ $academic->full_name }}" class="h-20 w-20 rounded-full object-cover mr-4">
                @else
                    <div class="h-20 w-20 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-bold text-2xl">{{ substr($academic->given_name, 0, 1) }}{{ substr($academic->family_name, 0, 1) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $academic->full_name }}</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $academic->job_title ?? 'Academic' }} 
                        @if($academic->university)
                            at {{ $academic->university->name }}
                        @endif
                    </p>
                    <div class="mt-2">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $academic->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $academic->status === 'inactive' ? 'bg-gray-100 text-gray-800' : '' }}
                            {{ $academic->status === 'do_not_contact' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ str_replace('_', ' ', ucwords($academic->status, '_')) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                @if(!auth()->user()->isManager())
                    <a href="{{ route('academics.edit', $academic) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Edit
                    </a>
                @endif
                @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('academics.destroy', $academic) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this academic?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Delete
                        </button>
                    </form>
                @endif
                <a href="{{ route('academics.index') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Email Addresses -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Email Addresses</h2>
                @if($academic->emails->count() > 0)
                    <div class="space-y-3">
                        @foreach($academic->emails as $email)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-gray-900">{{ $email->email }}</span>
                                    @if($email->is_verified)
                                        <span class="ml-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Verified</span>
                                    @endif
                                    <span class="ml-2 px-2 py-1 bg-{{ $email->status === 'active' ? 'green' : 'gray' }}-100 text-{{ $email->status === 'active' ? 'green' : 'gray' }}-800 text-xs rounded-full">
                                        {{ ucfirst($email->status) }}
                                    </span>
                                </div>
                                @if(!$email->is_verified)
                                    <form action="{{ route('academics.emails.verify', [$academic, $email]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Verify</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No email addresses on file.</p>
                @endif
            </div>

            <!-- Professional Information -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Professional Information</h2>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">University</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->university->name ?? 'Not specified' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Department</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->department ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Job Title</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->job_title ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Job Classification</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->job_classification ? config('academic_options.job_classifications')[$academic->job_classification] : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Academic Rank (Internal)</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->academic_rank ? str_replace('_', ' ', ucwords($academic->academic_rank, '_')) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Years in Academia</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->years_in_academia ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Location</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->location ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Subject Expertise (QS-Aligned) -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Regional & Subject Expertise</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Regional Knowledge</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $academic->regional_knowledge_main ? config('academic_options.regional_knowledge_main')[$academic->regional_knowledge_main] : 'N/A' }}
                            @if($academic->regional_knowledge_sub)
                                @php
                                    $subRegions = config('academic_options.regional_knowledge_sub')[$academic->regional_knowledge_main] ?? [];
                                @endphp
                                @if(isset($subRegions[$academic->regional_knowledge_sub]))
                                    <br><span class="text-xs text-gray-600">{{ $subRegions[$academic->regional_knowledge_sub] }}</span>
                                @endif
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Broad Subject Categories</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->broad_subject_categories && is_array($academic->broad_subject_categories) && count($academic->broad_subject_categories) > 0)
                                @foreach($academic->broad_subject_categories as $category)
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                                        {{ config('academic_options.broad_subject_categories')[$category] ?? $category }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-sm text-gray-500">None specified</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Specific Subjects (Max 2)</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->specific_subject_1)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                                    {{ config('academic_options.specific_subjects')[$academic->specific_subject_1] ?? $academic->specific_subject_1 }}
                                </span>
                            @endif
                            @if($academic->specific_subject_2)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                                    {{ config('academic_options.specific_subjects')[$academic->specific_subject_2] ?? $academic->specific_subject_2 }}
                                </span>
                            @endif
                            @if(!$academic->specific_subject_1 && !$academic->specific_subject_2)
                                <span class="text-sm text-gray-500">None specified</span>
                            @endif
                        </dd>
                    </div>
                    @if($academic->specialized_in)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Specialized In</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->specialized_in }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Specialization Areas</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->research)
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Research</span>
                            @endif
                            @if($academic->teaching)
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Teaching</span>
                            @endif
                            @if($academic->administration)
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Administration</span>
                            @endif
                            @if($academic->other)
                                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">Other</span>
                            @endif
                            @if(!$academic->research && !$academic->teaching && !$academic->administration && !$academic->other)
                                <span class="text-sm text-gray-500">None specified</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Academic Identity -->
            @if($academic->orcid_id || $academic->website_url || $academic->linkedin_url || $academic->publications_count || $academic->h_index)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Academic Identity</h2>
                <dl class="space-y-4">
                    @if($academic->orcid_id)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">ORCID iD</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->orcid_id }}</dd>
                        </div>
                    @endif
                    @if($academic->website_url)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Website</dt>
                            <dd class="mt-1 text-sm"><a href="{{ $academic->website_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ $academic->website_url }}</a></dd>
                        </div>
                    @endif
                    @if($academic->linkedin_url)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">LinkedIn</dt>
                            <dd class="mt-1 text-sm"><a href="{{ $academic->linkedin_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ $academic->linkedin_url }}</a></dd>
                        </div>
                    @endif
                    @if($academic->publications_count)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Publications Count</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->publications_count }}</dd>
                        </div>
                    @endif
                    @if($academic->h_index)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">H-Index</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->h_index }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->title ? config('academic_options.titles')[$academic->title] : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Gender</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->gender ? config('academic_options.genders')[$academic->gender] : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Country (Nationality/Residence)</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->country ? config('academic_options.countries')[$academic->country] : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Expertise Region</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->expertise_region ? config('academic_options.expertise_regions')[$academic->expertise_region] : 'N/A' }}</dd>
                    </div>
                    @if($academic->phone_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->phone_number }}</dd>
                        </div>
                    @endif
                    @if($academic->preferred_language)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Preferred Language</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->preferred_language }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Survey Information -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Survey Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Consent Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 bg-{{ $academic->consent_status === 'consent_given' ? 'green' : ($academic->consent_status === 'withdrawn' ? 'red' : 'yellow') }}-100 text-{{ $academic->consent_status === 'consent_given' ? 'green' : ($academic->consent_status === 'withdrawn' ? 'red' : 'yellow') }}-800 text-xs rounded-full">
                                {{ str_replace('_', ' ', ucwords($academic->consent_status, '_')) }}
                            </span>
                        </dd>
                    </div>
                    @if($academic->source_recruitment_method)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Recruitment Source</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->source_recruitment_method }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Survey Participation</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $academic->survey_participation_count }} times</dd>
                    </div>
                    @if($academic->last_contacted_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Contacted</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->last_contacted_date->format('M d, Y') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Additional Information -->
            @if($academic->influenced_decision || $academic->social_engagement || $academic->notes)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Additional Information</h2>
                <dl class="space-y-3">
                    @if($academic->social_engagement)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Social Engagement</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ config('academic_options.social_engagement')[$academic->social_engagement] }}</dd>
                        </div>
                    @endif
                    @if($academic->influenced_decision)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Influenced Decision</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->influenced_decision }}</dd>
                        </div>
                    @endif
                    @if($academic->notes)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $academic->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            @endif

            <!-- Metadata -->
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Record Information</h3>
                <dl class="space-y-2 text-xs text-gray-600">
                    <div>
                        <dt class="inline">Created:</dt>
                        <dd class="inline">{{ $academic->created_at->format('M d, Y g:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="inline">Updated:</dt>
                        <dd class="inline">{{ $academic->updated_at->format('M d, Y g:i A') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

