@extends('layouts.app')

@section('title', 'Edit Ranking - ' . $university->name)

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('universities.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Ranking</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $university->name }} - {{ $ranking->provider->name }}@if($ranking->year) {{ $ranking->year }}@else (Details Pending)@endif</p>
                </div>

    @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('universities.rankings.update', [$university, $ranking]) }}" method="POST" id="ranking-form">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                
                <!-- Placeholder Mode Toggle -->
                <div class="flex items-center gap-3">
                    <label for="is_placeholder" class="text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                        Mark as ranked only (add details later)
                    </label>
                    <input type="checkbox" name="is_placeholder" id="is_placeholder" value="1" 
                           {{ old('is_placeholder', !$ranking->hasRankingData()) ? 'checked' : '' }}
                           onchange="togglePlaceholderMode()"
                           class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Ranking Provider -->
                <div>
                    <label for="ranking_provider_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ranking Provider <span class="text-red-500">*</span></label>
                    <select name="ranking_provider_id" id="ranking_provider_id" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            onchange="loadProviderMetrics()">
                        <option value="">Select a provider</option>
                        @foreach($providers as $provider)
                            <option value="{{ $provider->id }}" data-metrics='@json($provider->metrics_config)' 
                                    {{ old('ranking_provider_id', $ranking->ranking_provider_id) == $provider->id ? 'selected' : '' }}>
                                {{ $provider->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year -->
                <div id="year-field">
                    <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Year <span id="year-required" class="text-red-500">*</span></label>
                    <input type="number" name="year" id="year" value="{{ old('year', $ranking->year) }}" min="1900" max="{{ date('Y') + 1 }}" required
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>

                <!-- World Ranking -->
                <div>
                    <label for="world_ranking" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">World Ranking</label>
                    <input type="number" name="world_ranking" id="world_ranking" value="{{ old('world_ranking', $ranking->world_ranking) }}" min="1"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                           placeholder="e.g., 100">
                </div>

                <!-- Regional Ranking -->
                <div>
                    <label for="regional_ranking" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Regional Ranking</label>
                    <input type="number" name="regional_ranking" id="regional_ranking" value="{{ old('regional_ranking', $ranking->regional_ranking) }}" min="1"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                           placeholder="e.g., 50">
                </div>

                <!-- Overall Score -->
                <div class="md:col-span-2">
                    <label for="overall_score" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Overall Score (0-100)</label>
                    <input type="number" name="overall_score" id="overall_score" value="{{ old('overall_score', $ranking->overall_score) }}" min="0" max="100" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                           placeholder="e.g., 85.50">
                </div>
            </div>
        </div>

        <!-- Provider-Specific Metrics (dynamically loaded) -->
        <div id="metrics-container" class="hidden bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Provider-Specific Metrics</h2>
            <div id="metrics-fields" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
        </div>

        <!-- Notes -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6 mb-6">
            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
            <textarea name="notes" id="notes" rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                      placeholder="Additional notes about this ranking...">{{ old('notes', $ranking->notes) }}</textarea>
        </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('universities.edit.rankings', $university) }}" class="px-4 py-2 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                        Update Ranking
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

<script>
const existingMetrics = @json($ranking->metrics_data ?? []);

function togglePlaceholderMode() {
    const isPlaceholder = document.getElementById('is_placeholder').checked;
    const yearField = document.getElementById('year');
    const yearRequired = document.getElementById('year-required');
    const rankingFields = document.querySelectorAll('#world_ranking, #regional_ranking, #overall_score');
    const metricsContainer = document.getElementById('metrics-container');
    
    if (isPlaceholder) {
        // Make year optional and hide other fields
        yearField.removeAttribute('required');
        yearRequired.classList.add('hidden');
        yearField.placeholder = 'Optional - add later';
        
        // Dim ranking detail fields
        rankingFields.forEach(field => {
            field.closest('.grid').classList.add('opacity-50', 'pointer-events-none');
        });
        
        // Hide metrics
        metricsContainer.classList.add('hidden', 'opacity-50', 'pointer-events-none');
    } else {
        // Make year required again
        yearField.setAttribute('required', 'required');
        yearRequired.classList.remove('hidden');
        yearField.placeholder = '';
        
        // Show ranking detail fields
        rankingFields.forEach(field => {
            field.closest('.grid').classList.remove('opacity-50', 'pointer-events-none');
        });
        
        // Show metrics if provider selected
        metricsContainer.classList.remove('opacity-50', 'pointer-events-none');
        loadProviderMetrics();
    }
}

function loadProviderMetrics() {
    const select = document.getElementById('ranking_provider_id');
    const selectedOption = select.options[select.selectedIndex];
    const metricsData = selectedOption.getAttribute('data-metrics');
    const metricsContainer = document.getElementById('metrics-container');
    const metricsFields = document.getElementById('metrics-fields');
    const isPlaceholder = document.getElementById('is_placeholder').checked;
    
    // Don't show metrics in placeholder mode
    if (isPlaceholder) {
        metricsContainer.classList.add('hidden');
        return;
    }
    
    if (metricsData && metricsData !== 'null') {
        const metrics = JSON.parse(metricsData);
        
        if (metrics && metrics.length > 0) {
            metricsFields.innerHTML = '';
            
            metrics.forEach(metric => {
                const existingValue = existingMetrics[metric.field_name] || '';
                const div = document.createElement('div');
                div.innerHTML = `
                    <label for="metric_${metric.field_name}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">${metric.label}</label>
                    <input type="number" name="metric_${metric.field_name}" id="metric_${metric.field_name}" 
                           value="${existingValue}"
                           min="${metric.min || 0}" max="${metric.max || 100}" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                           placeholder="${metric.min || 0}-${metric.max || 100}">
                `;
                metricsFields.appendChild(div);
            });
            
            metricsContainer.classList.remove('hidden');
        } else {
            metricsContainer.classList.add('hidden');
        }
    } else {
        metricsContainer.classList.add('hidden');
    }
}

// Load metrics on page load
document.addEventListener('DOMContentLoaded', function() {
    loadProviderMetrics();
    
    // Check placeholder mode on load
    const isPlaceholder = document.getElementById('is_placeholder').checked;
    if (isPlaceholder) {
        togglePlaceholderMode();
    }
});
</script>
@endsection

