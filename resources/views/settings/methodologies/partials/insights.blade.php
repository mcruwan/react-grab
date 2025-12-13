<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach($data as $key => $section)
        @if(!str_starts_with($key, '_') && is_array($section))
        @php
            $colors = [
                'reputation_building' => ['from' => 'purple', 'to' => 'indigo', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                'research_improvement' => ['from' => 'blue', 'to' => 'cyan', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                'teaching_quality' => ['from' => 'green', 'to' => 'emerald', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ];
            $color = $colors[$key] ?? ['from' => 'gray', 'to' => 'slate', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
        @endphp
        <div class="bg-gradient-to-br from-{{ $color['from'] }}-50 to-{{ $color['to'] }}-50 dark:from-{{ $color['from'] }}-900/20 dark:to-{{ $color['to'] }}-900/20 rounded-xl border border-{{ $color['from'] }}-200 dark:border-{{ $color['from'] }}-800 p-6">
            <h3 class="font-semibold text-{{ $color['from'] }}-900 dark:text-{{ $color['from'] }}-200 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $color['icon'] }}"/>
                </svg>
                {{ ucwords(str_replace('_', ' ', $key)) }}
            </h3>
            <ul class="space-y-3">
                @foreach($section as $insight)
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-{{ $color['from'] }}-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300 text-sm">{{ $insight }}</span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    @endforeach
</div>

