@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-6xl">
                <!-- Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <a href="{{ route('settings.methodologies.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            @if($methodology->provider_code === 'qs')
                            <div class="flex-shrink-0 w-14 h-14 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <span class="text-white font-bold text-xl">QS</span>
                            </div>
                            @endif
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $methodology->provider_name }}</h1>
                                <div class="flex items-center mt-1 space-x-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                        Version {{ $methodology->version }}
                                    </span>
                                    @if($methodology->verified_at)
                                    <span class="inline-flex items-center text-xs text-green-600 dark:text-green-400">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Verified {{ $methodology->verified_at->format('M d, Y') }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('settings.methodologies.json', $methodology) }}" target="_blank"
                               class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                                JSON
                            </a>
                            <a href="{{ route('settings.methodologies.text', $methodology) }}" target="_blank"
                               class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Text
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $data = $methodology->methodology_data;
                @endphp

                <!-- Navigation Tabs -->
                <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex space-x-4 overflow-x-auto" id="methodology-tabs">
                        @foreach(['overview', 'lenses', 'indicators', 'surveys', 'qs_hub', 'calculation_methodology', 'strategic_insights'] as $section)
                            @if(isset($data[$section]))
                            <button onclick="showSection('{{ $section }}')" 
                                    id="tab-{{ $section }}"
                                    class="tab-button px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap
                                           {{ $loop->first ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                                {{ $data[$section]['_title'] ?? ucwords(str_replace('_', ' ', $section)) }}
                            </button>
                            @endif
                        @endforeach
                    </nav>
                </div>

                <!-- Content Sections -->
                @foreach(['overview', 'lenses', 'indicators', 'surveys', 'qs_hub', 'calculation_methodology', 'strategic_insights'] as $sectionKey)
                    @if(isset($data[$sectionKey]))
                    <div id="section-{{ $sectionKey }}" class="methodology-section {{ $loop->first ? '' : 'hidden' }}">
                        @include('settings.methodologies.partials.section', ['sectionKey' => $sectionKey, 'section' => $data[$sectionKey]])
                    </div>
                    @endif
                @endforeach

                <!-- Sources Footer -->
                @if($methodology->meta && isset($methodology->meta['sources']))
                <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Official Sources</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($methodology->meta['sources'] as $source)
                        <a href="{{ $source['url'] }}" target="_blank" 
                           class="flex items-center p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 transition-colors">
                            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $source['name'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Accessed: {{ $source['accessed'] }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function showSection(sectionId) {
    // Hide all sections
    document.querySelectorAll('.methodology-section').forEach(el => el.classList.add('hidden'));
    // Show selected section
    document.getElementById('section-' + sectionId).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.tab-button').forEach(el => {
        el.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        el.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    });
    document.getElementById('tab-' + sectionId).classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    document.getElementById('tab-' + sectionId).classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
}
</script>
@endsection

