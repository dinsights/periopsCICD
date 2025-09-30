<?php

namespace RCare\FaxAPI\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
// use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use RCare\System\Traits\DatesTimezoneConversion;

class WebhookEventRecevied extends Model
{
    // Table with schema prefix
    protected $table = 'ren_core.webhook_event_recevied';

    // Primary key is not integer and not auto-incrementing
    protected $primaryKey = 'hook_id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Disable timestamps (no created_at, updated_at columns)
    public $timestamps = false;

    // Mass assignable fields
    protected $fillable = [
        'hook_id',
        'event',
        'event_time',
        'target',
        'fax_id',
        'uid',
        'pages',
        'from_number',
        'to_number',
        'start_time',
        'file_id',
        'file_name',
        'status',
        'cost',
        'raw_payload',
        'received_at',
    ];

    // Cast 'raw_payload' to array automatically
    protected $casts = [
        'raw_payload' => 'array',
        'event_time' => 'datetime',
        'start_time' => 'datetime',
        'received_at' => 'datetime',
        'cost' => 'decimal:2',
    ];
}