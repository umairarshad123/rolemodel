<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    protected $guarded = [];

    protected $casts = [
        'params' => 'array',
        'attribution' => 'array',
        'meta_payload' => 'array',
        'value' => 'float',
        'meta_sent_at' => 'datetime',
        'occurred_at' => 'datetime',
    ];
}
