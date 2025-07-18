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

        return Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($callable) {
                foreach ($callable($pool) as $item) {
                    $url = $this->getUrl($item);
                }
            });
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
