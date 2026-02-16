<?php
namespace RCare\Patients\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Support\Facades\DB;
 
class PatientSurgeryReminder extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion;
    // DatesTimezoneConversion;

    protected $table ='patients.patient_surgery_reminders';

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
    public $timestamps = true;

    protected $population_include = [
        "id"
    ];
    
    protected $dates = [
        'created_at',
        'updated_at'
    ];
    protected $fillable = [
        'patient_id',
        'surgery_id',
        'arrival_time',
        'arrival_location',
        'npo_hours',
        'sent_by',
        'sent_at',
    ];

    protected $casts = [
        'arrival_time' => 'datetime:H:i',
        'sent_at'      => 'datetime',
    ];


    public static function self($id)
    {   $id = sanitizeVariable($id);
        return self::where('id', $id)->orderBy('created_at', 'desc')->first();
    }

    public function patientSurgery()
    {
        return $this->belongsTo('RCare\Patients\Models\PatientSurgery', 'patient_id');
    }
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','sent_by');
    }
}