<?php

use Fleetbase\Support\RedisConfiguration;

test('redis connections use the effective numeric index', function ($url, $database, $expected) {
    $connections = RedisConfiguration::connections(['url' => $url, 'database' => $database, 'host' => 'localhost']);

    foreach (['default', 'cache', 'sql', 'geocode-cache'] as $name) {
        expect($connections[$name]['database'])->toBe($expected);
    }
    if ($url) {
        expect($connections['default']['host'])->toBe('cache.test')
            ->and($connections['default']['port'])->toBe(6380);
    }
})->with([
    'explicit'         => ['', '3', 3],
    'zero'             => ['', '0', 0],
    'URL override'     => ['redis://cache.test:6380/5', '3', 5],
    'URL zero'         => ['redis://cache.test:6380/0', '3', 0],
    'URL without path' => ['tcp://cache.test:6380', '3', 3],
    'URL query'        => ['redis://cache.test:6380/1?database=2', '3', 2],
]);

test('redis rejects invalid database indexes before connecting', function ($url) {
    expect(fn () => RedisConfiguration::connections(['url' => $url, 'database' => 0]))
        ->toThrow(InvalidArgumentException::class, 'Redis database must be a non-negative integer.');
})->with(['redis://cache.test/0_cache', 'redis://cache.test/-1', 'redis://cache.test/?database=abc']);
