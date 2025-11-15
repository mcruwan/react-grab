@extends('layouts.app')

@section('title', $university->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex items-start">
                @if($university->logo_url)
                    <img src="{{ $university->logo_url }}" alt="{{ $university->name }}" class="h-20 w-20 rounded object-cover mr-4">
                @else
                    <div class="h-20 w-20 rounded bg-blue-100 flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-bold text-2xl">{{ substr($university->name, 0, 2) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $university->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $university->city }}, {{ $university->country }}</p>
                    <div class="mt-2 flex gap-2">
                        @if($university->qs_world_ranking)
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                QS World #{{ $university->qs_world_ranking }}
                            </span>
                        @endif
                        @if($university->qs_asia_ranking)
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                QS Asia #{{ $university->qs_asia_ranking }}
                            </span>
                        @endif
                        <span class="px-3 py-1 bg-{{ $university->status === 'active' ? 'green' : 'gray' }}-100 text-{{ $university->status === 'active' ? 'green' : 'gray' }}-800 text-sm font-semibold rounded-full">
                            {{ ucfirst($university->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                @if(!auth()->user()->isManager())
                    <a href="{{ route('universities.edit', $university) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Edit
                    </a>
                @endif
                @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('universities.destroy', $university) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Delete
                        </button>
                    </form>
                @endif
                <a href="{{ route('universities.index') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- QS Ranking Scores -->
            @if($university->qs_overall_score)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">QS Ranking Scores</h2>
                <div class="grid grid-cols-2 gap-4">
                    @if($university->qs_overall_score)
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">Overall Score</dt>
                            <dd class="mt-1 text-2xl font-bold text-blue-600">{{ $university->qs_overall_score }}</dd>
                        </div>
                    @endif
                    @if($university->academic_reputation_score)
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">Academic Reputation</dt>
                            <dd class="mt-1 text-2xl font-bold text-purple-600">{{ $university->academic_reputation_score }}</dd>
                        </div>
                    @endif
                    @if($university->employer_reputation_score)
                        <div class="bg-green-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">Employer Reputation</dt>
                            <dd class="mt-1 text-2xl font-bold text-green-600">{{ $university->employer_reputation_score }}</dd>
                        </div>
                    @endif
                    @if($university->citations_per_faculty_score)
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">Citations per Faculty</dt>
                            <dd class="mt-1 text-2xl font-bold text-yellow-600">{{ $university->citations_per_faculty_score }}</dd>
                        </div>
                    @endif
                    @if($university->international_faculty_ratio_score)
                        <div class="bg-indigo-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">International Faculty</dt>
                            <dd class="mt-1 text-2xl font-bold text-indigo-600">{{ $university->international_faculty_ratio_score }}</dd>
                        </div>
                    @endif
                    @if($university->international_student_ratio_score)
                        <div class="bg-pink-50 p-4 rounded-lg">
                            <dt class="text-sm font-medium text-gray-600">International Students</dt>
                            <dd class="mt-1 text-2xl font-bold text-pink-600">{{ $university->international_student_ratio_score }}</dd>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Statistics -->
            @if($university->total_students || $university->total_faculty)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Statistics</h2>
                <dl class="grid grid-cols-2 gap-4">
                    @if($university->total_students)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Students</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($university->total_students) }}</dd>
                        </div>
                    @endif
                    @if($university->total_faculty)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Faculty</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($university->total_faculty) }}</dd>
                        </div>
                    @endif
                    @if($university->international_students_count)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">International Students</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($university->international_students_count) }}</dd>
                        </div>
                    @endif
                    @if($university->international_faculty_count)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">International Faculty</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($university->international_faculty_count) }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            @endif

            <!-- Academics from this University -->
            @if($university->academics->count() > 0)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Academics ({{ $university->academics->count() }})</h2>
                <div class="space-y-3">
                    @foreach($university->academics as $academic)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <div class="flex items-center">
                                @if($academic->profile_photo)
                                    <img src="{{ asset('storage/' . $academic->profile_photo) }}" class="h-10 w-10 rounded-full object-cover mr-3">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                        <span class="text-blue-600 font-medium text-sm">{{ substr($academic->given_name, 0, 1) }}{{ substr($academic->family_name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $academic->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $academic->department ?? 'N/A' }}</div>
                                </div>
                            </div>
                            <a href="{{ route('academics.show', $academic) }}" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                <dl class="space-y-3">
                    @if($university->established_year)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Established</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $university->established_year }}</dd>
                        </div>
                    @endif
                    @if($university->type)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ config('academic_options.university_types')[$university->type] ?? ucfirst($university->type) }}</dd>
                        </div>
                    @endif
                    @if($university->website_url)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Website</dt>
                            <dd class="mt-1 text-sm"><a href="{{ $university->website_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">Visit Website</a></dd>
                        </div>
                    @endif
                    @if($university->research_output)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Research Output</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ config('academic_options.research_output')[$university->research_output] ?? ucfirst($university->research_output) }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Additional Information -->
            @if($university->description || $university->notes)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Additional Information</h2>
                @if($university->description)
                    <div class="mb-4">
                        <dt class="text-sm font-medium text-gray-500 mb-1">Description</dt>
                        <dd class="text-sm text-gray-900">{{ $university->description }}</dd>
                    </div>
                @endif
                @if($university->notes)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Notes</dt>
                        <dd class="text-sm text-gray-900">{{ $university->notes }}</dd>
                    </div>
                @endif
            </div>
            @endif

            <!-- Metadata -->
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Record Information</h3>
                <dl class="space-y-2 text-xs text-gray-600">
                    <div>
                        <dt class="inline">Created:</dt>
                        <dd class="inline">{{ $university->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="inline">Updated:</dt>
                        <dd class="inline">{{ $university->updated_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

