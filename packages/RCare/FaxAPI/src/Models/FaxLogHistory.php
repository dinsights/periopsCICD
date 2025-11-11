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
        'vendor_note',         // ✅ new
        'note_to_physician',   // ✅ new
        'upload_file',         // ✅ new
        'vendor_note_status',  // ✅ new
    ];
    public function vendors()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\Vendors', 'vendor_id');
    }
    public function Physician()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users', 'physician_id');
    }
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','vendor_id');
    }
}
 