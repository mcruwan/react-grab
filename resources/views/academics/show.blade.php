@extends('layouts.app')

@section('title', $academic->full_name)

@section('content')
<div class="flex min-h-screen">
    <!-- Left Sidebar Navigation -->
    @include('academics.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-7xl">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex justify-between items-start">
                        <div class="flex items-start">
                            @if($academic->profile_photo)
                                <img src="{{ asset('storage/' . $academic->profile_photo) }}" alt="{{ $academic->full_name }}" class="h-16 w-16 rounded-full object-cover mr-4">
                            @else
                                <div class="h-16 w-16 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-4">
                                    <span class="text-blue-600 dark:text-blue-400 font-bold text-xl">{{ substr($academic->given_name, 0, 1) }}{{ substr($academic->family_name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Overview</h1>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $academic->job_title ?? 'Academic' }} 
                                    @if($academic->university)
                                        at {{ $academic->university->name }}
                                    @endif
                                </p>
                                <div class="mt-2">
                                    <span class="px-3 py-1 {{ $academic->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : '' }}
                                        {{ $academic->status === 'inactive' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : '' }}
                                        {{ $academic->status === 'do_not_contact' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : '' }} text-xs font-semibold rounded-full">
                                        {{ str_replace('_', ' ', ucwords($academic->status, '_')) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            @if(!auth()->user()->isManager())
                                <a href="{{ route('academics.edit', $academic) }}" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                                    Edit
                                </a>
                            @endif
                            @if(auth()->user()->isSuperAdmin())
                                <button type="button" 
                                        onclick="showDeleteAcademicModal('{{ route('academics.destroy', $academic) }}', '{{ $academic->name }}')"
                                        class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Email Addresses -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Email Addresses</h2>
                @if($academic->emails->count() > 0)
                    <div class="space-y-3">
                        @foreach($academic->emails as $email)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-gray-900 dark:text-white">{{ $email->email }}</span>
                                    @if($email->is_verified)
                                        <span class="ml-2 px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-xs rounded-full">Verified</span>
                                    @endif
                                    <span class="ml-2 px-2 py-1 {{ $email->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }} text-xs rounded-full">
                                        {{ ucfirst($email->status) }}
                                    </span>
                                </div>
                                @if(!$email->is_verified)
                                    <form action="{{ route('academics.emails.verify', [$academic, $email]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">Verify</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400">No email addresses on file.</p>
                @endif
            </div>

            <!-- Professional Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Professional Information</h2>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">University</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->university->name ?? 'Not specified' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Department</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->department ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Job Title</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->job_title ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Job Classification</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->job_classification ? (academic_options('job_classifications')[$academic->job_classification] ?? $academic->job_classification) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Academic Rank (Internal)</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->academic_rank ? str_replace('_', ' ', ucwords($academic->academic_rank, '_')) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Years in Academia</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->years_in_academia ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Education Level Focus</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->education_level_focus ? (academic_options('education_level_focus')[$academic->education_level_focus] ?? $academic->education_level_focus) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Location</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->location ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Subject Expertise (QS-Aligned) -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Regional & Subject Expertise</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Regional Knowledge</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $academic->regional_knowledge_main ? (academic_options('regional_knowledge_main')[$academic->regional_knowledge_main] ?? $academic->regional_knowledge_main) : 'N/A' }}
                            @if($academic->regional_knowledge_sub)
                                @php
                                    $subRegions = academic_options('regional_knowledge_sub')[$academic->regional_knowledge_main] ?? [];
                                @endphp
                                @if(isset($subRegions[$academic->regional_knowledge_sub]))
                                    <br><span class="text-xs text-gray-600 dark:text-gray-400">{{ $subRegions[$academic->regional_knowledge_sub] }}</span>
                                @endif
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Broad Subject Categories</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->broad_subject_categories && is_array($academic->broad_subject_categories) && count($academic->broad_subject_categories) > 0)
                                @foreach($academic->broad_subject_categories as $category)
                                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 text-sm rounded-full">
                                        {{ academic_options('broad_subject_categories')[$category] ?? $category }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-sm text-gray-500 dark:text-gray-400">None specified</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Specific Subjects (Max 2)</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->specific_subject_1)
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-sm rounded-full">
                                    {{ academic_options('specific_subjects')[$academic->specific_subject_1] ?? $academic->specific_subject_1 }}
                                </span>
                            @endif
                            @if($academic->specific_subject_2)
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-sm rounded-full">
                                    {{ academic_options('specific_subjects')[$academic->specific_subject_2] ?? $academic->specific_subject_2 }}
                                </span>
                            @endif
                            @if(!$academic->specific_subject_1 && !$academic->specific_subject_2)
                                <span class="text-sm text-gray-500 dark:text-gray-400">None specified</span>
                            @endif
                        </dd>
                    </div>
                    @if($academic->subject_sub_specializations && is_array($academic->subject_sub_specializations) && count($academic->subject_sub_specializations) > 0)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sub-Specializations</dt>
                            <dd class="mt-1 space-y-2">
                                @foreach($academic->subject_sub_specializations as $subject => $specs)
                                    @if(is_array($specs) && count($specs) > 0)
                                        <div>
                                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                                {{ academic_options('specific_subjects')[$subject] ?? $subject }}:
                                            </span>
                                            <div class="flex flex-wrap gap-1 mt-1">
                                                @foreach($specs as $spec)
                                                    <span class="px-2 py-0.5 bg-purple-100 dark:bg-purple-900/20 text-purple-800 dark:text-purple-300 text-xs rounded">
                                                        {{ academic_options("subject_sub_specializations.{$subject}.{$spec}") ?? $spec }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </dd>
                        </div>
                    @endif
                    @if($academic->specialized_in)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Specialized In</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->specialized_in }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Specialization Areas</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @if($academic->research)
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 text-xs rounded-full">Research</span>
                            @endif
                            @if($academic->teaching)
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-xs rounded-full">Teaching</span>
                            @endif
                            @if($academic->administration)
                                <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900/20 text-purple-800 dark:text-purple-300 text-xs rounded-full">Administration</span>
                            @endif
                            @if($academic->other)
                                <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 text-xs rounded-full">Other</span>
                            @endif
                            @if(!$academic->research && !$academic->teaching && !$academic->administration && !$academic->other)
                                <span class="text-sm text-gray-500 dark:text-gray-400">None specified</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Academic Identity -->
            @if($academic->orcid_id || $academic->website_url || $academic->linkedin_url || $academic->publications_count || $academic->h_index)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Academic Identity</h2>
                <dl class="space-y-4">
                    @if($academic->orcid_id)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ORCID iD</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->orcid_id }}</dd>
                        </div>
                    @endif
                    @if($academic->website_url)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Website</dt>
                            <dd class="mt-1 text-sm"><a href="{{ $academic->website_url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">{{ $academic->website_url }}</a></dd>
                        </div>
                    @endif
                    @if($academic->linkedin_url)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">LinkedIn</dt>
                            <dd class="mt-1 text-sm"><a href="{{ $academic->linkedin_url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">{{ $academic->linkedin_url }}</a></dd>
                        </div>
                    @endif
                    @if($academic->publications_count)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Publications Count</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->publications_count }}</dd>
                        </div>
                    @endif
                    @if($academic->h_index)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">H-Index</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->h_index }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Basic Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->title ? (academic_options('titles')[$academic->title] ?? $academic->title) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->gender ? (academic_options('genders')[$academic->gender] ?? $academic->gender) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Country (Nationality/Residence)</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->country ? (academic_options('countries')[$academic->country] ?? $academic->country) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Expertise Region</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->expertise_region ? (academic_options('expertise_regions')[$academic->expertise_region] ?? $academic->expertise_region) : 'N/A' }}</dd>
                    </div>
                    @if($academic->state_province)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                @if($academic->expertise_region === 'US')
                                    State/Territory
                                @elseif($academic->expertise_region === 'CN')
                                    Province
                                @else
                                    State/Province
                                @endif
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                @if($academic->expertise_region === 'US')
                                    {{ academic_options('us_states')[$academic->state_province] ?? $academic->state_province }}
                                @elseif($academic->expertise_region === 'CN')
                                    {{ academic_options('chinese_provinces')[$academic->state_province] ?? $academic->state_province }}
                                @else
                                    {{ $academic->state_province }}
                                @endif
                            </dd>
                        </div>
                    @endif
                    @if($academic->phone_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->phone_number }}</dd>
                        </div>
                    @endif
                    @if($academic->preferred_language)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Preferred Language</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->preferred_language }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Survey Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Survey Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Consent Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 {{ $academic->consent_status === 'consent_given' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : ($academic->consent_status === 'withdrawn' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300') }} text-xs rounded-full">
                                {{ str_replace('_', ' ', ucwords($academic->consent_status, '_')) }}
                            </span>
                        </dd>
                    </div>
                    @if($academic->source_recruitment_method)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Recruitment Source</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->source_recruitment_method }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Survey Participation</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->survey_participation_count }} times</dd>
                    </div>
                    @if($academic->last_contacted_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Contacted</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->last_contacted_date->format('M d, Y') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Social Engagement Statements -->
            @php
                $socialStatements = academic_options('social_engagement_statements');
                $socialLikert = academic_options('social_engagement_likert');
                $hasSocialData = false;
                foreach (array_keys($socialStatements) as $field) {
                    if ($academic->$field) {
                        $hasSocialData = true;
                        break;
                    }
                }
            @endphp
            @if($hasSocialData)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Social Engagement</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">QS Sustainability Rankings responses</p>
                <dl class="space-y-3">
                    @foreach($socialStatements as $field => $statement)
                        @if($academic->$field)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $statement }}</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($academic->$field === 'strongly_agree') bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300
                                        @elseif($academic->$field === 'agree') bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300
                                        @elseif($academic->$field === 'neutral') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                        @elseif($academic->$field === 'disagree') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300
                                        @else bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300
                                        @endif">
                                        {{ $socialLikert[$academic->$field] ?? $academic->$field }}
                                    </span>
                                </dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>
            @endif

            <!-- Survey Preferences -->
            @php
                $hasContactPrefs = $academic->contact_pref_insights || $academic->contact_pref_research || $academic->contact_pref_future_surveys;
                $hasOptionalSections = $academic->optional_section_online_learning || $academic->optional_section_student_flow || $academic->optional_section_student_experience;
            @endphp
            @if($hasContactPrefs || $hasOptionalSections)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Survey Preferences</h2>
                
                @if($hasContactPrefs)
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Preferences</h3>
                    <div class="space-y-2">
                        @if($academic->contact_pref_insights)
                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Receive further insights from QS
                            </div>
                        @endif
                        @if($academic->contact_pref_research)
                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Be contacted for further research
                            </div>
                        @endif
                        @if($academic->contact_pref_future_surveys)
                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Participate in future survey editions
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                @if($hasOptionalSections)
                <div>
                    <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Optional Survey Sections</h3>
                    <div class="space-y-2">
                        @foreach(academic_options('optional_sections') as $field => $label)
                            @if($academic->$field)
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ $label }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Additional Information -->
            @if($academic->influenced_decision || $academic->notes)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Additional Information</h2>
                <dl class="space-y-3">
                    @if($academic->influenced_decision)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Influenced Decision</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->influenced_decision }}</dd>
                        </div>
                    @endif
                    @if($academic->notes)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $academic->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            @endif

            <!-- Metadata -->
            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Record Information</h3>
                <dl class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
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
    </div>
</div>

<!-- Delete Academic Confirmation Modal -->
<div id="deleteAcademicModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete Academic</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="academicNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this academic record.</p>
        </div>

        <form id="deleteAcademicForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteAcademicModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteAcademic()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete Academic
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteAcademicModal(action, academicName) {
    document.getElementById('deleteAcademicForm').action = action;
    document.getElementById('academicNameToDelete').textContent = academicName;
    document.getElementById('deleteAcademicModal').classList.remove('hidden');
}

function hideDeleteAcademicModal() {
    document.getElementById('deleteAcademicModal').classList.add('hidden');
}

function confirmDeleteAcademic() {
    // Second confirmation
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this academic? This action cannot be undone!')) {
        document.getElementById('deleteAcademicForm').submit();
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteAcademicModal();
    }
});
</script>

@endsection

