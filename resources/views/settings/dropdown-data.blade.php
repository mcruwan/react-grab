@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden">
    <!-- Left Sidebar Navigation -->
    <div class="w-64 bg-white border-r border-gray-200 overflow-y-auto">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">
                <a href="{{ route('settings.index') }}" class="hover:text-blue-600">Settings</a>
            </h2>
            
            <nav class="space-y-2">
                <!-- User Management Section -->
                <a href="{{ route('settings.users.index') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition-colors {{ request()->is('settings/users*') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>User Management</span>
                    </div>
                </a>

                <!-- Data Management Section -->
                <a href="{{ route('settings.dropdown-data') }}" 
                    class="block px-4 py-2.5 text-sm rounded-lg bg-blue-50 text-blue-700 font-medium">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <span>Dropdown Data</span>
                    </div>
                </a>

                <!-- UI Examples Section -->
                @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <a href="{{ route('settings.ui-examples') }}" 
                    class="block px-4 py-2.5 text-sm text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition-colors {{ request()->is('settings/ui-examples*') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                        </svg>
                        <span>UI Examples</span>
                    </div>
                </a>
                @endif
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50">
        <div class="p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Dropdown Data Management</h1>
                <p class="text-sm text-gray-600 mt-1">Manage all dropdown options used throughout the system</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Academic Options Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Academic Options</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('settings.options.index', 'titles') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Titles</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Prof., Dr., Mr., Ms., etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'genders') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Genders</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Gender options</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'academic-ranks') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Academic Ranks</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Professor, Associate, Assistant, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'job-classifications') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Job Classifications</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Teaching, Research, Administration</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'academic-statuses') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Academic Statuses</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Active, Inactive, Pending, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'social-engagement-options') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Social Engagement</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Strongly agree, Agree, Neutral, etc.</p>
                    </a>
                </div>
            </div>

            <!-- Geography Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Geography</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('settings.options.index', 'regions') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Regions</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Main regions and sub-regions</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'countries') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Countries</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">All countries</p>
                    </a>
                </div>
            </div>

            <!-- Subject Options Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Subjects</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('settings.options.index', 'subject-categories') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Subject Categories</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Broad subject categories</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'subjects') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Specific Subjects</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">60+ specific subjects</p>
                    </a>
                </div>
            </div>

            <!-- University Options Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">University Options</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('settings.options.index', 'university-types') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">University Types</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Public, Private, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'university-statuses') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">University Statuses</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Active, Verified, Pending, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'research-output-levels') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Research Output Levels</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Very High, High, Medium, Low</p>
                    </a>
                </div>
            </div>

            <!-- Other Options Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Other Options</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('settings.options.index', 'consent-statuses') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Consent Statuses</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Consent given, Not given, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'email-statuses') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Email Statuses</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Active, Verified, Bounced, etc.</p>
                    </a>

                    <a href="{{ route('settings.options.index', 'languages') }}" class="block bg-white rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-medium text-gray-900">Languages</h3>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Languages for communication</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

