<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($data as $key => $value)
        @if(!str_starts_with($key, '_') && !is_array($value))
        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ ucwords(str_replace('_', ' ', $key)) }}</p>
        </div>
        @endif
    @endforeach
</div>

