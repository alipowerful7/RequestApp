<?php

namespace App\Services;

use App\Enums\CircuitBreaker;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class CustomPool
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected WebsiteService $websiteService, protected array $websiteConfig)
    {
    }


    public function circuitBreaker(Collection $websites): array
    {
        $websiteConfig = $this->websiteConfig;
        return Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($websites, $websiteConfig) {
                foreach ($websites as $website) {
                    $url = $website->url;
                    $circuitBreakerStatus = $website->circuit_breaker_status;
                    if ($circuitBreakerStatus == CircuitBreaker::Close->value) {
                        $pool->get($url)->then(function ($response) use ($url, $website, $websiteConfig) {
                            if (!$response->successful()) {
                                $this->websiteService->updateFailureCount($website->id, $website->failure_count += 1);
                                if ($website->failure_count >= $websiteConfig['failureCount']) {
                                    $this->websiteService->updateCircuitBreakerStatus($website->id, CircuitBreaker::Open);
                                    $this->websiteService->updateCircuitBreakerOpenTime($website->id, time());
                                    $this->websiteService->updateFailureCount($website->id, 0);
                                }
                            }
                        });
                    } else if ($circuitBreakerStatus == CircuitBreaker::Open->value) {
                        if ((time() - $website->circuit_breaker_open_time) >= $websiteConfig['waitTimeForGoInHalfOpenSecond']) {
                            $this->websiteService->updateCircuitBreakerStatus($website->id, CircuitBreaker::HalfOpen);
                            $this->websiteService->updateCircuitBreakerOpenTime($website->id, null);
                        }
                    } else if ($circuitBreakerStatus == CircuitBreaker::HalfOpen->value) {
                        $pool->get($url)->then(function ($response) use ($url, $website, $websiteConfig) {
                            $this->websiteService->updateFailureCount($website->id, 0);
                            if ($response->successful()) {
                                $this->websiteService->updateCircuitBreakerStatus($website->id, CircuitBreaker::Close);
                                $this->websiteService->updateCircuitBreakerOpenTime($website->id, null);
                            } else {
                                $this->websiteService->updateCircuitBreakerStatus($website->id, CircuitBreaker::Open);
                                $this->websiteService->updateCircuitBreakerOpenTime($website->id, time());
                            }
                        });
                    }
                }
            });
    }
}
