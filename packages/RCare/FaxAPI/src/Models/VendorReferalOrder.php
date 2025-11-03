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

class VendorReferalOrder extends Model
{
    protected $table = 'ren_core.vendor_referal_orders';

    protected $fillable = [
        'order_id',
        'vendor_id',
        'physician_id',
        'patient_referral_id',
        'fax_from',
        'fax_to',
        'status',
        'log',
        'order_type',
        'order_status',
    ];

    public $incrementing = true; // keep this if using auto-incrementing ID
    protected $keyType = 'int'; // or 'string' if UUID is the primary key
}
  