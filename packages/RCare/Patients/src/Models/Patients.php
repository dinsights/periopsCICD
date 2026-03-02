<?php

namespace RCare\Patients\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Support\Facades\DB;
class Patients extends Model
{
use DashboardFetchable, ModelMapper, DatesTimezoneConversion;

    protected $table ='patients.patient_new'; 
  
        /**
     * The attributes that are mass assignable.
     * 
     * @var array
     */
    protected $population_include = [
        "id"
    ]; 
    
    protected $casts = [
        'enroll_question_answer' => 'array',
    ];
  
  protected $dates = [ 
        'created_at',
        'updated_at',  
        // 'to_date'
    ];
	protected $primaryKey = 'id';
	
	/*public $keyType = 'string'; 
	
	protected $casts = [
        'id' => 'string',
    ];
	*/
   

    protected $fillable = [
       'pid',
       'fname',
       'mname',
       'lname',
       'email',
       'mob',  
       'address',
       'country_code',
       'status',
       'city',
       'dob', 
       'gender',
       'state',
       'zipcode',
       'created_by',
       'updated_by', 
       'surgery_date',
       'practice_id',
       'provider_id',
       'enrollment_consent',
       'token',
       'token_expires_at',
       'enrollment_consentlink_created_at',
       'diabetes',
       'blood_presure',
       'smoke',
       'any_medications',
       'text_consent',  
       'suffix',
       'mrn',
       'enroll_question_answer'
    ];

	
	//  public function populationRelations()
 //    {
 //        return [
	// 			"patientServices",	
	// 			"patientInsurance"			
	// 		];
	// }
	
	/**
     * Generate some fillable attributes for the model
     */

    // public static function latest($patientId)
    // {
    //     return self::where('id', $patientId)->orderBy('created_at', 'desc')->first();
    // }

    public function generateFillables()
    {
	   	return $this->fillable;
 	}	 

    public function users(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','created_by'); 
    }
    
    public function practices(){
        return $this->belongsTo('RCare\Org\OrgPackages\Practices\src\Models\Practices','practice_id');
    }

    public function providers(){
        return $this->belongsTo('RCare\Org\OrgPackages\Providers\src\Models\Providers','provider_id');
        // return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','provider_id');
    }

    public function providers1(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','provider_id');      
    }

    public function medication()
    {       
        return $this->belongsTo('RCare\Patients\Models\PatientMedication', 'pid' , 'patient_id');
    }
    
    // public function tasks() {
    //     return $this->belongsTo('RCare\Patients\src\Models\PatientTimeRecords', 'id')->withDefault(['id'=>'none']);
    // }
    
    // public function patientDoTo()
    // {
    //     return $this->hasMany('ToDoList');
    // }
	
	//   public function patientServices()
    // {
    //     return $this->hasMany('RCare\Patients\Models\PatientServices', 'patient_id')->whereIn('status',['0','1']);
    // }

    // public function patient_services()
    // {
    //     return $this->belongsTo('RCare\Patients\Models\PatientServices', 'patient_id');
    // }

    // public function patientTimeRecords()
    // {
    //     return $this->hasMany('RCare\Patients\Models\PatientTimeRecords', 'patient_id');
    // }
	
	// public function patientInsurance()
 //    {
 //        return $this->hasMany('RCare\Patients\Models\PatientInsurance', 'patient_id');
 //    }

    public static function getpatient($patientId)
    {
      return self::where('pid',$patientId)->where('status',1)->first();
    }

    public static function find($id){
        return self::where('pid',$id)->where('status',1)->first();
    }

// 	public static function patientDetails($patientId)
//   {
//     $patient_id=sanitizeVariable($patientId);
// 		return self::where('id', $patient_id)->orderBy('created_at', 'desc')->first();
//   }
    
    // public static function Allpatients()
    // {
    //     $patients = Patients::all(); 
    //     return $patients;
    // }

    public static function assignpatients($loginid)
    {
        $login_user =sanitizeVariable($loginid);
        // dd($login_user);
        $patients = \DB::table('patients.patient_new as p') 
        ->join('ren_core.providers as pr','pr.physician_id','=','p.provider_id')
        ->where('p.provider_id',$login_user) 
        ->where('p.status',1)
        ->select('p.pid', 'p.fname', 'p.lname','p.mname','p.id')
        ->distinct('p.pid')
        ->get();
        return $patients;
    } 

    // public static function Allpatientswithnewdob()
    // {
    //     // $patients = Patients::all(); 
    //     $a= DB::table('patients.patient')       
    //     // ->distinct('start_date')
    //     ->get(); 
      
    //    foreach($a as $key=>$value)
    //    {
    //        $value->dob = date('m-d-Y',strtotime($value->dob)); 
    //    }  
        
    //    return $a; 
    // }

    // public static function PatientsEnroledInRPM()
    // {
    //   $patientsinrpm = DB::table('patients.patient as p')->join('patients.patient_services', 'patients.patient_services.patient_id', '=', 'p.id')->where('patients.patient_services.module_id',2)->where('p.status',1)->orderBy('p.fname', 'asc')->select('p.id','p.fname','p.lname','p.mname')->get();
   
    //     return $patientsinrpm; 
    // }

    // public static function RpmPatients()
    // {
    // //  $p = self::with('patient_services')->where('patient_services.module_id',2)->get();
    // //  dd($p);
    // $p = [];
        

    //     $patients = \DB::table('patients.patient as p')
    //     ->join('patients.patient_services as ps','p.id','=','ps.patient_id')
    //     ->join('patients.patient_providers as pp','p.id','=','pp.patient_id')
    //     ->where('ps.module_id',2)
    //     ->where('pp.practice_id',$practice)
    //     ->select('p.id', 'p.fname', 'p.lname','p.mname', 'p.dob', 'p.mob')
    //     ->distinct('p.id')->get();
      
    //     return $p; 
        
    // }
 
    // public static function worklistpatient()
    // {
    //     // $patients1 = \DB::table('patients.patient as p')
    //     //              ->join('patients.patient_services as ps','ps.patient_id','=','p.id')
    //     //              ->where('ps.module_id',3)
    //     //              ->get();

    //     // return $patients1; 
    //     return self::with('patient_services')->where('patient_services.module_id',3)->get(); 
    // }

     
	

}