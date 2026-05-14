<?php
return [
    'debug' => filter_var(env('DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'App' => [
        'fullBaseUrl' => env('APP_FULL_BASE_URL', false),
    ],
    'Datasources' => [
        'default' => [
            'className' => 'Cake\Database\Connection',
            'driver' => 'Cake\Database\Driver\Mysql',
            'persistent' => false,
            'host' => env('DB_HOST', '127.0.0.1'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'database' => env('DB_DATABASE', 'simcen'),
            'encoding' => env('DB_ENCODING', 'utf8mb4'),
            'timezone' => env('DB_TIMEZONE', '-05:00'),
            'cacheMetadata' => filter_var(env('DB_CACHE_METADATA', true), FILTER_VALIDATE_BOOLEAN),
            'quoteIdentifiers' => false,
            'log' => filter_var(env('DB_LOG', false), FILTER_VALIDATE_BOOLEAN),
            'port' => (int)env('DB_PORT', 3306),
        ],
        'test' => [
            'className' => 'Cake\Database\Connection',
            'driver' => 'Cake\Database\Driver\Mysql',
            'persistent' => false,
            'host' => env('TEST_DB_HOST', env('DB_HOST', '127.0.0.1')),
            'username' => env('TEST_DB_USERNAME', env('DB_USERNAME', 'root')),
            'password' => env('TEST_DB_PASSWORD', env('DB_PASSWORD', '')),
            'database' => env('TEST_DB_DATABASE', 'simcen_test'),
            'encoding' => env('TEST_DB_ENCODING', 'utf8mb4'),
            'timezone' => env('TEST_DB_TIMEZONE', '-05:00'),
            'cacheMetadata' => true,
            'quoteIdentifiers' => false,
            'log' => false,
            'port' => (int)env('TEST_DB_PORT', env('DB_PORT', 3306)),
        ],
    ],
];
