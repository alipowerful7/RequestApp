<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
        return Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($callback) {
                $requests = $callback($pool);
                foreach ($requests as $request) {
                    $request->then(function ($response) {
                        if ($response->successful()) {
                            Log::info('success');
                        } else {
                            Log::info('fail');
                        }
                    });
                }

                return $requests;
            });
    }
}
