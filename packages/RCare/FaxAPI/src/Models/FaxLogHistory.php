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

class FaxLogHistory extends Model
{
    protected $table = 'ren_core.fax_log_history';

    protected $fillable = [
        'vendor_id',
        'physician_id',
        'fax_id', 
        'status',
        'log',
         'patient_referral_id',  // ✅ newly added
        'fax_from',             // ✅ newly added
        'fax_to',
        'order_id',
        'order_type',
        'order_status',
    ];
}
 