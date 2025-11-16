<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Prevent search engine indexing - Internal Private Application -->
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex, nocache">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="slurp" content="noindex, nofollow, noarchive, nosnippet, noimageindex">

    <title>@yield('title', config('app.name', 'SS Data'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">SS</span>
                            </div>
                            <span class="text-xl font-semibold text-gray-900">SS Data</span>
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            @if (Route::has('dashboard'))
                                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Dashboard
                                </a>
                            @endif
                            <a href="{{ route('universities.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                Universities
                            </a>
                            <a href="{{ route('academics.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                Academics
                            </a>
                            @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('settings.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Settings
                                </a>
                            @endif
                            <!-- Fullscreen Toggle -->
                            <button 
                                id="fullscreen-toggle" 
                                class="text-gray-700 hover:text-gray-900 p-2 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
                                title="Toggle Fullscreen"
                                aria-label="Toggle Fullscreen">
                                <!-- Fullscreen Icon -->
                                <svg id="fullscreen-enter-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                </svg>
                                <!-- Exit Fullscreen Icon (hidden by default) -->
                                <svg id="fullscreen-exit-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9V4.5M9 9H4.5M9 9L3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5l5.25 5.25"></path>
                                </svg>
                            </button>
                            <span class="text-sm text-gray-600 border-l pl-4 ml-4">
                                {{ Auth::user()->name }}
                            </span>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        Logout
                                    </button>
                                </form>
                            @endif
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Login
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-1">
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="w-full px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} SS Data. All rights reserved.
                </p>
            </div>
        </footer>
    </div>

    <!-- Fullscreen Toggle Script -->
    <script>
        (function() {
            const FULLSCREEN_STORAGE_KEY = 'ss_data_fullscreen';
            const FULLSCREEN_RESTORE_ATTEMPTS = 'ss_fullscreen_restore_attempts';
            
            // Function to enter fullscreen
            function enterFullscreen() {
                const element = document.documentElement;
                const promise = element.requestFullscreen 
                    ? element.requestFullscreen()
                    : element.webkitRequestFullscreen 
                    ? element.webkitRequestFullscreen()
                    : element.mozRequestFullScreen 
                    ? element.mozRequestFullScreen()
                    : element.msRequestFullscreen 
                    ? element.msRequestFullscreen()
                    : Promise.reject('Fullscreen not supported');

                if (promise && promise.then) {
                    promise.then(() => {
                        localStorage.setItem(FULLSCREEN_STORAGE_KEY, 'true');
                        sessionStorage.removeItem(FULLSCREEN_RESTORE_ATTEMPTS);
                    }).catch((err) => {
                        console.log('Fullscreen request failed:', err);
                    });
                }
                return promise;
            }

            // Function to exit fullscreen
            function exitFullscreen() {
                const promise = document.exitFullscreen 
                    ? document.exitFullscreen()
                    : document.webkitExitFullscreen 
                    ? document.webkitExitFullscreen()
                    : document.mozCancelFullScreen 
                    ? document.mozCancelFullScreen()
                    : document.msExitFullscreen 
                    ? document.msExitFullscreen()
                    : Promise.reject('Exit fullscreen not supported');

                if (promise && promise.then) {
                    promise.then(() => {
                        localStorage.removeItem(FULLSCREEN_STORAGE_KEY);
                        sessionStorage.removeItem(FULLSCREEN_RESTORE_ATTEMPTS);
                    }).catch(() => {
                        localStorage.removeItem(FULLSCREEN_STORAGE_KEY);
                    });
                }
                return promise;
            }

            // Function to check if in fullscreen
            function isFullscreen() {
                return !!(document.fullscreenElement || 
                         document.webkitFullscreenElement || 
                         document.mozFullScreenElement || 
                         document.msFullscreenElement);
            }

            // Intercept navigation link clicks to mark that we're navigating in fullscreen
            document.addEventListener('click', function(e) {
                if (isFullscreen()) {
                    const link = e.target.closest('a[href]');
                    if (link && link.href && !link.hasAttribute('target')) {
                        // Mark that we're about to navigate while in fullscreen
                        sessionStorage.setItem(FULLSCREEN_STORAGE_KEY + '_navigating', 'true');
                        setTimeout(() => {
                            sessionStorage.removeItem(FULLSCREEN_STORAGE_KEY + '_navigating');
                        }, 2000);
                    }
                }
            }, true);

            // Try to restore fullscreen with multiple attempts
            function attemptFullscreenRestore() {
                const wasFullscreen = localStorage.getItem(FULLSCREEN_STORAGE_KEY) === 'true';
                const wasNavigating = sessionStorage.getItem(FULLSCREEN_STORAGE_KEY + '_navigating') === 'true';
                
                if ((wasFullscreen || wasNavigating) && !isFullscreen()) {
                    let attempts = parseInt(sessionStorage.getItem(FULLSCREEN_RESTORE_ATTEMPTS) || '0');
                    
                    if (attempts < 10) { // Try up to 10 times
                        attempts++;
                        sessionStorage.setItem(FULLSCREEN_RESTORE_ATTEMPTS, attempts.toString());
                        
                        enterFullscreen().then(() => {
                            sessionStorage.removeItem(FULLSCREEN_RESTORE_ATTEMPTS);
                            sessionStorage.removeItem(FULLSCREEN_STORAGE_KEY + '_navigating');
                        }).catch(() => {
                            // Try again after a short delay
                            setTimeout(attemptFullscreenRestore, 200);
                        });
                    } else {
                        // After max attempts, clean up
                        sessionStorage.removeItem(FULLSCREEN_RESTORE_ATTEMPTS);
                        sessionStorage.removeItem(FULLSCREEN_STORAGE_KEY + '_navigating');
                    }
                }
            }

            // Start restoration attempts as early as possible
            attemptFullscreenRestore();

            document.addEventListener('DOMContentLoaded', function() {
                const fullscreenToggle = document.getElementById('fullscreen-toggle');
                const enterIcon = document.getElementById('fullscreen-enter-icon');
                const exitIcon = document.getElementById('fullscreen-exit-icon');

                if (!fullscreenToggle) return;

                // Check if fullscreen is supported
                const isFullscreenSupported = document.fullscreenElement !== undefined || 
                                           document.webkitFullscreenElement !== undefined || 
                                           document.mozFullScreenElement !== undefined || 
                                           document.msFullscreenElement !== undefined;

                if (!isFullscreenSupported) {
                    fullscreenToggle.style.display = 'none';
                    return;
                }

                // Function to update icon
                function updateIcon() {
                    if (isFullscreen()) {
                        enterIcon.classList.add('hidden');
                        exitIcon.classList.remove('hidden');
                    } else {
                        enterIcon.classList.remove('hidden');
                        exitIcon.classList.add('hidden');
                    }
                }

                // Toggle fullscreen on button click
                fullscreenToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (isFullscreen()) {
                        exitFullscreen();
                    } else {
                        enterFullscreen();
                    }
                });

                // Update icon when fullscreen state changes
                function handleFullscreenChange() {
                    updateIcon();
                    // If user exits fullscreen via ESC key, remove from localStorage
                    if (!isFullscreen()) {
                        const navigating = sessionStorage.getItem(FULLSCREEN_STORAGE_KEY + '_navigating') === 'true';
                        if (!navigating) {
                            localStorage.removeItem(FULLSCREEN_STORAGE_KEY);
                            sessionStorage.removeItem(FULLSCREEN_RESTORE_ATTEMPTS);
                        }
                    }
                }

                document.addEventListener('fullscreenchange', handleFullscreenChange);
                document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
                document.addEventListener('mozfullscreenchange', handleFullscreenChange);
                document.addEventListener('MSFullscreenChange', handleFullscreenChange);

                // Initial icon state
                updateIcon();

                // Try to restore fullscreen after DOM is loaded
                attemptFullscreenRestore();

                // Also try after a short delay to ensure everything is ready
                setTimeout(attemptFullscreenRestore, 50);
                setTimeout(attemptFullscreenRestore, 150);
            });
        })();
    </script>
</body>
</html>

