<?php 
namespace RCare\Org\OrgPackages\Vendors\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Patients\Models\Patients; 
use RCare\FaxAPI\Models\VendorReferalOrder;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;

class PhysicianResponse extends Model
{  
    
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
 

    protected $table ='ren_core.physician_responses';

    protected $fillable = [
        'order_id',
        'patient_id',
        'physician_id',
        'note',
        'file_path',
        'description',
        'created_by',
    ];

    public function order()
    {
        return $this->belongsTo(VendorReferalOrder::class, 'order_id');
    }
}
