<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay Threshold Configuration
    |--------------------------------------------------------------------------
    |
    | Configurable delay threshold in hours (e.g. 12, 18, 24) to flag shipments
    | as delayed when estimated_arrival > expected_arrival by threshold.
    |
    */
    'delay_threshold_hours' => (int) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    /*
    |--------------------------------------------------------------------------
    | Delay Severity Rules (Slide 8)
    | 0–6 jam: LOW; >6–24 jam: MEDIUM; >24 jam: HIGH
    |--------------------------------------------------------------------------
    */
    'delay_severity_thresholds' => [
        'low_max_hours' => 6,
        'medium_max_hours' => 24,
    ],

    /*
    |--------------------------------------------------------------------------
    | Valid Shipment Lifecycle & Transitions (Slide 6)
    | CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
    | Terminal statuses cannot be transitioned without special procedures.
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'CREATED' => 'Created',
        'BOOKED' => 'Booked',
        'PICKED_UP' => 'Picked Up',
        'IN_TRANSIT' => 'In Transit',
        'DELIVERED' => 'Delivered',
        'CANCELLED' => 'Cancelled',
    ],

    'terminal_statuses' => ['DELIVERED', 'CANCELLED'],

    'allowed_transitions' => [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT', 'CANCELLED'],
        'IN_TRANSIT' => ['DELIVERED', 'CANCELLED'],
        'DELIVERED' => [],
        'CANCELLED' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Exception Types & Severities (Slide 8)
    |--------------------------------------------------------------------------
    */
    'exception_types' => [
        'CUSTOMS_HOLD' => 'Customs Hold',
        'WEATHER_DELAY' => 'Weather Delay',
        'PORT_CONGESTION' => 'Port Congestion',
        'DAMAGED' => 'Damaged Cargo',
        'MISROUTED' => 'Misrouted Shipment',
        'DOCUMENTATION_ISSUE' => 'Documentation Issue',
    ],

    'exception_severities' => ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'],

    'exception_statuses' => ['OPEN', 'INVESTIGATING', 'RESOLVED'],

    /*
    |--------------------------------------------------------------------------
    | User Roles (Slide 5)
    |--------------------------------------------------------------------------
    */
    'roles' => [
        'ADMIN' => 'admin',
        'OPERATOR' => 'operator',
        'CUSTOMER' => 'customer',
    ],

    /*
    |--------------------------------------------------------------------------
    | External Integrations (Slide 9)
    |--------------------------------------------------------------------------
    */
    'weather_provider' => env('CARGOTRACE_WEATHER_PROVIDER', 'open-meteo'),
    'openweather_api_key' => env('OPENWEATHER_API_KEY', ''),
];
