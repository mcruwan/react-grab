@extends('layouts.settings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('settings.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-3xl">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">System Settings</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure global application settings like timezone
                    </p>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
                @endif

                <!-- Current Time Info -->
                <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-300">Current Application Time</h3>
                            <p class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                                <strong id="current-time">{{ $currentTime }}</strong> ({{ $appTimezone }})
                            </p>
                            <p class="mt-2 text-xs text-blue-600 dark:text-blue-400">
                                This timezone setting overrides server timezone. All timestamps in the application will use this timezone.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Settings Form -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
                    <form action="{{ route('settings.system.save') }}" method="POST">
                        @csrf

                        <div class="p-6">
                            <!-- Timezone Selection -->
                            <div>
                                <label for="app_timezone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Application Timezone
                                </label>
                                <select 
                                    id="app_timezone" 
                                    name="app_timezone" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                    onchange="updatePreview()"
                                >
                                    @foreach($timezones as $region => $tzList)
                                        <optgroup label="{{ $region }}">
                                            @foreach($tzList as $value => $label)
                                                <option value="{{ $value }}" {{ $appTimezone === $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    Select the timezone that should be used throughout the application, regardless of the server's timezone.
                                </p>
                            </div>

                            <!-- Preview Time -->
                            <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Preview:</p>
                                <p class="text-sm font-mono text-gray-900 dark:text-white" id="preview-time">
                                    Loading...
                                </p>
                            </div>

                            <!-- Server vs App Time Comparison -->
                            <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Comparison:</p>
                                <div class="space-y-1 text-xs">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">PHP Server Timezone:</span>
                                        <span class="font-mono text-gray-900 dark:text-white">{{ ini_get('date.timezone') ?: 'Not Set' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">PHP Current Time:</span>
                                        <span class="font-mono text-gray-900 dark:text-white">{{ date('Y-m-d H:i:s') }}</span>
                                    </div>
                                    <div class="flex justify-between border-t border-gray-300 dark:border-gray-600 pt-1 mt-1">
                                        <span class="text-gray-600 dark:text-gray-400">App Timezone (Selected):</span>
                                        <span class="font-mono text-blue-600 dark:text-blue-400">{{ $appTimezone }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">App Current Time:</span>
                                        <span class="font-mono text-blue-600 dark:text-blue-400">{{ $currentTime }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/30 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                            <button 
                                type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                            >
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Help Section -->
                <div class="mt-6 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Why set a timezone?</h3>
                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1 list-disc list-inside">
                        <li>Ensures consistent time display across local and live servers</li>
                        <li>All timestamps (created_at, updated_at, logs) will use this timezone</li>
                        <li>Overrides PHP and server timezone settings</li>
                        <li>Changes take effect immediately without server restart</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updatePreview() {
    const timezone = document.getElementById('app_timezone').value;
    const previewEl = document.getElementById('preview-time');
    
    previewEl.textContent = 'Loading...';
    
    // Get current time in selected timezone via AJAX
    fetch('/settings/system/preview-time?timezone=' + encodeURIComponent(timezone))
        .then(response => response.json())
        .then(data => {
            if (data.time) {
                previewEl.textContent = data.time + ' (' + timezone + ')';
            }
        })
        .catch(() => {
            previewEl.textContent = 'Unable to load preview';
        });
}

// Update preview on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
    
    // Update current time every second
    setInterval(function() {
        const currentTimeEl = document.getElementById('current-time');
        const now = new Date();
        const formatted = now.toISOString().slice(0, 19).replace('T', ' ');
        // Note: This shows browser time, refresh page for accurate server time
    }, 1000);
});
</script>
@endsection

