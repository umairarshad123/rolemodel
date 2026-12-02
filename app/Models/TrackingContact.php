<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingContact extends Model
{
    protected $guarded = [];

    protected $casts = [
        'consent' => 'boolean',
        'context' => 'array',
        'attribution' => 'array',
    ];
}
