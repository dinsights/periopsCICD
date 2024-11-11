<?php

namespace RCare\Patients\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
 // use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion; 
use Illuminate\Support\Facades\DB;

class PatientSurgeryHistory extends Model
{
    //
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
     protected $table ='patients.patient_surgery_history';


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
        'updated_at',
    ];
        protected $fillable = [
        'id', 
        'patient_id', 
        'changes', 
        'record_date',
        'action', 
        'created_by',  
        'updated_by',
    ]; 

    public static function latest($patientId)
    {
        $patient_id=sanitizeVariable($patientId);
        return self::where('patient_id', $patient_id)->orderBy('created_at', 'desc')->first();
    }

    public function surgeryName(){
        return $this->belongsTo('RCare\Org\OrgPackages\Medication\src\Models\Medication','surgery_id');
    }
    
    public function users(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','created_by'); 
    }
    
}
