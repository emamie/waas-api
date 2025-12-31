<?php

return [
    'driver' => env('SMS_DRIVER', 'siaghapi'),
    'drivers' => [
        'negin' => \App\Services\NeginSendSmsService::class,
        'siaghapi' => \App\Services\SighApiSmsService::class,
    ],
    // Project-based driver mapping
    'project_drivers' => [
        'admin' => env('SMS_DRIVER_ADMIN', 'negin'),
        'noorolhoda' => env('SMS_DRIVER_NOOROLHODA', 'negin'),
        'ziarat' => env('SMS_DRIVER_ZIARAT', 'negin'),
        'quran' => env('SMS_DRIVER_QURAN', 'negin'),
        'khadem' => env('SMS_DRIVER_KHADEM', 'negin'),
        'khademyar' => env('SMS_DRIVER_KHADEMYARI', 'siaghapi'),
    ],
    // Project-specific message templates
    'project_messages' => [
        'admin' => env('SMS_MESSAGE_ADMIN', "محرمانه\nکد ورود به سامانه: {code}\nحرم مطهر رضوی"),
        'noorolhoda' => env('SMS_MESSAGE_NOOROLHODA', "محرمانه\nکد ورود به سامانه: {code}\nهمیار زیارت"),
        'ziarat' => env('SMS_MESSAGE_ZIARAT', "محرمانه\nکد ورود به سامانه: {code}\nهمیار زیارت"),
        'quran' => env('SMS_MESSAGE_QURAN', "محرمانه\nکد ورود به سامانه: {code}\nقرآن کریم"),
        'khadem' => env('SMS_MESSAGE_KHADEM', "Code:{code}\nکد ورود به اپلیکیشن خادم رضوی\n\n @khadem.razavi.ir #{code}"),
        'khademyar' => env('SMS_MESSAGE_KHADEMYARI', "محرمانه\nکد ورود به سامانه: {code}\nاپ خادمیاری"),
    ],
    'negin' => [
        'line' => env('NEGIN_LINE', ''),
        'username' => env('NEGIN_USERNAME', ''),
        'password' => env('NEGIN_PASSWORD', ''),
    ],
    'siaghapi' => [
        'provider' => env('SIAGHAPI_PROVIDER', '8800'),
        'user' => env('SIAGHAPI_USER', ''),
        'key' => env('SIAGHAPI_KEY', ''),
    ],
];
