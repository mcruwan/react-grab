<?php $__env->startSection('title', 'Academics Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full px-4 sm:px-6 lg:px-8 py-4" x-data="{ 
    showFilters: false,
    showModal: false,
    loadingModal: false,
    academicData: null,
    showUniversityModal: false,
    loadingUniversityModal: false,
    universityData: null,
    
    openQuickView(academicId) {
        this.showModal = true;
        this.loadingModal = true;
        this.academicData = null;
        
        fetch(`/academics/${academicId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                this.academicData = data.academic;
                this.loadingModal = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loadingModal = false;
                alert('Failed to load academic details');
                this.showModal = false;
            });
    },
    
    closeModal() {
        this.showModal = false;
        this.academicData = null;
    },
    
    openUniversityQuickView(universityId) {
        this.showUniversityModal = true;
        this.loadingUniversityModal = true;
        this.universityData = null;
        
        fetch(`/universities/${universityId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                this.universityData = data.university;
                this.loadingUniversityModal = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loadingUniversityModal = false;
                alert('Failed to load university details');
                this.showUniversityModal = false;
            });
    },
    
    closeUniversityModal() {
        this.showUniversityModal = false;
        this.universityData = null;
    }
}">
    <?php
        // Count active filters per group
        $basicFiltersCount = 0;
        if($country) $basicFiltersCount++;
        if($status) $basicFiltersCount++;
        
        $academicProfileCount = 0;
        if(!empty($regional_knowledge_main)) $academicProfileCount += count($regional_knowledge_main);
        if(!empty($broad_subject_categories)) $academicProfileCount += count($broad_subject_categories);
        if($years_min) $academicProfileCount++;
        if($years_max) $academicProfileCount++;
        
        $surveyFiltersCount = !empty($surveys) ? count($surveys) : 0;
        
        $specializationCount = 0;
        if($research) $specializationCount++;
        if($teaching) $specializationCount++;

        $activeFilterCount = $basicFiltersCount + $academicProfileCount + $surveyFiltersCount + $specializationCount;
    ?>

    <!-- Combined Header and Filters Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 sticky top-0 z-50">
        <div @click="showFilters = !showFilters" class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors gap-4 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white whitespace-nowrap">Academics</h1>
                    <span class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap mt-0.5">
                        Showing <span class="font-semibold"><?php echo e($academics->firstItem() ?? 0); ?></span> to <span class="font-semibold"><?php echo e($academics->lastItem() ?? 0); ?></span> of <span class="font-semibold"><?php echo e($academics->total()); ?></span>
                    </span>
                </div>
                <!-- Data Cards -->
                <div class="flex items-center gap-2 ml-4 pl-4 border-l border-gray-300 dark:border-gray-600">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($activeAcademicsCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Verified</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($verifiedAcademicsCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Research</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($researchAcademicsCount); ?></div>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-semibold text-gray-900 dark:text-white whitespace-nowrap">Advanced Filters</span>
                    <?php if($activeFilterCount > 0): ?>
                        <span class="flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">
                            <?php echo e($activeFilterCount); ?>

                        </span>
                    <?php endif; ?>
                    <svg x-show="!showFilters" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    <svg x-show="showFilters" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </div>
                <!-- Per Page Selector -->
                <form method="GET" action="<?php echo e(route('academics.index')); ?>" class="flex items-center gap-2" @click.stop>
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
                    
                    <div @click.stop>
                        <?php echo $__env->make('academics.partials.ai-generator-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <a href="<?php echo e(route('academics.create')); ?>" @click.stop class="bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                        + Add New Academic
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div>
            
            <!-- Active Filters Summary (Always visible if filters exist) -->
            <?php if (isset($component)) { $__componentOriginalb238b1fe58074f88fcae7c78f227b7ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb238b1fe58074f88fcae7c78f227b7ba = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.active-filters','data' => ['filters' => [
                ['key' => 'search', 'label' => 'Search', 'value' => $search],
                ['key' => 'university_id', 'label' => 'University', 'value' => $university_id, 'options' => $university_id ? [$university_id => $selectedUniversityName] : []],
                ['key' => 'country', 'label' => 'Country', 'value' => $country, 'options' => academic_options('countries')],
                ['key' => 'status', 'label' => 'Status', 'value' => $status, 'options' => academic_options('academic_status')],
                ['key' => 'regional_knowledge_main', 'label' => 'Region', 'value' => $regional_knowledge_main, 'options' => academic_options('regional_knowledge_main')],
                ['key' => 'broad_subject_categories', 'label' => 'Subject', 'value' => $broad_subject_categories, 'options' => academic_options('broad_subject_categories')],
                ['key' => 'surveys', 'label' => 'Survey', 'value' => $surveys, 'options' => $qsSurveys->pluck('name', 'id')->toArray()],
                ['key' => 'years_min', 'label' => 'Years Min', 'value' => $years_min],
                ['key' => 'years_max', 'label' => 'Years Max', 'value' => $years_max],
                ['key' => 'research', 'label' => 'Research', 'value' => $research],
                ['key' => 'teaching', 'label' => 'Teaching', 'value' => $teaching],
            ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('active-filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                ['key' => 'search', 'label' => 'Search', 'value' => $search],
                ['key' => 'university_id', 'label' => 'University', 'value' => $university_id, 'options' => $university_id ? [$university_id => $selectedUniversityName] : []],
                ['key' => 'country', 'label' => 'Country', 'value' => $country, 'options' => academic_options('countries')],
                ['key' => 'status', 'label' => 'Status', 'value' => $status, 'options' => academic_options('academic_status')],
                ['key' => 'regional_knowledge_main', 'label' => 'Region', 'value' => $regional_knowledge_main, 'options' => academic_options('regional_knowledge_main')],
                ['key' => 'broad_subject_categories', 'label' => 'Subject', 'value' => $broad_subject_categories, 'options' => academic_options('broad_subject_categories')],
                ['key' => 'surveys', 'label' => 'Survey', 'value' => $surveys, 'options' => $qsSurveys->pluck('name', 'id')->toArray()],
                ['key' => 'years_min', 'label' => 'Years Min', 'value' => $years_min],
                ['key' => 'years_max', 'label' => 'Years Max', 'value' => $years_max],
                ['key' => 'research', 'label' => 'Research', 'value' => $research],
                ['key' => 'teaching', 'label' => 'Teaching', 'value' => $teaching],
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
                <form method="GET" action="<?php echo e(route('academics.index')); ?>" class="p-6">
                <!-- Basic Information Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Basic Information','activeCount' => $basicFiltersCount,'collapsed' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Basic Information','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($basicFiltersCount),'collapsed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                        <select name="country" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Countries</option>
                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c); ?>" <?php echo e($country == $c ? 'selected' : ''); ?>>
                                    <?php echo e(academic_options('countries')[$c] ?? $c); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Statuses</option>
                            <?php $__currentLoopData = academic_options('academic_status'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e($status == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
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
                
                <!-- Academic Profile Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Academic Profile','activeCount' => $academicProfileCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Academic Profile','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($academicProfileCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <?php if (isset($component)) { $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.multi-select-filter','data' => ['name' => 'regional_knowledge_main','label' => 'Regional Knowledge','options' => collect(academic_options('regional_knowledge_main'))->map(fn($label, $key) => ['id' => $key, 'name' => $label])->values()->toArray(),'selected' => $regional_knowledge_main ?? [],'allText' => 'All Regions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('multi-select-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'regional_knowledge_main','label' => 'Regional Knowledge','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect(academic_options('regional_knowledge_main'))->map(fn($label, $key) => ['id' => $key, 'name' => $label])->values()->toArray()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($regional_knowledge_main ?? []),'allText' => 'All Regions']); ?>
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
                    
                    <?php if (isset($component)) { $__componentOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a6b56e00ebe94bd348bd4f93a79ead1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.multi-select-filter','data' => ['name' => 'broad_subject_categories','label' => 'Subject Categories','options' => collect(academic_options('broad_subject_categories'))->map(fn($label, $key) => ['id' => $key, 'name' => $label])->values()->toArray(),'selected' => $broad_subject_categories ?? [],'allText' => 'All Subjects']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('multi-select-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'broad_subject_categories','label' => 'Subject Categories','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect(academic_options('broad_subject_categories'))->map(fn($label, $key) => ['id' => $key, 'name' => $label])->values()->toArray()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($broad_subject_categories ?? []),'allText' => 'All Subjects']); ?>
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
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Years in Academia</label>
                        <div class="flex gap-2 items-center">
                            <input type="number" name="years_min" value="<?php echo e($years_min); ?>" placeholder="Min" min="0" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                            <span class="text-gray-500 dark:text-gray-400">to</span>
                            <input type="number" name="years_max" value="<?php echo e($years_max); ?>" placeholder="Max" max="70" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                        </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.multi-select-filter','data' => ['name' => 'surveys','label' => 'QS Survey Participation','options' => $qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray(),'selected' => $surveys ?? [],'allText' => 'All Surveys']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('multi-select-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'surveys','label' => 'QS Survey Participation','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($qsSurveys->map(fn($s) => ['id' => $s->id, 'name' => $s->name . ' (' . $s->year . ')'])->toArray()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($surveys ?? []),'allText' => 'All Surveys']); ?>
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
                
                <!-- Specialization Group -->
                <?php if (isset($component)) { $__componentOriginal9f335d41431e34dd7c12e425012522e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f335d41431e34dd7c12e425012522e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-group','data' => ['title' => 'Specialization','activeCount' => $specializationCount,'collapsed' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Specialization','activeCount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($specializationCount),'collapsed' => true]); ?>
                     <?php $__env->slot('icon', null, []); ?> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                     <?php $__env->endSlot(); ?>
                    
                    <div class="col-span-3">
                        <div class="flex flex-wrap gap-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="research" value="1" <?php echo e($research ? 'checked' : ''); ?> class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Research</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="teaching" value="1" <?php echo e($teaching ? 'checked' : ''); ?> class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400 bg-white dark:bg-gray-700">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Teaching</span>
                            </label>
                        </div>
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
                
                <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" class="bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Apply Filters
                    </button>
                    <a href="<?php echo e(route('academics.index')); ?>?clear_filters=1" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                        Reset All
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Search Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-4 p-4">
        <div class="grid grid-cols-5 gap-4">
            <!-- Left Column: Search (60%) -->
            <div class="col-span-3">
                <form method="GET" action="<?php echo e(route('academics.index')); ?>" class="flex items-center gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               name="search"
                               value="<?php echo e($search); ?>"
                               placeholder="Search academics by name or email..." 
                               class="w-full pl-10 pr-10 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
                    </div>
                    
                    <?php if($search): ?>
                        <a href="<?php echo e(route('academics.index')); ?>?search=" 
                           class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Clear
                        </a>
                    <?php else: ?>
                        <button type="submit"
                                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                            Search
                        </button>
                    <?php endif; ?>
                </form>
                <?php if($search): ?>
                    <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Showing <span class="font-semibold"><?php echo e($academics->firstItem() ?? 0); ?></span> to <span class="font-semibold"><?php echo e($academics->lastItem() ?? 0); ?></span> of <span class="font-semibold"><?php echo e($academics->total()); ?></span> results
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Column: Analytics Cards (40%) -->
            <div class="col-span-2 pl-4 border-l border-gray-300 dark:border-gray-600 flex items-center">
                <div class="flex items-center gap-2 w-full">
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Active</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($activeAcademicsCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Verified</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($verifiedAcademicsCount); ?></div>
                    </div>
                    <div class="px-2.5 py-1 bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                        <div class="text-[10px] text-gray-600 dark:text-gray-400 font-medium">Research</div>
                        <div class="text-xs font-bold text-gray-900 dark:text-white"><?php echo e($researchAcademicsCount); ?></div>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Emails</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">University</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $academics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $academic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <?php if($academic->profile_photo): ?>
                                        <img src="<?php echo e(asset('storage/' . $academic->profile_photo)); ?>" alt="<?php echo e($academic->full_name); ?>" class="h-10 w-10 rounded-full object-cover mr-3">
                                    <?php else: ?>
                                        <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center mr-3">
                                            <span class="text-blue-600 dark:text-blue-400 font-medium text-sm"><?php echo e(substr($academic->given_name, 0, 1)); ?><?php echo e(substr($academic->family_name, 0, 1)); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <button @click="openQuickView(<?php echo e($academic->id); ?>)" class="text-sm font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer transition-colors text-left">
                                            <?php echo e($academic->full_name); ?>

                                        </button>
                                        <div class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($academic->job_classification ? str_replace('_', ' ', ucwords($academic->job_classification, '_')) : 'N/A'); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($academic->emails->count() > 0): ?>
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        <?php echo e($academic->primary_email ?? $academic->emails->first()->email); ?>

                                        <?php if($academic->emails->count() > 1): ?>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">(+<?php echo e($academic->emails->count() - 1); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">No email</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($academic->university): ?>
                                    <button @click="openUniversityQuickView(<?php echo e($academic->university->id); ?>)" 
                                            class="text-sm text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer transition-colors text-left">
                                        <?php echo e($academic->university->name); ?>

                                    </button>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                <?php echo e($academic->country ? academic_options('countries')[$academic->country] ?? $academic->country : '-'); ?>

                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <?php if($academic->broad_subject_categories && is_array($academic->broad_subject_categories) && count($academic->broad_subject_categories) > 0): ?>
                                    <?php echo e(collect($academic->broad_subject_categories)->take(2)->map(fn($cat) => academic_options('broad_subject_categories')[$cat] ?? $cat)->join(', ')); ?>

                                    <?php if(count($academic->broad_subject_categories) > 2): ?>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">(+<?php echo e(count($academic->broad_subject_categories) - 2); ?>)</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php echo e($academic->status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : ''); ?>

                                    <?php echo e($academic->status === 'inactive' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' : ''); ?>

                                    <?php echo e($academic->status === 'do_not_contact' ? 'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300' : ''); ?>">
                                    <?php echo e(str_replace('_', ' ', ucwords($academic->status, '_'))); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Quick View Button -->
                                    <button @click="openQuickView(<?php echo e($academic->id); ?>)" 
                                            class="p-2 text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                            title="Quick View (Modal)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    
                                    <!-- Full Page View -->
                                    <a href="<?php echo e(route('academics.show', $academic)); ?>" 
                                       class="p-2 text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors"
                                       title="Full Page View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    
                                    <?php if(!auth()->user()->isManager()): ?>
                                        <a href="<?php echo e(route('academics.edit', $academic)); ?>" 
                                           class="p-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-colors"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    <?php if(auth()->user()->isSuperAdmin()): ?>
                                        <button type="button"
                                                onclick="showDeleteAcademicModal('<?php echo e(route('academics.destroy', $academic)); ?>', '<?php echo e(addslashes($academic->name)); ?>')"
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="text-gray-400 dark:text-gray-500 mb-2">
                                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">No academics found</p>
                                <p class="text-sm mt-1 text-gray-600 dark:text-gray-400">Try adjusting your filters or add a new academic.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        <?php echo e($academics->links()); ?>

    </div>

    <!-- Quick View Modal -->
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
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading academic details...</p>
                    </div>
                </template>
                
                <!-- Academic Data -->
                <template x-if="!loadingModal && academicData">
                    <div class="flex flex-col h-full w-full">
                        <!-- Modal Header (Fixed) -->
                        <div class="flex-shrink-0 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-5 flex items-start justify-between rounded-t-xl shadow-md z-10">
                            <div class="flex items-start gap-4 flex-1 min-w-0 pr-4">
                                <!-- Profile Photo -->
                                <div class="flex-shrink-0">
                                    <template x-if="academicData.profile_photo">
                                        <img :src="`/storage/${academicData.profile_photo}`" 
                                             :alt="academicData.full_name"
                                             class="h-16 w-16 rounded-full object-cover border-2 border-white shadow-lg">
                                    </template>
                                    <template x-if="!academicData.profile_photo">
                                        <div class="h-16 w-16 rounded-full bg-white dark:bg-gray-700 flex items-center justify-center border-2 border-white shadow-lg">
                                            <span class="text-gray-800 dark:text-white font-bold text-xl" x-text="academicData.given_name?.charAt(0) + academicData.family_name?.charAt(0)"></span>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-2xl font-bold text-white break-words" x-text="academicData.full_name"></h2>
                                    <p class="text-blue-100 mt-1.5 text-sm">
                                        <span x-text="academicData.job_title || 'Academic'"></span>
                                        <template x-if="academicData.university">
                                            <span> at <span class="font-medium" x-text="academicData.university.name"></span></span>
                                        </template>
                                    </p>
                                    <div class="mt-2.5">
                                        <span class="inline-block px-3 py-1 bg-white bg-opacity-30 text-blue-900 text-xs font-medium rounded-full border border-white border-opacity-50"
                                              x-text="academicData.status?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())">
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
                        <div class="flex-1 overflow-y-auto p-6 bg-white dark:bg-gray-800 min-h-0" 
                             :style="document.documentElement.classList.contains('dark') ? 'scrollbar-width: thin; scrollbar-color: #4b5563 #1f2937;' : 'scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;'">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                
                                <!-- Left Column - Main Info -->
                                <div class="lg:col-span-2 space-y-6">
                                    
                                    <!-- Email Addresses -->
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            Email Addresses
                                        </h3>
                                        <template x-if="academicData.emails && academicData.emails.length > 0">
                                            <div class="space-y-2">
                                                <template x-for="email in academicData.emails" :key="email.id">
                                                    <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-gray-900 dark:text-white font-medium" x-text="email.email"></span>
                                                            <template x-if="email.verified_at">
                                                                <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-xs rounded-full">Verified</span>
                                                            </template>
                                                            <span class="px-2 py-0.5 text-xs rounded-full"
                                                                  :class="email.status === 'active' ? 'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'"
                                                                  x-text="email.status?.charAt(0).toUpperCase() + email.status?.slice(1)">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="!academicData.emails || academicData.emails.length === 0">
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">No email addresses on file.</p>
                                        </template>
                                    </div>
                                    
                                    <!-- Professional Information -->
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            Professional Information
                                        </h3>
                                        <dl class="grid grid-cols-2 gap-x-4 gap-y-3">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">University</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.university?.name || 'Not specified'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Department</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.department || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Job Title</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.job_title || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Job Classification</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.job_classification?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Years in Academia</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.years_in_academia || 'N/A'"></dd>
                                            </div>
                                        </dl>
                                    </div>
                                    
                                    <!-- Subject Expertise -->
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                            Subject Expertise
                                        </h3>
                                        <div class="space-y-4">
                                            <template x-if="academicData.broad_subject_categories && academicData.broad_subject_categories.length > 0">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 uppercase mb-2">Broad Subject Categories</dt>
                                                    <dd class="flex flex-wrap gap-2">
                                                        <template x-for="category in academicData.broad_subject_categories" :key="category">
                                                            <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 text-sm rounded-full" x-text="category"></span>
                                                        </template>
                                                    </dd>
                                                </div>
                                            </template>
                                            <template x-if="academicData.specific_subject_1 || academicData.specific_subject_2">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 uppercase mb-2">Specific Subjects</dt>
                                                    <dd class="flex flex-wrap gap-2">
                                                        <template x-if="academicData.specific_subject_1">
                                                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-sm rounded-full" x-text="academicData.specific_subject_1"></span>
                                                        </template>
                                                        <template x-if="academicData.specific_subject_2">
                                                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-sm rounded-full" x-text="academicData.specific_subject_2"></span>
                                                        </template>
                                                    </dd>
                                                </div>
                                            </template>
                                            <template x-if="academicData.research || academicData.teaching">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 uppercase mb-2">Role Focus</dt>
                                                    <dd class="flex flex-wrap gap-2">
                                                        <template x-if="academicData.research">
                                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 text-xs rounded-full">Research</span>
                                                        </template>
                                                        <template x-if="academicData.teaching">
                                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 text-xs rounded-full">Teaching</span>
                                                        </template>
                                                    </dd>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    
                                    <!-- Academic Identity -->
                                    <template x-if="academicData.orcid_id">
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-5 border border-gray-200 dark:border-gray-600">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                                </svg>
                                                Academic Identity
                                            </h3>
                                            <dl class="space-y-3">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ORCID iD</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.orcid_id"></dd>
                                                    </div>
                                            </dl>
                                        </div>
                                    </template>
                                    
                                </div>
                                
                                <!-- Right Column - Sidebar Info -->
                                <div class="space-y-6">
                                    
                                    <!-- Basic Information -->
                                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-5 border border-blue-200 dark:border-blue-800">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                        <dl class="space-y-3">
                                            <template x-if="academicData.gender">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Gender</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.gender?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></dd>
                                                </div>
                                            </template>
                                            <template x-if="academicData.country">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Country</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.country"></dd>
                                                </div>
                                            </template>
                                        </dl>
                                    </div>
                                    
                                    <!-- Survey Information -->
                                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-5 border border-green-200 dark:border-green-800">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Survey Information</h3>
                                        <dl class="space-y-3">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Consent Status</dt>
                                                <dd class="mt-1">
                                                    <span class="px-2 py-1 text-xs rounded-full"
                                                          :class="{
                                                              'bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300': academicData.consent_status === 'consent_given',
                                                              'bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300': academicData.consent_status === 'withdrawn',
                                                              'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300': academicData.consent_status === 'pending'
                                                          }"
                                                          x-text="academicData.consent_status?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())">
                                                    </span>
                                                </dd>
                                            </div>
                                            <template x-if="academicData.source_recruitment_method">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Recruitment Source</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.source_recruitment_method"></dd>
                                                </div>
                                            </template>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Survey Participation</dt>
                                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                                    <span x-text="academicData.survey_participation_count || 0"></span> times
                                                </dd>
                                            </div>
                                            <template x-if="academicData.last_contacted_date">
                                                <div>
                                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Last Contacted</dt>
                                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="new Date(academicData.last_contacted_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })"></dd>
                                                </div>
                                            </template>
                                        </dl>
                                    </div>
                                    
                                    <!-- Additional Information -->
                                    <template x-if="academicData.notes">
                                        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-5 border border-purple-200 dark:border-purple-800">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Additional Information</h3>
                                            <dl class="space-y-3">
                                                    <div>
                                                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Notes</dt>
                                                        <dd class="mt-1 text-sm text-gray-900 dark:text-white" x-text="academicData.notes"></dd>
                                                    </div>
                                            </dl>
                                        </div>
                                    </template>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal Footer (Fixed) -->
                        <div class="flex-shrink-0 bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-between items-center rounded-b-xl shadow-inner">
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <template x-if="academicData.created_at">
                                    <span>Created: <span x-text="new Date(academicData.created_at).toLocaleDateString()"></span></span>
                                </template>
                            </div>
                            <div class="flex gap-3">
                                <button @click="closeModal()" 
                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-800 dark:text-white rounded-lg text-sm font-medium transition-colors">
                                    Close
                                </button>
                                <a :href="`/academics/${academicData.id}`"
                                   class="px-4 py-2 bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    View Full Details
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
                
            </div>
        </div>
    </div>

    <!-- University Quick View Modal -->
    <div x-show="showUniversityModal" 
         x-cloak
         @keydown.escape.window="closeUniversityModal()"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
             @click="closeUniversityModal()"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-5xl w-full h-[90vh] overflow-hidden flex flex-col transform transition-all">
                
                <!-- Loading State -->
                <template x-if="loadingUniversityModal">
                    <div class="p-12 text-center">
                        <svg class="animate-spin h-12 w-12 mx-auto text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">Loading university details...</p>
                    </div>
                </template>
                
                <!-- University Data -->
                <template x-if="!loadingUniversityModal && universityData">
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
                            <button @click="closeUniversityModal()" 
                                    class="flex-shrink-0 text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition-colors ml-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Modal Body (Scrollable) -->
                        <div class="flex-1 overflow-y-auto p-6 bg-white dark:bg-gray-800 min-h-0" 
                             :style="document.documentElement.classList.contains('dark') ? 'scrollbar-width: thin; scrollbar-color: #4b5563 #1f2937;' : 'scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;'">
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
                                <button @click="closeUniversityModal()" 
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

<!-- Delete Academic Confirmation Modal -->
<div id="deleteAcademicModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete Academic</h3>
        
        <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">Are you sure?</p>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">You are about to delete:</p>
            <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100 mt-1" id="academicNameToDelete"></p>
        </div>

        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
            <p class="text-sm text-red-700 dark:text-red-300">This will permanently delete this academic record.</p>
        </div>

        <form id="deleteAcademicForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideDeleteAcademicModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteAcademic()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Yes, Delete Academic
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDeleteAcademicModal(action, academicName) {
    document.getElementById('deleteAcademicForm').action = action;
    document.getElementById('academicNameToDelete').textContent = academicName;
    document.getElementById('deleteAcademicModal').classList.remove('hidden');
}

function hideDeleteAcademicModal() {
    document.getElementById('deleteAcademicModal').classList.add('hidden');
}

function confirmDeleteAcademic() {
    if (confirm('FINAL CONFIRMATION: Are you sure you want to delete this academic? This action cannot be undone!')) {
        document.getElementById('deleteAcademicForm').submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideDeleteAcademicModal();
    }
});
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/academics/index.blade.php ENDPATH**/ ?>