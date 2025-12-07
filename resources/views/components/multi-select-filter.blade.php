@props([
    'name' => '',
    'label' => '',
    'options' => [],
    'selected' => [],
    'allText' => 'All',
    'displayKey' => 'name',
    'idKey' => 'id',
])

<div x-data="{ 
    open: false,
    selected: {{ json_encode(array_map('strval', $selected)) }},
    options: {{ json_encode($options) }},
    toggle(value) {
        const strValue = String(value);
        if (this.selected.includes(strValue)) {
            this.selected = this.selected.filter(v => v !== strValue);
        } else {
            this.selected.push(strValue);
        }
    },
    get displayText() {
        if (this.selected.length === 0) return '{{ $allText }}';
        if (this.selected.length === this.options.length) return 'All Selected';
        return this.selected.map(value => {
            const option = this.options.find(o => String(o.{{ $idKey }}) === String(value));
            return option ? option.{{ $displayKey }} : value;
        }).join(', ');
    }
}" @click.away="open = false" class="relative">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ $label }}</label>
    
    <!-- Dropdown Button -->
    <button type="button" @click="open = !open" 
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-left flex items-center justify-between">
        <span x-text="displayText" class="truncate"></span>
        <svg class="w-5 h-5 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-10 mt-1 w-full bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-y-auto"
         style="display: none;">
        <div class="py-1">
            <template x-for="option in options" :key="option.{{ $idKey }}">
                <label class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer">
                    <input type="checkbox" 
                           :value="option.{{ $idKey }}"
                           @change="toggle(option.{{ $idKey }})"
                           :checked="selected.includes(String(option.{{ $idKey }}))"
                           class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300" x-text="option.{{ $displayKey }}"></span>
                </label>
            </template>
        </div>
    </div>

    <!-- Hidden inputs to submit selected values -->
    <template x-for="value in selected" :key="value">
        <input type="hidden" :name="'{{ $name }}[]'" :value="value">
    </template>
</div>

