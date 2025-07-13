<?php

namespace App\Enums;

enum CircuitBreaker: int
{
    case Open = 1;
    case Close = 2;
    case HalfOpen = 3;
}
