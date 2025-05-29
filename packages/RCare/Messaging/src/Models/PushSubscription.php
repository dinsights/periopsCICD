<?php

namespace RCare\Messaging\Models;

use Illuminate\Database\Eloquent\Model;

class PushSubscription extends Model
{
    protected $table = 'ren_core.push_subscriptions';
    
    protected $fillable = [
        'subscribable_type',
        'subscribable_id',
        'endpoint',
        'public_key',
        'auth_token',
        'content_encoding'
    ];

    public function subscribable()
    {
        return $this->morphTo();
    }
} 