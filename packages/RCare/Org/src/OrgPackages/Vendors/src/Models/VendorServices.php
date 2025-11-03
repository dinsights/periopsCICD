<?php

namespace RCare\Org\OrgPackages\Vendors\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Users\src\Models\Users;


class VendorServices extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='ren_core.vendors_services';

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
        'vendor_type_id',
        // 'service_id',
        'cpd_code',
        'device',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    public static function self($id)
    {   $id = sanitizeVariable($id);
        return self::where('id', $id)->orderBy('created_at', 'desc')->first();
    }
    public function vendors()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\Vendors', 'vendor_id');
    }
    public static function activeVendor(){
        return self::where("status", 1)->orderBy('id','asc')->get();
    }    
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
}