@php
    $employer = $employer ?? null;
    $organizationSizes = \App\Models\OrganizationSize::getOptions();
    $industries = \App\Models\Industry::getOptions();
    $countries = \App\Models\Country::getOptions();
    
    // Field to QS Survey Page mapping for Employer fields
    $qsPageMapping = [
        'name' => 1, // Company/Organisation
        'website_url' => 1, // Organisation Website
        'main_industry' => 5, // Main Industry
        'organization_size' => 6, // Organisation Size
    ];
    
    // Helper function to get QS page label
    $getQSPageLabel = fn($fieldName) => isset($qsPageMapping[$fieldName]) 
        ? '<span class="text-xs text-gray-400 dark:text-gray-500 italic ml-2">(Captured from Page ' . $qsPageMapping[$fieldName] . ')</span>' 
        : '';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Name -->
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Company Name <span class="text-red-500">*</span>
            {!! $getQSPageLabel('name') !!}
        </label>
        <input type="text" 
               name="name" 
               id="name" 
               value="{{ old('name', $employer?->name) }}"
               required
               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
        @error('name')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Website URL -->
    <div class="md:col-span-2">
        <label for="website_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Website URL
            {!! $getQSPageLabel('website_url') !!}
        </label>
        <input type="url" 
               name="website_url" 
               id="website_url" 
               value="{{ old('website_url', $employer?->website_url) }}"
               placeholder="https://example.com"
               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('website_url') border-red-500 @enderror">
        @error('website_url')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Organization Size -->
    <div>
        <label for="organization_size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Organization Size
            {!! $getQSPageLabel('organization_size') !!}
        </label>
        <select name="organization_size" 
                id="organization_size"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('organization_size') border-red-500 @enderror">
            <option value="">Select size...</option>
            @foreach($organizationSizes as $key => $label)
                <option value="{{ $key }}" {{ old('organization_size', $employer?->organization_size) === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('organization_size')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Main Industry -->
    <div>
        <label for="main_industry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Main Industry
            {!! $getQSPageLabel('main_industry') !!}
        </label>
        <select name="main_industry" 
                id="main_industry"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('main_industry') border-red-500 @enderror">
            <option value="">Select industry...</option>
            @foreach($industries as $key => $label)
                <option value="{{ $key }}" {{ old('main_industry', $employer?->main_industry) === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('main_industry')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status -->
    <div>
        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Status <span class="text-red-500">*</span>
        </label>
        <select name="status" 
                id="status"
                required
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
            <option value="active" {{ old('status', $employer?->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $employer?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Country -->
    <div>
        <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Country
        </label>
        <select name="country" 
                id="country"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('country') border-red-500 @enderror">
            <option value="">Select country...</option>
            @foreach($countries as $code => $name)
                <option value="{{ $code }}" {{ old('country', $employer?->country) === $code ? 'selected' : '' }}>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        @error('country')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Notes -->
    <div class="md:col-span-2">
        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Notes
        </label>
        <textarea name="notes" 
                  id="notes" 
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror">{{ old('notes', $employer?->notes) }}</textarea>
        @error('notes')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>
