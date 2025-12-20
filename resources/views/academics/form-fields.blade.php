<!-- Section 1: Personal Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Personal Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Given Name *
                <x-field-tooltip field="given_name" />
            </label>
            <input type="text" name="given_name" value="{{ old('given_name', $academic->given_name ?? '') }}" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            @error('given_name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Family Name *
                <x-field-tooltip field="family_name" />
            </label>
            <input type="text" name="family_name" value="{{ old('family_name', $academic->family_name ?? '') }}" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            @error('family_name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title</label>
            <select name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select Title</option>
                @foreach(academic_options('titles') as $key => $label)
                    <option value="{{ $key }}" {{ old('title', $academic->title ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Gender
                <x-field-tooltip field="gender" />
            </label>
            <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select Gender</option>
                @foreach(academic_options('genders') as $key => $label)
                    <option value="{{ $key }}" {{ old('gender', $academic->gender ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Country (Nationality/Residence) *
                <x-field-tooltip field="country" />
            </label>
            @php
                $savedCountry = old('country', $academic->country ?? '');
                $countries = academic_options('countries');
                
                // Fallback: if countries is empty, try to load directly from database
                if (empty($countries)) {
                    try {
                        $countries = \App\Models\Country::active()
                            ->ordered()
                            ->pluck('name', 'code')
                            ->toArray();
                    } catch (\Exception $e) {
                        $countries = [];
                    }
                }
                
                // Convert saved country to code if it's a name
                // The database might have country names, but we need codes for the dropdown
                $savedCountryCode = $savedCountry;
                if (!empty($savedCountry) && !isset($countries[$savedCountry])) {
                    // It's not a code, try to find the code by name
                    foreach ($countries as $code => $name) {
                        if (strcasecmp($savedCountry, $name) === 0) {
                            $savedCountryCode = $code;
                            break;
                        }
                    }
                }
            @endphp
            <select name="country" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Country</option>
                @foreach($countries as $code => $name)
                    <option value="{{ $code }}" {{ $savedCountryCode == $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            @if(config('app.debug'))
                <p class="mt-1 text-xs text-gray-500">Debug Country: Saved = "{{ $savedCountry }}" | Code = "{{ $savedCountryCode }}" | Count = {{ count($countries) }}</p>
            @endif
            @error('country')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        @php
            $savedExpertiseRegion = old('expertise_region', $academic->expertise_region ?? '');
            $expertiseRegions = academic_options('expertise_regions');
            
            // Fallback: if expertise_regions is empty, try to load directly from database
            if (empty($expertiseRegions)) {
                try {
                    $expertiseRegions = \App\Models\Country::active()
                        ->ordered()
                        ->pluck('name', 'code')
                        ->toArray();
                } catch (\Exception $e) {
                    $expertiseRegions = [];
                }
            }
            
            // Convert saved expertise_region to code if it's a name
            $savedExpertiseRegionCode = $savedExpertiseRegion;
            if (!empty($savedExpertiseRegion) && !isset($expertiseRegions[$savedExpertiseRegion])) {
                // It's not a code, try to find the code by name
                foreach ($expertiseRegions as $code => $name) {
                    if (strcasecmp($savedExpertiseRegion, $name) === 0) {
                        $savedExpertiseRegionCode = $code;
                        break;
                    }
                }
            }
        @endphp
        <div x-data="{ expertiseRegion: '{{ $savedExpertiseRegionCode }}' }">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Region of Higher Education Expertise *
                <x-field-tooltip field="expertise_region" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Select the region with which you have greatest familiarity in terms of higher education and academic research</p>
            <select name="expertise_region" x-model="expertiseRegion" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select Region/Territory</option>
                @foreach($expertiseRegions as $code => $name)
                    <option value="{{ $code }}" {{ $savedExpertiseRegionCode == $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            @if(config('app.debug'))
                <p class="mt-1 text-xs text-gray-500">Debug Expertise Region: Saved = "{{ $savedExpertiseRegion }}" | Code = "{{ $savedExpertiseRegionCode }}" | Count = {{ count($expertiseRegions) }}</p>
            @endif
            @error('expertise_region')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
            
            <!-- Conditional State/Province for USA -->
            <div x-show="expertiseRegion === 'US'" x-cloak class="mt-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    State/Territory *
                    <x-field-tooltip field="state_province" />
                </label>
                <select name="state_province" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    :required="expertiseRegion === 'US'">
                    <option value="">Select State/Territory</option>
                    @foreach(academic_options('us_states') as $code => $name)
                        <option value="{{ $code }}" {{ old('state_province', $academic->state_province ?? '') == $code ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Conditional Province for China -->
            <div x-show="expertiseRegion === 'CN'" x-cloak class="mt-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Province *
                    <x-field-tooltip field="state_province" />
                </label>
                <select name="state_province" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    :required="expertiseRegion === 'CN'">
                    <option value="">Select Province</option>
                    @foreach(academic_options('chinese_provinces') as $code => $name)
                        <option value="{{ $code }}" {{ old('state_province', $academic->state_province ?? '') == $code ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone Number</label>
            <input type="text" name="phone_number" value="{{ old('phone_number', $academic->phone_number ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preferred Language</label>
            <input type="text" name="preferred_language" value="{{ old('preferred_language', $academic->preferred_language ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Profile Photo</label>
            <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/jpg,image/webp" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            @if($academic && $academic->profile_photo)
                <p class="mt-1 text-xs text-gray-500">Current: {{ basename($academic->profile_photo) }}</p>
            @endif
        </div>
    </div>
</div>

<!-- Section 2: Email Addresses -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Email Addresses</h2>
    <template x-for="(email, index) in emails" :key="index">
        <div class="flex gap-3 mb-3">
            <input type="hidden" x-bind:name="'emails[' + index + '][id]'" x-model="email.id">
            <input type="email" x-bind:name="'emails[' + index + '][email]'" x-model="email.email" placeholder="email@example.com" 
                class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            <select x-bind:name="'emails[' + index + '][status]'" x-model="email.status" 
                class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <button type="button" @click="removeEmail(index)" x-show="emails.length > 1" 
                class="px-4 py-2 bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/30">
                Remove
            </button>
        </div>
    </template>
    <button type="button" @click="addEmail()" class="mt-2 px-4 py-2 bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/30 text-sm">
        + Add Email
    </button>
</div>

<!-- Section 3: Professional Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Professional Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2" x-data="universitySearch({{ old('university_id', $academic->university_id ?? 'null') }}, '{{ old('university_search', $academic->university->name ?? '') }}')">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                University <span class="text-gray-400 text-xs">(Optional)</span>
                <x-field-tooltip field="university_id" />
            </label>
            <div class="relative">
                <input type="text" 
                    x-model="searchQuery"
                    @input.debounce.300ms="search()"
                    @focus="showDropdown = true"
                    @click.away="showDropdown = false"
                    placeholder="Type to search university..." 
                    class="w-full px-3 py-2 pr-20 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"
                    autocomplete="off">
                
                <!-- Clear button -->
                <button type="button" 
                    x-show="selectedId"
                    @click="clearSelection()"
                    class="absolute right-2 top-2 px-2 py-1 text-gray-400 hover:text-gray-600 text-sm">
                    ✕ Clear
                </button>

                <!-- Dropdown results -->
                <div x-show="showDropdown && (results.length > 0 || loading || searchQuery.length >= 2)" 
                    class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-64 overflow-y-auto">
                    
                    <!-- Loading state -->
                    <div x-show="loading" class="p-4 text-center text-gray-500 dark:text-gray-400">
                        <svg class="animate-spin h-5 w-5 mx-auto text-blue-500 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>

                    <!-- Results -->
                    <div x-show="!loading && results.length > 0">
                        <template x-for="university in results" :key="university.id">
                            <button type="button"
                                @click="selectUniversity(university)"
                                class="w-full text-left px-4 py-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-b border-gray-100 dark:border-gray-700 last:border-b-0">
                                <div class="font-medium text-gray-900 dark:text-white" x-text="university.name"></div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <span x-text="university.city"></span><span x-show="university.city">, </span><span x-text="university.country"></span>
                                    <span x-show="university.type" class="ml-2 text-xs bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded text-gray-700 dark:text-gray-300" x-text="'(' + university.type + ')'"></span>
                                </div>
                            </button>
                        </template>
                    </div>

                    <!-- No results -->
                    <div x-show="!loading && results.length === 0 && searchQuery.length >= 2" class="p-4 text-center text-gray-500 dark:text-gray-400">
                        <p class="mb-2">No universities found</p>
                        <a href="{{ route('universities.create') }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                            + Add New University
                        </a>
                    </div>

                    <!-- Search hint -->
                    <div x-show="!loading && searchQuery.length < 2 && searchQuery.length > 0" class="p-4 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Type at least 2 characters to search...
                    </div>
                </div>

                <!-- Selected university display -->
                <div x-show="selectedId && !showDropdown" class="mt-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-gray-900 dark:text-white" x-text="selectedName"></div>
                            <div class="text-sm text-gray-600 dark:text-gray-400" x-text="selectedDetails"></div>
                        </div>
                        <button type="button" @click="clearSelection()" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm font-medium">
                            Remove
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hidden input for form submission -->
            <input type="hidden" name="university_id" x-model="selectedId">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Department
                <x-field-tooltip field="department" />
            </label>
            <input type="text" name="department" value="{{ old('department', $academic->department ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Job Title
                <x-field-tooltip field="job_title" />
            </label>
            <input type="text" name="job_title" value="{{ old('job_title', $academic->job_title ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Job Classification *
                <x-field-tooltip field="job_classification" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Select the classification that best describes your current position</p>
            <select name="job_classification" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select Classification</option>
                @foreach(academic_options('job_classifications') as $key => $label)
                    <option value="{{ $key }}" {{ old('job_classification', $academic->job_classification ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('job_classification')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Academic Rank (Internal)
                <x-field-tooltip field="academic_rank" />
            </label>
            <select name="academic_rank" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select Rank</option>
                @foreach(academic_options('academic_ranks') as $key => $label)
                    <option value="{{ $key }}" {{ old('academic_rank', $academic->academic_rank ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Years in Academia
                <x-field-tooltip field="years_in_academia" />
            </label>
            <input type="number" name="years_in_academia" value="{{ old('years_in_academia', $academic->years_in_academia ?? '') }}" min="0" max="70" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Education Level Focus
                <x-field-tooltip field="education_level_focus" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">In your role, what level of education are you primarily focused on?</p>
            <select name="education_level_focus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Education Level</option>
                @foreach(academic_options('education_level_focus') as $key => $label)
                    <option value="{{ $key }}" {{ old('education_level_focus', $academic->education_level_focus ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('education_level_focus')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<!-- Section 4: Regional Expertise (Separate Card) -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6" x-data="{
    mainRegion: '{{ old('regional_knowledge_main', $academic->regional_knowledge_main ?? 'all_regions') }}',
    subRegions: @js(academic_options('regional_knowledge_sub')),
    get availableSubRegions() {
        return this.mainRegion ? (this.subRegions[this.mainRegion] || {}) : {};
    }
}">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Regional Expertise</h2>
    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Define your regional area of knowledge and expertise</p>
    
    <!-- Regional Knowledge - Hierarchical -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Regional Knowledge *
                <x-field-tooltip field="regional_knowledge_main" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Select your regional area of knowledge</p>
            <select name="regional_knowledge_main" x-model="mainRegion" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Main Region</option>
                @foreach(academic_options('regional_knowledge_main') as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            @error('regional_knowledge_main')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="mainRegion && Object.keys(availableSubRegions).length > 0">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Sub-Region
                <x-field-tooltip field="regional_knowledge_sub" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Specify if there is a sub-region with which you have particularly detailed knowledge</p>
            <select name="regional_knowledge_sub" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">Select Sub-Region</option>
                <template x-for="(label, key) in availableSubRegions" :key="key">
                    <option :value="key" x-text="label" :selected="'{{ old('regional_knowledge_sub', $academic->regional_knowledge_sub ?? '') }}' == key"></option>
                </template>
            </select>
        </div>
    </div>
</div>

<!-- Section 5: Subject Expertise (Separate Card with Dynamic Filtering) -->
@php
    $oldSubject1 = old('specific_subject_1');
    $oldSubject2 = old('specific_subject_2');
    $subject1 = $oldSubject1 ?: ($academic->specific_subject_1 ?? null);
    $subject2 = $oldSubject2 ?: ($academic->specific_subject_2 ?? null);
    
    // Convert display names to keys if needed (fix for legacy data)
    $allSubjects = academic_options('specific_subjects');
    $reverseMap = array_flip($allSubjects); // display name => key
    
    // If subject1 or subject2 are display names, convert to keys
    if ($subject1 && !array_key_exists($subject1, $allSubjects)) {
        $subject1 = $reverseMap[$subject1] ?? $subject1;
    }
    if ($subject2 && !array_key_exists($subject2, $allSubjects)) {
        $subject2 = $reverseMap[$subject2] ?? $subject2;
    }
    
    $initialSubjects = array_values(array_filter([$subject1, $subject2]));
@endphp
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6" x-data="{
    selectedCategories: @js(old('broad_subject_categories', $academic->broad_subject_categories ?? [])),
    selectedSubjects: @js($initialSubjects),
    subjectSearch: '',
    subjectsByCategory: @js(academic_options('specific_subjects_by_category')),
    allSubjects: @js(academic_options('specific_subjects')),
    init() {
        // Component initialized
    },
    get filteredSubjects() {
        let subjects = {};
        
        // If no categories selected, show all subjects
        if (this.selectedCategories.length === 0) {
            subjects = this.allSubjects;
        } else {
            // Combine subjects from all selected categories
            this.selectedCategories.forEach(category => {
                if (this.subjectsByCategory[category]) {
                    subjects = { ...subjects, ...this.subjectsByCategory[category] };
                }
            });
        }
        
        // Apply search filter
        if (this.subjectSearch) {
            const search = this.subjectSearch.toLowerCase();
            subjects = Object.fromEntries(
                Object.entries(subjects).filter(([key, label]) => 
                    label.toLowerCase().includes(search)
                )
            );
        }
        
        return subjects;
    },
    toggleSubject(key) {
        const index = this.selectedSubjects.indexOf(key);
        if (index > -1) {
            // Remove the subject
            this.selectedSubjects.splice(index, 1);
        } else if (this.selectedSubjects.length < 2) {
            // Add the subject
            this.selectedSubjects.push(key);
        }
    },
    isSubjectSelected(key) {
        return this.selectedSubjects.includes(key);
    },
    getSelectedCount() {
        return this.selectedSubjects.length;
    }
}">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Subject Expertise</h2>
    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Define your subject areas and specialization</p>
    
    <!-- Broad Subject Categories - Multiple Selection (Max 2) -->
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Broad Subject Categories *
            <x-field-tooltip field="broad_subject_categories" />
        </label>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Select up to <strong>2</strong> broad subject categories with which you are most familiar. Specific subjects will be filtered based on your selection.</p>
        
        <!-- Selection Counter -->
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm" :class="selectedCategories.length > 2 ? 'text-red-600 dark:text-red-400 font-medium' : 'text-gray-600 dark:text-gray-400'">
                Selected: <span class="font-semibold" x-text="selectedCategories.length"></span> / 2
                <span x-show="selectedCategories.length > 2" class="ml-2">(Maximum exceeded)</span>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach(academic_options('broad_subject_categories') as $key => $label)
                <label class="inline-flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors"
                    :class="{ 'opacity-50 cursor-not-allowed': !selectedCategories.includes('{{ $key }}') && selectedCategories.length >= 2 }">
                    <input type="checkbox" name="broad_subject_categories[]" value="{{ $key }}" 
                        x-model="selectedCategories"
                        :disabled="!selectedCategories.includes('{{ $key }}') && selectedCategories.length >= 2"
                        class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <p class="mt-2 text-xs text-amber-600 dark:text-amber-400" x-show="selectedCategories.length >= 2">
            Maximum of 2 categories reached. Deselect one to choose another.
        </p>
        @error('broad_subject_categories')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Info Message -->
    <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg" x-show="selectedCategories.length > 0">
        <p class="text-sm text-blue-800 dark:text-blue-300">
            <span class="font-medium">Filtering active:</span> Showing subjects from 
            <span x-text="selectedCategories.length"></span> selected 
            <span x-text="selectedCategories.length === 1 ? 'category' : 'categories'"></span>
        </p>
    </div>

    <!-- Specific Subjects - Dynamically Filtered with Max 2 -->
    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Specific Subjects *
            <x-field-tooltip field="specific_subject_1" />
        </label>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Please specify UP TO TWO SUBJECT areas with which you have most familiarity</p>
        
        <!-- Search Box -->
        <input type="text" x-model="subjectSearch" placeholder="Search subjects..." 
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none mb-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
        
        <!-- Currently Selected Subjects (Always Visible) - v2 CACHE BUSTER -->
        <div x-show="selectedSubjects.length > 0" class="mb-3 p-4 bg-gradient-to-r from-green-50 to-blue-50 dark:from-green-900/20 dark:to-blue-900/20 border-2 border-green-500 dark:border-green-600 rounded-lg shadow-md">
            <p class="text-sm font-bold text-green-800 dark:text-green-300 mb-3">✓ YOUR SELECTED SUBJECTS (<span x-text="selectedSubjects.length"></span>/2) - Click X to remove:</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="subjectKey in selectedSubjects" :key="subjectKey">
                    <button type="button" 
                        @click="toggleSubject(subjectKey)"
                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium shadow transition-colors">
                        <span x-text="allSubjects[subjectKey] || subjectKey" class="mr-2"></span>
                        <span class="text-lg">✕</span>
                    </button>
                </template>
            </div>
            <p class="text-xs text-green-700 dark:text-green-400 mt-2">Click the X button to remove a subject and make room for new selections</p>
        </div>

        <!-- Subject Count -->
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Selected: <span class="font-semibold" x-text="getSelectedCount()"></span> / 2
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400" x-show="Object.keys(filteredSubjects).length > 0">
                Showing <span x-text="Object.keys(filteredSubjects).length"></span> subjects
            </p>
        </div>

        <!-- Subjects Grid -->
        <div class="max-h-96 overflow-y-auto border border-gray-200 dark:border-gray-600 rounded-lg p-3 bg-gray-50 dark:bg-gray-700/50">
            <div x-show="Object.keys(filteredSubjects).length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
                <p class="text-sm">
                    <span x-show="selectedCategories.length === 0">Please select at least one broad subject category above to see specific subjects.</span>
                    <span x-show="selectedCategories.length > 0 && subjectSearch">No subjects match your search.</span>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2" x-show="Object.keys(filteredSubjects).length > 0">
                <template x-for="(label, key) in filteredSubjects">
                    <label class="inline-flex items-center p-2 rounded hover:bg-white dark:hover:bg-gray-700 cursor-pointer transition-colors"
                        :class="{ 'opacity-50 cursor-not-allowed': !isSubjectSelected(key) && getSelectedCount() >= 2 }">
                        <input type="checkbox" 
                            :value="key"
                            :checked="isSubjectSelected(key)"
                            @change="toggleSubject(key)"
                            :disabled="!isSubjectSelected(key) && getSelectedCount() >= 2"
                            class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 disabled:opacity-50 disabled:cursor-not-allowed bg-white dark:bg-gray-700">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300" x-text="label"></span>
                    </label>
                </template>
            </div>
        </div>

        <!-- Hidden inputs for selected subjects -->
        <input type="hidden" name="specific_subject_1" x-bind:value="selectedSubjects[0] || ''">
        <input type="hidden" name="specific_subject_2" x-bind:value="selectedSubjects[1] || ''">
        
        @error('specific_subject_1')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Subject Sub-Specializations (Dynamic based on selected specific subjects) -->
    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700" x-data="{
        subSpecializations: @js(academic_options('subject_sub_specializations')),
        selectedSubSpecs: @js(old('subject_sub_specializations', $academic->subject_sub_specializations ?? [])),
        getSubSpecsForSubject(subjectKey) {
            return this.subSpecializations[subjectKey] || {};
        },
        hasSubSpecs(subjectKey) {
            return Object.keys(this.getSubSpecsForSubject(subjectKey)).length > 0;
        },
        toggleSubSpec(subjectKey, specKey) {
            if (!this.selectedSubSpecs[subjectKey]) {
                this.selectedSubSpecs[subjectKey] = [];
            }
            const index = this.selectedSubSpecs[subjectKey].indexOf(specKey);
            if (index > -1) {
                this.selectedSubSpecs[subjectKey].splice(index, 1);
            } else {
                this.selectedSubSpecs[subjectKey].push(specKey);
            }
        },
        isSubSpecSelected(subjectKey, specKey) {
            return this.selectedSubSpecs[subjectKey] && this.selectedSubSpecs[subjectKey].includes(specKey);
        }
    }" x-show="selectedSubjects.filter(s => s && hasSubSpecs(s)).length > 0">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">
            Sub-Specializations
            <x-field-tooltip field="subject_sub_specializations" />
        </h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Select your specific areas of expertise within each subject (optional)</p>
        
        <template x-for="subject in selectedSubjects.filter(s => s && hasSubSpecs(s))" :key="subject">
            <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3" x-text="allSubjects[subject]"></h4>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    <template x-for="(label, key) in getSubSpecsForSubject(subject)" :key="key">
                        <label class="inline-flex items-center p-2 rounded hover:bg-white dark:hover:bg-gray-600 cursor-pointer transition-colors">
                            <input type="checkbox" 
                                :value="key"
                                :checked="isSubSpecSelected(subject, key)"
                                @click="toggleSubSpec(subject, key)"
                                class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300" x-text="label"></span>
                        </label>
                    </template>
                </div>
            </div>
        </template>
        
        <!-- Hidden input for sub-specializations JSON -->
        <input type="hidden" name="subject_sub_specializations" :value="JSON.stringify(selectedSubSpecs)">
    </div>

    <!-- Specialized In & Specialization Areas -->
    <div class="grid grid-cols-1 gap-4 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Specialized In
                <x-field-tooltip field="specialized_in" />
            </label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Additional areas of specialization (free text)</p>
            <textarea name="specialized_in" rows="3" placeholder="e.g., Public administration, marketing, data science..." 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('specialized_in', $academic->specialized_in ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Specialization Areas</label>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Select all that apply to your role</p>
            <div class="flex flex-wrap gap-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="research" value="1" {{ old('research', $academic->research ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Research</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="teaching" value="1" {{ old('teaching', $academic->teaching ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Teaching</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="administration" value="1" {{ old('administration', $academic->administration ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Administration</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="other" value="1" {{ old('other', $academic->other ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Other</span>
                </label>
            </div>
        </div>
    </div>
</div>

<!-- Section 6: Academic Identity -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Academic Identity</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                ORCID iD
                <x-field-tooltip field="orcid_id" />
            </label>
            <input type="text" name="orcid_id" value="{{ old('orcid_id', $academic->orcid_id ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Website URL</label>
            <input type="url" name="website_url" value="{{ old('website_url', $academic->website_url ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">LinkedIn URL</label>
            <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $academic->linkedin_url ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Publications Count
                <x-field-tooltip field="publications_count" />
            </label>
            <input type="number" name="publications_count" value="{{ old('publications_count', $academic->publications_count ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                H-Index
                <x-field-tooltip field="h_index" />
            </label>
            <input type="number" name="h_index" value="{{ old('h_index', $academic->h_index ?? '') }}" min="0" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
    </div>
</div>

<!-- Section 7: Survey Management -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Survey Management</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Status *
                <x-field-tooltip field="status" />
            </label>
            <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                @foreach(academic_options('academic_status') as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $academic->status ?? 'active') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Consent Status *
                <x-field-tooltip field="consent_status" />
            </label>
            <select name="consent_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                @foreach(academic_options('consent_status') as $key => $label)
                    <option value="{{ $key }}" {{ old('consent_status', $academic->consent_status ?? 'pending') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Source/Recruitment Method</label>
            <input type="text" name="source_recruitment_method" value="{{ old('source_recruitment_method', $academic->source_recruitment_method ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Contacted Date</label>
            <input type="date" name="last_contacted_date" value="{{ old('last_contacted_date', $academic?->last_contacted_date?->format('Y-m-d') ?? '') }}" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
    </div>
</div>

<!-- Section 8: Social Engagement (QS Survey Page 10A) -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Social Engagement</h2>
    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Please indicate to what extent you agree with the following statements about your university. These contribute to QS Sustainability Rankings.</p>
    
    <div class="space-y-6">
        @foreach(academic_options('social_engagement_statements') as $field => $statement)
            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">{{ $statement }}</label>
                <div class="flex flex-wrap gap-3">
                    @foreach(academic_options('social_engagement_likert') as $key => $label)
                        <label class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer transition-colors">
                            <input type="radio" name="{{ $field }}" value="{{ $key }}" {{ old($field, $academic->$field ?? '') == $key ? 'checked' : '' }} class="border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Section 9: Survey Preferences -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Survey Preferences</h2>
    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Configure contact preferences and optional survey section participation.</p>
    
    <!-- Contact Preferences -->
    <div class="mb-6">
        <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-3">Contact Preferences</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Would you like to be contacted by QS?</p>
        <div class="space-y-3">
            <label class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer transition-colors">
                <input type="checkbox" name="contact_pref_insights" value="1" {{ old('contact_pref_insights', $academic->contact_pref_insights ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">Yes, I would like to receive further insights from QS</span>
            </label>
            <label class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer transition-colors">
                <input type="checkbox" name="contact_pref_research" value="1" {{ old('contact_pref_research', $academic->contact_pref_research ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">Yes, I would like to be contacted for further research</span>
            </label>
            <label class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer transition-colors">
                <input type="checkbox" name="contact_pref_future_surveys" value="1" {{ old('contact_pref_future_surveys', $academic->contact_pref_future_surveys ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">Yes, I would like to participate in future editions of the academic survey</span>
            </label>
        </div>
    </div>

    <!-- Optional Section Preferences -->
    <div>
        <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-3">Optional Survey Sections</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Select which optional sections to complete during surveys.</p>
        <div class="space-y-3">
            @foreach(academic_options('optional_sections') as $field => $label)
                <label class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer transition-colors">
                    <input type="checkbox" name="{{ $field }}" value="1" {{ old($field, $academic->$field ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                    <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>

<!-- Section 10: Additional Information -->
<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Additional Information</h2>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Influenced Decision</label>
            <textarea name="influenced_decision" rows="3" 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('influenced_decision', $academic->influenced_decision ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
            <textarea name="notes" rows="4" placeholder="Internal notes about this academic..." 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">{{ old('notes', $academic->notes ?? '') }}</textarea>
        </div>
    </div>
</div>

<script>
function universitySearch(initialId = null, initialName = '') {
    return {
        searchQuery: initialName,
        selectedId: initialId,
        selectedName: initialName,
        selectedDetails: '',
        results: [],
        loading: false,
        showDropdown: false,

        init() {
            // If we have an initial ID and name, fetch the full details
            if (this.selectedId && this.selectedName) {
                this.fetchUniversityDetails();
            }
        },

        async fetchUniversityDetails() {
            if (!this.selectedId) return;
            
            try {
                const response = await fetch(`/api/universities/search?q=${encodeURIComponent(this.selectedName)}`);
                
                if (!response.ok) {
                    console.warn('University search returned error, skipping details fetch');
                    return;
                }
                
                const data = await response.json();
                
                if (Array.isArray(data)) {
                    const university = data.find(u => u.id == this.selectedId);
                    if (university) {
                        this.selectedDetails = `${university.city || ''}${university.city && university.country ? ', ' : ''}${university.country || ''}`;
                    }
                }
            } catch (error) {
                console.warn('Error fetching university details (non-critical):', error.message);
                // Non-critical error - just skip showing details
            }
        },

        async search() {
            if (this.searchQuery.length < 2) {
                this.results = [];
                return;
            }

            this.loading = true;
            
            try {
                const response = await fetch(`/api/universities/search?q=${encodeURIComponent(this.searchQuery)}`);
                const data = await response.json();
                this.results = data;
            } catch (error) {
                console.error('Error searching universities:', error);
                this.results = [];
            } finally {
                this.loading = false;
            }
        },

        selectUniversity(university) {
            this.selectedId = university.id;
            this.selectedName = university.name;
            this.selectedDetails = `${university.city || ''}${university.city && university.country ? ', ' : ''}${university.country || ''}`;
            this.searchQuery = university.name;
            this.showDropdown = false;
            this.results = [];
        },

        clearSelection() {
            this.selectedId = null;
            this.selectedName = '';
            this.selectedDetails = '';
            this.searchQuery = '';
            this.results = [];
            this.showDropdown = false;
        }
    };
}
</script>
