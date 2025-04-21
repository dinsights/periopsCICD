<?php

namespace RCare\Org\OrgPackages\Medication\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use RCare\Patients\Models\PatientMedication;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;


class ClinicPhysicianSurgery extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    protected $table ='ren_core.clinic_physician_surgery';
 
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
    public $timestamps = true;
    
    protected $fillable = [
        'id',
        'clinic_id',
        'physician_id',
        'surgery_id',
        'created_by',
        'updated_by',
        'status',
    ];

    // public static function activeClinicPhysicianSurgery()
    // {
    //     return ClinicPhysicianSurgery::where("status", 1)->orderBy('name','asc')->distinct('name')->get();
    // }
	
    // public function users()
    // {
    //      return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    // }
    
    // public function  physician_surgeries() 
    // {
    //     return $this->belongsTo('RCare\Org\OrgPackages\Providers\src\Models\Providers', 'surgery_id');
    // }

    // public function provider()
    // {
    //     return $this->belongsTo(Provider::class, 'physician_id', 'physician_id');
    // }

    // public function medication() // Rename from surgery to medication
    // {
    //     return $this->belongsTo(Medication::class, 'surgery_id', 'id');
    // }

    public function clinic()
    {
        return $this->belongsTo(Practice::class, 'clinic_id');
    }

    /**
     * Relationship to the Physician (User) model.
     */
    public function physician()
    {
        return $this->belongsTo(Provider::class, 'physician_id');
    }

    /**
     * Relationship to the Surgery model.
     */
    public function surgery()
    {
        return $this->belongsTo(Medication::class, 'surgery_id');
    }
}