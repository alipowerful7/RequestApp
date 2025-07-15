<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;

class CircuitBreaker
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }


    public function pool(callable $callback): array
    {
        $websiteConfig = config('websiteConfig');
        return Http::timeout($websiteConfig['maximumResponseTimeSeconds'] ?? 5)
            ->pool(function (Pool $pool) use ($callback) {
                return $callback($pool);
            });
    }
}
