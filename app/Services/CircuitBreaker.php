<?php

namespace App\Services;

use Closure;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use ReflectionFunction;

class CircuitBreaker
{
    public const circuitBreakerStatus = "CircuitBreaker";
    public const failureCount = 'FailureCount';
    public const circuitBreakerTime = 'CircuitBreakerTime';
    public const successCount = 'SuccessCount';

    public function pool(callable $callable): array
    {
        $websiteConfig = config('websiteConfig');
        $promise = [];


        Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($callable, $websiteConfig, &$promise) {
                foreach ($callable($pool) as $item) {
                    $url = $this->getUrl($item);
                    $circuitBreaker = Cache::get($url . ':' . self::circuitBreakerStatus);
                    dump([
                        'Url' => $url,
                        'CircuitBreaker' => $circuitBreaker,
                        'FailureCount' => Cache::get($url . ':' . self::failureCount),
                        'SuccessCount' => Cache::get($url . ':' . self::successCount),
                        'CircuitBreakerTime' => Cache::get($url . ':' . self::circuitBreakerTime)
                    ]);


                    if (
                        $circuitBreaker === null ||
                        $circuitBreaker === \App\Enums\CircuitBreaker::Close->value
                    ) {
                        $item->then(function ($response) use ($url, $websiteConfig, &$promise) {
                            if ($response->successful() === false) {
                                $failureCount = Cache::get($url . ':' . self::failureCount);
                                if ($failureCount != null) {
                                    Cache::put($url . ':' . self::failureCount,
                                        $failureCount + 1,
                                        $websiteConfig['timeToRememberFailureSeconds']);
                                    if (Cache::get($url . ':' . self::failureCount) >=
                                        $websiteConfig['failureCount']) {
                                        Cache::put($url . ':' . self::circuitBreakerStatus,
                                            \App\Enums\CircuitBreaker::Open->value);
                                        Cache::put($url . ':' . self::circuitBreakerTime, time());
                                        Cache::forget($url . ':' . self::failureCount);
                                    }
                                } else {
                                    Cache::put($url . ':' . self::failureCount,
                                        1,
                                        $websiteConfig['timeToRememberFailureSeconds']);
                                }
                            } else {
                                $promise[] = $response;
                            }
                        });
                    } elseif ($circuitBreaker === \App\Enums\CircuitBreaker::Open->value &&
                        (time() - Cache::get($url . ':' . self::circuitBreakerTime)) >=
                        $websiteConfig['waitTimeForGoInHalfOpenSecond']) {
                        Cache::put($url . ':' . self::circuitBreakerStatus,
                            \App\Enums\CircuitBreaker::HalfOpen->value);
                        Cache::forget($url . ':' . self::circuitBreakerTime);
                    } elseif ($circuitBreaker === \App\Enums\CircuitBreaker::HalfOpen->value) {
                        $item->then(function ($response) use ($url, &$websiteConfig) {
                            if ($response->successful()) {
                                $successCount = Cache::get($url . ':' . self::successCount);
                                if ($successCount !== null) {
                                    Cache::put($url . ':' . self::successCount,
                                        $successCount + 1,
                                        $websiteConfig['timeToRememberSuccessSeconds']);
                                    if (Cache::get($url . ':' . self::successCount) >=
                                        $websiteConfig['successCount']) {
                                        Cache::put($url . ':' . self::circuitBreakerStatus,
                                            \App\Enums\CircuitBreaker::Close->value);
                                        Cache::forget($url . ':' . self::successCount);
                                    }
                                } else {
                                    Cache::put($url . ':' . self::successCount,
                                        1,
                                        $websiteConfig['timeToRememberSuccessSeconds']);
                                }
                            } else {
                                Cache::put($url . ':' . self::circuitBreakerStatus,
                                    \App\Enums\CircuitBreaker::Open->value);
                                Cache::put($url . ':' . self::circuitBreakerTime, time());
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
