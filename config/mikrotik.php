<?php

return [
    'host' => env('MIKROTIK_HOST', '192.168.88.1'),
    'port' => (int) env('MIKROTIK_PORT', 8728),
    'username' => env('MIKROTIK_USERNAME'),
    'password' => env('MIKROTIK_PASSWORD'),
    'ssl' => filter_var(env('MIKROTIK_SSL', false), FILTER_VALIDATE_BOOL),
    'timeout' => (int) env('MIKROTIK_TIMEOUT', 5),
];
