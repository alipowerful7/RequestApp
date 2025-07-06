<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $table = 'websites';
    protected $fillable = [
        'name',
        'url',
        'average_response_time',
        'is_active',
        'created_at',
        'updated_at',
    ];
}
