<?php

/**
 * QS Methodology Regions Configuration
 *
 * This file defines the mapping of countries to QS regions for planning purposes.
 * Based on QS World University Rankings methodology.
 */

return [
    /*
    |--------------------------------------------------------------------------
    | QS Regions
    |--------------------------------------------------------------------------
    |
    | Define the main regions used in QS methodology.
    |
    */
    'regions' => [
        'asia_pacific' => [
            'name' => 'Asia Pacific',
            'sort_order' => 1,
        ],
        'europe' => [
            'name' => 'Europe',
            'sort_order' => 2,
        ],
        'north_america' => [
            'name' => 'North America',
            'sort_order' => 3,
        ],
        'latin_america' => [
            'name' => 'Latin America',
            'sort_order' => 4,
        ],
        'middle_east_africa' => [
            'name' => 'Middle East & Africa',
            'sort_order' => 5,
        ],
        'oceania' => [
            'name' => 'Oceania',
            'sort_order' => 6,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Country to Region Mapping
    |--------------------------------------------------------------------------
    |
    | Maps ISO country codes to their respective QS regions.
    | This is used for automatic region grouping when countries are added to plans.
    |
    */
    'country_mapping' => [
        // Asia Pacific
        'CN' => 'asia_pacific', // China
        'HK' => 'asia_pacific', // Hong Kong
        'TW' => 'asia_pacific', // Taiwan
        'JP' => 'asia_pacific', // Japan
        'KR' => 'asia_pacific', // South Korea
        'SG' => 'asia_pacific', // Singapore
        'MY' => 'asia_pacific', // Malaysia
        'TH' => 'asia_pacific', // Thailand
        'ID' => 'asia_pacific', // Indonesia
        'PH' => 'asia_pacific', // Philippines
        'VN' => 'asia_pacific', // Vietnam
        'IN' => 'asia_pacific', // India
        'PK' => 'asia_pacific', // Pakistan
        'BD' => 'asia_pacific', // Bangladesh
        'LK' => 'asia_pacific', // Sri Lanka
        'NP' => 'asia_pacific', // Nepal
        'MM' => 'asia_pacific', // Myanmar
        'KH' => 'asia_pacific', // Cambodia
        'LA' => 'asia_pacific', // Laos
        'BN' => 'asia_pacific', // Brunei
        'MO' => 'asia_pacific', // Macau
        'MN' => 'asia_pacific', // Mongolia
        'KZ' => 'asia_pacific', // Kazakhstan
        'UZ' => 'asia_pacific', // Uzbekistan

        // Europe
        'GB' => 'europe', // United Kingdom
        'DE' => 'europe', // Germany
        'FR' => 'europe', // France
        'IT' => 'europe', // Italy
        'ES' => 'europe', // Spain
        'NL' => 'europe', // Netherlands
        'BE' => 'europe', // Belgium
        'CH' => 'europe', // Switzerland
        'AT' => 'europe', // Austria
        'SE' => 'europe', // Sweden
        'DK' => 'europe', // Denmark
        'NO' => 'europe', // Norway
        'FI' => 'europe', // Finland
        'IE' => 'europe', // Ireland
        'PT' => 'europe', // Portugal
        'PL' => 'europe', // Poland
        'CZ' => 'europe', // Czech Republic
        'HU' => 'europe', // Hungary
        'RO' => 'europe', // Romania
        'GR' => 'europe', // Greece
        'RU' => 'europe', // Russia
        'UA' => 'europe', // Ukraine
        'TR' => 'europe', // Turkey
        'HR' => 'europe', // Croatia
        'SI' => 'europe', // Slovenia
        'SK' => 'europe', // Slovakia
        'BG' => 'europe', // Bulgaria
        'RS' => 'europe', // Serbia
        'EE' => 'europe', // Estonia
        'LV' => 'europe', // Latvia
        'LT' => 'europe', // Lithuania
        'CY' => 'europe', // Cyprus
        'LU' => 'europe', // Luxembourg
        'MT' => 'europe', // Malta
        'IS' => 'europe', // Iceland
        'BY' => 'europe', // Belarus
        'MD' => 'europe', // Moldova
        'AL' => 'europe', // Albania
        'MK' => 'europe', // North Macedonia
        'BA' => 'europe', // Bosnia and Herzegovina
        'ME' => 'europe', // Montenegro
        'XK' => 'europe', // Kosovo

        // North America
        'US' => 'north_america', // United States
        'CA' => 'north_america', // Canada

        // Latin America
        'MX' => 'latin_america', // Mexico
        'BR' => 'latin_america', // Brazil
        'AR' => 'latin_america', // Argentina
        'CL' => 'latin_america', // Chile
        'CO' => 'latin_america', // Colombia
        'PE' => 'latin_america', // Peru
        'VE' => 'latin_america', // Venezuela
        'EC' => 'latin_america', // Ecuador
        'UY' => 'latin_america', // Uruguay
        'PY' => 'latin_america', // Paraguay
        'BO' => 'latin_america', // Bolivia
        'CR' => 'latin_america', // Costa Rica
        'PA' => 'latin_america', // Panama
        'GT' => 'latin_america', // Guatemala
        'HN' => 'latin_america', // Honduras
        'SV' => 'latin_america', // El Salvador
        'NI' => 'latin_america', // Nicaragua
        'CU' => 'latin_america', // Cuba
        'DO' => 'latin_america', // Dominican Republic
        'PR' => 'latin_america', // Puerto Rico
        'JM' => 'latin_america', // Jamaica
        'TT' => 'latin_america', // Trinidad and Tobago

        // Middle East & Africa
        'AE' => 'middle_east_africa', // United Arab Emirates
        'SA' => 'middle_east_africa', // Saudi Arabia
        'QA' => 'middle_east_africa', // Qatar
        'KW' => 'middle_east_africa', // Kuwait
        'BH' => 'middle_east_africa', // Bahrain
        'OM' => 'middle_east_africa', // Oman
        'IL' => 'middle_east_africa', // Israel
        'JO' => 'middle_east_africa', // Jordan
        'LB' => 'middle_east_africa', // Lebanon
        'EG' => 'middle_east_africa', // Egypt
        'MA' => 'middle_east_africa', // Morocco
        'TN' => 'middle_east_africa', // Tunisia
        'DZ' => 'middle_east_africa', // Algeria
        'LY' => 'middle_east_africa', // Libya
        'ZA' => 'middle_east_africa', // South Africa
        'NG' => 'middle_east_africa', // Nigeria
        'KE' => 'middle_east_africa', // Kenya
        'GH' => 'middle_east_africa', // Ghana
        'UG' => 'middle_east_africa', // Uganda
        'TZ' => 'middle_east_africa', // Tanzania
        'ET' => 'middle_east_africa', // Ethiopia
        'RW' => 'middle_east_africa', // Rwanda
        'SN' => 'middle_east_africa', // Senegal
        'CI' => 'middle_east_africa', // Ivory Coast
        'CM' => 'middle_east_africa', // Cameroon
        'ZW' => 'middle_east_africa', // Zimbabwe
        'BW' => 'middle_east_africa', // Botswana
        'MU' => 'middle_east_africa', // Mauritius
        'IR' => 'middle_east_africa', // Iran
        'IQ' => 'middle_east_africa', // Iraq
        'SY' => 'middle_east_africa', // Syria
        'YE' => 'middle_east_africa', // Yemen
        'PS' => 'middle_east_africa', // Palestine

        // Oceania
        'AU' => 'oceania', // Australia
        'NZ' => 'oceania', // New Zealand
        'FJ' => 'oceania', // Fiji
        'PG' => 'oceania', // Papua New Guinea
    ],

    /*
    |--------------------------------------------------------------------------
    | Helper Functions
    |--------------------------------------------------------------------------
    */
];
