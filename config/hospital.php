<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TV wall boards
    |--------------------------------------------------------------------------
    |
    | Each board is a kiosk screen showing every bed of the listed wards. The
    | slug is the URL segment (/tv/{slug}). Ward codes must match the `code`
    | column of the wards table (the old Bed tab categories).
    |
    */
    'boards' => [
        'sw' => [
            'label' => 'SW TV',
            'wards' => ['SW', 'EX'],
        ],
        'tetra' => [
            'label' => 'Tetra TV',
            'wards' => ['TETRA 1', 'TETRA 2', 'TETRA 3', 'TETRA 4'],
        ],
        'icu-1' => [
            'label' => 'ICU 1 TV',
            'wards' => ['ICU 1'],
        ],
        'icu-2' => [
            'label' => 'ICU 2 TV',
            'wards' => ['ICU 2'],
        ],
        'icu-3' => [
            'label' => 'ICU 3 TV',
            'wards' => ['ICU 3'],
        ],
        'ds-vip' => [
            'label' => 'DS and VIP TV',
            'wards' => ['DS', 'VIP'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Kiosk behaviour
    |--------------------------------------------------------------------------
    |
    | Seconds between automatic refreshes on a TV board and on the Home
    | dashboard, and how often the live clearance timers redraw.
    |
    */
    'tv_refresh_seconds' => 60,
    'dashboard_refresh_seconds' => 60,
    'tv_clock_seconds' => 1,

    /*
    |--------------------------------------------------------------------------
    | Patient profile option lists
    |--------------------------------------------------------------------------
    |
    | Salutations, marital statuses and countries offered by the admission
    | form. Countries default to India; the list covers the hospital's usual
    | catchment and can be extended freely.
    |
    */
    'salutations' => [
        'Mr.', 'Mrs.', 'Ms.', 'Miss', 'Mx.', 'Dr.', 'Prof.', 'Rev.', 'Fr.', 'Sr.', 'Br.', 'Hon.', 'Sir', 'Dame',
    ],

    'marital_statuses' => [
        'Single', 'Married', 'Divorced', 'Widowed', 'Separated', 'Other',
    ],

    'blood_groups' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'],

    'relations' => ['Father', 'Mother', 'Spouse', 'Son', 'Daughter', 'Guardian', 'Sibling', 'Other'],

    'countries' => [
        'India', 'Sri Lanka', 'Bangladesh', 'Nepal', 'Bhutan', 'Pakistan', 'Maldives',
        'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Oman', 'Kuwait', 'Bahrain',
        'Singapore', 'Malaysia', 'United Kingdom', 'United States', 'Canada', 'Australia', 'Other',
    ],

    'default_country' => 'India',

];
