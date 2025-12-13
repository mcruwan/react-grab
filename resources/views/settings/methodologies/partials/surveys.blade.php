<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach($data as $key => $survey)
        @if(!str_starts_with($key, '_') && is_array($survey))
        <div class="bg-white dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ $survey['name'] ?? ucwords(str_replace('_', ' ', $key)) }}</h3>
                @if(isset($survey['purpose']))
                <p class="text-indigo-100 text-sm mt-1">{{ $survey['purpose'] }}</p>
                @endif
            </div>
            <div class="p-6">
                @if(isset($survey['annual_responses']))
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200 dark:border-gray-600">
                    <span class="text-gray-600 dark:text-gray-400">Annual Responses</span>
                    <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $survey['annual_responses'] }}</span>
                </div>
                @endif

                @if(isset($survey['respondent_types']) && is_array($survey['respondent_types']))
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Eligible Respondents</h4>
                    <ul class="space-y-1">
                        @foreach($survey['respondent_types'] as $type)
                        <li class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ $type }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(isset($survey['eligibility_rules']) && is_array($survey['eligibility_rules']))
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Eligibility Rules</h4>
                    <ul class="space-y-1">
                        @foreach($survey['eligibility_rules'] as $rule)
                        <li class="flex items-start text-sm text-gray-600 dark:text-gray-400">
                            <svg class="w-4 h-4 mr-2 mt-0.5 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $rule }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(isset($survey['nomination_process']) && is_array($survey['nomination_process']))
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Nomination Process</h4>
                    <ol class="space-y-2">
                        @foreach($survey['nomination_process'] as $step => $desc)
                        <li class="flex items-start text-sm">
                            <span class="flex-shrink-0 w-5 h-5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">{{ preg_replace('/[^0-9]/', '', $step) }}</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ $desc }}</span>
                        </li>
                        @endforeach
                    </ol>
                </div>
                @endif
            </div>
        </div>
        @endif
    @endforeach
</div>

