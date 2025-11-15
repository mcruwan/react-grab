<?php

use App\Services\OptionsService;

if (!function_exists('academic_options')) {
    /**
     * Get academic options from database (replaces config('academic_options')).
     *
     * @param string|null $key Dot notation key (e.g., 'titles', 'countries')
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    function academic_options(?string $key = null, mixed $default = null): mixed
    {
        $service = app(OptionsService::class);
        $options = $service->getAllOptions();

        if ($key === null) {
            return $options;
        }

        return data_get($options, $key, $default);
    }
}

