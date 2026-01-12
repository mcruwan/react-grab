<?php $__env->startSection('title', $qsSurvey->name); ?>

<?php $__env->startSection('content'); ?>
<style>
    [x-cloak] { display: none !important; }
</style>
<div class="flex h-full overflow-hidden min-h-0" x-data="surveyParticipants()">
    <!-- Left Sidebar Navigation -->
    <?php echo $__env->make('qs-surveys.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <!-- Participations -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Participations</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <?php echo e($participations->total()); ?> <?php echo e(Str::plural('participant', $participations->total())); ?>

                            <?php if($search || $yearFilter !== 'all' || $statusFilter !== 'all' || $urlFilter !== 'all' || $countryFilter !== 'all'): ?>
                                (filtered)
                            <?php endif; ?>
                        </p>
                    </div>
                    
                    <!-- Filters -->
                    <form method="GET" action="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>" class="flex flex-col sm:flex-row gap-3" id="filterForm">
                        <!-- Search -->
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" 
                                   name="search" 
                                   value="<?php echo e($search); ?>" 
                                   placeholder="Search by name, email, university, IP..." 
                                   class="pl-9 pr-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64"
                                   @input.debounce.500ms="$el.form.submit()">
                        </div>
                        
                        <!-- Year Filter -->
                        <select 
                            name="yearFilter" 
                            onchange="this.form.submit()"
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all" <?php echo e($yearFilter === 'all' ? 'selected' : ''); ?>>All Years</option>
                            <option value="current_only" <?php echo e($yearFilter === 'current_only' ? 'selected' : ''); ?>><?php echo e($qsSurvey->year); ?> Only</option>
                            <option value="previous_years" <?php echo e($yearFilter === 'previous_years' ? 'selected' : ''); ?>>Previous Years</option>
                        </select>
                        
                        <!-- Status Filter -->
                        <select 
                            name="statusFilter"
                            onchange="this.form.submit()" 
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all" <?php echo e($statusFilter === 'all' ? 'selected' : ''); ?>>All Statuses</option>
                            <option value="pending" <?php echo e($statusFilter === 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="in_progress" <?php echo e($statusFilter === 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
                            <option value="completed" <?php echo e($statusFilter === 'completed' ? 'selected' : ''); ?>>Completed</option>
                        </select>

                        <!-- URL Filter -->
                        <select 
                            name="urlFilter"
                            onchange="this.form.submit()" 
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all" <?php echo e($urlFilter === 'all' ? 'selected' : ''); ?>>All URLs</option>
                            <option value="with_url" <?php echo e($urlFilter === 'with_url' ? 'selected' : ''); ?>>With URL</option>
                            <option value="without_url" <?php echo e($urlFilter === 'without_url' ? 'selected' : ''); ?>>Without URL</option>
                        </select>
                        
                        <!-- Country Filter -->
                        <select
                            name="countryFilter"
                            onchange="this.form.submit()"
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all" <?php echo e($countryFilter === 'all' ? 'selected' : ''); ?>>All Countries</option>
                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($country); ?>" <?php echo e($countryFilter === $country ? 'selected' : ''); ?>>
                                    <?php echo e(config("academic_options.countries.{$country}", $country)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>

                        <!-- Type Filter -->
                        <select
                            name="typeFilter"
                            onchange="this.form.submit()"
                            class="w-full sm:w-auto px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-colors"
                        >
                            <option value="all" <?php echo e($typeFilter === 'all' ? 'selected' : ''); ?>>All Types</option>
                            <option value="academic" <?php echo e($typeFilter === 'academic' ? 'selected' : ''); ?>>Academics</option>
                            <option value="employer" <?php echo e($typeFilter === 'employer' ? 'selected' : ''); ?>>Employer Contacts</option>
                        </select>

                        <!-- Reset Filters -->
                        <?php if($search || $yearFilter !== 'all' || $statusFilter !== 'all' || $urlFilter !== 'all' || $countryFilter !== 'all' || $typeFilter !== 'all'): ?>
                            <a href="<?php echo e(route('qs-surveys.show', $qsSurvey)); ?>?clear_filters=1" 
                               class="px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition-colors flex items-center justify-center gap-1"
                               title="Clear all filters">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Clear
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
                
            <?php if($participations->count() > 0): ?>
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Participant</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                    IP Address
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider min-w-[280px]">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    Survey URL
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Progress</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Wizard</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php $__currentLoopData = $participations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $participant = $participation->participant;
                                $isAcademic = $participation->participant_type === \App\Models\Academic::class;
                                $isEmployer = $participation->participant_type === \App\Models\EmployerContact::class;

                                // Get country based on participant type
                                if ($isAcademic) {
                                    $countryCode = $participant?->university?->country;
                                } else {
                                    $countryCode = $participant?->country;
                                }
                                $countryLabel = $countryCode ? config("academic_options.countries.{$countryCode}", $countryCode) : null;

                                // Check if participant has participations in previous years (academics only)
                                $hasPreviousYears = $isAcademic && $participant && $academicIdsWithPreviousYears->contains($participant->id);
                            ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3">
                                    <?php if($isAcademic): ?>
                                        <a href="<?php echo e($participant ? route('academics.show', $participant) : '#'); ?>" class="group">
                                            <div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 flex items-center gap-2">
                                                <span><?php echo e($participant?->title ? config("academic_options.titles.{$participant->title}", $participant->title) . ' ' : ''); ?><?php echo e($participant?->full_name ?? 'Unknown'); ?></span>
                                                <?php if($hasPreviousYears): ?>
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300" title="Participated in previous years">
                                                        <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        Previous
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <?php echo e($participant?->university?->name ?? ''); ?>

                                            </div>
                                            <?php if($participant?->primary_email): ?>
                                                <div class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[180px]" title="<?php echo e($participant->primary_email); ?>">
                                                    <?php echo e($participant->primary_email); ?>

                                                </div>
                                            <?php endif; ?>
                                        </a>
                                    <?php elseif($isEmployer): ?>
                                        <a href="<?php echo e($participant ? route('employer-contacts.show', $participant) : '#'); ?>" class="group">
                                            <div class="font-medium text-gray-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 flex items-center gap-2">
                                                <span><?php echo e($participant?->full_name ?? 'Unknown'); ?></span>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <?php echo e($participant?->employer?->name ?? ''); ?>

                                            </div>
                                            <?php if($participant?->email): ?>
                                                <div class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[180px]" title="<?php echo e($participant->email); ?>">
                                                    <?php echo e($participant->email); ?>

                                                </div>
                                            <?php endif; ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-500">Unknown participant</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <?php if($isAcademic): ?>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                            Academic
                                        </span>
                                    <?php elseif($isEmployer): ?>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300">
                                            Employer
                                        </span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <?php if($countryLabel): ?>
                                        <span class="text-sm text-gray-700 dark:text-gray-300"><?php echo e($countryLabel); ?></span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        <?php echo e($participation->status === 'completed' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : ''); ?>

                                        <?php echo e($participation->status === 'in_progress' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' : ''); ?>

                                        <?php echo e($participation->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : ''); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $participation->status))); ?>

                                    </span>
                                </td>
                                <!-- IP Address Cell -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <?php if($participation->ip_address): ?>
                                        <span class="font-mono text-xs text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">
                                            <?php echo e($participation->ip_address); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">—</span>
                                    <?php endif; ?>
                                </td>
                                <!-- Survey URL Cell -->
                                <td class="px-4 py-3">
                                    <?php
                                        $surveyUrls = $participation->surveyUrls;
                                        $urlCount = $surveyUrls->count();
                                        $latestUrl = $surveyUrls->first();
                                        $urlsJson = $surveyUrls->map(fn($u) => [
                                            'id' => $u->id, 
                                            'url' => $u->url, 
                                            'received_at' => $u->received_at ? $u->received_at->format('Y-m-d') : '', 
                                            'status' => $u->status, 
                                            'notes' => $u->notes ?? '', 
                                            'sequence' => $u->sequence
                                        ])->values()->toArray();
                                    ?>
                                    
                                    <?php if($urlCount > 0): ?>
                                        <div class="space-y-1">
                                            <!-- Latest URL (always shown) -->
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        <!-- Status indicator -->
                                                        <span class="inline-flex w-2 h-2 rounded-full flex-shrink-0
                                                            <?php echo e($latestUrl->status === 'active' ? 'bg-green-500' : ''); ?>

                                                            <?php echo e($latestUrl->status === 'broken' ? 'bg-red-500' : ''); ?>

                                                            <?php echo e($latestUrl->status === 'expired' ? 'bg-gray-400' : ''); ?>

                                                            <?php echo e($latestUrl->status === 'used' ? 'bg-blue-500' : ''); ?>"
                                                            title="<?php echo e(ucfirst($latestUrl->status)); ?>"></span>
                                                        <!-- URL displayed as non-clickable text (DO NOT make this a link - QS tracks clicks) -->
                                                        <div class="text-sm text-gray-700 dark:text-gray-300 truncate max-w-[180px] font-mono bg-gray-50 dark:bg-gray-900/50 px-2 py-1 rounded select-all cursor-text"
                                                             title="<?php echo e($latestUrl->url); ?>">
                                                            <?php echo e(Str::limit($latestUrl->url, 35)); ?>

                                                        </div>
                                                    </div>
                                                    <?php if($latestUrl->received_at): ?>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 ml-3.5">
                                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                            </svg>
                                                            Received: <?php echo e($latestUrl->received_at->format('M d, Y')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="flex items-center gap-1 flex-shrink-0">
                                                    <!-- Copy Button -->
                                                    <button type="button" 
                                                            @click="copyToClipboard('<?php echo e($latestUrl->url); ?>')"
                                                            class="p-1.5 text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/30 rounded transition-colors"
                                                            title="Copy URL to clipboard">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                        </svg>
                                                    </button>
                                                    <!-- Manage URLs Button -->
                                                    <button type="button" 
                                                            @click="openUrlsModal(<?php echo e($participation->id); ?>, JSON.parse(atob('<?php echo e(base64_encode(json_encode($urlsJson))); ?>')))"
                                                            class="p-1.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                            title="Manage Survey URLs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Additional URLs count badge -->
                                            <?php if($urlCount > 1): ?>
                                                <div class="ml-3.5">
                                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 rounded-full">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                                        </svg>
                                                        +<?php echo e($urlCount - 1); ?> more URL<?php echo e($urlCount > 2 ? 's' : ''); ?>

                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <button type="button"
                                                @click="openUrlsModal(<?php echo e($participation->id); ?>, [])"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Add URL
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-14 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-2">
                                            <div class="h-2 rounded-full <?php echo e($participation->status === 'completed' ? 'bg-green-500' : 'bg-blue-500'); ?>" style="width: <?php echo e($participation->getProgressPercentage()); ?>%"></div>
                                        </div>
                                        <span class="text-xs text-gray-600 dark:text-gray-400">
                                            <?php echo e($participation->current_page); ?>/10
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <?php if($participant && $participation->status !== 'completed'): ?>
                                        <?php if($isAcademic): ?>
                                            <button type="button"
                                                    @click="openIpModal(<?php echo e($participant->id); ?>, '<?php echo e(addslashes($participant->given_name . ' ' . $participant->family_name)); ?>', '<?php echo e($participation->ip_address ?? ''); ?>', 'academic')"
                                                    class="bg-amber-400 hover:bg-amber-500 text-black px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shadow-sm hover:shadow-md inline-flex items-center border border-amber-500">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <?php echo e($participation->status === 'in_progress' ? 'Continue' : 'Start'); ?>

                                            </button>
                                        <?php elseif($isEmployer): ?>
                                            <button type="button"
                                                    @click="openIpModal(<?php echo e($participant->id); ?>, '<?php echo e(addslashes($participant->given_name . ' ' . $participant->family_name)); ?>', '<?php echo e($participation->ip_address ?? ''); ?>', 'employer')"
                                                    class="bg-emerald-400 hover:bg-emerald-500 text-black px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shadow-sm hover:shadow-md inline-flex items-center border border-emerald-500">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <?php echo e($participation->status === 'in_progress' ? 'Continue' : 'Start'); ?>

                                            </button>
                                        <?php endif; ?>
                                    <?php elseif($participation->status === 'completed'): ?>
                                        <span class="text-green-600 dark:text-green-400 text-xs font-medium flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Done
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end space-x-2" x-data="{ open: false }">
                                        <!-- More Actions Dropdown -->
                                        <div class="relative">
                                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                                </svg>
                                            </button>
                                            <div x-show="open" @click.away="open = false" x-cloak
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="transform opacity-100 scale-100"
                                                 x-transition:leave-end="transform opacity-0 scale-95"
                                                 class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-20 border border-gray-200 dark:border-gray-700 py-1">
                                                
                                                <!-- Manage Survey URLs -->
                                                <button type="button" 
                                                        @click="open = false; $nextTick(() => openUrlsModal(<?php echo e($participation->id); ?>, JSON.parse(atob('<?php echo e(base64_encode(json_encode($urlsJson))); ?>'))))"
                                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                                    </svg>
                                                    Manage Survey URLs
                                                </button>

                                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                                
                                                <div class="px-3 py-2 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase">Change Status</div>
                                                
                                                <form action="<?php echo e(route('qs-surveys.participants.status', [$qsSurvey, $participation])); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="status" value="pending">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center <?php echo e($participation->status === 'pending' ? 'bg-yellow-50 dark:bg-yellow-900/20' : ''); ?>">
                                                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>
                                                        Pending
                                                    </button>
                                                </form>
                                                <form action="<?php echo e(route('qs-surveys.participants.status', [$qsSurvey, $participation])); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="status" value="in_progress">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center <?php echo e($participation->status === 'in_progress' ? 'bg-blue-50 dark:bg-blue-900/20' : ''); ?>">
                                                        <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                                                        In Progress
                                                    </button>
                                                </form>
                                                <form action="<?php echo e(route('qs-surveys.participants.status', [$qsSurvey, $participation])); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center <?php echo e($participation->status === 'completed' ? 'bg-green-50 dark:bg-green-900/20' : ''); ?>">
                                                        <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                                        Completed
                                                    </button>
                                                </form>
                                                
                                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                                
                                                <button type="button"
                                                        onclick="showDeleteParticipantModal('<?php echo e(route('qs-surveys.participants.remove', [$qsSurvey, $participation])); ?>', '<?php echo e($participant?->full_name ?? 'this participant'); ?>')"
                                                        class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                </div>
                
                <!-- Pagination -->
                <?php if($participations->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <!-- Results info -->
                            <div class="text-sm text-gray-700 dark:text-gray-300">
                                Showing <span class="font-medium"><?php echo e($participations->firstItem()); ?></span> 
                                to <span class="font-medium"><?php echo e($participations->lastItem()); ?></span> 
                                of <span class="font-medium"><?php echo e($participations->total()); ?></span> results
                            </div>
                            
                            <!-- Pagination links -->
                            <div class="flex items-center gap-2">
                                
                                <?php if($participations->onFirstPage()): ?>
                                    <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg cursor-not-allowed">
                                        Previous
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e($participations->previousPageUrl()); ?>" 
                                       class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        Previous
                                    </a>
                                <?php endif; ?>

                                
                                <div class="hidden sm:flex items-center gap-1">
                                    <?php $__currentLoopData = $participations->getUrlRange(1, $participations->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($page == $participations->currentPage()): ?>
                                            <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg">
                                                <?php echo e($page); ?>

                                            </span>
                                        <?php elseif($page == 1 || $page == $participations->lastPage() || abs($page - $participations->currentPage()) <= 2): ?>
                                            <a href="<?php echo e($url); ?>" 
                                               class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                                <?php echo e($page); ?>

                                            </a>
                                        <?php elseif(abs($page - $participations->currentPage()) == 3): ?>
                                            <span class="px-2 py-2 text-gray-500">...</span>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                
                                <?php if($participations->hasMorePages()): ?>
                                    <a href="<?php echo e($participations->nextPageUrl()); ?>" 
                                       class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        Next
                                    </a>
                                <?php else: ?>
                                    <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg cursor-not-allowed">
                                        Next
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400">No participations yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Manage Survey URLs Modal -->
    <div x-show="showUrlsModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeUrlsModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-2xl sm:w-full mx-4 max-h-[90vh] overflow-hidden flex flex-col"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            Survey URLs
                            <span class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400" x-text="'(' + urlsList.length + ' link' + (urlsList.length !== 1 ? 's' : '') + ')'"></span>
                        </h3>
                        <button type="button" @click="closeUrlsModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Track all survey links sent to this participant. Latest link is shown first.
                    </p>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-4 overflow-y-auto flex-1">
                    <!-- Existing URLs List -->
                    <div class="space-y-3" x-show="urlsList.length > 0">
                        <template x-for="(urlItem, index) in urlsList" :key="urlItem.id || index">
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-2">
                                            <!-- Status Badge -->
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                  :class="{
                                                      'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300': urlItem.status === 'active',
                                                      'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300': urlItem.status === 'broken',
                                                      'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300': urlItem.status === 'expired',
                                                      'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300': urlItem.status === 'used'
                                                  }">
                                                <span x-text="urlItem.status.charAt(0).toUpperCase() + urlItem.status.slice(1)"></span>
                                            </span>
                                            <!-- Sequence Badge -->
                                            <span class="text-xs text-gray-400 dark:text-gray-500">
                                                #<span x-text="urlItem.sequence"></span>
                                            </span>
                                            <!-- Latest Badge -->
                                            <span x-show="index === 0" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                                Latest
                                            </span>
                                        </div>
                                        <!-- URL -->
                                        <div class="font-mono text-sm text-gray-700 dark:text-gray-300 break-all bg-white dark:bg-gray-800 px-3 py-2 rounded border border-gray-200 dark:border-gray-600 select-all cursor-text" x-text="urlItem.url"></div>
                                        <!-- Meta info -->
                                        <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                            <span x-show="urlItem.received_at" class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                Received: <span x-text="urlItem.received_at ? new Date(urlItem.received_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : ''"></span>
                                            </span>
                                            <span x-show="urlItem.notes" class="flex items-center text-gray-400">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                                </svg>
                                                <span x-text="urlItem.notes"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Actions -->
                                    <div class="flex items-center gap-1 flex-shrink-0">
                                        <button type="button" 
                                                @click="copyToClipboard(urlItem.url)"
                                                class="p-1.5 text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 rounded transition-colors"
                                                title="Copy URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="editUrlItem(index)"
                                                class="p-1.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                title="Edit URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="deleteUrlItem(urlItem.id)"
                                                class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded transition-colors"
                                                title="Delete URL">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Empty State -->
                    <div x-show="urlsList.length === 0" class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400">No survey URLs yet</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500">Add a URL below to start tracking</p>
                    </div>

                    <!-- Add New URL Section -->
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            <span x-text="editingUrlIndex !== null ? 'Edit URL' : 'Add New URL'"></span>
                        </h4>
                        
                        <form :action="getUrlFormAction()" method="POST" @submit="handleUrlSubmit">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="_method" :value="editingUrlIndex !== null ? 'PATCH' : 'POST'">
                            
                            <div class="space-y-4">
                                <!-- URL Field -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Survey URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="url" 
                                           name="url" 
                                           x-model="newUrl"
                                           required
                                           placeholder="https://qsnetwork.az1.qualtrics.com/jfe/..."
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Received Date -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Date Received
                                        </label>
                                        <div class="flex gap-2">
                                            <input type="date" 
                                                   name="received_at" 
                                                   x-model="newReceivedDate"
                                                   class="flex-1 px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <button type="button" 
                                                    @click="newReceivedDate = new Date().toISOString().split('T')[0]"
                                                    class="px-3 py-2 text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap">
                                                Today
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Status -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Status
                                        </label>
                                        <select name="status" 
                                                x-model="newStatus"
                                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="active">Active</option>
                                            <option value="broken">Broken</option>
                                            <option value="expired">Expired</option>
                                            <option value="used">Used</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Notes -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Notes <span class="text-gray-400 font-normal">(optional)</span>
                                    </label>
                                    <input type="text" 
                                           name="notes" 
                                           x-model="newNotes"
                                           placeholder="e.g., Replacement link sent after original expired"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" 
                                        x-show="editingUrlIndex !== null"
                                        @click="cancelEditUrl()"
                                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                    Cancel Edit
                                </button>
                                <button type="submit" 
                                        :disabled="!newUrl"
                                        class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    <span x-text="editingUrlIndex !== null ? 'Update URL' : 'Add URL'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 flex-shrink-0 flex justify-end">
                    <button type="button" 
                            @click="closeUrlsModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete URL Confirmation Form (hidden) -->
    <form id="deleteUrlForm" method="POST" class="hidden">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
    </form>

    <!-- IP Address Entry Modal -->
    <div x-show="showIpModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeIpModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-md sm:w-full mx-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                            Enter IP Address
                        </h3>
                        <button type="button" @click="closeIpModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-5 space-y-4">
                    <!-- Participant Name Display -->
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-3 flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300" x-text="ipParticipantName"></span>
                    </div>

                    <!-- IP Address Input -->
                    <div>
                        <label for="survey_ip_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            IP Address <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="survey_ip_address" 
                                       x-model="ipAddress"
                                       @input="validateIpFormat()"
                                       placeholder="e.g., 192.168.1.100"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                       :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': ipError && ipAddress }">
                            </div>
                            <!-- Detect IP Button -->
                            <button type="button" 
                                    @click="detectMyIp()"
                                    :disabled="ipDetecting"
                                    class="px-3 py-2.5 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg transition-colors whitespace-nowrap flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
                                    title="Detect current IP address">
                                <template x-if="ipDetecting">
                                    <svg class="animate-spin h-4 w-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <template x-if="!ipDetecting">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </template>
                                <span x-text="ipDetecting ? 'Detecting...' : 'My IP'"></span>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Enter the IP address or click "My IP" to auto-detect
                        </p>
                        <!-- IP Format Error -->
                        <p x-show="ipError && ipAddress" x-text="ipError" class="mt-1 text-xs text-red-500"></p>
                    </div>

                    <!-- Warning Banner (shown when IP is used by someone else) -->
                    <div x-show="ipWarning" 
                         x-cloak
                         class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">IP Address Already Used</h4>
                                <p class="mt-1 text-xs text-yellow-700 dark:text-yellow-300" x-text="ipWarningMessage"></p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-xl flex justify-end gap-3">
                    <button type="button" 
                            @click="closeIpModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Cancel
                    </button>
                    <button type="button" 
                            @click="startSurveyWithIp()"
                            :disabled="!ipAddress || ipError || ipSubmitting"
                            class="px-4 py-2 text-sm font-medium text-black bg-amber-400 hover:bg-amber-500 rounded-lg transition-colors inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed border border-amber-500">
                        <template x-if="ipSubmitting">
                            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <template x-if="!ipSubmitting">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </template>
                        <span x-text="ipWarning ? 'Proceed Anyway' : 'Start Survey'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification for Copy -->
    <div x-show="showCopyToast" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-4 right-4 bg-gray-900 dark:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-lg flex items-center z-50">
        <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        URL copied to clipboard!
    </div>

    <!-- Error Modal -->
    <div x-show="showErrorModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeErrorModal()"></div>

            <!-- Modal Content -->
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all sm:max-w-md sm:w-full mx-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-red-50 dark:bg-red-900/20">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-red-900 dark:text-red-200 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Error
                        </h3>
                        <button type="button" @click="closeErrorModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-6">
                    <div class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed [&_strong]:font-semibold [&_strong]:text-gray-900 [&_strong]:dark:text-white" x-html="errorMessage"></div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                    <button type="button" 
                            @click="closeErrorModal()"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function surveyParticipants() {
    return {
        showCopyToast: false,
        
        // URLs Modal state
        showUrlsModal: false,
        urlsParticipationId: null,
        urlsList: [],
        newUrl: '',
        newReceivedDate: '',
        newStatus: 'active',
        newNotes: '',
        editingUrlIndex: null,
        editingUrlId: null,
        
        // IP Modal state (for starting survey)
        showIpModal: false,
        ipParticipantId: null,
        ipParticipantName: '',
        ipParticipantType: 'academic',
        ipAddress: '',
        ipError: '',
        ipWarning: false,
        ipWarningMessage: '',
        ipSubmitting: false,
        ipDetecting: false,
        
        // Error Modal state
        showErrorModal: false,
        errorMessage: '',
        
        // URLs Modal Functions
        openUrlsModal(participationId, urls) {
            this.urlsParticipationId = participationId;
            this.urlsList = urls || [];
            this.resetUrlForm();
            this.showUrlsModal = true;
        },
        
        closeUrlsModal() {
            this.showUrlsModal = false;
            this.urlsParticipationId = null;
            this.urlsList = [];
            this.resetUrlForm();
        },
        
        resetUrlForm() {
            this.newUrl = '';
            this.newReceivedDate = '';
            this.newStatus = 'active';
            this.newNotes = '';
            this.editingUrlIndex = null;
            this.editingUrlId = null;
        },
        
        getUrlFormAction() {
            if (this.editingUrlId !== null) {
                return `<?php echo e(url('qs-surveys/' . $qsSurvey->id . '/participants')); ?>/${this.urlsParticipationId}/urls/${this.editingUrlId}`;
            }
            return `<?php echo e(url('qs-surveys/' . $qsSurvey->id . '/participants')); ?>/${this.urlsParticipationId}/urls`;
        },
        
        editUrlItem(index) {
            const urlItem = this.urlsList[index];
            this.editingUrlIndex = index;
            this.editingUrlId = urlItem.id;
            this.newUrl = urlItem.url;
            this.newReceivedDate = urlItem.received_at || '';
            this.newStatus = urlItem.status || 'active';
            this.newNotes = urlItem.notes || '';
        },
        
        cancelEditUrl() {
            this.resetUrlForm();
        },
        
        async handleUrlSubmit(event) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            
            try {
                const response = await fetch(form.action, {
                    method: formData.get('_method') === 'PATCH' ? 'PATCH' : 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        url: formData.get('url'),
                        received_at: formData.get('received_at'),
                        status: formData.get('status'),
                        notes: formData.get('notes'),
                    }),
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    // Success - reload page to show updated data
                    window.location.reload();
                } else {
                    // Validation error
                    if (data.errors && data.errors.url) {
                        this.showError(data.errors.url[0]);
                    } else if (data.message) {
                        this.showError(data.message);
                    } else {
                        this.showError('An error occurred. Please try again.');
                    }
                }
            } catch (error) {
                console.error('Submit error:', error);
                this.showError('An error occurred. Please try again.');
            }
        },
        
        showError(message) {
            this.errorMessage = message;
            this.showErrorModal = true;
        },
        
        closeErrorModal() {
            this.showErrorModal = false;
            this.errorMessage = '';
        },
        
        deleteUrlItem(urlId) {
            if (!confirm('Are you sure you want to delete this URL?')) {
                return;
            }
            
            const form = document.getElementById('deleteUrlForm');
            form.action = `<?php echo e(url('qs-surveys/' . $qsSurvey->id . '/participants')); ?>/${this.urlsParticipationId}/urls/${urlId}`;
            form.submit();
        },
        
        // IP Modal functions
        openIpModal(participantId, participantName, existingIp, participantType = 'academic') {
            this.ipParticipantId = participantId;
            this.ipParticipantName = participantName;
            this.ipParticipantType = participantType;
            this.ipAddress = existingIp || '';
            this.ipError = '';
            this.ipWarning = false;
            this.ipWarningMessage = '';
            this.ipSubmitting = false;
            this.ipDetecting = false;
            this.showIpModal = true;
        },

        closeIpModal() {
            this.showIpModal = false;
            this.ipParticipantId = null;
            this.ipParticipantName = '';
            this.ipParticipantType = 'academic';
            this.ipAddress = '';
            this.ipError = '';
            this.ipWarning = false;
            this.ipWarningMessage = '';
        },
        
        validateIpFormat() {
            // Reset warning when IP changes
            this.ipWarning = false;
            this.ipWarningMessage = '';
            
            if (!this.ipAddress) {
                this.ipError = '';
                return false;
            }
            
            // IPv4 pattern
            const ipv4Pattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            
            if (!ipv4Pattern.test(this.ipAddress)) {
                this.ipError = 'Please enter a valid IP address (e.g., 192.168.1.100)';
                return false;
            }
            
            this.ipError = '';
            return true;
        },
        
        async detectMyIp() {
            this.ipDetecting = true;
            this.ipError = '';
            
            try {
                // Use ipify API to detect public IP address
                const response = await fetch('https://api.ipify.org?format=json');
                const data = await response.json();
                
                if (data.ip) {
                    this.ipAddress = data.ip;
                    this.validateIpFormat();
                } else {
                    this.ipError = 'Could not detect IP address';
                }
            } catch (error) {
                console.error('Error detecting IP:', error);
                // Try alternative API
                try {
                    const altResponse = await fetch('https://api.ip.sb/ip');
                    const ip = await altResponse.text();
                    if (ip && ip.trim()) {
                        this.ipAddress = ip.trim();
                        this.validateIpFormat();
                    } else {
                        this.ipError = 'Could not detect IP address. Please enter manually.';
                    }
                } catch (altError) {
                    this.ipError = 'Could not detect IP address. Please enter manually.';
                }
            } finally {
                this.ipDetecting = false;
            }
        },
        
        async startSurveyWithIp() {
            if (!this.validateIpFormat()) {
                return;
            }

            this.ipSubmitting = true;

            // Determine the correct endpoint based on participant type
            const baseUrl = this.ipParticipantType === 'employer'
                ? `<?php echo e(url('qs-surveys/employer')); ?>/${this.ipParticipantId}/start-with-ip`
                : `<?php echo e(url('qs-surveys/academic')); ?>/${this.ipParticipantId}/start-with-ip`;

            try {
                const response = await fetch(baseUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        ip_address: this.ipAddress,
                        confirmed: this.ipWarning, // true if warning was shown and user clicks again
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Redirect to the survey
                    window.location.href = data.redirect_url;
                } else if (data.warning) {
                    // Show warning - IP is used by someone else
                    this.ipWarning = true;
                    this.ipWarningMessage = data.message;
                    this.ipSubmitting = false;
                } else {
                    // Error
                    this.ipError = data.message || 'An error occurred';
                    this.ipSubmitting = false;
                }
            } catch (error) {
                console.error('Error starting survey:', error);
                this.ipError = 'An error occurred. Please try again.';
                this.ipSubmitting = false;
            }
        },
        
        async copyToClipboard(text) {
            try {
                await navigator.clipboard.writeText(text);
                this.showCopyToast = true;
                setTimeout(() => {
                    this.showCopyToast = false;
                }, 2000);
            } catch (err) {
                console.error('Failed to copy:', err);
            }
        }
    };
}
</script>

<!-- Delete Participant Confirmation Modal -->
<div id="deleteParticipantModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Remove Participant</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to remove:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="participantNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will remove the participant from this survey.</p>
        </div>

        <form id="deleteParticipantForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteParticipantModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteParticipant()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Remove Participant
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteParticipantModal(action, participantName) {
    document.getElementById('deleteParticipantForm').action = action;
    document.getElementById('participantNameToDelete').textContent = participantName;
    document.getElementById('deleteParticipantModal').classList.remove('hidden');
}

function hideDeleteParticipantModal() {
    document.getElementById('deleteParticipantModal').classList.add('hidden');
}

function confirmDeleteParticipant() {
    // Second confirmation
    if (confirm('FINAL CONFIRMATION: Are you sure you want to remove this participant? This action cannot be undone!')) {
        document.getElementById('deleteParticipantForm').submit();
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteParticipantModal();
    }
});
</script>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/show.blade.php ENDPATH**/ ?>