<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array pool(callable $callable)
 */
class CircuitBreaker extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'circuitBreaker';
    }
}
