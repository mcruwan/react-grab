@php
    $contact = $contact ?? null;
    $genders = \App\Models\Gender::getOptions();
    $educationLevels = \App\Models\EducationLevel::getOptions();
    $mastersGraduationTimings = \App\Models\MastersGraduationTiming::getOptions();
    $employerContactStatuses = \App\Models\EmployerContactStatus::getOptions();
    $employerConsentStatuses = \App\Models\EmployerConsentStatus::getOptions();
@endphp

<div class="space-y-6">
    <!-- Employer Selection -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label for="employer_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Employer <span class="text-red-500">*</span>
            </label>
            <select name="employer_id" 
                    id="employer_id"
                    required
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('employer_id') border-red-500 @enderror">
                <option value="">Select employer...</option>
                @foreach($employers as $emp)
                    <option value="{{ $emp->id }}" {{ old('employer_id', $contact?->employer_id ?? $employer?->id) == $emp->id ? 'selected' : '' }}>
                        {{ $emp->name }}
                    </option>
                @endforeach
            </select>
            @error('employer_id')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Personal Information Section -->
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Given Name -->
            <div>
                <label for="given_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Given Name <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="given_name" 
                       id="given_name" 
                       value="{{ old('given_name', $contact?->given_name) }}"
                       required
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('given_name') border-red-500 @enderror">
                @error('given_name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Family Name -->
            <div>
                <label for="family_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Family Name <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="family_name" 
                       id="family_name" 
                       value="{{ old('family_name', $contact?->family_name) }}"
                       required
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('family_name') border-red-500 @enderror">
                @error('family_name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Primary Email
                </label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       value="{{ old('email', $contact?->email) }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- LinkedIn URL -->
            <div>
                <label for="linkedin_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    LinkedIn URL
                </label>
                <input type="url" 
                       name="linkedin_url" 
                       id="linkedin_url" 
                       value="{{ old('linkedin_url', $contact?->linkedin_url) }}"
                       placeholder="https://linkedin.com/in/..."
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('linkedin_url') border-red-500 @enderror">
                @error('linkedin_url')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gender -->
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Gender
                </label>
                <select name="gender" 
                        id="gender"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select...</option>
                    @foreach($genders as $key => $label)
                        <option value="{{ $key }}" {{ old('gender', $contact?->gender) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Country -->
            <div>
                <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Country
                </label>
                <select name="country" 
                        id="country"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select country...</option>
                    @foreach(config('academic_options.countries', []) as $code => $name)
                        <option value="{{ $code }}" {{ old('country', $contact?->country) === $code ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Education Section -->
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Education</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Highest Education -->
            <div>
                <label for="highest_education" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Highest Education Level
                </label>
                <select name="highest_education" 
                        id="highest_education"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select...</option>
                    @foreach($educationLevels as $key => $label)
                        <option value="{{ $key }}" {{ old('highest_education', $contact?->highest_education) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Masters Graduation Timing -->
            <div>
                <label for="masters_graduation_timing" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Masters Graduation Timing
                </label>
                <select name="masters_graduation_timing" 
                        id="masters_graduation_timing"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select...</option>
                    @foreach($mastersGraduationTimings as $key => $label)
                        <option value="{{ $key }}" {{ old('masters_graduation_timing', $contact?->masters_graduation_timing) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Status Section -->
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" 
                        id="status"
                        required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($employerContactStatuses as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $contact?->status ?? 'active') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Consent Status -->
            <div>
                <label for="consent_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Consent Status
                </label>
                <select name="consent_status" 
                        id="consent_status"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($employerConsentStatuses as $key => $label)
                        <option value="{{ $key }}" {{ old('consent_status', $contact?->consent_status ?? 'pending') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Manages Staff -->
            <div>
                <label class="flex items-center">
                    <input type="hidden" name="manages_staff" value="0">
                    <input type="checkbox" 
                           name="manages_staff" 
                           value="1"
                           {{ old('manages_staff', $contact?->manages_staff) ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Manages staff</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Notes -->
    <div>
        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Notes
        </label>
        <textarea name="notes" 
                  id="notes" 
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $contact?->notes) }}</textarea>
    </div>
</div>
