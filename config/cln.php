<?php

return [
    'billing' => [
        'days_per_month' => 30,
        'target_km_per_month' => 3000,
        'billable_day_rounding_policy' => 'ceil',
        'settlement_period_default' => 'monthly',
    ],
    'tax' => [
        'vat_rate' => 0.075,
        'wht_double_rate_if_no_tin' => true,
        'small_company_exemption_threshold' => 25000000,
        'currency' => 'NGN',
    ],
    'deployment' => [
        'hosting_target' => 'godaddy_cpanel_linux',
        'php_minimum' => '8.2',
        'queue_driver' => 'database',
        'cache_driver' => 'database',
    ],
];
