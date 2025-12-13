<div class="space-y-6">
    @foreach($data as $key => $section)
        @if(!str_starts_with($key, '_') && is_array($section))
        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">{{ ucwords(str_replace('_', ' ', $key)) }}</h3>
            
            @if(isset($section['method']))
            <div class="mb-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Method:</span>
                <p class="font-medium text-gray-900 dark:text-white">{{ $section['method'] }}</p>
            </div>
            @endif

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($section as $sKey => $sValue)
                    @if($sKey !== 'method' && !is_array($sValue))
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-3">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $sKey)) }}</dt>
                        <dd class="font-medium text-gray-900 dark:text-white mt-1">{{ $sValue }}</dd>
                    </div>
                    @elseif(is_array($sValue))
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-3 md:col-span-2">
                        <dt class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ ucwords(str_replace('_', ' ', $sKey)) }}</dt>
                        <dd>
                            <ol class="space-y-1">
                                @foreach($sValue as $stepKey => $stepVal)
                                <li class="flex items-start text-sm">
                                    <span class="flex-shrink-0 w-5 h-5 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold mr-2">{{ preg_replace('/[^0-9]/', '', $stepKey) ?: $loop->iteration }}</span>
                                    <span class="text-gray-700 dark:text-gray-300">{{ $stepVal }}</span>
                                </li>
                                @endforeach
                            </ol>
                        </dd>
                    </div>
                    @endif
                @endforeach
            </dl>
        </div>
        @endif
    @endforeach
</div>

