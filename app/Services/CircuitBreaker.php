<?php

namespace App\Services;

use Closure;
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


    public function pool(callable $callable): array
    {
        $websiteConfig = config('websiteConfig');

        return Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($callable) {
                foreach ($callable($pool) as $item) {
//                    dd($item);
                    $closureMethod = Closure::bind(function ($hp) {
                        return $hp->cancelFn[0]->handlers[0][0]->cancelFn[0]->handlers[0][1];
                    }, null, get_class($item));
                    $byClosure = $closureMethod($item);
                    dd($byClosure);

                    $item->then(function ($response) {
                        dd($response);
                    });
                }
            });
    }
}
