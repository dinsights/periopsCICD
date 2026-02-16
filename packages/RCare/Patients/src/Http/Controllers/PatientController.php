<?php

namespace RCare\Patients\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//use RCare\Rpm\Models\Devices;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use RCare\Ccm\Models\QuestionnaireTemplatesUsageHistory;
//use RCare\Ccm\Models\CallWrap;
use RCare\Org\OrgPackages\StageCodes\src\Models\StageCode;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;
use RCare\Org\OrgPackages\Practices\src\Models\Practices;


use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use RCare\Org\OrgPackages\Vendors\src\Models\Services;
use Illuminate\Support\Facades\Storage;
use RCare\Patients\Models\PatientUploadFile;
use RCare\Org\OrgPackages\Configuration\src\Models\Configurations;
use RCare\System\Http\Controllers\CommonFunctionController;
use RCare\Patients\Models\Patients; 
use RCare\Patients\Models\PatientMedication;
use RCare\Patients\Models\PatientSurgery;
use RCare\Patients\Models\PatientSurgeryHistory;
use RCare\Patients\Models\PatientSurgeryReminder;
use RCare\Patients\Models\PatientQuestionnaire;
use RCare\Patients\Models\PatientVendorServices;
use RCare\Patients\Http\Requests\PatientAddRequest;
use RCare\Patients\Http\Requests\PatientSurgeryAddRequest;
use RCare\Patients\Http\Requests\PatientUpdateRequest;
use RCare\Patients\Http\Requests\PatientUpdateVendorRequest;
use RCare\Patients\Http\Requests\PatientVendorsLocationAddRequest;
use Session;
use Hash;
use Validator, Redirect, Response;
use DataTables;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use File, DB;
use URL;
use Mail;
use App\Mail\MailPHP;

use Illuminate\Support\Facades\Cache;

use Twilio\Rest\Client;
use Twilio\Jwt\ClientToken;
use Twilio\Exceptions\TwilioException;
use Twilio\TwiML\MessagingResponse;

use Illuminate\Support\Str;
use Inertia\Inertia;

//for token encrypt
use Illuminate\Support\Facades\Crypt;

class PatientController extends Controller
{
 
    public function fetchQuestions($id){
        $module_id    = getPageModuleName();
        $submodule_id = getPageSubModuleName();
        return Inertia::render('Patients/PatientQuestion', [
            'patientId' => $id,
            'moduleId' => $module_id,
            'componentId' => $submodule_id,
        ]);
    }

    public function fetchTreeQuestions($id){
        $module_id    = getPageModuleName();
        $submodule_id = 0;
        return Inertia::render('Patients/PatientGeneralQuestion', [
            'patientId' => $id,
            'moduleId' => $module_id,
            'componentId' => $submodule_id,
        ]);
    }
    public function fetchingvendorpatient(Request $request){
        $patient_id   = sanitizeVariable($request->route('id'));
        $patient = Patients::where('pid',$patient_id)->get(); 
        $selectedVendorId = sanitizeVariable($request->route ('selectedVendorId'));
        $type = sanitizeVariable($request->route('serviceId')); // from selected tab
        $locations= DB::table('ren_core.vendors_location as vl')
                ->join('ren_core.vendors_services as vs', 'vl.vendor_id', '=', 'vs.vendor_id')
                ->where('vl.status',1)
                // ->where('vl.vendor_id',$selectedVendorId)
                ->where('vs.service_id',$type)
                ->get();
            $selected_Device = isset($locations[0]->device)? $locations[0]->device :'';
            // dd($selected_Device);
            $allServiceDevices = Services::where('id',$type)->pluck('device')->toArray();
            // dd($allServiceDevices);
            // Flatten all devices into a single array
            $allDevices = [];
            foreach ($allServiceDevices as $json) {
                $decoded = json_decode($json, true); 
                if (is_array($decoded)) {
                    $allDevices = array_merge($allDevices, $decoded);
                }
            }
            $allDevices = array_unique($allDevices); // optional: remove duplicates
        return view('Patients::patient.vendor-patient-details', compact('patient','locations','allDevices','selected_Device'));
    }

    public function fetching(Request $request){
        $patient_id   = sanitizeVariable($request->route('id'));
        $patient = Patients::with('practices','providers1')->where('pid',$patient_id)->get(); 
        $patient_surgery =  DB::table('patients.patient_surgery as ps')
                ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
                ->where('ps.patient_id', $patient_id)
                ->whereDate('ps.surgery_date', '>', DB::raw('CURRENT_DATE'))
                ->where('ps.status', 1)
                ->select('ps.id','s.name','ps.surgery_date')
                ->orderBy('ps.surgery_date', 'asc')
                ->limit(1)
                ->first();

                // $update_query = Users::where('id',$phy_id)->orderBy('id', 'desc')->update($status);
        $providers_name = $patient[0]->providers1['f_name']. ' '.$patient[0]->providers1['l_name'];
        $medication = PatientMedication::where('patient_id',$patient[0]->pid)->get();
        //enroll question answer
        
        $questionnaire = QuestionnaireTemplate::where('content_title', 'Enrollment Questions')->value('question');
        $questionnaire = $questionnaire? json_decode($questionnaire, true):[];
        $responses = patients::where('pid', $patient_id)->value('enroll_question_answer');
        $responses = $responses ? json_decode($responses, true) : [];

        // dd($patient[0]->practices['name']);
        return view('Patients::patient.patient-details', compact('patient','medication','patient_surgery','providers_name','responses','questionnaire'));
    }
  
    public function getTemplateQuestion($patientId ,$moduleId, $componentId, $stageID, $stepId){
        $question = QuestionnaireTemplate::where('module_id',$moduleId)->where('component_id',$componentId)->where('status',1)->orderBy('sequence','asc')->get();
        $genQuestion = QuestionnaireTemplatesUsageHistory::where('patient_id', $patientId)->where('module_id', $moduleId)->where('contact_via', 'decisiontree')->where('step_id', 0)->where('stage_code', $stepId)->whereMonth('updated_at', date('m'))->whereYear('updated_at', date('Y'))->get();  
        $data['question'] = $question;
        $data['genQuestion'] = $genQuestion;
        return response()->json($data);
    }


    // public function sendTreeQuestions(Request $request){
    //     $patientId  = sanitizeVariable($request->route('id')); 
    //     $base_url = strtolower(URL::to('/')); 
    //     // dd($patientId);
    //     $patient_details = Patients::where('pid',$patientId)->where('status',1)->get(); 

    //     if($patient_details[0]->text_consent != 1){
    //         return response(['Message' =>'Patient has not given consent to send text message']);
    //     } else if($patient_details[0]->enrollment_consent != 1){
    //         return response(['Message' =>'Patient has not given consent to Enrollment']);
    //     }

    //     $patient_name =$patient_details[0]->fname.' '.$patient_details[0]->lname.' '.$patient_details[0]->suffix;
    //     $mob = $patient_details[0]->mob;
    //     $country_code = $patient_details[0]->country_code;
    //     $take_template_decision_tree =  DB::select("select p.fname , p.lname, p.suffix,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
    //                                     from ren_core.questionnaire_templates qt , patients.patient_new p , 
    //                                     (select * from patients.patient_surgery ps where ps.patient_id ='".$patientId."'
    //                                     and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
    //                                     where p.pid= '".$patientId."' and p.pid = pss.patient_id
    //                                     and p.enrollment_consent = 1 and text_consent= 1
    //                                     and pss.surgery_id = qt.surgery  limit 1");
    //     //dd($take_template_decision_tree);

    //     if(!empty($take_template_decision_tree)){
    //         $temp_id = $take_template_decision_tree[0]->question_id;
    //     }else{
    //         $temp_id = 0;
    //         return response(['Message' => 'Please add Template for this surgery.']);
    //     }
       
    //     $url = $base_url.'/questionnaire/'.$patientId.'/'.$temp_id; 
    //     // dd($url);
    //     if(($country_code=="" || $country_code==null) || ($mob=="" || $mob==null)){
    //         return response(['Message' =>"Please ask administrator to add the contact number with country code for Question Link."]);
    //     }else{
    //          $receiverNumber = $country_code.''.$mob;
    //          $text_message = "Hello ".$patient_name.", please complete the following form to share important medical information with us. This will help us better customize and enhance our services for you.\n\n" .$url;
    //          //"Please answer the following questions. Url - .'/patients/send-questions-render/'.$patientId.' from PeriOps.";
    //          $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0);
    //          return response(['Message' =>$msg]);
    //     }
    // }
    
//     public function sendTreeQuestions(Request $request){
//         $patientId  = sanitizeVariable($request->send_QuestionpatientPatient_id); 
//         $que_temp_id = sanitizeVariable($request->que_temp_id);
//         $base_url = strtolower(URL::to('/')); 
//         $patient_details = Patients::where('pid',$patientId)->where('status',1)->get(); 
//         $textInToken = bin2hex(random_bytes(32)); // Generate a secure token
//         $token = "patient_id=$patientId&template_id=$que_temp_id&token=$textInToken";
//         $encryptedToken = Crypt::encrypt($token); // Encrypt it before 
        
        
// // $token = "patient_id=123&template_id=456&token=abcdef";

// // $encodedToken = base64_encode($token);
// // echo "Encoded: $encodedToken\n";

// // $decodedToken = base64_decode($encodedToken);
// // echo "Decoded: $decodedToken\n";
// // dd($token);
        
//         if($patient_details[0]->text_consent != 1){
//             return response(['Message' =>'Patient has not given consent to send text message']);
//         } else if($patient_details[0]->enrollment_consent != 1){
//             return response(['Message' =>'Patient has not given consent to Enrollment']);
//         }

//         // save token in quesinnaire table
//         $data = [
//             'patient_id' => $patientId,
//             'template_id' => $que_temp_id,
//             'token' => $textInToken
//         ];
    
//         $save = PatientQuestionnaire::create($data);

//         if (!$save) {
//             return response()->json(['message' => 'Failed to save token in questionnaire'], 500);
//         }
    

//         $patient_name =$patient_details[0]->fname.' '.$patient_details[0]->lname.' '.$patient_details[0]->suffix;
//         $mob = $patient_details[0]->mob;
//         $country_code = $patient_details[0]->country_code;
//         // $take_template_decision_tree =  DB::select("select p.fname , p.lname, p.suffix,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
//         //                                 from ren_core.questionnaire_templates qt , patients.patient_new p , 
//         //                                 (select * from patients.patient_surgery ps where ps.patient_id ='".$patientId."'
//         //                                 and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
//         //                                 where p.pid= '".$patientId."' and p.pid = pss.patient_id
//         //                                 and p.enrollment_consent = 1 and text_consent= 1
//         //                                 and pss.surgery_id = qt.surgery  limit 1");
//         // //dd($take_template_decision_tree);

//         // if(!empty($take_template_decision_tree)){
//         //     $temp_id = $take_template_decision_tree[0]->question_id;
//         // }else{
//         //     $temp_id = 0;
//         //     return response(['Message' => 'Please add Template for this surgery.']);
//         // }
       
//         // $url = $base_url.'/questionnaire/'.$patientId.'/'.$temp_id; 

//          $url = $base_url.'/questionnaire/?token='.$encryptedToken; 
//         // $url = $base_url . '/questionnaire/' . $patientId . '/' . $que_temp_id . '?token=' . $encodedToken;
//         // dd($url);
//         if(($country_code=="" || $country_code==null) || ($mob=="" || $mob==null)){
//             return response(['Message' =>"Please ask administrator to add the contact number with country code for Question Link."]);
//         }else{
//              $receiverNumber = $country_code.''.$mob;
//              $text_message = "Hello ".$patient_name.", please complete the following form to share important medical information with us. This will help us better customize and enhance our services for you.\n\n" .$url;
//              //"Please answer the following questions. Url - .'/patients/send-questions-render/'.$patientId.' from PeriOps.";
//             //  $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0); //bez token and tempate_id pass
//             $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0 , $que_temp_id , $textInToken);
//              return response(['Message' =>$msg]);
//         }
//     }

    public function sendTreeQuestions(Request $request){
        $patientId  = sanitizeVariable($request->send_QuestionpatientPatient_id); 
        $que_temp_id = sanitizeVariable($request->que_temp_id);
        $base_url = strtolower(URL::to('/')); 
        $patient_details = Patients::where('pid',$patientId)->where('status',1)->get(); 
        $scheduler_id = null;
        if($patient_details[0]->text_consent != 1){
            return response(['Message' =>'Patient has not given consent to send text message']);
        } else if($patient_details[0]->enrollment_consent != 1){
            return response(['Message' =>'Patient has not given consent to Enrollment']);
        }

        $patient_name =$patient_details[0]->fname.' '.$patient_details[0]->lname.' '.$patient_details[0]->suffix;
        $mob = $patient_details[0]->mob;
        $country_code = $patient_details[0]->country_code;
        // $url = $base_url.'/questionnaire/'.$patientId.'/'.$que_temp_id; 
        $token        = CommonFunctionController::encodeTokenForQuestionnaireURL($patientId, $que_temp_id,$scheduler_id);
        // dd($token);
        $url          = $base_url.'/questionnaire/'.$token;
        // dd($url);
        if(($country_code=="" || $country_code==null) || ($mob=="" || $mob==null)){
            return response(['Message' =>"Please ask administrator to add the contact number with country code for Question Link."]);
        }else{
             $receiverNumber = $country_code.''.$mob;
             $text_message = "Hello ".$patient_name.", please complete the following form to share important medical information with us. This will help us better customize and enhance our services for you.\n\n" .$url;
             //"Please answer the following questions. Url - .'/patients/send-questions-render/'.$patientId.' from PeriOps.";
             $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0,$token);
             return response(['Message' =>$msg]);
        }
    }

    public function changePatientDataStatus(Request $request){
        $id = sanitizeVariable($request->id);  
        $row = Patients::find($id);
        $row->status=!$row->status;
        $row->save();
        // $PatientSurgery = (PatientSurgery::self($id) ? PatientSurgery::self($id)->population() : "");
        // return $PatientSurgery;
    } 

    public function changeStatusPatientSurgeryData(Request $request){
        //surgery logs details
        $id = sanitizeVariable($request->id);  
        $row = PatientSurgery::find($id);
        // Toggle the status
        $row->status=!$row->status;
        $row->save();
    }  
    public function savePatientEnrollmentConsent(Request $request){ 
        $patient_id   = sanitizeVariable($request->route('id'));
        DB::beginTransaction();
        try {
                $enrollment_consent = array(
                    'enrollment_consent'           => 1,
                    'enrollment_consent_timestamp' => Carbon::now()
                );
                Patients::where('pid',$patient_id)->update($enrollment_consent);
                CommonFunctionController::mandatoryModulesForLateEnrolledPatientsWithEnrollmentConsent($patient_id);
            DB::commit();
            return response(['patient_id' =>$patient_id]);
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        } 
    }

    public function getEnrollQuestion(Request $request){
        $pid   = sanitizeVariable($request->route('id')); 
        $patient = Patients::with('practices')->where('pid',$pid)->get();
        $survey = QuestionnaireTemplate::where('content_title','Enrollment Questions')->get();
        $enroll_question = json_decode($survey[0]->question, true);
        return view('Theme::layouts_2.to-do-master-enrollment-questions',compact('patient','enroll_question')); 
    }
    
    public function savePatientEnrolQuestionBK(Request $request){ 
    $patient_id   = sanitizeVariable($request->route('id'));
    //dd($request->all());
        DB::beginTransaction();
         try {  
                $enrollment_question = array(
                    'diabetes' => sanitizeVariable($request->diabetes),
                    'blood_presure' => sanitizeVariable($request->blood_pressure),
                    'smoke' => sanitizeVariable($request->smoke),
                    'any_medications' => sanitizeVariable($request->any_medications),
                    'updated_by'   => session()->get('userid'),
                );
                Patients::where('pid',$patient_id)->update($enrollment_question);

                if (sanitizeVariable($request->any_medications) == 1) {
                    // Delete existing records for the patient before adding new ones
                    PatientMedication::where('patient_id', $patient_id)->delete();

                    // Sanitize and get the medications input
                    $med = sanitizeVariable($request->medications);

                    // Iterate over each medication and only add if it's not null or empty
                    foreach ($med as $medication) {
                        // Check if the medication is not null or empty
                        if (!empty($medication)) {
                            $medication_name = array(
                                'patient_id'   => $patient_id,
                                'medications'  => $medication,
                                'created_by'   => session()->get('userid'),
                                'updated_by'   => session()->get('userid'),
                                'status'       => 1
                            );
                            // Insert the medication into the database
                            PatientMedication::create($medication_name);
                        }
                    }
                }

            DB::commit();
             return response(['patient_id' =>$patient_id]); 
         } catch (\Exception $ex) {
             DB::rollBack();
             return $ex;
         } 
    }
    
    public function savePatientEnrolQuestion(Request $request)
    {
        $patient_id = sanitizeVariable($request->route('id'));

        DB::beginTransaction();

        try {
            $answers = $request->input('question'); // already structured

            Patients::updateOrCreate(
                ['pid' => $patient_id],
                ['enroll_question_answer' => json_encode($answers)]
            );

            DB::commit();

            return response()->json([
                'success'    => true,
                'patient_id' => $patient_id
            ]);

        } catch (\Exception $ex) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to save enrollment questions',
                'error'   => $ex->getMessage()
            ], 500);
        }
    }

    public function generateTemporaryUrl($id){
        $id   = sanitizeVariable($id);
        $base_url = strtolower(URL::to('/'));
        $token = Str::random(60);
        $AccessToken = [ 
            'token' => $token, 
            'token_expires_at' => Carbon::now()->addHours(24), // Set expiration to 24 hours from now
            'enrollment_consentlink_created_at' =>Carbon::now(),
        ];
        Patients::where('pid',$id)->update($AccessToken);
        $url = $base_url.'/enrollment_consent?token='.$token;
        return $url;
    }

    public function getTemporaryUrl(Request $request){
        $token   = sanitizeVariable($request->route('token'));
        $token_exists = Patients::with('practices')->where('pid',$token)->first(); 
         // Check if token exists and is not expired
        if($token_exists && $token_exists->enrollment_consent == 0 ) { 
            $patient = Patients::with('practices')->where('pid',$token)->get(); 
            return view('Theme::layouts_2.to-do-master-enrollment_consent',compact('patient')); 
        }if($token_exists && $token_exists->enrollment_consent == 1 ) { 
            $patient = Patients::with('practices')->where('pid',$token)->get();  
            return view('Theme::layouts_2.to-do-master-enrollment_consent',compact('patient'));
        }else{
            return view('Theme::layouts_2.url-session-expired'); 
        }
    }
	
	public function schedulerfunction(){
		$qry = "select * from ren_core.scheduler s inner join
patients.patient_surgery ps on s.status = 1
and ((s.scheduler_type = 0 and date(ps.surgery_date) = current_date - (s.day_before_surgery * INTERVAL '1 day'))
or (s.scheduler_type = 1 and date(ps.surgery_date) = current_date + (s.day_before_surgery * INTERVAL  '1 day')))
inner join patients.patient_new p on ps.patient_id = p.pid 
left join ren_core.template_clinics tc on tc.clinic_id = p.practice_id and  tc.status = 1 
left join ren_core.template_physicians tp on tp.physician_id = p.provider_id and tp.status = 1
left join ren_core.template_surgeries ts on ts.surgery_id = ps.surgery_id and ts.status = 1
where 
(((s.content_temp_id = tc.template_id and tc.template_type = 'CT')
or (s.que_temp_id=tc.template_id and tc.template_type = 'DT'))
or 
((s.content_temp_id = tp.template_id and upper(tp.template_type) = 'CT')
or  (s.que_temp_id=tp.template_id and upper(tp.template_type) = 'DT'))
or 
((s.content_temp_id = ts.template_id and upper(ts.template_type) = 'CT')
or  (s.que_temp_id=ts.template_id and upper(ts.template_type) = 'DT')))";
		$data = DB::select($qry);
		// dd($data);		
	}
   
    public function index() {
        return view('Patients::patient.patient-list'); 
    }
    public function TomorrowSurgeriesPatientList(){
                return view('Patients::patient.tomorrow-surgery-patient-list'); 
    }
    // public function withoutLoginQuestionnaire(Request $request) {
    //     $patient_id   = sanitizeVariable($request->route('id'));
    //     $temp_id = sanitizeVariable($request->route('temp_id'));
    //     $patient_surgery =  DB::table('patients.patient_surgery as ps')
    //             ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
    //             ->where('ps.patient_id', $patient_id)
    //             ->whereDate('ps.surgery_date', '>', DB::raw('CURRENT_DATE'))
    //             ->where('ps.status', 1)
    //             ->select('ps.id','s.name','ps.surgery_date')
    //             ->orderBy('ps.surgery_date', 'asc')
    //             ->limit(1)
    //             ->first();
    //     // dd($patient_id); 
        
    //     $patient = Patients::with('practices','providers')->where('pid',$patient_id)->get();
    //     // dd($patient);
    //     $providers_name = $patient[0]->providers['f_name']. ' '.$patient[0]->providers['l_name'];
    //     // $this->generateTemporaryUrl($patient_id); 
    //     // $take_template_decision_tree = DB::select("select p.fname , p.lname, p.suffix,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
    //     //                                 from ren_core.questionnaire_templates qt , patients.patient_new p , 
    //     //                                 (select * from patients.patient_surgery ps where ps.patient_id ='".$patient_id."'
    //     //                                 and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
    //     //                                 where p.pid= '".$patient_id."' and p.pid = pss.patient_id 
    //     //                                 and p.enrollment_consent = 1 and text_consent= 1
    //     //                                 and pss.surgery_id = qt.surgery  limit 1");
    //     // // dd($take_template_decision_tree);
    //     // if(!empty($take_template_decision_tree)){
    //     //    // $temp_id = $take_template_decision_tree[0]->question_id;
    //     // }else{
    //     //     $temp_id = 0;
    //     // }
        
    //     return view('Theme::layouts_2.to-do-master-withoutsidebar',compact('patient','temp_id','patient_surgery','providers_name')); 
    // }

    // public function withoutLoginQuestionnaire(Request $request) {
    //     // $patient_id   = sanitizeVariable($request->route('id'));
    //     // $temp_id = sanitizeVariable($request->route('temp_id'));
    //     $token1       = $request->route('token');
    //     $decodeData  = CommonFunctionController::decodeTokenFromQuestionnaireURL($token1);
    //     // dd($decodeData);
    //     parse_str($decodeData, $params);
    //     $patient_id  = $params['patient_id'] ?? null;
    //     $temp_id     = $params['template_id'] ?? null;
    //     $token     = $params['token'] ?? null;



    //     $patient_surgery =  DB::table('patients.patient_surgery as ps')
    //             ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
    //             ->where('ps.patient_id', $patient_id)
    //             ->whereDate('ps.surgery_date', '>', DB::raw('CURRENT_DATE'))
    //             ->where('ps.status', 1)
    //             ->select('ps.id','s.name','ps.surgery_date')
    //             ->orderBy('ps.surgery_date', 'asc')
    //             ->limit(1)
    //             ->first();
    //     // dd($patient_id); 
        
    //     $patient = Patients::with('practices','providers')->where('pid',$patient_id)->get();
    //     // dd($patient);
    //     $providers_name = $patient[0]->providers['f_name']. ' '.$patient[0]->providers['l_name'];
    //     // $this->generateTemporaryUrl($patient_id); 
    //     // $take_template_decision_tree = DB::select("select p.fname , p.lname, p.suffix,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
    //     //                                 from ren_core.questionnaire_templates qt , patients.patient_new p , 
    //     //                                 (select * from patients.patient_surgery ps where ps.patient_id ='".$patient_id."'
    //     //                                 and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
    //     //                                 where p.pid= '".$patient_id."' and p.pid = pss.patient_id 
    //     //                                 and p.enrollment_consent = 1 and text_consent= 1
    //     //                                 and pss.surgery_id = qt.surgery  limit 1");
    //     // // dd($take_template_decision_tree);
    //     // if(!empty($take_template_decision_tree)){
    //     //    // $temp_id = $take_template_decision_tree[0]->question_id;
    //     // }else{
    //     //     $temp_id = 0;
    //     // }
        
    //     return view('Theme::layouts_2.to-do-master-withoutsidebar',compact('patient','temp_id','patient_surgery','providers_name','token')); 
    // }

    public function withoutLoginQuestionnaire(Request $request) {
        $id      = $request->route('id');
        $temp_id = $request->route('temp_id');
        $token1  = $request->route('token');
    
        if ($id && $temp_id) {
            // URL pattern: /questionnaire/{id}/{temp_id}
            $patient_id = $id;
            $temp_id = $temp_id;
            $token = null;
        } elseif ($token1) {
            // URL pattern: /questionnaire/{token}
            $decodeData  = CommonFunctionController::decodeTokenFromQuestionnaireURL($token1);
            parse_str($decodeData, $params);
            $patient_id  = $params['patient_id'] ?? null;
            $temp_id     = $params['template_id'] ?? null;
            $token       = $params['token'] ?? null;
        }
        if (!empty($patient_id) && !empty($temp_id)) {
            $existingRecord = DB::table('patients.patient_questionnaire')
                ->where('patient_id', $patient_id)
                ->where('template_id', $temp_id)
                ->when($token, function ($query, $token) {
                    return $query->where('token', $token);
                })
                ->where('submit_status', 0)
                ->first();

            if ($existingRecord) {
                $patient_surgery = DB::table('patients.patient_surgery as ps')
                    ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
                    ->where('ps.patient_id', $patient_id)
                    ->whereDate('ps.surgery_date', '>', DB::raw('CURRENT_DATE'))
                    ->where('ps.status', 1)
                    ->select('ps.id', 's.name', 'ps.surgery_date')
                    ->orderBy('ps.surgery_date', 'asc')
                    ->limit(1)
                    ->first();
                    $patient = Patients::with(['practices', 'providers'])->where('pid', $patient_id)->get();
                    $providers_name = $patient[0]->providers1['f_name']. ' '.$patient[0]->providers1['l_name'];
                    $medication = PatientMedication::where('patient_id',$patient[0]->pid)->get();
                    if (!empty($patient[0]->providers)) {
                        $f_name = $patient[0]->providers['f_name'] ?? '';
                        $l_name = $patient[0]->providers['l_name'] ?? '';
                        $providers_name = trim($f_name . ' ' . $l_name) ?: 'No Provider Name Available';
                    }
                    return view('Theme::layouts_2.to-do-master-withoutsidebar', compact('patient', 'temp_id', 'patient_surgery', 'providers_name', 'token','medication'));
            } else {
                return redirect()->route('questionnaire_response');
            }
        } else {
            return "Something went wrong, Please contact administrator..";
        }
    }
    

    public function fetchPatients(Request $request)
    {    
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_date = sanitizeVariable($request->route('surgery_date'));
        $que_status = sanitizeVariable($request->route('que_status'));
        $logged_in_id = session()->get('userid'); 
        $role = session()->get('role');
        $surgery_name = sanitizeVariable($request->route('surgery_name'));
        if($role != 2){
             $provider = sanitizeVariable($request->route('provider_id'));
             $practice = sanitizeVariable($request->route('practice_id'));
        }else{
            $provider = $logged_in_id;
            $get_details = Providers::where('physician_id',$provider)->orderBy('is_active', 'desc')->get();
            $practice = $get_details[0]->practice_id;
        }
         if ($role != 2) {
            $qry = "SELECT DISTINCT 
                p.id,
                p.pid,
                p.fname,
                p.lname,
                p.mname,
                p.suffix,
                p.email,
                p.mob,
                p.dob,
                p.created_at,
                pp.name AS pracname,
                u.f_name,
                u.l_name,
                qtc.total_ques_resp,
                pqc.pending_ques_resp,
                s.name AS surgery_name,
                ps1.surgery_date,
                -- Calculate days difference from today
                DATE_PART('day', ps1.surgery_date::timestamp - NOW()::timestamp) AS days_to_from_surgery,
                p.enrollment_consent,
                p.text_consent
                FROM patients.patient_new AS p
                LEFT JOIN (
                    SELECT DISTINCT ON (patient_id)
                        patient_id,
                        surgery_id,
                        surgery_date
                    FROM patients.patient_surgery
                    WHERE status = 1
                    -- Filter surgeries within the range of next 30 days and past 30 days
                    AND (
                        surgery_date >= NOW() - INTERVAL '30 days' -- past 30 days
                        AND surgery_date <= NOW() + INTERVAL '30 days' -- future 30 days
                    )
                    ORDER BY
                        patient_id,
                        CASE 
                            WHEN surgery_date >= NOW() THEN 0  -- future surgeries first
                            ELSE 1                             -- then past surgeries
                        END,
                        ABS(DATE_PART('day', surgery_date::timestamp - NOW()::timestamp)) ASC -- Nearest surgery date (in absolute days)

                ) AS ps1 ON ps1.patient_id = p.pid
                LEFT JOIN ren_core.practices AS pp ON pp.id = p.practice_id
                LEFT JOIN ren_core.users AS u ON u.id = p.provider_id
                LEFT JOIN ren_core.surgery AS s ON s.id = ps1.surgery_id
                LEFT JOIN (
                    SELECT qtuh2.patient_id, SUM(qtc2.total_ques) AS total_ques_resp
                    FROM ccm.questionnaire_templates_usage_history qtuh2
                    LEFT JOIN ren_core.questionnaire_templates qt2 ON qtuh2.template_id = qt2.id
                    LEFT JOIN LATERAL (
                        SELECT COUNT(*) AS total_ques
                        FROM jsonb_object_keys(qt2.question::jsonb -> 'question')
                    ) AS qtc2 ON true
                    WHERE qtuh2.step_id = 0
                    GROUP BY qtuh2.patient_id
                ) AS qtc ON qtc.patient_id = p.pid
                LEFT JOIN (
                    SELECT qtuh.patient_id, SUM(qtuh.tota_ansquestion) AS pending_ques_resp
                    FROM ccm.questionnaire_templates_usage_history qtuh
                    WHERE qtuh.step_id = 0
                    GROUP BY qtuh.patient_id
                ) AS pqc ON pqc.patient_id = p.pid
                WHERE p.status = 1
                ";

            // Add search filters conditionally
            if ($patient != 'null') {
                $qry .= " AND p.pid = $patient";
            }
            if ($practice != 'null') {
                $qry .= " AND p.practice_id = $practice";
            }
            if ($provider != 'null') {
                $qry .= " AND p.provider_id = $provider";
            }
            if ($surgery_date != 'null') {
                $qry .= " AND ps1.surgery_date = '" . $surgery_date . "'";
            }
            if ($que_status != 'null') {
                $qry .= " AND p.que_status = $que_status";
            }
            if ($surgery_name != 'null') {
                $qry .= " AND EXISTS (
                    SELECT 1
                    FROM patients.patient_surgery ps
                    WHERE ps.patient_id = p.pid
                    AND ps.status = 1
                    AND ps.surgery_id = $surgery_name
                )";
            }
            // Group by clause
            // $qry .= "ORDER BY p.pid, p.id  DESC";
            $qry .= " ORDER BY p.created_at DESC";
        
        } else {
            $qry = "SELECT DISTINCT
                    p.id,
                    p.pid,
                    p.fname,
                    p.lname,
                    p.mname,
                    p.suffix,
                    p.email,
                    p.mob,
                    p.dob,
                    p.created_at,
                    pp.name AS pracname,
                    u.f_name,
                    u.l_name,
                    qtc.total_ques_resp,
                    pqc.pending_ques_resp,
                    s.name AS surgery_name,
                    ps1.surgery_date,
                    -- Calculate days difference from today
                    DATE_PART('day', ps1.surgery_date::timestamp - NOW()::timestamp) AS days_to_from_surgery,
                    p.enrollment_consent,
                    p.text_consent
                FROM patients.patient_new AS p
                LEFT JOIN (
                    SELECT DISTINCT ON (patient_id)
                        patient_id,
                        surgery_id,
                        surgery_date
                    FROM patients.patient_surgery
                    WHERE status = 1
                    -- Filter surgeries within the range of next 30 days and past 30 days
                    --AND (
                        --  surgery_date >= NOW() - INTERVAL '30 days' -- past 30 days
                        --AND surgery_date <= NOW() + INTERVAL '30 days' -- future 30 days
                    --) 
                    ORDER BY
                        patient_id,
                        CASE 
                            WHEN surgery_date >= NOW() THEN 0  -- future surgeries first
                            ELSE 1                             -- then past surgeries
                        END,
                        ABS(DATE_PART('day', surgery_date::timestamp - NOW()::timestamp)) ASC -- Nearest surgery date (in absolute days)
                ) AS ps1 ON ps1.patient_id = p.pid
                LEFT JOIN ren_core.practices AS pp ON pp.id = p.practice_id
                LEFT JOIN ren_core.users AS u ON u.id = p.provider_id
                LEFT JOIN ren_core.surgery AS s ON s.id = ps1.surgery_id
                LEFT JOIN (
                    SELECT qtuh2.patient_id, SUM(qtc2.total_ques) AS total_ques_resp
                    FROM ccm.questionnaire_templates_usage_history qtuh2
                    LEFT JOIN ren_core.questionnaire_templates qt2 ON qtuh2.template_id = qt2.id
                    LEFT JOIN LATERAL (
                        SELECT COUNT(*) AS total_ques
                        FROM jsonb_object_keys(qt2.question::jsonb -> 'question')
                    ) AS qtc2 ON true
                    WHERE qtuh2.step_id = 0
                    GROUP BY qtuh2.patient_id
                ) AS qtc ON qtc.patient_id = p.pid
                LEFT JOIN (
                    SELECT qtuh.patient_id, SUM(qtuh.tota_ansquestion) AS pending_ques_resp
                    FROM ccm.questionnaire_templates_usage_history qtuh
                    WHERE qtuh.step_id = 0
                    GROUP BY qtuh.patient_id
                ) AS pqc ON pqc.patient_id = p.pid
                WHERE p.status = 1
                AND p.provider_id = '" . $logged_in_id . "' 
                AND p.practice_id = '" . $practice . "'";

        // Add search filters conditionally
        if ($patient != 'null') {
            $qry .= " AND p.pid = $patient";
        }
        if ($surgery_date != 'null') {
            $qry .= " AND ps1.surgery_date = '" . $surgery_date . "'";
        }
        if ($que_status != 'null') {
            $qry .= " AND p.que_status = $que_status";
        }
        if ($surgery_name != 'null') {
            $qry .= " AND EXISTS (
                    SELECT 1
                    FROM patients.patient_surgery ps
                    WHERE ps.patient_id = p.pid
                    AND ps.status = 1
                    AND ps.surgery_id = $surgery_name
            )";
        }
        // Group by clause
        // $qry .= " ORDER BY p.pid, p.id DESC";
        $qry .= " ORDER BY p.created_at DESC";
        }

        $data = DB::select($qry);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) { 
                $btn = '<a href="patientdetails/'.$row->pid.'" title="Start">
                     <i class="text-20 i-Next1" style="color: #2cb8ea;"></i></a>';
                     
                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="editPatient" title="Edit Patient">
                            <i class="text-20 i-Pen-4" style="color: #2cb8ea;"></i>
                        </a>';

                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="deletePatient" title="Delete Patient">
                            <i class="text-20 i-Close-Window" style="color: red;"></i> <!-- Red trash icon -->
                    </a>';

            return $btn;

            })
            ->addColumn('add', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'/'.$row->fname.'/'.$row->lname.'/'.$row->suffix.'" 
                data-original-title="Edit" class="surgeryPatient" id = "surgeryPatient" title="Edit"> <i class="btn btn-success btn-sm add i-Add"></i></a>';  
                return $btn;
            })
            ->addColumn('questions', function ($row) {
                // $btn = '<a href="javascript:void(0)" onClick="sentQuestions('.$row->pid.')" data-toggle="tooltip"  data-id="'.$row->pid.'"
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'/'.$row->fname.'/'.$row->lname.'/'.$row->suffix.'"
                data-original-title="Sent Questions" class="sendQuestion" id = "sentQuestions" title="Send Questions"><i class="btn btn-success btn-sm">Send</i></a>';  
                return $btn;
            })
            
           ->addColumn('addfile', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'/'.$row->fname.'/'.$row->lname.'/'.$row->suffix.'" 
                data-original-title="Send" class="uploadfile" id = "uploadfile" title="Send"> <i class="btn btn-success btn-sm">Send</i></a>';  
                return $btn;
            })
            ->rawColumns(['action', 'add','questions','addfile']) 
            ->make(true); 
    } 

    
    public function fetchTomorrowSurgeryPatients(Request $request)
    {    
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_name = sanitizeVariable($request->route('surgery_name'));
        $logged_in_id = session()->get('userid'); 
        $role = session()->get('role');
        $provider = $logged_in_id;
        $get_details = Providers::where('physician_id',$provider)->orderBy('is_active', 'desc')->get();
        $practice = $get_details[0]->practice_id;
        $qry = "
            SELECT DISTINCT
                p.id,
                p.pid,
                p.fname,
                p.lname,
                p.mname,
                p.suffix,
                p.email,
                p.mob,
                p.created_at,
                pp.name AS pracname,
                u.f_name,
                u.l_name,
                s.name AS surgery_name,
                ps.surgery_id,
                ps.surgery_date,
                r.arrival_time,
                r.arrival_location,
                r.npo_hours,
                r.id AS reminder_id
            FROM patients.patient_new p
            INNER JOIN patients.patient_surgery ps 
            ON ps.patient_id = p.pid
            AND ps.status = 1
            AND ps.surgery_date >= date_trunc('day', CURRENT_DATE + INTERVAL '1 day')
            AND ps.surgery_date < date_trunc('day', CURRENT_DATE + INTERVAL '2 day')
            LEFT JOIN ren_core.surgery s ON s.id = ps.surgery_id
            LEFT JOIN LATERAL (
                SELECT
                    id,
                    arrival_time,
                    npo_hours,
                    arrival_location,
                    sent_by,
                    sent_at
                FROM patients.patient_surgery_reminders
                WHERE patient_id = ps.patient_id
                AND surgery_id = ps.surgery_id
                AND sent_by = {$logged_in_id}
                ORDER BY sent_at DESC
                LIMIT 1
            ) r ON true
            LEFT JOIN ren_core.practices pp ON pp.id = p.practice_id
            LEFT JOIN ren_core.users u ON u.id = p.provider_id
            WHERE p.status = 1
            AND p.provider_id = {$logged_in_id}
            AND p.practice_id = {$practice}
            ";
 
            // Add search filters conditionally
            if ($patient !== 'null' && !empty($patient)) {
                $qry .= " AND p.pid = " . intval($patient);
            }

            if (!empty($surgery_name) && intval($surgery_name) > 0) {
                $qry .= " AND ps.surgery_id = " . intval($surgery_name);
            }

            // ORDER BY (this was missing)
            $qry .= " ORDER BY ps.surgery_date ASC";

        $data = DB::select($qry);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) { 
                $btn = '<a href="patientdetails/'.$row->pid.'" title="Start">
                     <i class="text-20 i-Next1" style="color: #2cb8ea;"></i></a>';
                     
                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="editPatient" title="Edit Patient">
                            <i class="text-20 i-Pen-4" style="color: #2cb8ea;"></i>
                        </a>';

                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="deletePatient" title="Delete Patient">
                            <i class="text-20 i-Close-Window" style="color: red;"></i> <!-- Red trash icon -->
                    </a>';
 
            return $btn;

            })
            ->addColumn('npo_hours', function ($row) {
                $value = $row->npo_hours ?? '';
                return '<input type="number" min="1" class="form-control npo_hours" value="'.$value.'" data-pid="'.$row->pid.'" placeholder="NPO hrs"
                    style="width:90px;display:inline-block;margin-left:5px;" />';
            })

            ->addColumn('arrival_time', function ($row) {
                $value = $row->arrival_time ?? '';
                return '<input type="time" class="form-control arrival_time" value="'.$value.'" 
                data-pid="'.$row->pid.'" style="width:130px;display:inline-block;" />';
            })

            
            ->addColumn('arrival_location', function ($row) {
                $value = $row->arrival_location ?? '';
                return '<input type="text" class="form-control arrival_location" value="'.$value.'" 
                data-pid="'.$row->pid.'" style="width:130px;display:inline-block;" />';
            })

            ->addColumn('send_reminder', function ($row) {
                $btn = '<a href="javascript:void(0)" class="btn btn-sm btn-primary sendArrivalNpo"
                            data-toggle="tooltip" data-pid="'.$row->pid.'/'.$row->surgery_id.'"
                            style="margin-left:5px;"><i class="btn btn-success btn-sm">Send</i>
                        </a>';
                return $btn;
            })
            
            ->rawColumns(['action','npo_hours','arrival_time','arrival_location','send_reminder']) 
            ->make(true); 
    } 

    public function saveArrivalNpo(Request $request)
    {
        $request->validate([
            'pid' => 'required',
            'surgery_id' => 'required',
            'arrival_time' => 'required',
            'arrival_location' => 'required',
            'npo_hours' => 'required|integer'
        ]);

        DB::beginTransaction();

        try {
            $start = Carbon::tomorrow()->startOfDay();
            $end   = Carbon::tomorrow()->endOfDay();

            $patient_surgery = DB::table('patients.patient_surgery')
                ->where('patient_id', $request->pid)
                ->where('surgery_id', $request->surgery_id)
                ->where('status', 1)
                ->whereBetween('surgery_date', [$start, $end])
                ->first();

            if (!$patient_surgery) {
                return response()->json(['message' => 'Surgery not found'], 404);
            }

            $surgery = Medication::where('id', $request->surgery_id)->first();

            // ✅ Insert reminder
            PatientSurgeryReminder::create([
                'patient_id'   => $request->pid,
                'surgery_id'   => $request->surgery_id,
                'arrival_time' => $request->arrival_time,
                'arrival_location' => $request->arrival_location,
                'npo_hours'    => $request->npo_hours,
                'sent_by'      => session()->get('userid'),
                'sent_at'      => now()
            ]);

            // Get patient details
            $patient = DB::table('patients.patient_new')
                ->where('pid', $request->pid)
                ->first();

            $patient_name  = $patient->fname . ' ' . $patient->lname;
            $email = $patient->email;//'priyasingh95161@gmail.com';

            $provider_user = Users::where('id', $patient->provider_id)->first();
            $provider_name = $provider_user 
                ? $provider_user->f_name . ' ' . $provider_user->l_name 
                : 'N/A';

            $practice_user = Practices::where('id', $patient->practice_id)->first();
            $practice_name = $practice_user ? $practice_user->name.''.$practice_user->location: '';
            $practice_phone_number = $practice_user ? $practice_user->number : '';

            $formattedDate = Carbon::parse($patient_surgery->surgery_date)
                ->format('M d, Y');

            $surgery_name = $surgery ? $surgery->name : '';

            /*
            |--------------------------------------------------------------------------
            | Send Email
            |--------------------------------------------------------------------------
            */
            if ($email) {
                Mail::send('arrival_npo_reminder', [
                    'provider_name' => $provider_name,
                    'surgery_date' => $formattedDate,
                    'patient_name' => $patient_name,
                    'npo_hours' => $request->npo_hours,
                    'arrival_time' => $request->arrival_time,
                    'arrival_location' =>$request->arrival_location,
                    'surgery_name' => $surgery_name,
                    'practice_name' => $practice_name,
                    'practice_phone_number' => $practice_phone_number,
                ], function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Surgery Arrival Time & NPO Instructions');
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Send SMS
            |--------------------------------------------------------------------------
            */
            $phoneNumber = $patient->country_code . $patient->mob;//'+91 9870687531';
            $text =
                "Hello {$patient_name},\n\n" .
                "Reminder for your {$surgery_name} surgery.\n\n" .
                "Date: {$formattedDate}\n" .
                "Arrival Time: {$request->arrival_time}\n" .
                "Arrival Location: {$request->arrival_location}\n" .
                "NPO: Do not eat or drink for {$request->npo_hours} hours before surgery.\n\n" .
                "Please contact us if you have questions {$practice_name} -  {$practice_phone_number}
                ";

            sendTextMessage($phoneNumber, $text, $patient->pid, 8, 0);

            DB::commit();

            return response()->json([
                'message' => 'Arrival time & NPO hours & Arrival location saved. Email & SMS sent successfully.'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function getPopulatepatient(Request $request){    
        $patientId = sanitizeVariable($request->route('id'));
        $PatientEditData = (patients::getpatient($patientId) ? patients::getpatient($patientId)->population() : "");
        return $PatientEditData;     
    }
    
     public function getPopulatepatientSurgeryData(Request $request){    
        $Id = sanitizeVariable($request->route('id'));
        $PatientSurgeryEditData = (PatientSurgery::getsurgeryData($Id) ? PatientSurgery::getsurgeryData($Id)->population() : "");
        // dd($PatientSurgeryEditData); 
        return $PatientSurgeryEditData;     
    } 

    public function savePatientSurgeryData(PatientSurgeryAddRequest $request) {
        $surgery_ids = sanitizeVariable($request->surgery_id);
        $surgery_dates = sanitizeVariable($request->surgery_date);
        $patient_id = sanitizeVariable($request->patient_id);
        $hidden_edit_surgery_id = sanitizeVariable($request->hidden_edit_surgery_id);

        DB::beginTransaction();

        try { 
            $duplicateSurgeries = [];
            $newlyAdded = false;

            $patient = Patients::where('pid',$patient_id)->get();

            if(PatientSurgery::where('patient_id',$patient_id)->doesntExist() && $patient[0]->enrollment_consent != 1 && $patient[0]->text_consent == 1){
                $base_url = strtolower(URL::to('/'));
                $enroll_tex = "Hello " . $patient[0]->fname . " " . $patient[0]->lname . ", this message is from the Periop Ortho Team. Please click the link below to verify your identity and consent to our services.\n\n" . $base_url . "/enrollment_consent/" . $patient_id;
                $mob = $patient[0]->country_code.''.$patient[0]->mob;
                sendTextMessage($mob, $enroll_tex, $patient_id, 8, 0); 
            }
 
            foreach ($surgery_ids as $key => $surgery_id) {
                CommonFunctionController::mandatoryModulesForLateEnrolledPatientsWithSurgery($patient_id,$surgery_id);
                $surgery_date = $surgery_dates[$key] ? $surgery_dates[$key] . ' 00:00:00' : null;

                // If `$hidden_edit_surgery_id` is present, update the first surgery record
                if ($hidden_edit_surgery_id && $key == 0) {
                    $existingSurgery = PatientSurgery::find($hidden_edit_surgery_id);

                    if ($existingSurgery) {
                        // Check if a surgery with the same details exists
                        $duplicateCheck = PatientSurgery::where('surgery_id', $surgery_id)
                            ->where('surgery_date', $surgery_date)
                            ->where('patient_id', $patient_id)
                            ->where('id', '!=', $hidden_edit_surgery_id)
                            ->where('status',1)
                            ->exists();

                        if ($duplicateCheck) {
                            $duplicateSurgeries[] = $existingSurgery->surgeryName['name'];
                        } else {
                            // Update the existing record
                            $existingSurgery->update([
                                'surgery_id' => $surgery_id,
                                'surgery_date' => $surgery_date,
                                'updated_by' => session()->get('userid')
                            ]);
                            // Log the update action in `PatientSurgeryHistory`
                            PatientSurgeryHistory::create([
                                'patient_id' => $patient_id,
                                'action' => 'Update',
                                'created_by' => session()->get('userid'),
                                'updated_by' => session()->get('userid'),
                                'record_date' => Carbon::now(),
                                'changes' => json_encode([
                                'surgery_id' => $surgery_id,
                                'surgery_date' => $surgery_date,
                                ])
                            ]);

                           
                            $newlyAdded = true;
                        }
                        continue; // Skip to the next iteration for subsequent insertions
                    }
                }

                // Check if the surgery with the same date already exists
                $existingSurgery = PatientSurgery::with('surgeryName')
                    ->where('surgery_id', $surgery_id)
                    ->where('surgery_date', $surgery_date)
                    ->where('patient_id', $patient_id)
                    ->where('status',1)
                    ->first();

                if ($existingSurgery) {
                    // Collect the name of the existing surgery
                    $duplicateSurgeries[] = $existingSurgery->surgeryName['name'];
                } else {
                    // Create the surgery data if it doesn't exist
                    PatientSurgery::create([
                        'patient_id' => $patient_id,
                        'surgery_id' => $surgery_id,
                        'surgery_date' => $surgery_date,
                        'created_by' => session()->get('userid'),
                        'updated_by' => session()->get('userid'),
                        'status' => 1
                    ]);
                    // Log the insert action in `PatientSurgeryHistory`
                    PatientSurgeryHistory::create([
                        'patient_id' => $patient_id,
                        'action' => 'Insert',
                        'created_by' => session()->get('userid'),
                        'updated_by' => session()->get('userid'),
                        'record_date' => Carbon::now(),
                        'changes' => json_encode([
                        'surgery_id' => $surgery_id,
                        'surgery_date' => $surgery_date,
                        ])
                    ]);
                    
                    $newlyAdded = true;
                }
            }
            // CommonFunctionController::mandatoryModulesForLateEnrolledPatients($patient_id);
            DB::commit();

            // Return a message based on duplicates and new entries
            if (!empty($duplicateSurgeries)) {
                $duplicateMsg = implode(', ', $duplicateSurgeries);
                $message = $newlyAdded  
                    ? 'Some surgeries were saved, but the following already exists: ' . $duplicateMsg 
                    : 'The following surgeries already exist:<span style="color:red">' . $duplicateMsg.'</span>';

                return response()->json([ 
                    'html' => '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <strong>' . $message . '</strong>
                                </div>' 
                ]);
            } else {
                return response()->json([
                    'html' => '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <strong>Surgery saved successfully!</strong>
                                </div>'
                ]);
            }
        } catch (\Exception $ex) {
            DB::rollBack();
            return response()->json([
                'html' => '<div class="alert alert-danger alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <strong>Something went wrong, please try again or contact the administrator!</strong>
                        </div>'
            ], 406);
        }
    }

    public function getPatientSurgeryData(Request $request) {
        $patientId = sanitizeVariable($request->route('id'));
        $configTZ  = config('app.timezone');
        $userTZ    = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');

        $data = DB::table('patients.patient_surgery as ps')
                ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
                ->where('ps.patient_id', $patientId)
                ->where('ps.status', 1)
                ->whereNotNull('s.name')  // Ensure s.name is not null
                ->whereNotNull('ps.surgery_date')
                ->select('ps.id', 's.name', 'ps.surgery_date', 'ps.created_at', 'ps.updated_at')
                ->orderby('ps.surgery_date', 'desc')
                ->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';

                // Check if surgery date is in the future for 'edit' action icon
                // if (!empty($row->surgery_date)) { 
                    $surgeryDate = Carbon::parse($row->surgery_date);
                    if ($surgeryDate->isToday() || $surgeryDate->isFuture() || empty($row->surgery_date)) {
                        $btn .= '<i id="editId" class="i-Pen-4" onclick="editFunction('.$row->id.')" title="Edit Surgery" style="color: #2cb8ea; cursor: pointer;"></i> ';
                    }
                // }
                // Always show the 'delete' action icon
                $btn .= '<i id="deleteId" class="i-Close" onclick="deleteFunction('.$row->id.')" title="Delete Surgery" style="color: red; cursor: pointer;"></i>';

                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    public function fetchPatientRelationshipQuestionnaire(Request $request)
    {
        $patientId   = sanitizeVariable($request->route('patient_id'));
        $moduleId    = sanitizeVariable($request->route('module_id'));
        $componentId = sanitizeVariable($request->route('sub_module_id'));
        
        $patientRelationshipQuestionnaire = getRelationshipQuestionnaire($patientId, $moduleId, $componentId);
        return $patientRelationshipQuestionnaire;
    }

    public function fetchPatientRelationshipQuestionnaires(Request $request){
        $patientId   = sanitizeVariable($request->route('patient_id'));
        $moduleId    = sanitizeVariable($request->route('module_id'));
        $componentId = sanitizeVariable($request->route('component_id'));
        $patientRelationshipQuestionnaire = getRelationshipQuestionnairePriop($patientId, $moduleId, $componentId);
        return $patientRelationshipQuestionnaire;
    }

    public function SaveCallRelationship(Request $request)
    {
        $patient_id   = sanitizeVariable($request->patient_id);
        $uid          = sanitizeVariable($request->patient_id);
        $sequence     = 2;
       
        $module_id    = sanitizeVariable($request->module_id);
        $component_id = sanitizeVariable($request->component_id);
       
        $billable     = 1;
       
        $taken_stage_id = sanitizeVariable($request->stage_id);
        if ($taken_stage_id == 0) {
            $stage_id = sanitizeVariable($request->hid_stage_id);
            $step_id = 0;
        } else {
            $stage_id = sanitizeVariable($request->stage_id);
            $step_id      = sanitizeVariable($request->step_id);
        }

        $steps        = StageCode::where('module_id', $module_id)->where('submodule_id', $component_id)->where('stage_id', $stage_id)->get();
        DB::beginTransaction();
        try {
            foreach ($steps as $step) {
                $step_name             = $step->description;
                $step_name = preg_replace('/[^A-Za-z0-9\-]/', '', trim($step_name));
                $step_name_trimmed     = str_replace(' ', '_', trim($step_name));
                if (!$request->$step_name_trimmed) {
                    continue;
                }
                $request_step_data     = sanitizeVariable($request->$step_name_trimmed);
                $template_id           = $request_step_data['template_id'];
                
            }
            
            //$last_sub_sequence = CallWrap::where('patient_id', $patient_id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->where('sequence', $sequence)->max('sub_sequence');
            $new_sub_sequence = 0 + 1;
            if (isset($request->patient_relationship_building['question'])) {
                $buildingdata = array(
                    'contact_via'   => 'questionnaire',
                    'template_type' => '0',
                    'uid'           => $uid,
                    'module_id'     => $module_id,
                    'component_id'  => $component_id,
                    'template_id'   => 0,
                    'template'      => sanitizeVariable(json_encode($request->patient_relationship_building['question'])),
                    'monthly_notes' => '',
                    'stage_id'      => 0,
                    'stage_code'    => 0,
                    'created_by'    => session()->get('userid'),
                    'patient_id'    => $patient_id
                );
                QuestionnaireTemplatesUsageHistory::create($buildingdata);
                foreach ($request->patient_relationship_building['question'] as $buildingkey => $buildingvalue) {
                    $buildingnotes = array(
                        'uid'                 => $uid,
                        'record_date'         => Carbon::now(),
                        'topic'               => 'Relationship Building : ' . $buildingkey,
                        'notes'               => sanitizeVariable($buildingvalue),
                        'created_by'          => session()->get('userid'),
                        'patient_id'          => $patient_id,
                        'template_type'       => 'qs0',
                        'sequence'            => $sequence,
                        'sub_sequence'        => $new_sub_sequence
                    );
                    if ($buildingvalue != '') {
                        $new_sub_sequence++;
                    }
                }
            }
            foreach ($steps as $step) {

                $new_stage_id          = $step->stage_id;
                $steps_id              = $step->id;
                $step_name             = $step->description;
                $step_name = preg_replace('/[^A-Za-z0-9\-]/', '', trim($step_name));
                $step_name_trimmed     = str_replace(' ', '_', trim($step_name));
                if (!$request->$step_name_trimmed) {
                    continue;
                }
                $request_step_data     = sanitizeVariable($request->$step_name_trimmed);
                $template_id           = $request_step_data['template_id'];
                $template_type         = $request_step_data['template_type_id'];
                $current_monthly_notes = $request_step_data['current_monthly_notes'];
                if (isset($request_step_data['question'])) {
                    $data = array(
                        'contact_via'   => 'questionnaire',
                        'template_type' => $template_type,
                        'uid'           => $uid,
                        'module_id'     => $module_id,
                        'component_id'  => $component_id,
                        'template_id'   => $template_id,
                        'template'      => sanitizeVariable(json_encode($request_step_data['question'])),
                        'monthly_notes' => $current_monthly_notes,
                        'stage_id'      => $new_stage_id,
                        'stage_code'    => $steps_id,
                        'created_by'    => session()->get('userid'),
                        'patient_id'    => $patient_id
                    );
                    foreach ($request_step_data['question'] as $key => $value) {
                        $checkboxVal = '';
                        if (is_array($value)) {
                            foreach ($value as $k  => $v) {
                                if ($v) {
                                    $checkboxVal = $checkboxVal . str_replace('_', ' ', $k) . ',';
                                }
                            }
                            $value = substr($checkboxVal, 0, -1);
                        }
                        $tp = str_replace('_', ' ', $key);
                        if (str_replace('_', ' ', $key) == "score") {
                            $tp = $step_name . ' ' . str_replace('_', ' ', $key);
                        }
                        $notes = array(
                            'uid'                 => $uid,
                            'record_date'         => Carbon::now(),
                            'topic'               => $tp,
                            'notes'               => $value,
                            'created_by'          => session()->get('userid'),
                            'patient_id'          => $patient_id,
                            'template_type'       => 'qs' . $template_id,
                            'sequence'            => $sequence,
                            'sub_sequence'        => $new_sub_sequence
                        );
                        if ($value != '') {
                            $new_sub_sequence++;
                        }
                    }
                    
                   // dd($data);
                    $insert_query = QuestionnaireTemplatesUsageHistory::create($data);
                }
                //$record_time  = CommonFunctionController::recordTimeSpent($start_time, $end_time, $patient_id, $module_id, $component_id, $stage_id, $billable, $uid, $step_id, $form_name);
           }
             DB::commit();
         } catch (\Exception $ex) {
             DB::rollBack();
            return response(['message' => 'Something went wrong, please try again or contact administrator.!!'], 406);
         }
    }

    public function redirectToFile(Request $request, $uuid)
{
    if (!$request->hasValidSignature()) {
        abort(401, 'Unauthorized or expired link.');
    }

    $file = PatientUploadFile::where('file_name', $uuid)->first();

    if (!$file || !$file->file_url) {
        abort(404, 'File not found.');
    }

     // Get domain and check file_expired config
    $base_url = strtolower(URL::to('/'));

    $expiryDays = DB::table('ren_core.domain_features')
        ->where('url', $base_url)
        ->value('file_expired');



    if ($expiryDays === null) {
        abort(500, "Missing 'file_expired' configuration for domain: {$base_url}");
    }

    // Check file expiry
    if ($file->created_at->addDays($expiryDays)->isPast()) {
        // abort(410, 'This file has expired.');
         return response("
        <html>
            <head><title>419 | Page Expired</title></head>
            <body style='text-align: center; padding: 100px; font-family: sans-serif;'>
                <h1 style='font-size: 72px; color: #e3342f;'>419</h1>
                <h2>File Expired</h2>
                <p>The file you’re trying to access is no longer available or has expired.</p>
            </body>
        </html>
    ", 410);
    }

   // <a href='/' style='display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px;'>Go Home</a>

    // Only increment preview if accessed more than 30 seconds after creation
    // if ($file->last_access_time === null || now()->diffInSeconds($file->last_access_time) > 30) {
    //     $file->update([
    //         'last_access_time' => now(),
    //         'preview_count' => $file->preview_count + 1,
    //     ]);
    // }

    //return redirect()->away($file->file_url);
    return view('Patients::patient.confirm-preview', ['file' => $file]);

}

    public function uploadFile(Request $request)
     {

        $errors = [];

        if (!$request->hasFile('upload_file')) {
            $errors['upload_file'] = ['At least one file is required.'];
        }

        if (!$request->filled('message_text')) {
            $errors['message_text'] = ['The message field is required.'];
        }

        // If there are any validation errors, return them
        if (!empty($errors)) {
            return response()->json([
                'errors' => $errors
            ], 422);
        }


        // Validate inputs
        $request->validate([
            'upload_file.*' => 'required|mimes:pdf,docx,png,jpg|max:10240',  // Max 5MB per file
            'message_text' => 'required|string|max:5000',
            'upload_patient_id' => 'required|integer'
        ]
        , [
    'upload_file.*.required' => 'The Upload file is required.',
    'upload_file.*.mimes'    => 'The Upload file must be a file of type: pdf, docx, png, jpg.',
    'upload_file.*.max'      => 'Each Upload file must not be greater than 10MB.',
    // 'message_text.required'  => 'The message field is required.',
    // 'upload_patient_id.required' => 'The patient ID is required.',
    ]);

     $base_url = strtolower(URL::to('/')); 


        // Retrieve patient info
        $patientId  = sanitizeVariable($request->upload_patient_id); 
        $patient_details = Patients::where('pid', $patientId)->where('status', 1)->get(); 
        $message = sanitizeVariable($request->message_text);
       

        // Check consents
        if ($patient_details[0]->text_consent != 1) {
            return response(['Message' => 'Patient has not given consent to send text message']);
        } else if ($patient_details[0]->enrollment_consent != 1) {
            return response(['Message' => 'Patient has not given consent to Enrollment']);
        }

        // Patient details
        $patient_name = $patient_details[0]->fname.' '.$patient_details[0]->lname.' '.$patient_details[0]->suffix;
        $mob = $patient_details[0]->mob;
        $country_code = $patient_details[0]->country_code;

        // Validate contact info
        if (($country_code == "" || $country_code == null) || ($mob == "" || $mob == null)) {
            return response(['Message' => "Please ask administrator to add the contact number with country code for Question Link."]);
        }

        // Prepare the file upload path
        $uploadedFiles = [];
        if ($request->hasFile('upload_file')) {
            foreach ($request->file('upload_file') as $file) {
                // Generate the folder structure based on the current year/month/day
                $year = now()->year;
                // $month = now()->month;
                $month = now()->format('F');
                $day = now()->day;

                // Generate a unique file name
                
                $uuid = time() . '_' . uniqid();
                $fileName = $uuid . '.' . $file->getClientOriginalExtension();

                 // Original file name from user upload
                $originalFileName = $file->getClientOriginalName();

                // Define the file path on the Space
                $filePath = "uploads/{$year}/{$month}/{$day}/" . $fileName;

                 // Upload file to DigitalOcean Space using the 'spaces' disk
            $uploadedFile = Storage::disk('spaces')->put($filePath, file_get_contents($file), 'public');

            // Check for upload success
            if (!$uploadedFile) {
                Log::error('File upload failed for ' . $file->getClientOriginalName());
                 return response(['Message' => 'File upload failed'], 500);
            }


             // Store the file's URL in the array
            $uploadedFiles[] = Storage::disk('spaces')->url($filePath);

            //$uploadedFilesUrl[] = $base_url.'/view-file/'. $uuid;

            $signedUrl = URL::signedRoute('view-file', ['uuid' => $uuid]);
            $uploadedFilesUrl[] = $signedUrl;

            $fileData = [
                     'file_url' => Storage::disk('spaces')->url($filePath),
                    // 'file_name' => $originalFileName,
                    'file_name' => $uuid,
                    'file_type' => $file->getClientOriginalExtension(),
                    ];

            

              // Save file info to database
            PatientUploadFile::create([
                'patient_id' => $patientId,
                'file_url' => $fileData['file_url'],
                'file_name' => $fileData['file_name'],
                'file_type' => $fileData['file_type'],
                // 'file_type' => $file->getClientOriginalExtension(),
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
                'preview_count' => 0,
                'last_access_time' => null,
            ]);

            }
        }


        // Prepare text message
        $receiverNumber = $country_code . '' . $mob;
        $text_message = $message;  // User's message


        // Append the file URLs to the message text
        if (!empty($uploadedFilesUrl)) {
            $fileLinksText = implode("\n", $uploadedFilesUrl);
            $text_message .= "\n\nUploaded Files:\n" . $fileLinksText;
        }


        // Send message (assuming sendTextMessage is a helper or service function)
        $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0);

        return response(['Message' => $msg]);
    }

    public function getUploadedFiles($id)
{
    $files = DB::table('patients.patient_upload_file')
        ->where('patient_id', $id)
        ->select('file_url', 'last_access_time', 'preview_count','is_Expired')
        ->orderBy('created_at', 'desc')  // Sort newest first
        ->get();

    return DataTables::of($files)
        ->addIndexColumn()

        // ✅ Show filename as clickable link
        // ->addColumn('file_url', function ($row) {
        //     $filename = basename($row->file_url);
        //     $url = $row->file_url;  // ✅ Use the URL from DB directly
        //     return '<a href="' . $url . '" target="_blank" title="' . $url . '">' . $filename . '</a>';
        // })

         // ✅ File URL column: clickable if not expired
        ->addColumn('file_url', function ($row) {
            $filename = basename($row->file_url);
            if ($row->is_Expired == 1) {
                // Expired: plain text, no link
                return '<span style="color: #999;">' . e($filename) . '</span>';
             }
              else {
                 // Active: clickable link
                 return '<a href="' . $row->file_url . '" target="_blank" title="' . $row->file_url . '">' . e($filename) . '</a>';
             }
        })

        // ✅ Format last access time properly
        ->editColumn('last_access_time', function ($row) {
            return $row->last_access_time
                ? \Carbon\Carbon::parse($row->last_access_time)->format('Y-m-d H:i')
                : '';
        })

        // ✅ Make sure preview_count is returned correctly (if needed)
        ->editColumn('preview_count', function ($row) {
            return $row->preview_count ?? 0;
        })

        // ✅ Add new column for Expiry Status
        ->addColumn('status', function ($row) {
            return $row->is_Expired == 1
                ? '<span style="color: red; font-weight: bold;">Expired</span>'
                : '<span style="color: green;">Active</span>';
        })

       // ->rawColumns(['file_url']) 
         ->rawColumns(['file_url', 'status']) // Mark HTML fields as safe
        ->make(true);
}
 
    public function savePatientInfo(Request $request){
        
    }
    public function getCountryCode(Request $request){
        $state = DB::select("select * from patients.countries order by countries_name asc");
        return response()->json($state);
    }
 
 
    // public function savepatientRegistration(PatientAddRequest $request) { //
    //     if(session()->get('role')!=2){ 
    //         $provider_id = sanitizeVariable($request->provider_id);//session()->get('userid');
    //         $practice_id = sanitizeVariable($request->practice_id);
    //     }else{ 
    //         $provider_id = session()->get('userid');
    //         $get_phy_prac = Providers::where('physician_id',$provider_id)->get();  
    //         $provider_id = $get_phy_prac[0]->physician_id;
    //         $practice_id = $get_phy_prac[0]->practice_id;
    //     }
    //     $get_practice_name =  Practices::where('id',$practice_id)->get();
        
    //     $fname =  sanitizeVariable($request->fname);
    //     $lname =  sanitizeVariable($request->lname);
    //     $mname =  sanitizeVariable($request->mname);
    //     $suffix = sanitizeVariable($request->suffix);
    //     $gender = sanitizeVariable($request->gender);
    //     $email =  sanitizeVariable($request->email);
    //     $dob =  sanitizeVariable($request->dob);
    //     $mob =  sanitizeVariable($request->mob);
    //     $city =  sanitizeVariable($request->city);
    //     $state =  sanitizeVariable($request->state); 
    //     $address =  sanitizeVariable($request->address);
    //     $zipcode =  sanitizeVariable($request->zipcode);
    //     $country_code = sanitizeVariable($request->country_code);
    //     $data     = DB::select("SELECT patients.generate_patient_uid('" . $fname . "' , '" . $dob . "', '" . $lname . "') AS id");
    //     $uid      = $data[0]->id; 
    //     $patient_id = $uid;
    //     $surgery_id = sanitizeVariable($request->surgery_id);
    //     $surgery_date = sanitizeVariable($request->surgery_date);
    //     DB::beginTransaction();
    //     try{
    //         $patient_data = array(
    //             'fname'                      => $fname, 
    //             'mname'                      => $mname,
    //             'lname'                      => $lname,
    //             'pid'                        => $uid,
    //             'mob'                        => $mob,
    //             'dob'                        => $dob,
    //             'email'                      => $email,
    //             'gender'                     => $gender,
    //             'practice_id'                => $practice_id,
    //             'provider_id'                => $provider_id,
    //             'city'                       => $city,
    //             'state'                      => $state,
    //             'address'                    => $address,
    //             'country_code'               => $country_code,
    //             'zipcode'                    => $zipcode,
    //             'status'                     => 1,
    //             'suffix'                     => $suffix,
    //         ); 
    //         // dd($patient_data);
    //         $patient_data['created_by'] = session()->get('userid');
    //         $patient_data['updated_by'] = session()->get('userid');
    //         $patient    = Patients::createFromRequest($patient_data);
    //         $base_url = strtolower(URL::to('/'));

    //         $patient_id = $patient->pid;
    //         // if(!empty($surgery_id)){ 
    //              // Create the surgery data if it doesn't exist
    //                 PatientSurgery::create([
    //                     'patient_id' => $patient_id,
    //                     'surgery_id' => $surgery_id,
    //                     'surgery_date' => $surgery_date,
    //                     'created_by' => session()->get('userid'),
    //                     'updated_by' => session()->get('userid'),
    //                     'status' => 1
    //                 ]);
    //                 // Log the insert action in `PatientSurgeryHistory`
    //                 PatientSurgeryHistory::create([
    //                     'patient_id' => $patient_id,
    //                     'action' => 'Insert',
    //                     'created_by' => session()->get('userid'),
    //                     'updated_by' => session()->get('userid'),
    //                     'record_date' => Carbon::now(),
    //                     'changes' => json_encode([
    //                     'surgery_id' => $surgery_id,
    //                     'surgery_date' => $surgery_date,
    //                     ])
    //                 ]);
    //         // } 

    //         $phoneNumber = $country_code.''.$mob;
    //         // $videoUrl = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/Enrollment-video-v1.mp4'; // or MP4 / YouTube / Vimeo link
    //         // $videoUrl1 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/Blood%20Pressure%20Module%20new%20version%202%20(1).mp4';
    //         // $videoUrl2 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20Diabetes%20Management.mp4';
    //         // $videoUrl3 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/Smoking%20Cessation%20Module%20new%20version2%20(1).mp4';
    //         // $videoUrl4 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/post-ops/Itching%20and%20Rashes.mp4'; 
    //         // $videoUrl5 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/post-ops/New%20Activity%20Guidelines.mp4';
    //         // $videoUrl6 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/post-ops/Wound%20Care%20and%20Dressing.mp4';
    //         // $videoUrl7 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20Packing%20List%20for%20your%20surgery.mp4';
    //         // $videoUrl8 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20Pain%20and%20Nausea%20Management.mp4';
    //         // $videoUrl9 ='https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20PreOp%20Reminder%203.mp4';
    //         // $videoUrl10 ='https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20PreOp%20Reminder%205.mp4';
    //         // $videoUrl11 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20PreOp%20Reminder%2014.mp4';
    //         // $videoUrl12 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20Support%20Network.mp4';
    //         // $videoUrl13 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/New%20Transportation.mp4';
    //         // $videoUrl14 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/Water%20(EDU).mp4';
    //         // $videoUrl15 = 'https://periopsfs.blr1.digitaloceanspaces.com/videos/pre-ops/Why%20Home%20Health%20and%20Physical%20Therapy.mp4'; 

    //         // $videoLinks = [
    //         //     $videoUrl,
    //         //     $videoUrl1,
    //         //     $videoUrl2,
    //         //     $videoUrl3,
    //         //     $videoUrl4,
    //         //     $videoUrl5,
    //         //     $videoUrl6,
    //         // ];

    //         $text = 'You are receiving this message from Periop Ortho on behalf of '
    //             . $get_practice_name[0]->name . ".\n\n"
    //             . 'Reply YES if you consent to receive recurring automated text messages from Periop Ortho. '
    //             . 'Message and data rates may apply. Text STOP to opt out and HELP for assistance at any time. '
    //             . "Message frequency varies based on interaction.\n\n"
    //             // . "Watch these short videos for details:\n"
    //             // . implode("\n", $videoLinks) . "\n\n"    
    //             . 'Privacy Policy: https://perioportho.com/privacy-policy';


    //         //'.$base_url.'/privacy-policy.';
    //         sendTextMessage($phoneNumber, $text, $patient_id, 8, 0);

    //         if(session()->get('role')==2)
    //         {
    //               $admins = Users::where('role', 1)
    //                 ->where('status', 1)
    //                 ->pluck('email')
    //                 ->toArray();

    //             $provider_user = Users::where('id', $provider_id)->first();
    //             $provider_name = $provider_user ? $provider_user->f_name . ' ' . $provider_user->l_name : 'N/A';

    //             // ✅ Send mail
    //             Mail::send('notification_To_admin', [
    //                 'provider_name' => $provider_name,
    //                 'patient_name' => $fname . ' ' . $lname,
    //                 'email' => $email,
    //                 'mobile' => $mob,
    //                 'base_url' => $base_url, 
    //             ], function ($message) use ($admins) {
    //                 $message->to($admins)->subject('New Patient Added ');
    //             });
    //         }
    //         DB::commit();
    //         // return response(['patient_id' =>$patient_id]);
    //     } catch (\Exception $ex) {
    //         DB::rollBack(); 
    //         return response(['message' => 'Something went wrong, please try again or contact administrator.!!'], 406);
    //     }

    // }
 public function savepatientRegistration(PatientAddRequest $request) 
{
    // Determine provider and practice based on role
    if(session()->get('role') != 2) { 
        $provider_id = sanitizeVariable($request->provider_id);
        $practice_id = sanitizeVariable($request->practice_id);
    } else { 
        $provider_id = session()->get('userid');
        $get_phy_prac = Providers::where('physician_id', $provider_id)->first();  
        if (!$get_phy_prac) {
            return response(['message' => 'Provider not associated with any practice.'], 406);
        }
        $provider_id = $get_phy_prac->physician_id;
        $practice_id = $get_phy_prac->practice_id;
    }

    $get_practice_name = Practices::where('id', $practice_id)->first();
    $admin_user = Users::where('id', session()->get('userid'))->first();
    $admin_name = $admin_user ? $admin_user->f_name . ' ' . $admin_user->l_name : 'Administrator';

    // Sanitize inputs
    $fname = sanitizeVariable($request->fname);
    $lname = sanitizeVariable($request->lname);
    $mname = sanitizeVariable($request->mname);
    $suffix = sanitizeVariable($request->suffix);
    $gender = sanitizeVariable($request->gender);
    $email = sanitizeVariable($request->email);
    $dob = sanitizeVariable($request->dob);
    $mob = sanitizeVariable($request->mob);
    $city = sanitizeVariable($request->city);
    $state = sanitizeVariable($request->state); 
    $address = sanitizeVariable($request->address);
    $zipcode = sanitizeVariable($request->zipcode);
    $country_code = sanitizeVariable($request->country_code);
    $surgery_id = sanitizeVariable($request->surgery_id);
    $surgery_date = sanitizeVariable($request->surgery_date);

    // Check if patient already exists
    $existing_patient = Patients::where('mob', $mob)
        ->where('status', 1)
        ->first();

    if ($existing_patient) {
        // Physician logged in
        if (session()->get('role') == 2) {
            if ($existing_patient->provider_id == $provider_id) {
                return response([
                    'message' => 'This patient is already assigned to you.'
                ], 409);
            } else {
                // Assign patient to this physician (optional: update provider_id)
                $patient_id = $existing_patient->pid;
            }
        } else {
            // Admin can assign freely
            $patient_id = $existing_patient->pid;
        }
    } else {
        // New patient → generate UID
        $data = DB::select("SELECT patients.generate_patient_uid('" . $fname . "' , '" . $dob . "', '" . $lname . "') AS id");
        $patient_id = $data[0]->id; 
    }

    DB::beginTransaction();
    try {
        // Only create new patient if doesn't exist
        if (!$existing_patient) {
            $patient_data = [
                'fname' => $fname, 
                'mname' => $mname,
                'lname' => $lname,
                'pid' => $patient_id,
                'mob' => $mob,
                'dob' => $dob,
                'email' => $email,
                'gender' => $gender,
                'practice_id' => $practice_id,
                'provider_id' => $provider_id,
                'city' => $city,
                'state' => $state,
                'address' => $address,
                'country_code' => $country_code,
                'zipcode' => $zipcode,
                'status' => 1,
                'suffix' => $suffix,
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
            ];

            $patient = Patients::createFromRequest($patient_data);
            $patient_id = $patient->pid;
        }

        // Handle surgery if provided
        if(!empty($surgery_id)) { 
            PatientSurgery::create([
                'patient_id' => $patient_id,
                'surgery_id' => $surgery_id,
                'surgery_date' => $surgery_date,
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
                'status' => 1
            ]);

            PatientSurgeryHistory::create([
                'patient_id' => $patient_id,
                'action' => 'Insert',
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
                'record_date' => Carbon::now(),
                'changes' => json_encode([
                    'surgery_id' => $surgery_id,
                    'surgery_date' => $surgery_date,
                ])
            ]);
        }

        // Send consent SMS
        $phoneNumber = $country_code . $mob;
        $text = 'You are receiving this message from Periop Ortho on behalf of '.$get_practice_name->name.'. Reply YES if you consent to receive recurring automated text messages from Periop Ortho. Message and data rates may apply. Text STOP to opt out and HELP for assistance at anytime. Message frequency varies based on interaction. For more information, visit - Perioportho.com/privacy-policy';
        sendTextMessage($phoneNumber, $text, $patient_id, 8, 0);

        $base_url = strtolower(URL::to('/'));

        // Notifications
        if(session()->get('role') == 2) {
            $admins = Users::where('role', 1)
                ->where('status', 1)
                ->pluck('email')
                ->toArray();

            $provider_user = Users::where('id', $provider_id)->first();
            $provider_name = $provider_user ? $provider_user->f_name . ' ' . $provider_user->l_name : 'N/A';

            Mail::send('notification_To_admin', [
                'provider_name' => $provider_name,
                'patient_name' => $fname . ' ' . $lname,
                'email' => $email,
                'mobile' => $mob,
                'base_url' => $base_url, 
            ], function ($message) use ($admins) {
                $message->to($admins)->subject('New Patient Added');
            });
        }

        if ($provider_id != null && session()->get('role') == 1) {
            $provider_user = Users::where('id', $provider_id)
                ->where('status', 1)
                ->first();

            $provider_email = null;
            $provider_name = 'N/A';

            if ($provider_user) {
                $provider_name = $provider_user->f_name . ' ' . $provider_user->l_name;
                $provider_email = $provider_user->email;
            }

            $admin_emails = Users::where('role', 1)
                ->where('status', 1)
                ->pluck('email')
                ->toArray();

            // Email to physician
            if ($provider_email) {
                Mail::send('notification_to_physician', [
                    'provider_name' => $provider_name,
                    'patient_name' => $fname . ' ' . $lname,
                    'email' => $email,
                    'mobile' => $mob,
                    'base_url' => $base_url,
                    'admin_name' => $admin_name,
                    'email_type' => 'physician'
                ], function ($message) use ($provider_email) {
                    $message->to($provider_email)->subject('New Patient Added');
                });
            }

            // Email to all admins
            if (!empty($admin_emails)) {
                Mail::send('notification_to_physician', [
                    'provider_name' => $provider_name,
                    'patient_name' => $fname . ' ' . $lname,
                    'email' => $email,
                    'mobile' => $mob,
                    'base_url' => $base_url,
                    'admin_name' => $admin_name,
                    'email_type' => 'admin'
                ], function ($message) use ($admin_emails) {
                    $message->to($admin_emails)->subject('New Patient Added');
                });
            }
        }

        DB::commit();
        return response(['patient_id' => $patient_id, 'message' => 'Patient saved successfully.'], 200);

    } catch (\Exception $ex) {
        DB::rollBack(); 
        return response(['message' => 'Something went wrong, please try again or contact administrator.!!', 'error' => $ex->getMessage()], 406);
    }
}






    
    public function updatePatientDetails(PatientUpdateRequest $request) { //dd($request->all());
         $patient_Id = sanitizeVariable($request->hidden_patient_id);
        if(session()->get('role')!=2){
            $provider_id = sanitizeVariable($request->provider_id);//session()->get('userid');
            $practice_id = sanitizeVariable($request->practice_id);
        }else{ 
            $provider_id = session()->get('userid');
            $get_phy_prac = Providers::where('physician_id',$provider_id)->get();  
            $provider_id = $get_phy_prac[0]->physician_id;
            $practice_id = $get_phy_prac[0]->practice_id;
        }
        $fname =  sanitizeVariable($request->fname);
        $lname =  sanitizeVariable($request->lname);
        $mname =  sanitizeVariable($request->mname);
        $suffix = sanitizeVariable($request->suffix);
        $gender = sanitizeVariable($request->gender);
        $email =  sanitizeVariable($request->email);
        $dob =  sanitizeVariable($request->dob);
        $mob =  sanitizeVariable($request->mob);
        $country_code = sanitizeVariable($request->country_code);
        $city =  sanitizeVariable($request->city);
        $state =  sanitizeVariable($request->state); 
        $address =  sanitizeVariable($request->address);
        $zipcode =  sanitizeVariable($request->zipcode);
        $patient_data = array(
            'practice_id'                => $practice_id,
            'provider_id'                => $provider_id,
            'fname'                      => $fname, 
            'mname'                      => $mname,
            'lname'                      => $lname,
            'country_code'               => $country_code,
            'mob'                        => $mob,
            'dob'                        => $dob,
            'email'                      => $email,
            'gender'                     => $gender,
            'city'                       => $city,
            'state'                      => $state,
            'address'                    => $address,
            'zipcode'                    => $zipcode,
            'suffix'                     => $suffix,
        ); 
        // dd($patient_data);
        Patients::where('pid',$patient_Id)->update($patient_data);
    }   
    
    public function createvendorlocationpatient(PatientVendorsLocationAddRequest $request){
        // Sanitize all input variables
        $vendor_name      = sanitizeVariable($request->input('vendor_name'));
        $f_name           = sanitizeVariable($request->input('f_name'));
        $l_name           = sanitizeVariable($request->input('l_name'));
        $m_name           = sanitizeVariable($request->input('m_name'));
        $address          = sanitizeVariable($request->input('address'));
        $country_code     = sanitizeVariable($request->input('country_code'));
        $mob              = sanitizeVariable($request->input('mob'));
        $email            = sanitizeVariable($request->input('email'));
        // $vendor_id        = sanitizeVariable($request->input('vendor_id'));
        $vendor_type      = sanitizeVariable($request->input('vendor_type'));
        $tax_id           = sanitizeVariable($request->input('tax_id'));
        $npi_number       = sanitizeVariable($request->input('npi_number'));
        $fax_number       = sanitizeVariable($request->input('fax_number'));
        $hippa_compliment = sanitizeVariable($request->input('hippa_compliment'));
        $status           = sanitizeVariable($request->input('status'));
        $password         = Hash::make(sanitizeVariable($request->input('password')));
        $created_by = session()->get('userid');
        $updated_by = session()->get('userid');

        // DB::beginTransaction();
        // try {
            //create the vendor
            $vendor = Vendors::create([
                'vendor_name' => sanitizeVariable($request->input('vendor_name')),
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
            ]);
            
            // Create the user
            $user = Users::create([
                'f_name'       => $f_name,
                'l_name'       => $l_name,
                'm_name'       => $m_name,
                'role'         => 2,
                'address'      => $address,
                'country_code' => $country_code,
                'number'       => $mob,
                'email'        => $email,
                'password'     => $password,
                'status'       => 1,
                'created_by'   => $created_by,
                'updated_by'   => $updated_by,
            ]);

            // Create the vendor location record
            VendorsLocation::create([
                'vendor_location_id' => $user->id,
                'vendor_id'          => $vendor->id,
                'type'               => $vendor_type,
                'tax_id'             => $tax_id,
                'npi_number'         => $npi_number,
                'hippa_compliment'   => $hippa_compliment,
                'address'            => $address,
                'country_code'       => $country_code,
                'mob'                => $mob,
                'fax_number'         => $fax_number,
                'email'              => $email,
                'status'             => $status,
                'created_by'         => $created_by,
                'updated_by'         => $updated_by,
            ]);
            // dd('submit');
            // DB::commit();
            return redirect()->back()->with('success', 'Vendor created successfully.');
        // } catch (\Exception $e) {
        //         DB::rollBack();
        //         // Log error here if needed
        //         return redirect()->back()->with('error', 'An error occurred while creating the vendor.');
        // }
    }


    public function updateVendorPatientDetails(PatientUpdateVendorRequest $request) { //dd($request->all());
        $patient_Id = sanitizeVariable($request->patient_id);
        $fname =  sanitizeVariable($request->fname);
        $lname =  sanitizeVariable($request->lname);
        $mname =  sanitizeVariable($request->mname);
        $mrn = sanitizeVariable($request->mrn);
        $gender = sanitizeVariable($request->gender);
        // $email =  sanitizeVariable($request->email);
        $dob =  sanitizeVariable($request->dob);
        $mob =  sanitizeVariable($request->mob);
        $country_code = sanitizeVariable($request->country_code);
        $city =  sanitizeVariable($request->city);
        $state =  sanitizeVariable($request->state); 
        $address =  sanitizeVariable($request->address);
        $zipcode =  sanitizeVariable($request->zipcode);
        $physician_notes =  sanitizeVariable($request->physician_notes);
        $vendor_service_id =  sanitizeVariable($request->vendor_service_id);
        $vendor_service_location_id =  sanitizeVariable($request->vendor_service_location_id);
        $user = session()->get('userid');
        // $devices = $request->input('devices'); // This will be an array
        // OR if using the hidden field:
        $devices = json_decode($request->input('selectedcheckbox'), true);

        //mail details 
        $fetchVendorUserId = VendorsLocation::where('id',$vendor_service_location_id)->get();
        $userId = $fetchVendorUserId[0]->vendor_location_id;
        $userDetails = Users::where('id',$userId)->get();
        $vendor_Mail = $userDetails[0]->email;
        $vendor_Name = $userDetails[0]->f_name.' '.$userDetails[0]->l_name;

        $patient_data = array(
            'pid'                        => $patient_Id,
            'fname'                      => $fname, 
            'mname'                      => $mname,
            'lname'                      => $lname,
            'country_code'               => $country_code,
            'mob'                        => $mob, 
            'dob'                        => $dob,
            // 'email'                      => $email,
            'gender'                     => $gender,
            'city'                       => $city,
            'state'                      => $state,
            'address'                    => $address,
            'zipcode'                    => $zipcode,
            'mrn'                        => $mrn,
            'updated_by'                 => $user,
        ); 
        // Merge patient data and vendor data
        $combinedData = array_merge($patient_data, [
            'patient_id'                 => $patient_Id,
            'vendor_service_id'          => $vendor_service_id,
            'vendor_service_location_id' => $vendor_service_location_id,
            'devices'                    => json_encode($devices), // save as JSON string
            'physician_notes'            => $physician_notes,
            // 'status'                     => 1,
            'created_by'                 => $user,
        ]);

       // dd($patient_data);
       $data = array( 
        'email' => $vendor_Mail, 
        'vendor_name'  => $vendor_Name, 
        'patient_name' => $fname.' '.$lname, 
        'url'   => '', //$base_url_data.'/password/reset?token='.$chk_attempts->token.'&login_as=2',
        // 'link'  => $base_url_data.'/login'
         );
        try{

            $data['message'] = 'Hi '. $data["name"];
            
            $mailData = [
                'title' => 'Vendor Mail',
                'body' => $data['message'],
                'message' => json_encode($devices).' this is from periOp',
                'button_text' => 'Device',
                'button_url' => $data["url"],
                'link' => 'Team periOp Ortho'
            ];
            Mail::to($data['email'])->send(new MailPHP($mailData));  
            PatientVendorServices::create($combinedData);
            Patients::where('pid',$patient_Id)->update($patient_data);
        }catch(\Exception $e){
            dd($e);
        }
   }   

}
