<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @if(isset($data['contact_limits']) && is_array($data['contact_limits']))
    <div class="bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 rounded-xl border border-red-200 dark:border-red-800 p-6">
        <h3 class="font-semibold text-red-900 dark:text-red-200 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            Contact Limits
        </h3>
        <dl class="space-y-4">
            @foreach($data['contact_limits'] as $key => $value)
            <div class="flex justify-between items-center">
                <dt class="text-gray-700 dark:text-gray-300">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                <dd class="font-bold text-lg {{ $key === 'max_per_survey_type' ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">{{ $value }}</dd>
            </div>
            @endforeach
        </dl>
    </div>
    @endif

    @if(isset($data['best_practices']) && is_array($data['best_practices']))
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800 p-6">
        <h3 class="font-semibold text-green-900 dark:text-green-200 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Best Practices
        </h3>
        <ul class="space-y-3">
            @foreach($data['best_practices'] as $practice)
            <li class="flex items-start">
                <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-gray-700 dark:text-gray-300">{{ $practice }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

