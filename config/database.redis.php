<?php

use Fleetbase\Support\RedisConfiguration;
use Illuminate\Support\Str;

return [
    'client' => env('REDIS_CLIENT', 'phpredis'),

    'options' => [
        'cluster' => env('REDIS_CLUSTER', 'redis'),
        'prefix'  => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'fleetbase'), '_') . '_database_'),
    ],
] + RedisConfiguration::connections([
    'url'      => env('CACHE_URL'),
    'host'     => env('REDIS_HOST', '127.0.0.1'),
    'password' => env('REDIS_PASSWORD'),
    'port'     => env('REDIS_PORT', 6379),
    'database' => env('REDIS_DATABASE', '0'),
]);
