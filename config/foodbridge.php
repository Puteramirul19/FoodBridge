<?php

return [

    // Languages people can pick, as locale => name.
    'locales' => ['en' => 'English', 'ms' => 'Bahasa Melayu'],

    // How many pickups one person can have waiting at a time.
    'max_upcoming_rescues' => 3,

    // Filesystem disk for listing photos: "public" or "s3".
    'photo_disk' => env('PHOTO_DISK', 'public'),

    // Public demo: one-click accounts, and all data is wiped every day.
    'demo' => (bool) env('DEMO_MODE', false),

    // Password for the sample accounts. Required to seed a live site.
    'demo_password' => env('DEMO_PASSWORD'),

];
