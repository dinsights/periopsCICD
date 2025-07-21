<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler; 
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\SchedulerLogHistory;
// use RCare\Org\OrgPackages\Activity\src\Models\Activity;
// use RCare\Org\OrgPackages\Activity\src\Models\PracticeActivity; 
use RCare\System\Http\Controllers\CommonFunctionController;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use RCare\Patients\Models\Patients;
use RCare\System\Traits\DatesTimezoneConversion; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;


class SchedulerTest extends Command
{
    protected $signature = 'test:scheduler {schedulerId} {patient_id} {content_temp_id} {que_temp_id}';
    protected $description = 'Send scheduled message';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    { 
        $schedulerId = $this->argument('schedulerId');
        $patientId = $this->argument('patient_id');
        $content_temp_id = $this->argument('content_temp_id');
        $que_temp_id = $this->argument('que_temp_id');
        
        Log::info('Raw schedulerId argument:', [$this->argument('schedulerId')]);

    
        // Validate and handle null or empty que_temp_id
        $que_temp_id = !empty($que_temp_id) && $que_temp_id !== 'null' ? $que_temp_id : null;

        
        $schedulerId = !empty($schedulerId) && $schedulerId !== 'null' ? $schedulerId : null;
        // dd($schedulerId);

        $patient_details = Patients::where('pid', $patientId)->where('status', 1)->first();

        if ($schedulerId) {
            $scheduler = Scheduler::find($schedulerId);
        
            if (!$scheduler) {
                Log::error("Scheduler ID $schedulerId not found.");
                $this->error("Scheduler ID $schedulerId not found.");
                return 1; // Exit with error
            }
        
            Log::info("Scheduler ID $schedulerId found: ".$scheduler->id);
        }
        

        if (!$patient_details) {
            Log::error('Patient not found or inactive - '.$patientId);
            return 'Patient not found';
        }

        if ($patient_details->text_consent != 1) {
            Log::info('Patient has not given text consent- '.$patientId);
            return 'Patient has not given text consent';
        }

        if ($patient_details->enrollment_consent != 1) {
            Log::info('Patient has not given enrollment consent- '.$patientId);
            return 'Patient has not given enrollment consent';
        }

        $patient_name = $patient_details->fname . ' ' . $patient_details->lname . ' ' . $patient_details->suffix;
        $mob = $patient_details->mob ?? '(766) 652-5828';
        $country_code = $patient_details->country_code ?? '+91';
         // Get the content template from the database
		 if(empty($que_temp_id)&& !empty($content_temp_id)){ 
        	$templateData = DB::table('ren_core.content_templates')
				->where('id', $content_temp_id)
				->select('content', 'file_upload_path')
				->first();
				
			// Decode the content JSON to extract the message
            $content = json_decode($templateData->content, true);

            // Extract the message and clean it up
            $message = isset($content['message']) ? $content['message'] : '';
			
		 }else{
			$templateData = DB::table('ren_core.questionnaire_templates')
				->where('id', $que_temp_id)
				->select('content')
				->first();
			// Decode the content JSON to extract the message
            $content = $templateData->content;

            // Extract the message and clean it up
            $message = isset($content['message']) ? $content['message'] : $content;
		 }

			// if ($templateData) {
            

            // Remove HTML tags and clean up the message
            $cleanMessage = strip_tags($message);

            // Remove any remaining HTML entities like &nbsp;
            $cleanMessage = str_replace('&nbsp;', ' ', $cleanMessage); 

            // Replace [patient_name] placeholder with actual patient name
            $msg_with_name = str_replace('[patient_name]', $patient_name, $cleanMessage);

			if(empty($que_temp_id)&& !empty($content_temp_id)){
            // Get the file upload path 
            $fileUploadPath = $templateData->file_upload_path; 
        
                if (!empty($fileUploadPath)) {
                    $token = CommonFunctionController::encodeTokenForContentPdfURL(
                        $patient_details->pid,
                        $content_temp_id,
                        $schedulerId,
                    ); 
                    
                    // Remove extension from file path
                    $fileUploadPathNoExt = pathinfo($fileUploadPath, PATHINFO_FILENAME); // removes .pdf

                    // Base URL
                    $baseURL = url('/');

                    // Append the file name (without extension) and token to the message
                    $finalMessage = $msg_with_name . "\nFile Path: " . $baseURL . '/uploaded-doc-file/' . $fileUploadPathNoExt . '?token=' . $token;
                } else {
                    $finalMessage = $msg_with_name;
                }
				}else{  
					$finalMessage = $msg_with_name;
				}
                Log::info($finalMessage.'CONTENT TEMPLATE');
            // Display or use the final message as needed
				echo nl2br($finalMessage); // Use nl2br() to preserve line breaks in HTML 


        // Debug or process further 
        //     dd($finalMessage); 
        // } else {
        //     // Handle case where the template is not found
        //     dd('Content template not found.');
        // }

        // Query for decision tree if que_temp_id is not null
        $token = "";
        if (!empty($que_temp_id) && $que_temp_id!=null) {
			$token = CommonFunctionController::encodeTokenForQuestionnaireURL($patientId, $que_temp_id, $schedulerId);
            $take_template_decision_tree = DB::select("
                SELECT p.fname, p.lname, p.suffix, p.mob, p.pid, qt.id as question_id, pss.surgery_date
                FROM ren_core.questionnaire_templates qt
                JOIN patients.patient_new p ON p.pid = ?
                JOIN patients.patient_surgery pss ON p.pid = pss.patient_id
                JOIN ren_core.template_surgeries ts ON qt.id = ts.template_id
                WHERE p.pid = ?
                AND qt.id = ?
                AND p.enrollment_consent = 1
                AND p.status = 1
                AND qt.status = 1
                AND pss.status = 1
                AND p.text_consent = 1
                AND pss.surgery_id = ts.surgery_id
                AND DATE(pss.surgery_date) > CURRENT_DATE
                ORDER BY pss.surgery_date ASC
                LIMIT 1
            ", [$patientId, $patientId, $que_temp_id]);

            if (empty($take_template_decision_tree)) {
                return 'Please add a template for this surgery.';
            }

            $temp_id = $take_template_decision_tree[0]->question_id ?? 0;
            // $url = url('/questionnaire/' . $patientId . '/' . $temp_id);
			$base_url = URL::to('/');
            $url = $base_url.'/questionnaire/'.$token;
            // Prepare your final message with the URL
            $clean_text_message = "$finalMessage $url";
        } else {
            
            // Prepare your final message
            $clean_text_message = $finalMessage;
        }         

        if (empty($country_code) || empty($mob)) {
            Log::info( 'Please add the contact number with country code for of the Patient.');
        } else {
            $receiverNumber = $country_code . $mob;
            $text_message = $clean_text_message; 
            // dd($text_message);
            if($content_temp_id!=''){
                $temp_id = $content_temp_id;
            }else{
                $temp_id = $que_temp_id; 
            }
            // Assuming sendTextMessage is a globally accessible function
            $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0, $token,$schedulerId,$temp_id);
            Log::info('Message sent', ['message' => $msg, 'patientId' => $patientId ]); 
            return $msg;
        }
    }
}