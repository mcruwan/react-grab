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

if (!function_exists('get_qs_regions')) {
    /**
     * Get QS regions with their display names.
     *
     * @return array
     */
    function get_qs_regions(): array
    {
        return [
            'americas' => 'Americas',
            'europe_middle_east_africa' => 'Europe, Middle East & Africa',
            'asia_australia_new_zealand' => 'Asia, Australia & New Zealand',
        ];
    }
}

if (!function_exists('get_countries_by_region')) {
    /**
     * Get country codes grouped by QS region.
     *
     * @param string|null $region Specific region or null for all
     * @return array
     */
    function get_countries_by_region(?string $region = null): array
    {
        $regionMap = [
            'americas' => ['US', 'CA', 'MX', 'BR', 'AR', 'CL', 'CO', 'PE', 'VE', 'EC', 'GT', 'CU', 'BO', 'DO', 'HN', 'PY', 'SV', 'NI', 'CR', 'PA', 'UY', 'JM', 'TT', 'BS', 'GY', 'SR', 'BZ', 'BB', 'LC', 'GD', 'VC', 'AG', 'DM', 'KN', 'AI', 'MS', 'VG', 'TC', 'KY', 'BM', 'PR'],
            'europe_middle_east_africa' => ['GB', 'DE', 'FR', 'IT', 'ES', 'NL', 'SE', 'NO', 'DK', 'FI', 'CH', 'AT', 'BE', 'PL', 'CZ', 'HU', 'PT', 'GR', 'RO', 'IE', 'SK', 'BG', 'HR', 'LT', 'SI', 'LV', 'EE', 'CY', 'LU', 'MT', 'IS', 'RU', 'UA', 'BY', 'RS', 'BA', 'MK', 'AL', 'GE', 'AM', 'AZ', 'IL', 'TR', 'SA', 'AE', 'EG', 'JO', 'LB', 'IQ', 'KW', 'QA', 'OM', 'BH', 'IR', 'ZA', 'KE', 'NG', 'GH', 'ET', 'UG', 'TZ', 'MA', 'TN', 'DZ', 'LY', 'SD', 'SN', 'CI', 'CM', 'ZW', 'ZM', 'MW', 'MZ', 'BW', 'NA', 'MU', 'RW', 'AO', 'BJ', 'BF', 'BI', 'CV', 'CF', 'TD', 'KM', 'CG', 'CD', 'DJ', 'GQ', 'ER', 'GA', 'GM', 'GN', 'GW', 'LR', 'MG', 'ML', 'MR', 'NE', 'RE', 'ST', 'SC', 'SL', 'SO', 'SS', 'SZ', 'TG'],
            'asia_australia_new_zealand' => ['CN', 'JP', 'KR', 'IN', 'SG', 'MY', 'TH', 'ID', 'PH', 'VN', 'PK', 'BD', 'LK', 'MM', 'KH', 'LA', 'NP', 'AF', 'KZ', 'UZ', 'TJ', 'TM', 'KG', 'MN', 'HK', 'TW', 'MO', 'BN', 'BT', 'MV', 'AU', 'NZ', 'FJ', 'PG', 'NC', 'PF', 'SB', 'VU', 'WS', 'TO', 'KI', 'FM', 'MH', 'PW', 'NR', 'TV'],
        ];

        if ($region && isset($regionMap[$region])) {
            return $regionMap[$region];
        }

        return $regionMap;
    }
}

