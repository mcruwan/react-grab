@php
    $contact = $contact ?? null;
    $genders = \App\Models\Gender::getOptions();
    $educationLevels = \App\Models\EducationLevel::getOptions();
    $mastersGraduationTimings = \App\Models\MastersGraduationTiming::getOptions();
    $employerContactStatuses = \App\Models\EmployerContactStatus::getOptions();
    $employerConsentStatuses = \App\Models\EmployerConsentStatus::getOptions();
    $countries = \App\Models\Country::getOptions();
    $universities = \App\Models\University::active()->orderBy('name')->get(['id', 'name']);
    $hiringDecisionLevels = \App\Models\HiringDecisionLevel::getOptions();
    $recruitmentRegions = \App\Models\RecruitmentRegion::getOptions();
    $graduateBusinessPrograms = \App\Models\GraduateBusinessProgram::getOptions();
    $hiringFunctions = \App\Models\HiringFunction::getOptions();
    $occupationalCategories = \App\Models\OccupationalCategory::getOptions();
    $contactPreferences = config('employer_options.contact_preferences', [
        'receive_insights' => 'Receive further insights from QS',
        'further_research' => 'Be contacted for further research',
        'future_surveys' => 'Participate in future editions of this survey',
    ]);
    
    // Sub-specialization options
    $engineeringSpecializations = config('employer_options.engineering_specializations', []);
    $performingArtsFields = config('employer_options.performing_arts_fields', []);
    $artDesignFields = config('employer_options.art_design_fields', []);
    $computerScienceSpecializations = config('employer_options.computer_science_specializations', []);
    $businessAdminFields = config('employer_options.business_admin_fields', []);
    
    // Get preferred disciplines for conditional display
    $preferredDisciplines = \App\Models\Subject::getOptions();
    
    // Helper to check if array contains value
    $inArray = fn($value, $array) => is_array($array) && in_array($value, $array);
@endphp

<div class="space-y-8">
    <!-- Employer Selection -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Employer</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="employer_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Company/Organisation <span class="text-red-500">*</span>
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
    </div>

    <!-- Personal Information Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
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
                    Email Address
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
                    LinkedIn Profile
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

            <!-- Manages Staff -->
            <div class="flex items-center">
                <label class="flex items-center">
                    <input type="hidden" name="manages_staff" value="0">
                    <input type="checkbox" 
                           name="manages_staff" 
                           value="1"
                           {{ old('manages_staff', $contact?->manages_staff) ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Manages or supervises staff</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Location Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Location</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Country -->
            <div>
                <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Country/Territory
                </label>
                <select name="country" 
                        id="country"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select country...</option>
                    @foreach($countries as $code => $name)
                        <option value="{{ $code }}" {{ old('country', $contact?->country) === $code ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Country you are most familiar with in terms of Higher Education</p>
            </div>

            <!-- State/Province -->
            <div>
                <label for="state_province" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    State/Province
                </label>
                <input type="text" 
                       name="state_province" 
                       id="state_province" 
                       value="{{ old('state_province', $contact?->state_province) }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Required for USA and China contacts</p>
            </div>
        </div>
    </div>

    <!-- Education Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Education</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Highest Education -->
            <div>
                <label for="highest_education" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Highest Educational Attainment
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

            <!-- Graduated From University -->
            <div>
                <label for="graduated_from_university_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Institution Graduated From
                </label>
                <select name="graduated_from_university_id" 
                        id="graduated_from_university_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select university...</option>
                    @foreach($universities as $uni)
                        <option value="{{ $uni->id }}" {{ old('graduated_from_university_id', $contact?->graduated_from_university_id) == $uni->id ? 'selected' : '' }}>
                            {{ $uni->name }}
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
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">How long ago did you finish your last Masters degree?</p>
            </div>
        </div>
    </div>

    <!-- Hiring Experience Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Hiring Experience</h3>
        
        <!-- Hiring Decision Levels -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Hiring Decision Levels
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Levels of hiring decisions involved with in the last five years</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                @foreach($hiringDecisionLevels as $key => $label)
                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="hiring_decision_levels[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('hiring_decision_levels', $contact?->hiring_decision_levels)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Recruitment Regions -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Recruitment Regions
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Regions from which you will recruit or have experience recruiting from</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                @foreach($recruitmentRegions as $key => $label)
                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="recruitment_regions[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('recruitment_regions', $contact?->recruitment_regions)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Graduate Business Programs -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Graduate Business Programs
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Types of graduate business programs you recruit or consider recruiting from</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                @foreach($graduateBusinessPrograms as $key => $label)
                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="graduate_business_programs[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('graduate_business_programs', $contact?->graduate_business_programs)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recruitment Preferences Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Recruitment Preferences</h3>
        
        <!-- Preferred Disciplines -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Preferred Disciplines
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Disciplines from which your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                @foreach($preferredDisciplines as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="preferred_disciplines[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('preferred_disciplines', $contact?->preferred_disciplines)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Hiring Functions -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Hiring Functions
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Functions which you are engaged in hiring decisions</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                @foreach($hiringFunctions as $key => $label)
                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="hiring_functions[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('hiring_functions', $contact?->hiring_functions)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Occupational Categories -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Occupational Categories
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Occupational categories relevant to your recruitment</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                @foreach($occupationalCategories as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="occupational_categories[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('occupational_categories', $contact?->occupational_categories)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- International Experience Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">International Experience</h3>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Values International Study Experience
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Do you actively seek or attribute value to an international study experience when recruiting graduates?</p>
            <div class="flex gap-6">
                <label class="flex items-center">
                    <input type="radio" 
                           name="values_international_experience" 
                           value="1"
                           {{ old('values_international_experience', $contact?->values_international_experience) === true || old('values_international_experience', $contact?->values_international_experience) === '1' ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Yes</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" 
                           name="values_international_experience" 
                           value="0"
                           {{ old('values_international_experience', $contact?->values_international_experience) === false || old('values_international_experience', $contact?->values_international_experience) === '0' ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Contact Preferences Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Contact Preferences</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">How would you like to be contacted?</p>
        <div class="space-y-2">
            @foreach($contactPreferences as $key => $label)
                <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                    <input type="checkbox" 
                           name="contact_preferences[]" 
                           value="{{ $key }}"
                           {{ $inArray($key, old('contact_preferences', $contact?->contact_preferences)) ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Status Section -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status & Administration</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Contact Status <span class="text-red-500">*</span>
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
        </div>
    </div>

    <!-- Notes -->
    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Notes</h3>
        <textarea name="notes" 
                  id="notes" 
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $contact?->notes) }}</textarea>
    </div>
</div>
