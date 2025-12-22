@extends('qs-surveys.academic-wizard.layout')

@section('page-title', 'Contact Preferences')
@section('page-description', 'Your preferences for future contact from QS')

@section('page-content')
<div class="space-y-6">
    <!-- Introduction -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
        <h3 class="font-medium text-gray-900 dark:text-white mb-2">Contact Preferences</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            The QS Survey asks about your preferences for future contact. Review these options and be ready to select your preferences.
        </p>
    </div>

    <!-- Preference Options -->
    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <h4 class="font-medium text-gray-900 dark:text-white mb-4">Available Options:</h4>
        <div class="space-y-3">
            @foreach($pageData['preferences'] as $key => $pref)
                <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="w-5 h-5 border-2 {{ ($pref['current_value'] ?? false) ? 'bg-green-500 border-green-500' : 'border-gray-300 dark:border-gray-600' }} rounded mr-3 flex items-center justify-center flex-shrink-0 mt-0.5">
                        @if($pref['current_value'] ?? false)
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </div>
                    <span class="text-gray-700 dark:text-gray-300">{{ $pref['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Privacy Note -->
    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Privacy Notice</h4>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                    {{ $pageData['note'] ?? 'Your details will not be passed to any third parties without your consent.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Guidance -->
    <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-green-800 dark:text-green-200">Recommended Action</h4>
                <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                    In the QS Survey, select the preferences that match the academic's wishes. If unsure, you may leave these options unchecked.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
