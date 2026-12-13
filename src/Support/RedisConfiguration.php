<?php

namespace Fleetbase\Support;

use Illuminate\Support\ConfigurationUrlParser;
use InvalidArgumentException;

final class RedisConfiguration
{
    public static function connections(array $settings): array
    {
        // Resolve URL precedence before validating the effective database.
        $connection = (new ConfigurationUrlParser())->parseConfiguration($settings);
        if (isset($connection['driver'])) {
            $connection['scheme'] = $connection['driver'];
            unset($connection['driver']);
        }

        $index = $connection['database'] ?? null;
        if ((!is_int($index) && !is_string($index)) || !preg_match('/^[0-9]+$/D', (string) $index)
            || (string) (int) $index !== (ltrim((string) $index, '0') ?: '0')) {
            throw new InvalidArgumentException('Redis database must be a non-negative integer.');
        }

        // PhpRedis cast all the old suffixed names to the same numeric index.
        // Keep existing keys and queues accessible without changing prefixes.
        $connection['database'] = (int) $index;

        return array_fill_keys(['default', 'sql', 'cache', 'geocode-cache'], $connection);
    }
}
