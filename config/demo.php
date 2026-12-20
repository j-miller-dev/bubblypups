<?php

return [
    /*
    | Portfolio demo mode. When on, every page shows a "demo" banner, the
    | login pages show the demo accounts, and the database is rebuilt from
    | DemoSeeder every night so visitors always start from the same data.
    | Never turn this on for a real business: the nightly reset wipes data.
    */
    'enabled' => (bool) env('DEMO_MODE', false),

    'reset_at' => env('DEMO_RESET_AT', '03:00'),

    // Shown publicly on the login pages, so they must only ever unlock demo data.
    'admin_email' => env('DEMO_ADMIN_EMAIL', 'admin@demo.bubblypups.test'),
    'customer_email' => env('DEMO_CUSTOMER_EMAIL', 'customer@demo.bubblypups.test'),
    'password' => env('DEMO_PASSWORD', 'demo-password'),
];
