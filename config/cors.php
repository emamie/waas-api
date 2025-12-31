<?php 

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'app/*', 'admin/*', 'system/*'],
    'allowed_methods' => ['*'], // Allow all methods (GET, POST, etc.)
    'allowed_origins' => ['*'], // Allow all origins (or specify ['https://example.com'])
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'], // Allow all headers
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];