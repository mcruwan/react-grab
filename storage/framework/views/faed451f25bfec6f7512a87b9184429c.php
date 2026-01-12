<?php $__env->startSection('title', 'Universities Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full px-4 sm:px-6 lg:px-8 py-4" x-data="universityListData()">
<script>
function universityListData() {
    return {
        showFilters: false,
        showModal: false,
        loadingModal: false,
        universityData: null,
        searchQuery: '<?php echo e($search ?? ''); ?>',
        universities: <?php echo json_encode($universities->map(function($u) {
            $rankingProviders = $u->rankings->pluck('provider.code')->unique();
            return [
                'id' => $u->id,
                'name' => $u->name,
                'city' => $u->city,
                'country' => $u->country ? (academic_options('countries')[$u->country] ?? $u->country) : null,
                'type' => $u->type,
                'status' => $u->status,
                'data_completeness' => $u->data_completeness,
                'established_year' => $u->established_year,
                'logo_url' => $u->logo_url,
                'academics_count' => $u->academics_count,
                'ranking_providers' => [
                    'qs' => $rankingProviders->contains('qs'),
                    'the' => $rankingProviders->contains('the'),
                    'arwu' => $rankingProviders->contains('arwu'),
                ],
            ];
        })->values()); ?>,
        pagination: {
            current_page: <?php echo e($universities->currentPage()); ?>,
            last_page: <?php echo e($universities->lastPage()); ?>,
            per_page: <?php echo e($universities->perPage()); ?>,
            total: <?php echo e($universities->total()); ?>,
            from: <?php echo e($universities->firstItem() ?? 0); ?>,
            to: <?php echo e($universities->lastItem() ?? 0); ?>

        },
        loading: false,
        searchTimeout: null,
        
        init() {
            this.$watch('searchQuery', value => {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    this.performSearch();
                }, 300);
            });
        },
        
        async performSearch() {
            this.loading = true;
            const params = new URLSearchParams({
                search: this.searchQuery,
                per_page: <?php echo e($perPage ?? 25); ?>,
                <?php if($region): ?> region: '<?php echo e($region); ?>', <?php endif; ?>
                <?php if($country): ?> country: '<?php echo e($country); ?>', <?php endif; ?>
                <?php if($type): ?> type: '<?php echo e($type); ?>', <?php endif; ?>
                <?php if($status): ?> status: '<?php echo e($status); ?>', <?php endif; ?>
                <?php if($ranking_provider): ?> ranking_provider: '<?php echo e($ranking_provider); ?>', <?php endif; ?>
                <?php if($subject_category): ?> subject_category: '<?php echo e($subject_category); ?>', <?php endif; ?>
                <?php if(!empty($data_completeness)): ?>
                    <?php $__currentLoopData = $data_completeness; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        'data_completeness[]': '<?php echo e($level); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php if(!empty($surveys)): ?>
                    <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $surveyId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        'surveys[]': '<?php echo e($surveyId); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php if(!empty($subjects)): ?>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subjectId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        'subjects[]': '<?php echo e($subjectId); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php if($sortField): ?> sort: '<?php echo e($sortField); ?>', <?php endif; ?>
                <?php if($sortDirection): ?> direction: '<?php echo e($sortDirection); ?>', <?php endif; ?>
            });
            
            try {
                const response = await fetch(`/api/universities/instant-search?${params}`);
                const data = await response.json();
                this.universities = data.data;
                this.pagination = {
                    current_page: data.current_page,
                    last_page: data.last_page,
                    per_page: data.per_page,
                    total: data.total,
                    from: data.from,
                    to: data.to
                };
            } catch (error) {
                console.error('Search error:', error);
            } finally {
                this.loading = false;
            }
        },
        
        clearSearch() {
            this.searchQuery = '';
        },
        
        openQuickView(universityId) {
            this.showModal = true;
            this.loadingModal = true;
            this.universityData = null;
            
            fetch(`/universities/${universityId}/quick-view`)
                .then(response => response.json())
                .then(data => {
                    this.universityData = data.university;
                    this.loadingModal = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.loadingModal = false;
                    alert('Failed to load university details');
                    this.showModal = false;
                });
        },
        
        closeModal() {
            this.showModal = false;
            this.universityData = null;
        }
    }
}
</script>
    <?php
        $activeFilterCount = 0;
        if($region) $activeFilterCount++;
        if($country) $activeFilterCount++;
        if($type) $activeFilterCount++;
        if($status) $activeFilterCount++;
        if(!empty($data_completeness)) $activeFilterCount += count($data_completeness);
        if(!empty($surveys)) $activeFilterCount += count($surveys);
        if($ranking_provider) $activeFilterCount++;
        if($ranking_min) $activeFilterCount++;
        if($ranking_max) $activeFilterCount++;
        if($subject_category) $activeFilterCount++;
        if(!empty($subjects)) $activeFilterCount += count($subjects);
        
        // Count active filters per group
        $basicFiltersCount = 0;
        if($region) $basicFiltersCount++;
        if($country) $basicFiltersCount++;
        if($type) $basicFiltersCount++;
        if($status) $basicFiltersCount++;
        
        $dataFiltersCount = !empty($data_completeness) ? count($data_completeness) : 0;
        
        $rankingFiltersCount = 0;
        if($ranking_provider) $rankingFiltersCount++;
        if($ranking_min) $rankingFiltersCount++;
        if($ranking_max) $rankingFiltersCount++;
        
        $surveyFiltersCount = !empty($surveys) ? count($surveys) : 0;
        
        $subjectFiltersCount = 0;
        if($subject_category) $subjectFiltersCount++;
        if(!empty($subjects)) $subjectFiltersCount += count($subjects);
    ?>

    <!-- Combined Header and Filters Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 sticky top-0 z-50">
        <div @click="showFilters = !showFilters" class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors gap-4 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white whitespace-nowrap">Universities</h1>
                    <span class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap mt-0.5">
                        Showing <span class="font-semibold" x-text="pagination.from"></span> to <span class="font-semibold" x-text="pagination.to"></span> of <span class="font-semibold" x-text="pagination.total"></span>
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-semibold text-gray-900 dark:text-white whitespace-nowrap">Filters</span>
                    <?php if($activeFilterCount > 0): ?>
                        <span class="flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">
                            <?php echo e($activeFilterCount); ?>

                        </span>
                    <?php endif; ?>
                    <svg x-show="!showFilters" class="w-5 h-5 flex-shrink-0 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    <svg x-show="showFilters" class="w-5 h-5 flex-shrink-0 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </div>
                <!-- Per Page Selector -->
                <form method="GET" action="<?php echo e(route('universities.index')); ?>" class="flex items-center gap-2" @click.stop>
                    <select name="per_page" id="per_page" 
                            onchange="this.form.submit()"
                            class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="10" <?php echo e($perPage == 10 ? 'selected' : ''); ?>>10</option>
                        <option value="25" <?php echo e($perPage == 25 ? 'selected' : ''); ?>>25</option>
                        <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50</option>
                        <option value="100" <?php echo e($perPage == 100 ? 'selected' : ''); ?>>100</option>
                        <option value="200" <?php echo e($perPage == 200 ? 'selected' : ''); ?>>200</option>
                    </select>
                </form>
                <?php if(!auth()->user()->isManager()): ?>
                    <a href="<?php echo e(route('universities.duplicates')); ?>" @click.stop class="bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap inline-flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Find Duplicates
                    </a>
                    <a href="<?php echo e(route('universities.export', request()->all())); ?>" @click.stop class="bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap inline-flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export
                    </a>
                    <a href="<?php echo e(route('universities.import')); ?>" @click.stop class="bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap inline-flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Import
                    </a>
                    <a href="<?php echo e(route('universities.bulk-ai-lookup')); ?>" @click.stop class="bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap inline-flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Bulk AI Lookup
                    </a>
                    <a href="<?php echo e(route('universities.bulk-subject-tagging')); ?>" @click.stop class="bg-teal-600 hover:bg-teal-700 dark:bg-teal-500 dark:hover:bg-teal-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap inline-flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Bulk Subject Tagging
                    </a>
                    <a href="<?php echo e(route('universities.create')); ?>" @click.stop class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                        + Add New University
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div>
            
            <!-- Active Filters Summary (Always visible if filters exist) -->
            <?php if (isset($component)) { $__componentOriginalb238b1fe58074f88fcae7c78f227b7ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb238b1fe58074f88fcae7c78f227b7ba = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.active-filters','data' => ['filters' => [
                ['key' => 'region', 'label' => 'Region', 'options' => $regions],
                ['key' => 'country', 'label' => 'Country', 'options' => academic_options('countries')],
                ['key' => 'type', 'label' => 'Type', 'options' => academic_options('university_types')],
                ['key' => 'status', 'label' => 'Status', 'options' => academic_options('university_status')],
                ['key' => 'data_completeness', 'label' => 'Completeness', 'options' => ['complete' => 'Complete', 'partial' => 'Partial', 'basic' => 'Basic', 'minimal' => 'Minimal']],
                ['key' => 'surveys', 'label' => 'Survey', 'options' => $qsSurveys],
                ['key' => 'ranking_provider', 'label' => 'Ranking', 'options' => array_merge($rankingProviders->pluck('name', 'code')->toArray(), ['no_qs' => 'No QS Ranking'])],
                ['key' => 'subject_category', 'label' => 'Subject Category', 'options' => $subjectCategories->pluck('name', 'id')->toArray()],
                ['key' => 'subjects', 'label' => 'Subject', 'options' => $allSubjects->flatten()->pluck('name', 'id')->toArray()],
                ['key' => 'ranking_min', 'label' => 'Min Rank'],
                ['key' => 'ranking_max', 'label' => 'Max Rank'],
            ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('active-filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                ['key' => 'region', 'label' => 'Region', 'options' => $regions],
                ['key' => 'country', 'label' => 'Country', 'options' => academic_options('countries')],
                ['key' => 'type', 'label' => 'Type', 'options' => academic_options('university_types')],
                ['key' => 'status', 'label' => 'Status', 'options' => academic_options('university_status')],
                ['key' => 'data_completeness', 'label' => 'Completeness', 'options' => ['complete' => 'Complete', 'partial' => 'Partial', 'basic' => 'Basic', 'minimal' => 'Minimal']],
                ['key' => 'surveys', 'label' => 'Survey', 'options' => $qsSurveys],
                ['key' => 'ranking_provider', 'label' => 'Ranking', 'options' => array_merge($rankingProviders->pluck('name', 'code')->toArray(), ['no_qs' => 'No QS Ranking'])],
                ['key' => 'subject_category', 'label' => 'Subject Category', 'options' => $subjectCategories->pluck('name', 'id')->toArray()],
                ['key' => 'subjects', 'label' => 'Subject', 'options' => $allSubjects->flatten()->pluck('name', 'id')->toArray()],
                ['key' => 'ranking_min', 'label' => 'Min Rank'],
                ['key' => 'ranking_max', 'label' => 'Max Rank'],
            ])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb238b1fe58074f88fcae7c78f227b7ba)): ?>
<?php $attributes = $__attributesOriginalb238b1fe58074f88fcae7c78f227b7ba; ?>
<?php unset($__attributesOriginalb238b1fe58074f88fcae7c78f227b7ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb238b1fe58074f88fcae7c78f227b7ba)): ?>
<?php $component = $__componentOriginalb238b1fe58074f88fcae7c78f227b7ba; ?>
<?php unset($__componentOriginalb238b1fe58074f88fcae7c78f227b7ba); ?>
<?php endif; ?>
            
            <div x-show="showFilters" x-transition class="border-t border-gray-200 dark:border-gray-700">
                <form method="GET" action="<?php echo e(route('universities.index')); ?>" class="p-6">
                <!-- Basic Filters Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Location & Classification','activeCount' => $basicFiltersCount,'collapsed' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Location & Classification','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($basicFiltersCount),'collapsed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QS Region</label>
                        <select name="region" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Regions</option>
                            <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(request('region') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                        <select name="country" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Countries</option>
                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($country); ?>" <?php echo e(request('country') == $country ? 'selected' : ''); ?>>
                                    <?php echo e(academic_options('countries')[$country] ?? $country); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Types</option>
                            <?php $__currentLoopData = academic_options('university_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(request('type') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Statuses</option>
                            <?php $__currentLoopData = academic_options('university_status'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(request('status') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $attributes = $__attributesOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__attributesOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $component = $__componentOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__componentOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
                
                <!-- Data Completeness Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Data & Completeness','activeCount' => $dataFiltersCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Data & Completeness','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dataFiltersCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <?php if (isset($component)) { $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.multi-select-filter','data' => ['name' => 'data_completeness','label' => 'Data Completeness','options' => [
                            ['value' => 'complete', 'label' => 'Complete'],
                            ['value' => 'partial', 'label' => 'Partial'],
                            ['value' => 'basic', 'label' => 'Basic'],
                            ['value' => 'minimal', 'label' => 'Minimal']
                        ],'selected' => request('data_completeness', []),'allText' => 'All Levels','idKey' => 'value','displayKey' => 'label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('multi-select-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'data_completeness','label' => 'Data Completeness','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                            ['value' => 'complete', 'label' => 'Complete'],
                            ['value' => 'partial', 'label' => 'Partial'],
                            ['value' => 'basic', 'label' => 'Basic'],
                            ['value' => 'minimal', 'label' => 'Minimal']
                        ]),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('data_completeness', [])),'allText' => 'All Levels','idKey' => 'value','displayKey' => 'label']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1)): ?>
<?php $attributes = $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1; ?>
<?php unset($__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1)): ?>
<?php $component = $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1; ?>
<?php unset($__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $attributes = $__attributesOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__attributesOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $component = $__componentOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__componentOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
                
                <!-- Rankings Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Rankings','activeCount' => $rankingFiltersCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rankings','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rankingFiltersCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ranking Provider</label>
                        <select name="ranking_provider" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Rankings</option>
                            <?php $__currentLoopData = $rankingProviders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($provider->code); ?>" <?php echo e(request('ranking_provider') == $provider->code ? 'selected' : ''); ?>><?php echo e($provider->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <option value="no_qs" <?php echo e(request('ranking_provider') == 'no_qs' ? 'selected' : ''); ?>>No QS Ranking</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QS Ranking Min</label>
                        <input type="number" name="ranking_min" value="<?php echo e(request('ranking_min')); ?>" placeholder="Min" min="1" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QS Ranking Max</label>
                        <input type="number" name="ranking_max" value="<?php echo e(request('ranking_max')); ?>" placeholder="Max" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $attributes = $__attributesOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__attributesOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $component = $__componentOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__componentOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
                
                <!-- Survey Participation Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Survey Participation','activeCount' => $surveyFiltersCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Survey Participation','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($surveyFiltersCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <?php if (isset($component)) { $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.multi-select-filter','data' => ['name' => 'surveys','label' => 'QS Survey Participation','options' => $qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray(),'selected' => request('surveys', []),'allText' => 'All Surveys']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('multi-select-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'surveys','label' => 'QS Survey Participation','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('surveys', [])),'allText' => 'All Surveys']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1)): ?>
<?php $attributes = $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1; ?>
<?php unset($__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1)): ?>
<?php $component = $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1; ?>
<?php unset($__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $attributes = $__attributesOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__attributesOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $component = $__componentOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__componentOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
                
                <!-- Subjects & Research Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Subjects & Research','activeCount' => $subjectFiltersCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Subjects & Research','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($subjectFiltersCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subject Category</label>
                        <select name="subject_category" 
                                id="subject_category_filter"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                onchange="filterSubjectsByCategory()">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $subjectCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('subject_category') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Specific Subjects</label>
                        <div class="relative">
                            <select name="subjects[]" 
                                    id="subjects_filter"
                                    multiple
                                    size="8"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <?php $__currentLoopData = $allSubjects->flatten(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($subject->id); ?>" 
                                            data-category="<?php echo e($subject->subject_category_id); ?>"
                                            <?php echo e(in_array($subject->id, (array)$subjects) ? 'selected' : ''); ?>>
                                        <?php echo e($subject->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple subjects</p>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $attributes = $__attributesOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__attributesOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f335d41431e34dd7c12e425012522e3)): ?>
<?php $component = $__componentOriginal9f335d41431e34dd7c12e425012522e3; ?>
<?php unset($__componentOriginal9f335d41431e34dd7c12e425012522e3); ?>
<?php endif; ?>
                
                <script>
                function filterSubjectsByCategory() {
                    const categoryId = document.getElementById('subject_category_filter').value;
                    const subjectsSelect = document.getElementById('subjects_filter');
                    const options = subjectsSelect.options;
                    
                    for (let i = 0; i < options.length; i++) {
                        const option = options[i];
                        if (!categoryId || option.dataset.category == categoryId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                            option.selected = false;
                        }
                    }
                }
                </script>
                
                <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Apply Filters
                    </button>
                    <a href="<?php echo e(route('universities.index')); ?>" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                        Reset All
                    </a>
                </div>
            </form>
        </div>
    </div>
    </div>

    <!-- Instant Search Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-4 p-4">
        <div class="grid grid-cols-5 gap-4">
            <!-- Left Column: Search (60%) -->
            <div class="col-span-3">
                <div class="flex items-center gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               x-model="searchQuery"
                               placeholder="Search by name, city, country, email, website, or any keyword..." 
                               class="w-full pl-10 pr-10 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                        <div x-show="loading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="animate-spin h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <button x-show="searchQuery" 
                            @click="clearSearch()"
                            class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear
                    </button>
                </div>
                <div x-show="searchQuery" class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Showing <span class="font-semibold" x-text="pagination.from || 0"></span> to <span class="font-semibold" x-text="pagination.to || 0"></span> of <span class="font-semibold" x-text="pagination.total"></span> results
                </div>
            </div>
            
            <!-- Right Column: Analytics Cards (40%) -->
            <div class="col-span-2 pl-4 border-l border-gray-300 dark:border-gray-600 flex items-center">
                <div class="flex items-center gap-2 w-full">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($activeUniversitiesCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">QS Ranked</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($qsRankedUniversitiesCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">With Academics</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($universitiesWithAcademicsCount); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Rankings</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Academics</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <a href="?sort=data_completeness&direction=<?php echo e(request('sort') === 'data_completeness' && request('direction') === 'asc' ? 'desc' : 'asc'); ?>&<?php echo e(http_build_query(request()->except(['sort', 'direction']))); ?>" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-gray-200">
                                Data Completeness
                                <?php if(request('sort') === 'data_completeness'): ?>
                                    <?php if(request('direction') === 'asc'): ?>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 10l5-5 5 5H5z"/></svg>
                                    <?php else: ?>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M15 10l-5 5-5-5h10z"/></svg>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <template x-for="university in universities" :key="university.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <template x-if="university.logo_url">
                                        <img :src="university.logo_url" :alt="university.name" class="h-10 w-10 rounded object-cover mr-3">
                                    </template>
                                    <template x-if="!university.logo_url">
                                        <div class="h-10 w-10 rounded bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-3">
                                            <span class="text-blue-600 dark:text-blue-400 font-medium text-sm" x-text="university.name.substring(0, 2)"></span>
                                        </div>
                                    </template>
                                    <div>
                                        <a :href="`/universities/${university.id}/edit`" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer" x-text="university.name"></a>
                                        <template x-if="university.established_year">
                                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="'Est. ' + university.established_year"></div>
                                        </template>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 dark:text-white" x-text="university.city"></div>
                                <div class="text-xs text-gray-500 dark:text-gray-400" x-text="university.country"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                <span x-text="university.type ? university.type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'N/A'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    <template x-if="university.ranking_providers.qs">
                                        <span class="px-2 py-0.5 text-xs font-medium rounded bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 border border-blue-200 dark:border-blue-800">QS</span>
                                    </template>
                                    <template x-if="university.ranking_providers.the">
                                        <span class="px-2 py-0.5 text-xs font-medium rounded bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300 border border-purple-200 dark:border-purple-800">THE</span>
                                    </template>
                                    <template x-if="university.ranking_providers.arwu">
                                        <span class="px-2 py-0.5 text-xs font-medium rounded bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 border border-green-200 dark:border-green-800">ARWU</span>
                                    </template>
                                    <template x-if="!university.ranking_providers.qs && !university.ranking_providers.the && !university.ranking_providers.arwu">
                                        <span class="text-xs text-gray-400 dark:text-gray-500">No data</span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white" x-text="university.academics_count"></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <template x-if="university.data_completeness === 'complete'">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300" title="Complete data with statistics and additional information">Complete</span>
                                </template>
                                <template x-if="university.data_completeness === 'partial'">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300" title="Basic data with some additional fields">Partial</span>
                                </template>
                                <template x-if="university.data_completeness === 'basic'">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300" title="Basic identifying information">Basic</span>
                                </template>
                                <template x-if="university.data_completeness === 'minimal' || !university.data_completeness">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300" title="Only required fields">Minimal</span>
                                </template>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                      :class="university.status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'"
                                      x-text="university.status.charAt(0).toUpperCase() + university.status.slice(1)">
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="openQuickView(university.id)" 
                                            class="p-2 text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                            title="Quick View (Modal)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <a :href="`/universities/${university.id}`" 
                                       class="p-2 text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors"
                                       title="Full Page View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    <?php if(!auth()->user()->isManager()): ?>
                                        <a :href="`/universities/${university.id}/edit`" 
                                           class="p-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-colors"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    <?php if(auth()->user()->isSuperAdmin()): ?>
                                        <button type="button"
                                                @click="showDeleteUniversityModal(`/universities/${university.id}`, university.name)"
                                                class="p-2 text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                                title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template x-if="universities.length === 0">
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="text-gray-400 dark:text-gray-500 mb-2">
                                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">No universities found</p>
                                <p class="text-sm mt-1 text-gray-600 dark:text-gray-400">Try adjusting your search or filters.</p>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        <?php echo e($universities->links()); ?>

    </div>

    <!-- University Quick View Modal -->
    <div x-show="showModal" 
         x-cloak
         @keydown.escape.window="closeModal()"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
             @click="closeModal()"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-5xl w-full h-[90vh] overflow-hidden flex flex-col transform transition-all">
                
                <!-- Loading State -->
                <template x-if="loadingModal">
                    <div class="p-12 text-center">
                        <svg class="animate-spin h-12 w-12 mx-auto text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading university details...</p>
                    </div>
                </template>
                
                <!-- University Data -->
                <template x-if="!loadingModal && universityData">
                    <div class="flex flex-col h-full w-full">
                        <!-- Modal Header (Fixed) -->
                        <div class="flex-shrink-0 bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-5 flex items-start justify-between rounded-t-xl shadow-md z-10">
                            <div class="flex items-start gap-4 flex-1 min-w-0 pr-4">
                                <!-- Logo -->
                                <div class="flex-shrink-0">
                                    <template x-if="universityData.logo_url">
                                        <img :src="universityData.logo_url" 
                                             :alt="universityData.name"
                                             class="h-16 w-16 rounded object-cover border-2 border-white shadow-lg bg-white">
                                    </template>
                                    <template x-if="!universityData.logo_url">
                                        <div class="h-16 w-16 rounded bg-white dark:bg-gray-700 flex items-center justify-center border-2 border-white shadow-lg">
                                            <span class="text-gray-800 dark:text-white font-bold text-xl" x-text="universityData.name?.substring(0, 2).toUpperCase()"></span>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-2xl font-bold text-white break-words" x-text="universityData.name"></h2>
                                    <p class="text-green-100 mt-1.5 text-sm">
                                        <span x-text="universityData.city || ''"></span>
                                        <template x-if="universityData.city && universityData.country">
                                            <span>, </span>
                                        </template>
                                        <span x-text="universityData.country || ''"></span>
                                    </p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <template x-if="universityData.qs_world_ranking">
                                            <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-green-900 text-xs font-medium rounded-full border border-white border-opacity-50">
                                                QS World #<span x-text="universityData.qs_world_ranking"></span>
                                            </span>
                                        </template>
                                        <template x-if="universityData.qs_asia_ranking">
                                            <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-green-900 text-xs font-medium rounded-full border border-white border-opacity-50">
                                                QS Asia #<span x-text="universityData.qs_asia_ranking"></span>
                                            </span>
                                        </template>
                                        <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-green-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                              x-text="universityData.status?.charAt(0).toUpperCase() + universityData.status?.slice(1)">
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Close Button -->
                            <button @click="closeModal()" 
                                    class="flex-shrink-0 text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition-colors ml-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Modal Body (Scrollable) -->
                        <div class="flex-1 overflow-y-auto p-6 bg-white dark:bg-gray-800 min-h-0" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                
                                <!-- Left Column - Main Info -->
                                <div class="lg:col-span-2 space-y-6">
                                    
                                    <!-- QS Ranking Scores -->
                                    <template x-if="universityData.qs_overall_score || universityData.academic_reputation_score || universityData.employer_reputation_score">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                                </svg>
                                                QS Ranking Scores
                                            </h3>
                                            <div class="grid grid-cols-2 gap-4">
                                                <template x-if="universityData.qs_overall_score">
                                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                                        <dt class="text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">Overall Score</dt>
                                                        <dd class="mt-1 text-2xl font-bold text-blue-600 dark:text-blue-400" x-text="universityData.qs_overall_score"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.academic_reputation_score">
                                                    <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                                                        <dt class="text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">Academic Reputation</dt>
                                                        <dd class="mt-1 text-2xl font-bold text-purple-600 dark:text-purple-400" x-text="universityData.academic_reputation_score"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.employer_reputation_score">
                                                    <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                                                        <dt class="text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">Employer Reputation</dt>
                                                        <dd class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400" x-text="universityData.employer_reputation_score"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.citations_per_faculty_score">
                                                    <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg">
                                                        <dt class="text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">Citations per Faculty</dt>
                                                        <dd class="mt-1 text-2xl font-bold text-yellow-600 dark:text-yellow-400" x-text="universityData.citations_per_faculty_score"></dd>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                    
                                    <!-- Statistics -->
                                    <template x-if="universityData.total_students || universityData.total_faculty || universityData.international_students_count || universityData.international_faculty_count">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                </svg>
                                                Statistics
                                            </h3>
                                            <dl class="grid grid-cols-2 gap-x-4 gap-y-3">
                                                <template x-if="universityData.total_students">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total Students</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="new Intl.NumberFormat().format(universityData.total_students)"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.total_faculty">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total Faculty</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="new Intl.NumberFormat().format(universityData.total_faculty)"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.international_students_count">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">International Students</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="new Intl.NumberFormat().format(universityData.international_students_count)"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.international_faculty_count">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">International Faculty</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="new Intl.NumberFormat().format(universityData.international_faculty_count)"></dd>
                                                    </div>
                                                </template>
                                            </dl>
                                        </div>
                                    </template>
                                    
                                    <!-- Additional Information -->
                                    <template x-if="universityData.description || universityData.notes">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Additional Information
                                            </h3>
                                            <dl class="space-y-3">
                                                <template x-if="universityData.description">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-1">Description</dt>
                                                        <dd class="text-sm text-gray-900 dark:text-white" x-text="universityData.description"></dd>
                                                    </div>
                                                </template>
                                                <template x-if="universityData.notes">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-1">Notes</dt>
                                                        <dd class="text-sm text-gray-900 dark:text-white" x-text="universityData.notes"></dd>
                                                    </div>
                                                </template>
                                            </dl>
                                        </div>
                                    </template>
                                    
                                </div>
                                
                                <!-- Right Column - Sidebar Info -->
                                <div class="space-y-6">
                                    
                                    <!-- Basic Information -->
                                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-5 border border-green-200 dark:border-green-800">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                        <dl class="space-y-3">
                                            <template x-if="universityData.established_year">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Established</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="universityData.established_year"></dd>
                                                </div>
                                            </template>
                                            <template x-if="universityData.type">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="universityData.type?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></dd>
                                                </div>
                                            </template>
                                            <template x-if="universityData.research_output">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Research Output</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="universityData.research_output?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></dd>
                                                </div>
                                            </template>
                                            <template x-if="universityData.website_url">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Website</dt>
                                                    <dd class="mt-1 text-sm">
                                                        <a :href="universityData.website_url" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:underline" x-text="universityData.website_url"></a>
                                                    </dd>
                                                </div>
                                            </template>
                                        </dl>
                                    </div>
                                    
                                    <!-- Academics Count -->
                                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-5 border border-blue-200 dark:border-blue-800">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Academics</h3>
                                        <div class="text-center">
                                            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400" x-text="universityData.academics_count || 0"></div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Associated Academics</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Subject Strengths -->
                                    <template x-if="universityData.subject_strengths">
                                        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-5 border border-purple-200 dark:border-purple-800">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Subject Strengths</h3>
                                            <p class="text-sm text-gray-900 dark:text-white" x-text="universityData.subject_strengths"></p>
                                        </div>
                                    </template>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal Footer (Fixed) -->
                        <div class="flex-shrink-0 bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-between items-center rounded-b-xl shadow-inner">
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <template x-if="universityData.created_at">
                                    <span>Created: <span x-text="new Date(universityData.created_at).toLocaleDateString()"></span></span>
                                </template>
                            </div>
                            <div class="flex gap-3">
                                <button @click="closeModal()" 
                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-800 dark:text-white rounded-lg text-sm font-medium transition-colors">
                                    Close
                                </button>
                                <a :href="`/universities/${universityData.id}`"
                                   class="px-4 py-2 bg-green-600 dark:bg-green-500 hover:bg-green-700 dark:hover:bg-green-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    View Full Details
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
                
            </div>
        </div>
    </div>
</div>

<!-- Delete University Confirmation Modal -->
<div id="deleteUniversityModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete University</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="universityNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this university record.</p>
        </div>

        <form id="deleteUniversityForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteUniversityModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteUniversity()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete University
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteUniversityModal(action, universityName) {
    document.getElementById('deleteUniversityForm').action = action;
    document.getElementById('universityNameToDelete').textContent = universityName;
    document.getElementById('deleteUniversityModal').classList.remove('hidden');
}

function hideDeleteUniversityModal() {
    document.getElementById('deleteUniversityModal').classList.add('hidden');
}

function confirmDeleteUniversity() {
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this university? This action cannot be undone!')) {
        document.getElementById('deleteUniversityForm').submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteUniversityModal();
    }
});
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/universities/index.blade.php ENDPATH**/ ?>