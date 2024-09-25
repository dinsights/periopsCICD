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
use RCare\Org\OrgPackages\Providers\src\Models\Providers;
use RCare\Org\OrgPackages\Configuration\src\Models\Configurations;
use RCare\Patients\Models\Patients;
use RCare\Patients\Models\PatientSurgery;
use RCare\Patients\Http\Requests\PatientAddRequest;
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

    public function fetching(Request $request){
        $patient_id   = sanitizeVariable($request->route('id'));
        $patient = Patients::with('practices')->where('pid',$patient_id)->get();
        // dd($patient[0]->practices['name']);
        return view('Patients::patient.patient-details', compact('patient'));
    }
  
    public function getTemplateQuestion($patientId ,$moduleId, $componentId, $stageID, $stepId){
        $question = QuestionnaireTemplate::where('module_id',$moduleId)->where('component_id',$componentId)->where('status',1)->orderBy('sequence','asc')->get();
        $genQuestion = QuestionnaireTemplatesUsageHistory::where('patient_id', $patientId)->where('module_id', $moduleId)->where('contact_via', 'decisiontree')->where('step_id', 0)->where('stage_code', $stepId)->whereMonth('updated_at', date('m'))->whereYear('updated_at', date('Y'))->get();  
        $data['question'] = $question;
        $data['genQuestion'] = $genQuestion;
        return response()->json($data);
    }


    public function sendTreeQuestions(Request $request){
        $patientId  = sanitizeVariable($request->route('id')); 
        $base_url = strtolower(URL::to('/')); 
        // dd($patientId);
        $patient_details = Patients::where('pid',$patientId)->get(); 

        if($patient_details[0]->text_consent != 1){
            return response(['Message' =>'Patient has not given consent to send text message']);
        } else if($patient_details[0]->enrollment_consent != 1){
            return response(['Message' =>'Patient has not given consent to Enrollment']);
        }

        $patient_name =$patient_details[0]->fname.' '.$patient_details[0]->lname;
        $mob = $patient_details[0]->mob;
        $country_code = $patient_details[0]->country_code;
        $take_template_decision_tree =  DB::select("select p.fname , p.lname,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
                                        from ren_core.questionnaire_templates qt , patients.patient_new p , 
                                        (select * from patients.patient_surgery ps where ps.patient_id ='".$patientId."'
                                        and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
                                        where p.pid= '".$patientId."' and p.pid = pss.patient_id
                                        and p.enrollment_consent = 1 and text_consent= 1
                                        and pss.surgery_id = qt.surgery  limit 1");
        //dd($take_template_decision_tree);

        if(!empty($take_template_decision_tree)){
            $temp_id = $take_template_decision_tree[0]->question_id;
        }else{
            $temp_id = 0;
        }
       
        $url = $base_url.'/questionnaire/'.$patientId.'/'.$temp_id;
        // dd($url);
        if(($country_code=="" || $country_code==null) || ($mob=="" || $mob==null)){
            return response(['Message' =>"Please ask administrator to add the contact number with country code for Question Link."]);
        }else{
             $receiverNumber = $country_code.''.$mob;
             $text_message = "Hello ".$patient_name.", This message is sent from PeriOps Ortho Team. We would request you to please fill up the survey on the following link. ".$url;//"Please answer the following questions. Url - .'/patients/send-questions-render/'.$patientId.' from PeriOps.";
             $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0);
             return response(['Message' =>$msg]);
        }
    }

        
    // public function sendTreeQuestions(Request $request){
    //     $base_url = strtolower(URL::to('/'));
    //     $patientId  = sanitizeVariable($request->route('id')); 
    //     $patient_details = Patients::where('pid',$patientId)->get(); 
    //         $email = $patient_details[0]->email;
    //         $firstName = $patient_details[0]->f_name;
    //         $moduleId = 8;
    //         $componentId = 0;
    //         $patient_id =0;
    //         $step_id=0;
        
    //      $data = array(
    //         'email'=>$email, 
    //         'name'=>$firstName, 
    //         'url'=> $base_url.'/withoutLoginQuestionnaire/'.$patientId,
    //         'link'=> $base_url
    //     );
    //     // dd($data);
    //     // try{
    //         $data['message'] = 'Hi '. $data["name"];
            
    //         $mailData = [
    //             'title' => 'PeriOps Questionnaire',
    //             'body' => $data['message'],
    //             'message' => 'Multifactor authentication login code is '.$data["url"].' from RCARE.',
    //             'button_text' => '',
    //             'button_url' => '',
    //             'link' => 'Team Renova'
    //         ];
    
    //         Mail::to($data['email'])->send(new MailPHP($mailData));

    //         // $type = 'MFA';
    //         // $email_msg  = '<h5>Hi  ' . $data["name"].', </h5> 
    //         // <p>Multifactor authentication forget password code is '.$data["url"].' from RCARE "</p> 
    //         // <a>Team Renova</a>';
    //         // $content = strip_tags($email_msg);
    //         // $sent_type = 'email'; 
    //         // $sent_to = $email;
    //         // $message_id ='';
    //         // $msg_status='';
    //         // $response['success']='y';
    //         // $response['url']='';
    //         // $response['message']='OTP has been sent on your email, Please check your email';
    //         // $response['message_id'] = ''; 
        
    //     // }catch(\Exception $e){
    //     //     // dd($e); 
    //     //     $response['message_id'] = ''; 
    //     //     $response['success']='n';
    //     //     $response['url']='';//password_reset
    //     //     $response['message']='We are currently not able to deliver the email, kindly use only text for authentication method';
    //     // }
    //     // Users::where('id',$id)->update(['otp_date'=>Carbon::now()]); 
    //     return array(['mob'=>'/'.$email,'userid_otp'=>$patientId,'sucsses'=>$response['success'],
    //     'msg'=>$response['message'],'message_id'=>$response['message_id']
    //     ]);
    
    // }
    
    public function changeStatusPatientSurgeryData(Request $request){
        $id = sanitizeVariable($request->id);  
        $row = PatientSurgery::find($id);
        $row->status=!$row->status;
        $row->save();
        // $PatientSurgery = (PatientSurgery::self($id) ? PatientSurgery::self($id)->population() : "");
        // return $PatientSurgery;
    } 
    public function savePatientEnrollmentConsent(Request $request){ 
    $patient_id   = sanitizeVariable($request->route('id'));
       DB::beginTransaction();
        try {
                $enrollment_consent = array(
                    'patient_id'   => $patient_id,
                    'enrollment_consent' => 1
                );
                Patients::where('pid',$patient_id)->update($enrollment_consent);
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
        return view('Theme::layouts_2.to-do-master-enrollment-questions',compact('patient')); 
    }
    
    public function savePatientEnrolQuestion(Request $request){ 
    $patient_id   = sanitizeVariable($request->route('id'));
       DB::beginTransaction();
        try {  
                $enrollment_question = array(
                    'patient_id'   => $patient_id,
                    'diabetes' => sanitizeVariable($request->diabetes),
                    'blood_presure' => sanitizeVariable($request->blood_presure),
                    'smoke' => sanitizeVariable($request->smoke),
                    'any_medications' => sanitizeVariable($request->any_medications),
                    'updated_by'   => session()->get('userid'),
                );
                Patients::where('pid',$patient_id)->update($enrollment_question);

                if(sanitizeVariable($request->any_medications)==1){
                    $medication_name = array(
                        'patient_id'   => $patient_id,
                        'medications'  => sanitizeVariable($request->medications),
                        'created_by'   => session()->get('userid'),
                        'updated_by'   => session()->get('userid'),
                        'status'       => 1
                    );
                    PatientMedication::create($medication_name);
                }
            DB::commit();
            return response(['patient_id' =>$patient_id]); 
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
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
   
    public function index() {
        return view('Patients::patient.patient-list'); 
    }

    public function withoutLoginQuestionnaire(Request $request) {
        $patient_id   = sanitizeVariable($request->route('id'));
        // dd($patient_id);
        $this->generateTemporaryUrl($patient_id); 
        $patient = Patients::with('practices')->where('pid',$patient_id)->get();
        $take_template_decision_tree = DB::select("select p.fname , p.lname,  p.mob , p.pid, qt.id as question_id, pss.surgery_date
                                        from ren_core.questionnaire_templates qt , patients.patient_new p , 
                                        (select * from patients.patient_surgery ps where ps.patient_id ='".$patient_id."'
                                        and date(ps.surgery_date) > current_date order by surgery_date asc limit 1) pss
                                        where p.pid= '".$patient_id."' and p.pid = pss.patient_id 
                                        and p.enrollment_consent = 1 and text_consent= 1
                                        and pss.surgery_id = qt.surgery  limit 1");
        // dd($take_template_decision_tree);
        if(!empty($take_template_decision_tree)){
            $temp_id = $take_template_decision_tree[0]->question_id;
        }else{
            $temp_id = 0;
        }
        return view('Theme::layouts_2.to-do-master-withoutsidebar',compact('patient','temp_id')); 
    }

/*
    public function fetchPatientDetails(Request $request)
    {
        $uid       = sanitizeVariable($request->route('patient_id'));
        $module_id = sanitizeVariable($request->route('module_id'));
        $patient =  Patients::with('patientServices', 'patientServices.module')->where('id', $uid)->get();
        $patient_services = PatientServices::with('module')->where('patient_id', $uid)->distinct()->get() //->pluck('module_id')
            ->toArray();
        $age = empty($patient[0]->dob) ? '' : age($patient[0]->dob);
        $patient_demographics = PatientDemographics::where('patient_id', $uid)->latest()->first();
        $gender = isset($patient_demographics) ? $patient_demographics->gender : '';
        $military_status = isset($patient_demographics) ? $patient_demographics->military_status : '';
        $PatientAddress = PatientAddress::where('patient_id', $uid)->latest()->first();
        $consent_to_text = $patient[0]->consent_to_text;
        // dd(is_null($PatientAddress->add_2));
        $add_1 = empty($PatientAddress) ? '' : $PatientAddress->add_1;
        $add_2 = (empty($PatientAddress) or is_null($PatientAddress->add_2) )? '' : $PatientAddress->add_2;		
        $city = empty($PatientAddress) ? '' : $PatientAddress->city;
        $state = empty($PatientAddress) ? '' : $PatientAddress->state;
        $zipcode = empty($PatientAddress) ? '' : $PatientAddress->zipcode;
        $services = Module::where('patients_service', 1)->get();
        $UserPatients = UserPatients::with('users_assign_to')->where('patient_id', $uid)->where('status', 1)->latest()->first();

        $caremanager_name = empty($UserPatients['users_assign_to']) ? '' : $UserPatients['users_assign_to']->f_name . ' ' . $UserPatients['users_assign_to']->l_name;
        $patient_providers = PatientProvider::where('patient_id', $uid)
            ->with('practice')->with('provider')->with('users')
            ->where('provider_type_id', 1)->where('is_active', 1)->orderby('id', 'desc')
            ->first();
        $practice_id = empty($patient_providers->practice_id) ? '' : $patient_providers->practice_id;
        $billable    = empty($patient_providers->practice['billable']) ? 0 : $patient_providers->practice['billable'];
        $practice_threshold_exist = empty($practice_id) ? '' : PracticeThreshold::where('practice_id', $practice_id)->orderby('id', 'desc')->limit(1)->first();
        $practice_emr  = empty($patient_providers->practice_emr) ? '' : $patient_providers->practice_emr;
        $practice_name = empty($patient_providers['practice']->name) ? '' : $patient_providers['practice']->name;
        $provider_name = empty($patient_providers['provider']->name) ? '' : $patient_providers['provider']->name;
        $patient_enroll_date = PatientServices::latest_module($uid, $module_id);
        $suspended_from = empty($patient_enroll_date[0]->suspended_from) || $patient_enroll_date[0]->suspended_from == 'null' ? '' : date('m-d-Y', strtotime($patient_enroll_date[0]->suspended_from));
        $suspended_to = empty($patient_enroll_date[0]->suspended_to) || $patient_enroll_date[0]->suspended_to == 'null' ? '' : date('m-d-Y', strtotime($patient_enroll_date[0]->suspended_to));
        $date_enrolled = empty($patient_enroll_date[0]->date_enrolled) ? '' : strtok($patient_enroll_date[0]->date_enrolled, ' '); //date('m-d-Y',strtotime($patient_enroll_date[0]->date_enrolled));
        $previous_month_time_spend = CommonFunctionController::getCcmPreviousMonthNetTime($uid, $module_id);
        $last_time_spend                = CommonFunctionController::getCcmNetTime($uid, $module_id);
        $non_billabel_time_db              = CommonFunctionController::getNonBillabelTime($uid, $module_id);
        $billable_time_db                = CommonFunctionController::getCcmMonthlyNetTime($uid, $module_id);
        $non_billabel_time = empty($non_billabel_time_db) ? '00:00:00' : $non_billabel_time_db;
        $billable_time = empty($billable_time_db) ? '00:00:00' : $billable_time_db;
        $personal_notes = (PatientPersonalNotes::latest($uid, 'patient_id') ? PatientPersonalNotes::latest($uid, 'patient_id')->population() : "");
        $research_study = (PatientPartResearchStudy::latest($uid, 'patient_id') ? PatientPartResearchStudy::latest($uid, 'patient_id')->population() : "");
        $patient_threshold = (PatientThreshold::latest($uid, 'patient_id') ? PatientThreshold::latest($uid, 'patient_id')->population() : "");
        //dd($patient_threshold);
        $systolichigh = empty($patient_threshold) ? '' : $patient_threshold['static']['systolichigh'];
        $systoliclow = empty($patient_threshold) ? '' : $patient_threshold['static']['systoliclow'];

        $diastolichigh = empty($patient_threshold) ? '' : $patient_threshold['static']['diastolichigh'];
        $diastoliclow = empty($patient_threshold) ? '' : $patient_threshold['static']['diastoliclow'];

        $bpmhigh = empty($patient_threshold) ? '' : $patient_threshold['static']['bpmhigh'];
        $bpmlow = empty($patient_threshold) ? '' : $patient_threshold['static']['bpmlow'];

        $oxsathigh = empty($patient_threshold) ? '' : $patient_threshold['static']['oxsathigh'];
        $oxsatlow = empty($patient_threshold) ? '' : $patient_threshold['static']['oxsatlow'];

        $glucosehigh = empty($patient_threshold) ? '' : $patient_threshold['static']['glucosehigh'];
        $glucoselow = empty($patient_threshold) ? '' : $patient_threshold['static']['glucoselow'];

        $temperaturehigh = empty($patient_threshold) ? '' : $patient_threshold['static']['temperaturehigh'];
        $temperaturelow = empty($patient_threshold) ? '' : $patient_threshold['static']['temperaturelow'];

        $weighthigh = empty($patient_threshold) ? '' : $patient_threshold['static']['weighthigh'];
        $weightlow = empty($patient_threshold) ? '' : $patient_threshold['static']['weightlow'];

        $spirometerfevhigh = empty($patient_threshold) ? '' : $patient_threshold['static']['spirometerfevhigh'];
        $spirometerfevlow = empty($patient_threshold) ? '' : $patient_threshold['static']['spirometerfevlow'];

        $spirometerpefhigh = empty($patient_threshold) ? '' : $patient_threshold['static']['spirometerpefhigh'];
        $spirometerpeflow = empty($patient_threshold) ? '' : $patient_threshold['static']['spirometerpeflow'];

        if (PatientDevices::where('patient_id', $uid)->where('status', 1)->exists()) {
            $allreadydevice = 1;
        } else {
            $allreadydevice = 0;
        }

        $PatientDevices = PatientDevices::where('patient_id', $uid)->orderby('id', 'desc')->first();

        $device_code = empty($PatientDevices->device_code) ? '' : $PatientDevices->device_code;

        $device_status = empty($PatientDevices->shipping_status) ? '' : $PatientDevices->shipping_status;


        $rpmDevices = (PatientDevices::with('devices')->where('patient_id', $uid)->where('status', 1) ? PatientDevices::with('devices')->where('patient_id', $uid)->where('status', 1)->orderBy('created_at', 'desc')->get() : " ");

        if (isset($rpmDevices[0]->vital_devices)) {

            $data = json_decode($rpmDevices[0]->vital_devices);
            $show_device = "";

            for ($j = 0; $j < count($data); $j++) {

                if (property_exists($data[$j], "vid")) {
                    // Access properties using -> operator since $data[$j] is an object
                    $dev = Devices::where('id', $data[$j]->vid)->where('status', '1')->orderby('id', 'asc')->first();
                    if (!empty($dev)) {
                        $parts = explode(" ", $dev->device_name);
                        $devices = implode('-', $parts);

                        $filename = RPMProtocol::where("device_id", $data[$j]->vid)->where('status', '1')->first();
                        if (!empty($filename)) {
                            $filenames = $filename->file_name;
                            $btn = '<a href="' . $filenames . '" target="_blank" title="Start" id="detailsbutton">Protocol</a>';

                            $show_device .= $dev->device_name . " (" . $btn . "), ";
                        }
                    }
                }
            }

            $patient_assign_device = rtrim($show_device, ', ');
        } else {
            $patient_assign_device = "";
        }

        //dd($practice_threshold_exist->systolichigh);

        if (PatientServices::where('patient_id', $uid)->where('status', 1)->where('module_id', 2)->exists()) {
            $enroll_in_rpm   = 1;
        } else {
            $enroll_in_rpm   = 0;
        }

        return [
            'patient'               => $patient,
            'patient_services'      => $patient_services,
            'gender'                => $gender,
            'military_status'       => $military_status,
            'age'                   => $age,
            'PatientAddress'        => $PatientAddress,
            'add_1'                 => $add_1,
            'add_2'                 => $add_2,
            'city'                  => $city,
            'state'                 => $state,
            'zipcode'               => $zipcode,
            'date_enrolled'         => $date_enrolled,
            'suspended_from'        => $suspended_from,
            'suspended_to'          => $suspended_to,
            'provider_name'         => $provider_name,
            'practice_emr'          => $practice_emr,
            'practice_name'         => $practice_name,
            // 'UserPatients' => $UserPatients,
            'caremanager_name'      => $caremanager_name,
            'patient_enroll_date'   => $patient_enroll_date,
            'device_code'           => $device_code,
            'device_status'         => $device_status,
            'non_billabel_time'     => $non_billabel_time,
            'billable_time'         => $billable_time,
            'personal_notes'        => $personal_notes,
            'research_study'        => $research_study,
            // 'patient_threshold'=>$patient_threshold
            'systolichigh'          => $systolichigh,
            'systoliclow'           => $systoliclow,
            'diastolichigh'         => $diastolichigh,
            'diastoliclow'          => $diastoliclow,
            'bpmhigh'               => $bpmhigh,
            'bpmlow'                => $bpmlow,
            'oxsathigh'             => $oxsathigh,
            'oxsatlow'              => $oxsatlow,
            'glucosehigh'           => $glucosehigh,
            'glucoselow'            => $glucoselow,
            'weighthigh'            => $weighthigh,
            'weightlow'             => $weightlow,
            'temperaturehigh'       => $temperaturehigh,
            'temperaturelow'        => $temperaturelow,
            'spirometerfevhigh'     => $spirometerfevhigh,
            'spirometerfevlow'      => $spirometerfevlow,
            'spirometerpefhigh'     => $spirometerpefhigh,
            'spirometerpeflow'      => $spirometerpeflow,
            'patient_assign_device' => $patient_assign_device,
            'consent_to_text'       => $consent_to_text,
            'allreadydevice'        => $allreadydevice,
            'billable'              => $billable,
            'enroll_in_rpm'         => $enroll_in_rpm
        ];
    }
   */

    public function fetchPatients(Request $request)
    {    
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_date = sanitizeVariable($request->route('surgery_date'));
        $que_status = sanitizeVariable($request->route('que_status'));
        $logged_in_id = session()->get('userid'); 
        $role = session()->get('role');
        if($role == 2){
            $provider = $logged_in_id;
            $get_details = Providers::where('physician_id',$provider)->where('is_active',1)->get();
            // dd($get_details);
            $practice = $get_details[0]->practice_id;
        
        }else{
             $provider = sanitizeVariable($request->route('provider_id'));
             $practice = sanitizeVariable($request->route('practice_id'));
        }
        // dd($surgery_date);
        // $questionnairestatus = sanitizeVariable($request->route('questionnairestatus'));
        if ($role!= 2) {
            $qry = "select distinct p.pid,p.fname,p.lname,p.mname,p.email,p.mob,p.dob,pp.name as pracname,
            p.total_ques_resp,p.pending_ques_resp,s.name,ps1.surgery_date from patients.patient_new as p 
            left join (SELECT ps.patient_id, ps.surgery_id, ps.surgery_date
                FROM patients.patient_surgery ps
                WHERE ps.id = (
                    SELECT MAX(ps2.id)
                    FROM patients.patient_surgery ps2
                    WHERE ps2.patient_id = ps.patient_id
                )) as ps1 on ps1.patient_id=p.pid
            left join ren_core.practices as pp on pp.id = p.practice_id
            left join ren_core.surgery as s on s.id = ps1.surgery_id
            where 1=1 ";
            // Add search filters conditionally
            if (($patient)!='null') {
                $qry .= " AND p.id = $patient";
            }
            if (($practice)!='null') {
                $qry .= " AND p.practice_id= $practice";
            }
            if (($provider)!='null') {
                $qry .= " AND p.provider_id = $provider";
            }
            if (($surgery_date)!='null') {
                $qry .= " AND ps1.surgery_date = '".$surgery_date."'";
            }
            if (($que_status)!='null') {
                $qry .= " AND p.que_status = $que_status";
            }
        
            // Group by clause
            $qry .= " GROUP BY p.pid, p.fname, p.lname, p.mname, p.email, p.mob, p.dob,pp.name, p.total_ques_resp, p.pending_ques_resp, s.name, ps1.surgery_date";
   
        }else{
            $qry = "select distinct p.pid,p.fname,p.lname,p.mname,p.email,p.mob,p.dob,pp.name as pracname,
            p.total_ques_resp,p.pending_ques_resp,s.
            ,ps1.surgery_date from patients.patient_new as p 
            left join (SELECT ps.patient_id, ps.surgery_id, ps.surgery_date
                FROM patients.patient_surgery ps
                WHERE ps.id = (
                    SELECT MAX(ps2.id)
                    FROM patients.patient_surgery ps2
                    WHERE ps2.patient_id = ps.patient_id
                )) as ps1 on ps1.patient_id=p.pid
            left join ren_core.practices as pp on pp.id = p.practice_id
            left join ren_core.surgery as s on s.id = ps1.surgery_id
            where 1=1"; //p.provider_id = '".$logged_in_id."'
            // Add search filters conditionally
            if (($patient)!='null') { 
                $qry .= " AND p.id = $patient ";
            }  
            if (($practice)!='null') {
                $qry .= " AND p.practice_id= $practice ";
            }
            if (($provider)!='null') {
                $qry .= " AND p.provider_id = $logged_in_id ";
            }
            if (($surgery_date)!='null') {
                $qry .= " AND ps1.surgery_date = '".$surgery_date."' ";
            }
            if (($que_status)!='null') {
                $qry .= " AND p.que_status = $que_status ";
            }
        
            // Group by clause
            $qry .= " GROUP BY p.pid, p.fname, p.lname, p.mname, p.email, p.mob, p.dob,pp.name, p.total_ques_resp, p.pending_ques_resp, s.name, ps1.surgery_date";

        }
        // dd($qry);
        $data = DB::select($qry);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) { 
                $btn = '<a href="patientdetails/'.$row->pid.' "title="Start" ><i class="text-20 i-Next1" style="color: #2cb8ea;"></i></a>';
                $btn = $btn. '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'" data-original-title="Edit" class="edit" 
                title="info"><i class=" editform i-eyes"></i></a>';   
                return $btn;
            })
            ->addColumn('add', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'" 
                data-original-title="Edit" class="surgeryPatient" id = "surgeryPatient" title="Edit"> <i class="btn btn-success btn-sm add i-Add"></i></a>';  
                return $btn;
            })
            ->addColumn('questions', function ($row) {
                $btn = '<a href="javascript:void(0)" onClick="sentQuestions('.$row->pid.')" data-toggle="tooltip"  data-id="'.$row->pid.'" 
                data-original-title="Sent Questions" class="btn btn-success btn-sm" id = "sentQuestions" title="Sent Questions">Send</a>';  
                return $btn;
            })
            
            ->rawColumns(['action', 'add','questions']) 
            ->make(true); 
    } 
    
 

    public function savePatientSurgeryData(Request $request){
        $surgery              = sanitizeVariable($request->surgery_id);
        $surgery_date         = sanitizeVariable($request->surgery_date);
        $patient_id           = sanitizeVariable($request->patient_id);
        $value     = $surgery[0];
        $dt_img    = $surgery_date[0];
        DB::beginTransaction();
        try {
            foreach ($surgery as $key => $values) {
                if ($surgery_date[$key] != '') {
                    $t = $surgery_date[$key] . ' 00:00:00';
                } else {
                    $t = null;
                }
                if ($values != '') {
                    $surgery_data = array(
                        'patient_id'   => $patient_id,
                        'surgery_id'      => $values,
                        'surgery_date' => $t,
                        'created_by'   => session()->get('userid'),
                        'updated_by'   => session()->get('userid'),
                        'status'       => 1
                    );
                    PatientSurgery::create($surgery_data);
                }
            }
            DB::commit();
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }

    public function getPatientSurgeryData(Request $request){

        $patientId = sanitizeVariable($request->route('id'));
        // dd($patientId);
        $configTZ     = config('app.timezone');
        $userTZ       = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');

        $data  =  DB::table('patients.patient_surgery as ps')
                ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
                ->where('ps.patient_id', $patientId)//1440077723
                ->where('ps.status', 1)
                ->select('ps.id','s.name','ps.surgery_date')
                ->get();
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
            //  $btn = '<a href="javascript:void(0)" data-toggle="tooltip" onclick="editFunction('.$row->id.')" ><i class="i-Pen-4" style="color: #2cb8ea;"></i></a>';
             $btn = '<i id="labdelid" class="i-Close" onclick="deleteFunction('.$row->id.')" title="Delete Surgery" style="color: red; cursor: pointer;"></i>';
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
 
    public function savePatientInfo(Request $request){
        
    }
    public function getCountryCode(Request $request){
        $state = DB::select("select * from patients.countries order by countries_name asc");
        return response()->json($state);
    }
 
 
    public function savepatientRegistration(PatientAddRequest $request) { //
    if(session()->get('role')!=2){
        $provider_id = session()->get('userid');
        $practice_id = sanitizeVariable($request->practice_id);
    }else{
        $get_phy_prac = Providers::where('physician_id',$provider_id)->get();  
        $provider_id = $get_phy_prac[0]->physician_id;
        $practice_id = $get_phy_prac[0]->practice_id;
    }
    $fname =  sanitizeVariable($request->fname);
    $lname =  sanitizeVariable($request->lname);
    $mname =  sanitizeVariable($request->mname);
    $gender = sanitizeVariable($request->gender);
    $email =  sanitizeVariable($request->email);
    $dob =  sanitizeVariable($request->dob);
    $mob =  sanitizeVariable($request->mob);
    $city =  sanitizeVariable($request->city);
    $state =  sanitizeVariable($request->state);
    $address =  sanitizeVariable($request->address);
    $zipcode =  sanitizeVariable($request->zipcode);
    $country_code = sanitizeVariable($request->country_code);
    $data     = DB::select("SELECT patients.generate_patient_uid('" . $fname . "' , '" . $dob . "', '" . $lname . "') AS id");
    $uid      = $data[0]->id;
    $patient_id = $uid;
    // DB::beginTransaction();
    // try{
            $patient_data = array(
                'fname'                      => $fname, 
                'mname'                      => $mname,
                'lname'                      => $lname,
                'pid'                        => $uid,
                'mob'                        => $mob,
                'dob'                        => $dob,
                'email'                      => $email,
                'gender'                     => $gender,
                'practice_id'                => $practice_id,
                'provider_id'                => $provider_id,
                'city'                       => $city,
                'state'                      => $state,
                'address'                    => $address,
                'country_code'               => $country_code,
                'zipcode'                    => $zipcode,
                'status'                     => 1,
            ); 
            // dd($patient_data);
            $patient_data['created_by'] = session()->get('userid');
            $patient_data['updated_by'] = session()->get('userid');
            $patient    = Patients::createFromRequest($patient_data);
            $patient_id = $patient->pid;
            $phoneNumber = $country_code.''.$mob;
            $text = 'By providing your phone number, you consent to receive recurring automated text messages from PeriOps Ortho. Message and data rates may apply. Consent is not required for purchase. Text STOP to opt out and HELP for assistance. Message frequency varies based on interaction. For more information, visit https://www.perioportho.com/privacy-policy.';
            sendTextMessage($phoneNumber, $text, $patient_id, 8, 0);
            // DB::commit();
            // // return response(['patient_id' =>$patient_id]);
        // } catch (\Exception $ex) {
        //     DB::rollBack();
        //     return response(['message' => 'Something went wrong, please try again or contact administrator.!!'], 406);
        // }

    }
   

}
