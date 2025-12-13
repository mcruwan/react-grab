<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($data as $key => $lens)
        @if(!str_starts_with($key, '_') && is_array($lens))
        <div class="bg-gradient-to-br from-{{ $lens['color'] ?? 'gray' }}-50 to-{{ $lens['color'] ?? 'gray' }}-100 dark:from-{{ $lens['color'] ?? 'gray' }}-900/20 dark:to-{{ $lens['color'] ?? 'gray' }}-800/20 rounded-xl border border-{{ $lens['color'] ?? 'gray' }}-200 dark:border-{{ $lens['color'] ?? 'gray' }}-800 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $lens['name'] ?? ucwords(str_replace('_', ' ', $key)) }}</h3>
                <span class="text-2xl font-bold text-{{ $lens['color'] ?? 'gray' }}-600 dark:text-{{ $lens['color'] ?? 'gray' }}-400">{{ $lens['weight'] ?? 'N/A' }}</span>
            </div>
            @if(isset($lens['focus']))
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $lens['focus'] }}</p>
            @endif
            @if(isset($lens['indicators']) && is_array($lens['indicators']))
            <div class="mt-3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Indicators:</p>
                <div class="flex flex-wrap gap-1">
                    @foreach($lens['indicators'] as $indicator)
                    <span class="px-2 py-1 bg-white/60 dark:bg-gray-800/60 rounded text-xs text-gray-700 dark:text-gray-300">
                        {{ strtoupper(str_replace('_', ' ', $indicator)) }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif
    @endforeach
</div>

