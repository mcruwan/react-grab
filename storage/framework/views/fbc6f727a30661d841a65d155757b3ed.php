<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <!-- Prevent search engine indexing - Internal Private Application -->
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex, nocache">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="slurp" content="noindex, nofollow, noarchive, nosnippet, noimageindex">

    <title><?php echo $__env->yieldContent('title', config('app.name', 'SS Data')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Alpine.js Component Functions (must load before Alpine initializes) -->
    <script>
        // Notification Manager for Alpine.js
        function notificationManager() {
            return {
                notifications: {
                    success: null,
                    error: null,
                    warning: null
                },
                timers: {
                    success: null,
                    error: null,
                    warning: null
                },
                init() {
                    // Get session messages from window object
                    if (window.sessionMessages) {
                        if (window.sessionMessages.success) {
                            this.show('success', window.sessionMessages.success);
                        }
                        if (window.sessionMessages.error) {
                            this.show('error', window.sessionMessages.error);
                        }
                        if (window.sessionMessages.warning) {
                            this.show('warning', window.sessionMessages.warning);
                        }
                    }
                },
                show(type, message) {
                    this.notifications[type] = message;
                    // Auto-dismiss after 5 seconds
                    this.timers[type] = setTimeout(() => {
                        this.dismiss(type);
                    }, 5000);
                },
                dismiss(type) {
                    if (this.timers[type]) {
                        clearTimeout(this.timers[type]);
                        this.timers[type] = null;
                    }
                    this.notifications[type] = null;
                }
            }
        }
    </script>

    <!-- Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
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
    
    <!-- Sentry Frontend Error Tracking -->
    <?php echo $__env->make('partials.sentry-frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased <?php echo e((request()->routeIs('universities.show') || request()->routeIs('universities.edit') || request()->routeIs('universities.edit.rankings') || request()->routeIs('universities.rankings.create') || request()->routeIs('universities.rankings.edit') || (str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.') && !request()->routeIs('qs-surveys.index') && !request()->routeIs('qs-surveys.create') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.academic.') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.employer.'))) ? 'h-screen overflow-hidden' : 'h-full'); ?>">
    <div class="<?php echo e((request()->routeIs('universities.show') || request()->routeIs('universities.edit') || request()->routeIs('universities.edit.rankings') || request()->routeIs('universities.rankings.create') || request()->routeIs('universities.rankings.edit') || (str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.') && !request()->routeIs('qs-surveys.index') && !request()->routeIs('qs-surveys.create') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.academic.') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.employer.'))) ? 'h-screen' : 'min-h-screen'); ?> flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm <?php echo e(!in_array(Route::currentRouteName(), ['universities.index', 'academics.index']) && !str_starts_with(Route::currentRouteName() ?? '', 'settings.') ? 'sticky top-0 z-50' : ''); ?>">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center gap-4">
                        <a href="<?php echo e(url('/')); ?>" class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-600 dark:bg-blue-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">SS</span>
                            </div>
                            <span class="text-xl font-semibold text-gray-900 dark:text-white">SS Data</span>
                        </a>
                        <?php if(auth()->guard()->check()): ?>
                            <!-- Statistics Cards -->
                            <div class="flex items-center gap-2 ml-4 pl-4 border-l border-gray-300 dark:border-gray-600">
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Universities</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e(\App\Models\University::count()); ?></div>
                                </div>
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Academics</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e(\App\Models\Academic::count()); ?></div>
                                </div>
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Employers</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e(\App\Models\Employer::count()); ?></div>
                                </div>
                                <div class="px-2 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                                    <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Contacts</div>
                                    <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e(\App\Models\EmployerContact::count()); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex items-center space-x-1">
                        <?php if(auth()->guard()->check()): ?>
                            
                            <?php if(Route::has('dashboard')): ?>
                                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 rounded-md text-sm font-medium transition-colors <?php echo e(request()->routeIs('dashboard') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    Dashboard
                                </a>
                            <?php endif; ?>

                            
                            <div class="relative z-[60]" x-data="{ open: false }" @click.away="open = false">
                                <button @click="open = !open" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 rounded-md text-sm font-medium transition-colors <?php echo e(request()->routeIs('universities.*') || request()->routeIs('academics.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                    </svg>
                                    Academic
                                    <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute left-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg ring-1 ring-black ring-opacity-5 dark:ring-gray-700 z-[9999]"
                                     x-cloak>
                                    <div class="py-1">
                                        <a href="<?php echo e(route('universities.index')); ?>" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 <?php echo e(request()->routeIs('universities.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            Universities
                                        </a>
                                        <a href="<?php echo e(route('academics.index')); ?>" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 <?php echo e(request()->routeIs('academics.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                            Academics
                                        </a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="relative z-[60]" x-data="{ open: false }" @click.away="open = false">
                                <button @click="open = !open" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 rounded-md text-sm font-medium transition-colors <?php echo e(request()->routeIs('employers.*') || request()->routeIs('employer-contacts.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Employers
                                    <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute left-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg ring-1 ring-black ring-opacity-5 dark:ring-gray-700 z-[9999]"
                                     x-cloak>
                                    <div class="py-1">
                                        <a href="<?php echo e(route('employers.index')); ?>" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 <?php echo e(request()->routeIs('employers.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            Employers
                                        </a>
                                        <a href="<?php echo e(route('employer-contacts.index')); ?>" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 <?php echo e(request()->routeIs('employer-contacts.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            Contacts
                                        </a>
                                    </div>
                                </div>
                            </div>

                            
                            <a href="<?php echo e(route('qs-surveys.index')); ?>" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 rounded-md text-sm font-medium transition-colors <?php echo e(request()->routeIs('qs-surveys.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                QS Surveys
                            </a>

                            
                            <?php if(auth()->user()->isSuperAdmin()): ?>
                                <a href="<?php echo e(route('settings.index')); ?>" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 rounded-md text-sm font-medium transition-colors <?php echo e(request()->routeIs('settings.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : ''); ?>">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Settings
                                </a>
                            <?php endif; ?>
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
                                <?php echo e(Auth::user()->name); ?>

                            </span>
                            <?php if(Route::has('logout')): ?>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        Logout
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Dark Mode Toggle (for non-authenticated users) -->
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
                            <?php if(Route::has('login')): ?>
                                <a href="<?php echo e(route('login')); ?>" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    Login
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Loading Progress Bar -->
        <div id="loading-progress-bar" class="fixed top-16 left-0 w-full h-0.5 z-50 opacity-0 transition-opacity duration-300">
            <div class="h-full bg-blue-600 dark:bg-blue-400 shadow-sm" style="width: 0%; transition: width 0.3s ease;"></div>
        </div>

        <!-- Floating Notifications -->
        <div x-data="notificationManager()" 
             x-init="init()" 
             class="fixed bottom-4 right-4 z-50 space-y-2 w-full max-w-md">
            <!-- Success Notification -->
            <template x-if="notifications.success">
                <div x-show="notifications.success" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-4"
                     class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                    <div class="flex items-center flex-1">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div x-html="notifications.success" class="flex-1"></div>
                    </div>
                    <button @click="dismiss('success')" class="ml-3 text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </template>

            <!-- Error Notification -->
            <template x-if="notifications.error">
                <div x-show="notifications.error" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-4"
                     class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                    <div class="flex items-center flex-1">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div x-text="notifications.error" class="flex-1"></div>
                    </div>
                    <button @click="dismiss('error')" class="ml-3 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </template>

            <!-- Warning Notification -->
            <template x-if="notifications.warning">
                <div x-show="notifications.warning" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-4"
                     class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 text-yellow-800 dark:text-yellow-300 px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                    <div class="flex items-center flex-1">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div x-html="notifications.warning" class="flex-1"></div>
                    </div>
                    <button @click="dismiss('warning')" class="ml-3 text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </template>
        </div>

        <!-- Page Content -->
        <main class="flex-1 <?php echo e((request()->routeIs('universities.show') || request()->routeIs('universities.edit') || request()->routeIs('universities.edit.rankings') || request()->routeIs('universities.rankings.create') || request()->routeIs('universities.rankings.edit') || (str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.') && !request()->routeIs('qs-surveys.index') && !request()->routeIs('qs-surveys.create') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.academic.') && !str_starts_with(Route::currentRouteName() ?? '', 'qs-surveys.employer.'))) ? 'overflow-hidden min-h-0' : ''); ?>">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
            <div class="w-full px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                    &copy; <?php echo e(date('Y')); ?> SS Data. All rights reserved.
                </p>
            </div>
        </footer>
    </div>

    <!-- Loading Progress Bar Script -->
    <script>
        (function() {
            const progressBar = document.getElementById('loading-progress-bar');
            const progressFill = progressBar.querySelector('div');
            let progress = 0;
            let progressInterval = null;
            let isComplete = false;

            function showProgressBar() {
                progressBar.classList.remove('opacity-0');
                progressBar.classList.add('opacity-100');
            }

            function hideProgressBar() {
                progressBar.classList.remove('opacity-100');
                progressBar.classList.add('opacity-0');
                setTimeout(() => {
                    progressFill.style.width = '0%';
                    progress = 0;
                    isComplete = false;
                }, 300);
            }

            function startProgress() {
                if (isComplete) return;
                showProgressBar();
                progress = 0;
                progressFill.style.width = '0%';
                
                // Simulate progress
                progressInterval = setInterval(() => {
                    if (isComplete) {
                        clearInterval(progressInterval);
                        return;
                    }
                    
                    // Increment progress with decreasing speed
                    if (progress < 90) {
                        progress += Math.random() * 15;
                    } else if (progress < 95) {
                        progress += Math.random() * 2;
                    } else {
                        progress += Math.random() * 0.5;
                    }
                    
                    if (progress > 95) progress = 95; // Cap at 95% until complete
                    progressFill.style.width = progress + '%';
                }, 100);
            }

            function completeProgress() {
                isComplete = true;
                if (progressInterval) {
                    clearInterval(progressInterval);
                }
                progressFill.style.width = '100%';
                setTimeout(hideProgressBar, 200);
            }

            // Start progress on page load
            if (document.readyState === 'loading') {
                startProgress();
            } else {
                // Page already loading or loaded
                startProgress();
            }

            // Complete on window load
            window.addEventListener('load', completeProgress);

            // Handle navigation clicks
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a[href]');
                if (link && link.href && !link.hasAttribute('target') && link.href.startsWith(window.location.origin)) {
                    startProgress();
                }
            }, true);

            // Handle browser back/forward
            window.addEventListener('popstate', function() {
                startProgress();
            });

            // Complete progress when DOM is ready (fallback)
            if (document.readyState === 'complete') {
                setTimeout(completeProgress, 100);
            } else {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(() => {
                        if (!isComplete) {
                            completeProgress();
                        }
                    }, 500);
                });
            }
        })();
    </script>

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
                
                console.log('Theme set to:', theme, 'HTML classes:', htmlElement.className);
            }
            
            function toggleTheme() {
                const currentTheme = getTheme();
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                console.log('Toggling theme from', currentTheme, 'to', newTheme);
                setTheme(newTheme);
            }
            
            // Set initial theme immediately (before DOMContentLoaded)
            const savedTheme = getTheme();
            setTheme(savedTheme);
            
            // Use event delegation for better reliability
            document.addEventListener('click', function(e) {
                const toggleBtn = e.target.closest('.theme-toggle-btn');
                if (toggleBtn) {
                    console.log('Theme toggle button clicked');
                    e.preventDefault();
                    e.stopPropagation();
                    toggleTheme();
                }
            }, true);
            
            console.log('Dark mode script initialized. Current theme:', getTheme());
        })();
    </script>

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

    <!-- Session Messages Data -->
    <script>
        window.sessionMessages = {
            success: <?php echo json_encode(session('success'), 15, 512) ?>,
            error: <?php echo json_encode(session('error'), 15, 512) ?>,
            warning: <?php echo json_encode(session('warning'), 15, 512) ?>
        };
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <!-- React Grab (Development Only) -->
    <?php if(app()->environment('local')): ?>
        <script src="<?php echo e(asset('react-grab-custom.js')); ?>"></script>
    <?php endif; ?>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/layouts/app.blade.php ENDPATH**/ ?>