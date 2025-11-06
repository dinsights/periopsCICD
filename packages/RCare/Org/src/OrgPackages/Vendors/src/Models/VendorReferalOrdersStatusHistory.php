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
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;

class VendorReferalOrdersStatusHistory  extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='ren_core.vendor_referal_orders_status_history';

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
    protected $population_include = [
        "id"
    ];
    
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $fillable = [
        'id',
        'order_id',
        'patient_id',
        'physician_id',
        'vendor_id',
        'order_status',
        'vendor_notes',
        'created_by',
        'updated_by',
    ];

    // Relationships (optional – you can extend later)
    public function patient()
    {
        return $this->belongsTo(Patients::class, 'patient_id','pid');
    }    

     public function vendorTypeName()
    {
        return $this->belongsTo(VendorTypes::class,'type');
    }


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
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
}