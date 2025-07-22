<?php

namespace RCare\Org\OrgPackages\Vendors\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorsMaster;
use RCare\Org\OrgPackages\Users\src\Models\Users;


class Services extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='ren_core.services';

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
        'service_name',
        'cpd_code',
        'device',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    // protected $casts = [
    //     'devices' => 'array',
    // ];

    public static function self($id)
    {   $id = sanitizeVariable($id);
        return self::where('id', $id)->orderBy('created_at', 'desc')->first();
    }

    public static function activeServices(){
        return self::where("status", 1)->orderBy('id','asc')->get();
        
    }

    public static function activedevice(){
        return self::where("status", 1)->orderBy('id','asc')->get();
    }

    public function  vendor()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\VendorMaster', 'vendor_id');
    }
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
}