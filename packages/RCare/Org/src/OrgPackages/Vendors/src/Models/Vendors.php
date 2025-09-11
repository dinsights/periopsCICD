<?php

namespace RCare\Org\OrgPackages\Vendors\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;

class Vendors extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='ren_core.vendors';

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
    'vendor_name',
    'type',
    'tax_id',
    'npi_number',
    'hippa_compliment',
    'address_1',
    'address_2',
    'city',
    'state',
    'zipcode',
    'approved_vendor',
    'fax_number',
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

    public function vendorTypeName()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes','type');
    }

    public static function activeVendor(){
        return self::where("status", 1)->orderBy('id','asc')->get();
    }    
    public function users()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
}