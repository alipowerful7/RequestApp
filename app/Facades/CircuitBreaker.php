<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static pool($websites)
 */
class CircuitBreaker extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'circuitBreaker';
    }
}
