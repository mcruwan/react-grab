@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8 max-w-3xl">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('settings.spotlight.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm mb-2 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Spotlights
                </a>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add Spotlight University</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Configure a university to appear with priority in survey voting</p>
            </div>

            @if($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('settings.spotlight.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
                @csrf

                <!-- Survey Selection -->
                <div>
                    <label for="qs_survey_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Survey <span class="text-red-500">*</span>
                    </label>
                    <select name="qs_survey_id" id="qs_survey_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a survey...</option>
                        @foreach($surveys as $survey)
                            <option value="{{ $survey->id }}" {{ old('qs_survey_id') == $survey->id ? 'selected' : '' }}>
                                {{ $survey->name }} ({{ $survey->year }}) - {{ ucfirst($survey->type) }}
                                @if($survey->status === 'active') [Active] @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Choose which survey this spotlight applies to</p>
                </div>

                <!-- University Selection -->
                <div>
                    <label for="university_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        University <span class="text-red-500">*</span>
                    </label>
                    <select name="university_id" id="university_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a university...</option>
                        @foreach($universities as $university)
                            <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
                                {{ $university->name }} ({{ $university->country }})
                                @if($university->qs_world_ranking) - QS #{{ $university->qs_world_ranking }} @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Select from active universities in the database</p>
                </div>

                <!-- Target Exposures -->
                <div>
                    <label for="target_exposures" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Target Exposures <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="target_exposures" id="target_exposures" min="1" max="10000" 
                        value="{{ old('target_exposures', 100) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">How many times should this university appear to academics? (1-10,000)</p>
                </div>

                <!-- Participant Type -->
                <div>
                    <label for="participant_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Participant Type <span class="text-red-500">*</span>
                    </label>
                    <select name="participant_type" id="participant_type" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="App\Models\Academic" {{ old('participant_type', 'App\Models\Academic') === 'App\Models\Academic' ? 'selected' : '' }}>
                            Academic Survey
                        </option>
                        <option value="App\Models\Employer" {{ old('participant_type') === 'App\Models\Employer' ? 'selected' : '' }} disabled>
                            Employer Survey (Coming Soon)
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Which type of survey participants will see this spotlight</p>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Initial Status <span class="text-red-500">*</span>
                    </label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="status" value="active" {{ old('status', 'active') === 'active' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                            <span class="ml-1 text-xs text-gray-500">(Start immediately)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="status" value="paused" {{ old('status') === 'paused' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Paused</span>
                            <span class="ml-1 text-xs text-gray-500">(Configure now, activate later)</span>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Notes <span class="text-gray-400">(Optional)</span>
                    </label>
                    <textarea name="notes" id="notes" rows="3" maxlength="1000"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Add any notes about why this university is being spotlighted...">{{ old('notes') }}</textarea>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm text-blue-700 dark:text-blue-300">
                            <p class="font-medium mb-1">How Spotlight Works:</p>
                            <ul class="list-disc list-inside space-y-1 text-blue-600 dark:text-blue-400">
                                <li>The university will appear in voting lists until target exposures are reached</li>
                                <li>It will show as domestic or international based on each academic's country</li>
                                <li>Position in the list is randomized (no visual distinction)</li>
                                <li>Each academic only sees the spotlight once</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('settings.spotlight.index') }}" 
                        class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Create Spotlight
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


