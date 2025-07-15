<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array pool(callable $callback)
 */
class CircuitBreaker extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'circuitBreaker';
    }
}
