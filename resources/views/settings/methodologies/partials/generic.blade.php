<div class="space-y-4">
    @foreach($data as $key => $value)
        @if(!str_starts_with($key, '_'))
            @if(is_array($value))
            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-4">
                <h4 class="font-medium text-gray-900 dark:text-white mb-2">{{ ucwords(str_replace('_', ' ', $key)) }}</h4>
                @if(array_is_list($value))
                <ul class="space-y-1">
                    @foreach($value as $item)
                    <li class="text-sm text-gray-600 dark:text-gray-400 flex items-start">
                        <span class="text-gray-400 mr-2">•</span>
                        {{ is_array($item) ? json_encode($item) : $item }}
                    </li>
                    @endforeach
                </ul>
                @else
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    @foreach($value as $subKey => $subValue)
                    <div>
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $subKey)) }}</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-white">{{ is_array($subValue) ? json_encode($subValue) : $subValue }}</dd>
                    </div>
                    @endforeach
                </dl>
                @endif
            </div>
            @else
            <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ $value }}</span>
            </div>
            @endif
        @endif
    @endforeach
</div>

