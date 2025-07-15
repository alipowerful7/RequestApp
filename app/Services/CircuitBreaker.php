<?php

namespace App\Services;

class CircuitBreaker
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }


    public function pool($websites): array
    {
        dd($websites);
        $websiteConfig = config('websiteConfig');
    }
}
