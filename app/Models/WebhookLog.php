<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    protected $fillable = [
        'token',
        'source',
        'event_type',
        'payload',
        'status'
    ];
    protected $casts = [
        'payload' => 'array',
    ];
}
