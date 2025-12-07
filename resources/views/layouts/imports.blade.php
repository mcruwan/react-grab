<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Prevent search engine indexing - Internal Private Application -->
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex, nocache">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="slurp" content="noindex, nofollow, noarchive, nosnippet, noimageindex">

    <title>@yield('title', 'Import Universities - ' . config('app.name', 'SS Data'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Dark Mode Script (load early to prevent flash) -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased h-screen overflow-hidden">
    <div class="h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm flex-shrink-0">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-600 dark:bg-blue-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">SS</span>
                            </div>
                            <span class="text-xl font-semibold text-gray-900 dark:text-white">SS Data</span>
                        </a>
                        @auth
                            <!-- Statistics Cards -->
                            <div class="flex items-center gap-2 ml-4 pl-4 border-l border-gray-300 dark:border-gray-600">
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Universities</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white">{{ \App\Models\University::count() }}</div>
                                </div>
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Academics</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white">{{ \App\Models\Academic::count() }}</div>
                                </div>
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white">{{ \App\Models\Academic::where('status', 'active')->count() + \App\Models\University::where('status', 'active')->count() }}</div>
                                </div>
                            </div>
                        @endauth
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            @if (Route::has('dashboard'))
                                <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Dashboard
                                </a>
                            @endif
                            <a href="{{ route('universities.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                Universities
                            </a>
                            <a href="{{ route('academics.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                Academics
                            </a>
                            <a href="{{ route('qs-surveys.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                QS Surveys
                            </a>
                            @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('settings.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Settings
                                </a>
                            @endif
                            <!-- Dark Mode Toggle -->
                            <button 
                                class="theme-toggle-btn text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white p-2 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400"
                                title="Toggle Dark Mode"
                                aria-label="Toggle Dark Mode"
                                type="button">
                                <!-- Sun Icon (Light Mode) -->
                                <svg class="theme-toggle-light-icon w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <!-- Moon Icon (Dark Mode) -->
                                <svg class="theme-toggle-dark-icon w-5 h-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                            </button>
                            <!-- Fullscreen Toggle -->
                            <button 
                                id="fullscreen-toggle" 
                                class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white p-2 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400"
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
                            <span class="text-sm text-gray-600 dark:text-gray-400 border-l dark:border-gray-600 pl-4 ml-4">
                                {{ Auth::user()->name }}
                            </span>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        Logout
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content (Full Height) -->
        <main class="flex-1 overflow-hidden min-h-0">
            @yield('content')
        </main>
    </div>

    <!-- Dark Mode Toggle Script -->
    <script>
        (function() {
            const THEME_STORAGE_KEY = 'theme';
            
            function getTheme() {
                return localStorage.getItem(THEME_STORAGE_KEY) || 'light';
            }
            
            function setTheme(theme) {
                localStorage.setItem(THEME_STORAGE_KEY, theme);
                const htmlElement = document.documentElement;
                
                if (theme === 'dark') {
                    htmlElement.classList.add('dark');
                } else {
                    htmlElement.classList.remove('dark');
                }
            }
            
            function toggleTheme() {
                const currentTheme = getTheme();
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                setTheme(newTheme);
            }
            
            // Set initial theme immediately
            const savedTheme = getTheme();
            setTheme(savedTheme);
            
            // Use event delegation
            document.addEventListener('click', function(e) {
                const toggleBtn = e.target.closest('.theme-toggle-btn');
                if (toggleBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleTheme();
                }
            }, true);
        })();
    </script>
</body>
</html>

