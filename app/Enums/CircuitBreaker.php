<?php

namespace App\Enums;

enum CircuitBreaker: int
{
    case Open = 1;
    case Close = 2;
    case HalfOpen = 3;


    public static function toArray(): array
    {
        return array_column(CircuitBreaker::cases(), 'value');
    }
}
