@php
    $contact = $contact ?? null;
    $genders = \App\Models\Gender::getOptions();
    $roleCategories = \App\Models\RoleCategory::getOptions();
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
    
    // Get preferred disciplines from config (56 options matching QS Survey Page 11)
    $preferredDisciplines = config('employer_options.preferred_disciplines', []);
    
    // Helper to check if array contains value
    $inArray = fn($value, $array) => is_array($array) && in_array($value, $array);
    
    // Field to QS Survey Page mapping
    $qsPageMapping = [
        'given_name' => 1,
        'family_name' => 1,
        'email' => 1,
        'linkedin_url' => 1,
        'role_category' => 2,
        'manages_staff' => 3,
        'country' => 3,
        'state_province' => 3,
        'gender' => 3,
        'highest_education' => 3,
        'graduated_from_university_id' => 3,
        'masters_graduation_timing' => 4,
        'hiring_decision_levels' => 7,
        'recruitment_regions' => 8,
        'graduate_business_programs' => 8,
        'additional_universities_text' => 11,
        'preferred_disciplines' => 11,
        'engineering_specializations' => 11,
        'performing_arts_fields' => 11,
        'art_design_fields' => 11,
        'computer_science_specializations' => 11,
        'business_admin_fields' => 11,
        'hiring_functions' => 13,
        'values_international_experience' => 20,
        'occupational_categories' => 21,
        'contact_preferences' => 26,
    ];
    
    // Helper function to get QS page label
    $getQSPageLabel = fn($fieldName) => isset($qsPageMapping[$fieldName]) 
        ? '<span class="text-xs text-gray-400 dark:text-gray-500 italic ml-2">(Captured from Page ' . $qsPageMapping[$fieldName] . ')</span>' 
        : '';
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
                    {!! $getQSPageLabel('given_name') !!}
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
                    {!! $getQSPageLabel('family_name') !!}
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
                    {!! $getQSPageLabel('email') !!}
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
                    {!! $getQSPageLabel('linkedin_url') !!}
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
                    {!! $getQSPageLabel('gender') !!}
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

            <!-- Role Category -->
            <div>
                <label for="role_category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Role Category
                    {!! $getQSPageLabel('role_category') !!}
                </label>
                <select name="role_category" 
                        id="role_category"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select...</option>
                    @foreach($roleCategories as $key => $label)
                        <option value="{{ $key }}" {{ old('role_category', $contact?->role_category) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Category that best reflects your role</p>
            </div>

            <!-- Manages Staff (Path B question from QS Survey Page 3) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Does your current role involve managing or supervising staff?
                    {!! $getQSPageLabel('manages_staff') !!}
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">This question is shown in the QS Survey for Consultant, Analyst, and Administrator roles.</p>
                <div class="flex gap-6">
                <label class="flex items-center">
                        <input type="radio" 
                           name="manages_staff" 
                           value="1"
                               {{ old('manages_staff', $contact?->manages_staff) === true || old('manages_staff', $contact?->manages_staff) === '1' || old('manages_staff', $contact?->manages_staff) == 1 ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Yes</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" 
                               name="manages_staff" 
                               value="0"
                               {{ old('manages_staff', $contact?->manages_staff) === false || old('manages_staff', $contact?->manages_staff) === '0' || old('manages_staff', $contact?->manages_staff) == 0 ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                </label>
                </div>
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
                    {!! $getQSPageLabel('country') !!}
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
                    {!! $getQSPageLabel('state_province') !!}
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
                    {!! $getQSPageLabel('highest_education') !!}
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
                    {!! $getQSPageLabel('graduated_from_university_id') !!}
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
                    {!! $getQSPageLabel('masters_graduation_timing') !!}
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
                {!! $getQSPageLabel('hiring_decision_levels') !!}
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
                {!! $getQSPageLabel('recruitment_regions') !!}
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
                {!! $getQSPageLabel('graduate_business_programs') !!}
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
        
        <!-- Additional Universities Text -->
        <div class="mb-6">
            <label for="additional_universities_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Additional Universities (Not in List)
                {!! $getQSPageLabel('additional_universities_text') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Universities your company prefers to recruit from that did not appear in our list</p>
            <textarea id="additional_universities_text"
                      name="additional_universities_text"
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                      placeholder="Enter university names...">{{ old('additional_universities_text', $contact?->additional_universities_text) }}</textarea>
        </div>

        <!-- Preferred Disciplines -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Preferred Disciplines
                {!! $getQSPageLabel('preferred_disciplines') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Disciplines from which your company prefers to recruit. Selecting certain disciplines reveals specialization options below.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                @foreach($preferredDisciplines as $key => $label)
                    @php
                        $hasConditional = in_array($key, ['engineering', 'performing_arts', 'art_design', 'computer_science', 'business_management']);
                    @endphp
                    <label class="flex items-center p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                        <input type="checkbox" 
                               name="preferred_disciplines[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('preferred_disciplines', $contact?->preferred_disciplines)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 discipline-checkbox"
                               data-discipline="{{ $key }}">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">
                            {{ $label }}
                            @if($hasConditional)
                                <span class="text-blue-600 dark:text-blue-400" title="Has conditional specializations">★</span>
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                <span class="text-blue-600 dark:text-blue-400">★</span> = Has additional specialization options
            </p>
        </div>

        <!-- Conditional: Engineering Specializations -->
        <div class="mb-6 specialization-section" id="engineering-section" style="{{ $inArray('engineering', old('preferred_disciplines', $contact?->preferred_disciplines ?? [])) ? '' : 'display: none;' }}">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Engineering Specializations
                <span class="text-xs text-blue-600 dark:text-blue-400 ml-2">(Conditional)</span>
                {!! $getQSPageLabel('engineering_specializations') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which Engineering specializations your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border border-blue-200 dark:border-blue-800 rounded-lg p-3 bg-blue-50/30 dark:bg-blue-900/10">
                @foreach($engineeringSpecializations as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-blue-100 dark:hover:bg-blue-900/20">
                        <input type="checkbox" 
                               name="engineering_specializations[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('engineering_specializations', $contact?->engineering_specializations)) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Conditional: Performing Arts Fields -->
        <div class="mb-6 specialization-section" id="performing-arts-section" style="{{ $inArray('performing_arts', old('preferred_disciplines', $contact?->preferred_disciplines ?? [])) ? '' : 'display: none;' }}">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Performing Arts Fields
                <span class="text-xs text-purple-600 dark:text-purple-400 ml-2">(Conditional)</span>
                {!! $getQSPageLabel('performing_arts_fields') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which Drama, Dance & Performing Arts fields your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border border-purple-200 dark:border-purple-800 rounded-lg p-3 bg-purple-50/30 dark:bg-purple-900/10">
                @foreach($performingArtsFields as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-purple-100 dark:hover:bg-purple-900/20">
                        <input type="checkbox" 
                               name="performing_arts_fields[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('performing_arts_fields', $contact?->performing_arts_fields)) ? 'checked' : '' }}
                               class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Conditional: Art & Design Fields -->
        <div class="mb-6 specialization-section" id="art-design-section" style="{{ $inArray('art_design', old('preferred_disciplines', $contact?->preferred_disciplines ?? [])) ? '' : 'display: none;' }}">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Art & Design Fields
                <span class="text-xs text-pink-600 dark:text-pink-400 ml-2">(Conditional)</span>
                {!! $getQSPageLabel('art_design_fields') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which Art & Design fields your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border border-pink-200 dark:border-pink-800 rounded-lg p-3 bg-pink-50/30 dark:bg-pink-900/10">
                @foreach($artDesignFields as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-pink-100 dark:hover:bg-pink-900/20">
                        <input type="checkbox" 
                               name="art_design_fields[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('art_design_fields', $contact?->art_design_fields)) ? 'checked' : '' }}
                               class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Conditional: Computer Science Specializations -->
        <div class="mb-6 specialization-section" id="computer-science-section" style="{{ $inArray('computer_science', old('preferred_disciplines', $contact?->preferred_disciplines ?? [])) ? '' : 'display: none;' }}">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Computer Science Specializations
                <span class="text-xs text-cyan-600 dark:text-cyan-400 ml-2">(Conditional)</span>
                {!! $getQSPageLabel('computer_science_specializations') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which Computer Science specializations your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border border-cyan-200 dark:border-cyan-800 rounded-lg p-3 bg-cyan-50/30 dark:bg-cyan-900/10">
                @foreach($computerScienceSpecializations as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-cyan-100 dark:hover:bg-cyan-900/20">
                        <input type="checkbox" 
                               name="computer_science_specializations[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('computer_science_specializations', $contact?->computer_science_specializations)) ? 'checked' : '' }}
                               class="w-4 h-4 text-cyan-600 border-gray-300 rounded focus:ring-cyan-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Conditional: Business & Administration Fields -->
        <div class="mb-6 specialization-section" id="business-admin-section" style="{{ $inArray('business_management', old('preferred_disciplines', $contact?->preferred_disciplines ?? [])) ? '' : 'display: none;' }}">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Business & Administration Fields
                <span class="text-xs text-amber-600 dark:text-amber-400 ml-2">(Conditional)</span>
                {!! $getQSPageLabel('business_admin_fields') !!}
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which Business & Administration fields your company prefers to recruit</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border border-amber-200 dark:border-amber-800 rounded-lg p-3 bg-amber-50/30 dark:bg-amber-900/10">
                @foreach($businessAdminFields as $key => $label)
                    <label class="flex items-center p-1 rounded hover:bg-amber-100 dark:hover:bg-amber-900/20">
                        <input type="checkbox" 
                               name="business_admin_fields[]" 
                               value="{{ $key }}"
                               {{ $inArray($key, old('business_admin_fields', $contact?->business_admin_fields)) ? 'checked' : '' }}
                               class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="ml-2 text-xs text-gray-700 dark:text-gray-300">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Hiring Functions -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Hiring Functions
                {!! $getQSPageLabel('hiring_functions') !!}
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
                {!! $getQSPageLabel('occupational_categories') !!}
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
                {!! $getQSPageLabel('values_international_experience') !!}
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
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Contact Preferences {!! $getQSPageLabel('contact_preferences') !!}</h3>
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

{{-- JavaScript for conditional discipline specialization sections --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Map discipline values to their section IDs
    const disciplineSectionMap = {
        'engineering': 'engineering-section',
        'performing_arts': 'performing-arts-section',
        'art_design': 'art-design-section',
        'computer_science': 'computer-science-section',
        'business_management': 'business-admin-section'
    };
    
    // Get all discipline checkboxes
    const disciplineCheckboxes = document.querySelectorAll('.discipline-checkbox');
    
    // Toggle section visibility based on checkbox state
    function toggleSection(discipline, checked) {
        const sectionId = disciplineSectionMap[discipline];
        if (sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.style.display = checked ? '' : 'none';
            }
        }
    }
    
    // Add event listeners to all discipline checkboxes
    disciplineCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const discipline = this.dataset.discipline;
            toggleSection(discipline, this.checked);
        });
    });
});
</script>
