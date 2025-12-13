<div class="space-y-6">
    @foreach($data as $key => $indicator)
        @if(!str_starts_with($key, '_') && is_array($indicator))
        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-6 border border-gray-200 dark:border-gray-700" id="indicator-{{ $key }}">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $indicator['name'] ?? ucwords(str_replace('_', ' ', $key)) }}</h3>
                        @if(isset($indicator['abbreviation']))
                        <span class="ml-2 px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded text-xs font-mono">{{ $indicator['abbreviation'] }}</span>
                        @endif
                    </div>
                    @if(isset($indicator['description']))
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $indicator['description'] }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $indicator['weight'] ?? '0%' }}</span>
                    @if(isset($indicator['lens']))
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ ucwords(str_replace('_', ' ', $indicator['lens'])) }}</p>
                    @endif
                </div>
            </div>

            @if(isset($indicator['data_source']))
            <div class="mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                    Source: {{ $indicator['data_source'] }}
                </span>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @if(isset($indicator['methodology']) && is_array($indicator['methodology']))
                <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Methodology
                    </h4>
                    <dl class="space-y-2 text-sm">
                        @foreach($indicator['methodology'] as $mKey => $mValue)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $mKey)) }}</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ is_array($mValue) ? json_encode($mValue) : $mValue }}</dd>
                        </div>
                        @endforeach
                    </dl>
                </div>
                @endif

                @if(isset($indicator['weighting_rules']) && is_array($indicator['weighting_rules']))
                <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                        </svg>
                        Weighting Rules
                    </h4>
                    <div class="space-y-3">
                        @foreach($indicator['weighting_rules'] as $rKey => $rule)
                            @if(is_array($rule))
                            <div class="border-l-2 border-amber-400 pl-3">
                                <p class="text-xs font-semibold text-amber-600 dark:text-amber-400 uppercase">{{ ucwords(str_replace('_', ' ', $rKey)) }}</p>
                                @if(isset($rule['rule']))
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">{{ $rule['rule'] }}</p>
                                @endif
                                @if(isset($rule['domestic']) && isset($rule['international']))
                                <div class="flex gap-2 mt-2">
                                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded text-xs">Domestic: {{ $rule['domestic'] }}</span>
                                    <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded text-xs">International: {{ $rule['international'] }}</span>
                                </div>
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            @if(isset($indicator['faculty_areas']) && is_array($indicator['faculty_areas']))
            <div class="mt-4">
                <h4 class="font-medium text-gray-900 dark:text-white mb-3">Faculty Areas (Equal Weight)</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($indicator['faculty_areas'] as $faKey => $fa)
                    <span class="px-3 py-1.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-lg text-sm">
                        {{ $fa['name'] ?? ucwords(str_replace('_', ' ', $faKey)) }}: {{ $fa['weight'] ?? '20%' }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif

            @if(isset($indicator['calculation']) && is_array($indicator['calculation']))
            <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <h4 class="font-medium text-blue-900 dark:text-blue-200 mb-3">Calculation Steps</h4>
                <ol class="space-y-1 text-sm">
                    @foreach($indicator['calculation'] as $step => $desc)
                    <li class="flex items-start text-blue-800 dark:text-blue-300">
                        <span class="flex-shrink-0 w-6 h-6 bg-blue-200 dark:bg-blue-800 rounded-full flex items-center justify-center text-xs font-bold mr-2">{{ preg_replace('/[^0-9]/', '', $step) }}</span>
                        {{ $desc }}
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif
        </div>
        @endif
    @endforeach
</div>

