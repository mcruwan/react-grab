<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'filters' => [],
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
    'filters' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $activeFilters = [];
    $baseUrl = url()->current();
    
    // Helper function to build URL without specific filter
    $buildUrlWithoutFilter = function($filterKey, $filterValue = null) use ($baseUrl) {
        $params = request()->all();
        
        if ($filterValue === null) {
            // Set to empty string to trigger session clear in controller
            $params[$filterKey] = '';
        } else {
            // Remove specific value from array filter
            if (isset($params[$filterKey]) && is_array($params[$filterKey])) {
                $params[$filterKey] = array_filter($params[$filterKey], fn($v) => $v != $filterValue);
                if (empty($params[$filterKey])) {
                    $params[$filterKey] = ''; // Trigger clear for the array
                }
            }
        }
        
        return $baseUrl . (empty($params) ? '' : '?' . http_build_query($params));
    };
    
    // Process filters
    foreach ($filters as $filter) {
        $key = $filter['key'];
        $value = request($key);
        
        if (!empty($value)) {
            if (is_array($value)) {
                // Multi-select filter
                foreach ($value as $val) {
                    $displayValue = $val;
                    
                    // Try to get label from options
                    if (isset($filter['options'])) {
                        if (is_array($filter['options']) && isset($filter['options'][$val])) {
                            $displayValue = $filter['options'][$val];
                        } elseif (is_object($filter['options'])) {
                            $found = $filter['options']->firstWhere('id', $val) 
                                  ?? $filter['options']->firstWhere('value', $val);
                            if ($found) {
                                $displayValue = $found->name ?? $found->label ?? $val;
                            }
                        }
                    }
                    
                    $activeFilters[] = [
                        'label' => $filter['label'],
                        'value' => $displayValue,
                        'url' => $buildUrlWithoutFilter($key, $val),
                    ];
                }
            } else {
                // Single-select filter
                $displayValue = $value;
                
                // Try to get label from options
                if (isset($filter['options']) && is_array($filter['options']) && isset($filter['options'][$value])) {
                    $displayValue = $filter['options'][$value];
                }
                
                $activeFilters[] = [
                    'label' => $filter['label'],
                    'value' => $displayValue,
                    'url' => $buildUrlWithoutFilter($key),
                ];
            }
        }
    }
?>

<?php if(!empty($activeFilters)): ?>
    <div class="bg-blue-50 dark:bg-blue-900/10 p-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active Filters:</span>
                
                <?php $__currentLoopData = $activeFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($filter['url']); ?>" 
                       class="inline-flex items-center gap-2 px-3 py-1 bg-white dark:bg-gray-800 border border-blue-300 dark:border-blue-700 rounded-full text-sm text-gray-700 dark:text-gray-300 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors group">
                        <span class="font-medium text-blue-700 dark:text-blue-400"><?php echo e($filter['label']); ?>:</span>
                        <span><?php echo e($filter['value']); ?></span>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <a href="<?php echo e($baseUrl); ?>?clear_filters=1" 
               class="inline-flex items-center gap-2 px-4 py-1.5 bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Clear All Filters
            </a>
        </div>
    </div>
<?php endif; ?>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/components/active-filters.blade.php ENDPATH**/ ?>