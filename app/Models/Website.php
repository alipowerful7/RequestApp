<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $table = 'websites';
    protected $fillable = [
        'name',
        'url',
        'circuit_breaker_status',
        'circuit_breaker_open_time',
        'failure_count',
        'created_at',
        'updated_at',
    ];
}
