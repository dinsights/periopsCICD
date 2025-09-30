<?php

namespace RCare\Patients\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Support\Facades\DB;
class PatientVendorServices extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='patients.patient_vendor_services';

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
        'patient_id',
        'fname',
        'mname',
        'lname',
        // 'email',
        'mob',  
        'address',
        'country_code',
        'city',
        'dob', 
        'gender',
        'state',
        'zipcode',
        'physician_notes',
        // 'status',
        'vendor_service_id',
        'vendor_service_location_id',
        'devices',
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
}