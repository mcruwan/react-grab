<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => '',
    'icon' => null,
    'activeCount' => 0,
    'collapsed' => true,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => '',
    'icon' => null,
    'activeCount' => 0,
    'collapsed' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ expanded: <?php echo e($collapsed ? 'false' : 'true'); ?> }" class="border-b border-gray-200 dark:border-gray-700">
    <button 
        type="button"
        @click="expanded = !expanded"
        class="w-full flex items-center justify-between px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
    >
        <div class="flex items-center space-x-3">
            <?php if($icon): ?>
                <div class="text-gray-500 dark:text-gray-400">
                    <?php echo $icon; ?>

                </div>
            <?php endif; ?>
            <span class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($title); ?></span>
            <?php if($activeCount > 0): ?>
                <span class="px-2 py-0.5 text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full">
                    <?php echo e($activeCount); ?>

                </span>
            <?php endif; ?>
        </div>
        <svg 
            class="w-5 h-5 text-gray-500 dark:text-gray-400 transition-transform duration-200"
            :class="{ 'rotate-180': expanded }"
            fill="none" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div 
        x-show="expanded"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        style="display: none;"
        class="px-4 pb-4"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/components/filter-group.blade.php ENDPATH**/ ?>