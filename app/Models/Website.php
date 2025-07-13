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
        'created_at',
        'updated_at',
    ];
}
