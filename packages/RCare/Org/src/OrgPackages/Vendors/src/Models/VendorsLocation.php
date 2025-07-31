<?php

namespace RCare\Org\OrgPackages\Vendors\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Medication\src\Models\Vendors;
use RCare\Org\OrgPackages\Users\src\Models\Users;

 
class VendorsLocation extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='ren_core.vendors_location';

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
        // 'f_name',
        // 'l_name',
        // 'm_name',
        // 'password',
        'vendor_id',
        'type',
        'tax_id',
        'npi_number',
        'hippa_compliment',
        'vendor_location_id',
        'address',
        'country_code',
        'mob',
        'fax_number',
        'email',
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
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }

    public function vendor_location_name()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','vendor_location_id');
    }
    public function vendor_services()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\VendorServices','id');
    }
   
    

    public static function vendor_type_name_list($vendor_type_id)
    {
        $type = sanitizeVariable($vendor_type_id);
        return self::where('type', $type)->get();
    }
}