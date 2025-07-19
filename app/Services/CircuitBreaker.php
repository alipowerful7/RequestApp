<?php

namespace App\Services;

use Closure;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use ReflectionFunction;

class CircuitBreaker
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }


    public function pool(callable $callable): array
    {
        $websiteConfig = config('websiteConfig');
        $promise = [];


        Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($callable, $websiteConfig, &$promise) {
                foreach ($callable($pool) as $item) {
                    $url = $this->getUrl($item);
                    $circuitBreaker = Cache::get("$url:CircuitBreaker");
                    dump([
                        'url' => $url,
                        'circuitBreaker' => $circuitBreaker,
                        'FailureCount' => Cache::get("$url:FailureCount"),
                        'CircuitBreakerTime' => Cache::get("$url:CircuitBreakerTime")
                    ]);


                    if (
                        $circuitBreaker === null ||
                        $circuitBreaker === \App\Enums\CircuitBreaker::Close->value
                    ) {
                        $item->then(function ($response) use ($url, $websiteConfig, &$promise) {
                            if (!$response->successful()) {
                                $failureCount = Cache::get("$url:FailureCount");
                                if ($failureCount != null) {
                                    Cache::put("$url:FailureCount",
                                        $failureCount + 1,
                                        $websiteConfig['timeToRememberFailureSeconds']);
                                    if (Cache::get("$url:FailureCount") >= $websiteConfig['failureCount']) {
                                        Cache::put("$url:CircuitBreaker",
                                            \App\Enums\CircuitBreaker::Open->value);
                                        Cache::put("$url:CircuitBreakerTime", time());
                                        Cache::forget("$url:FailureCount");
                                    }
                                } else {
                                    Cache::put("$url:FailureCount",
                                        1,
                                        $websiteConfig['timeToRememberFailureSeconds']);
                                }
                            } else {
                                $promise[] = $response;
                            }
                        });
                    } elseif ($circuitBreaker === \App\Enums\CircuitBreaker::Open->value) {
                        if (time() - Cache::get("$url:CircuitBreakerTime") >=
                            $websiteConfig['waitTimeForGoInHalfOpenSecond']) {
                            Cache::put("$url:CircuitBreaker", \App\Enums\CircuitBreaker::HalfOpen->value);
                            Cache::forget("$url:CircuitBreakerTime");
                        }
                    } elseif ($circuitBreaker === \App\Enums\CircuitBreaker::HalfOpen->value) {
                        $item->then(function ($response) use ($url, &$websiteConfig) {
                            if ($response->successful()) {
                                Cache::put("$url:CircuitBreaker", \App\Enums\CircuitBreaker::Close->value);
                            } else {
                                Cache::put("$url:CircuitBreaker", \App\Enums\CircuitBreaker::Open->value);
                                Cache::put("$url:CircuitBreakerTime", time());
                            }
                        });
                    }
                }
            });
        return $promise;
    }


    private function getUrl($item): string
    {
        $closureMethod = Closure::bind(function ($hp) {
            return $hp->cancelFn[0]->handlers[0][0]->cancelFn[0]->handlers[0][1];
        }, null, get_class($item));
        $byClosure = $closureMethod($item);
        $reflection = new ReflectionFunction($byClosure);
        $staticVars = $reflection->getStaticVariables();

        return $staticVars['url'];
    }
}
