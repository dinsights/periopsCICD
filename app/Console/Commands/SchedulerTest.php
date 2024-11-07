<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler; 
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\SchedulerLogHistory;
// use RCare\Org\OrgPackages\Activity\src\Models\Activity;
// use RCare\Org\OrgPackages\Activity\src\Models\PracticeActivity; 

use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use RCare\Patients\Models\Patients;
use RCare\System\Traits\DatesTimezoneConversion; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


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

        $patient_details = Patients::where('pid', $patientId)->where('status', 1)->first();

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
            $take_content_template = DB::table('ren_core.content_templates')
                ->where('id', $content_temp_id)
                ->value('content');

            // Decode the content JSON to extract the message
            $templateData = json_decode($take_content_template, true);

            // Access the 'message' field and clean it up
            $message = isset($templateData['message']) ? $templateData['message'] : '';

            // Remove HTML tags and clean up the message
            $cleanMessage = strip_tags($message);

            // Remove any remaining HTML entities like &nbsp;
            $cleanMessage = str_replace('&nbsp;', ' ', $cleanMessage);

            // Replace [patient_name] placeholder with actual patient name
            $msg_with_name = str_replace('[patient_name]', $patient_name, $cleanMessage);


        $take_template_decision_tree = DB::select("
            SELECT p.fname, p.lname, p.suffix, p.mob, p.pid, qt.id as question_id, pss.surgery_date
            FROM ren_core.questionnaire_templates qt
            JOIN patients.patient_new p ON p.pid = ?
            JOIN patients.patient_surgery pss ON p.pid = pss.patient_id
            WHERE p.pid = ?
            and pss.surgery_id = ?
              AND p.enrollment_consent = 1
              and p.status = 1
              and qt.status = 1
              and pss.status = 1
              AND p.text_consent = 1
              AND pss.surgery_id = qt.surgery
              AND DATE(pss.surgery_date) > CURRENT_DATE
            ORDER BY pss.surgery_date ASC
            LIMIT 1
        ", [$patientId, $patientId, $schedulerId]);

        if (empty($take_template_decision_tree)) {
            return 'Please add a template for this surgery.';
        }

        $temp_id = $take_template_decision_tree[0]->question_id ?? 0;
        $url = url('/questionnaire/' . $patientId . '/' . $temp_id);
        
        // Prepare your final message with the URL
        $clean_text_message = "$msg_with_name $url";
        dd($clean_text_message);

        if (empty($country_code) || empty($mob)) {
            return 'Please add the contact number with country code for Question Link.';
        } else {
            $receiverNumber = $country_code . $mob;
            $text_message = $clean_text_message;
            // dd($text_message);
            // Assuming sendTextMessage is a globally accessible function
            $msg = sendTextMessage($receiverNumber, $text_message, $patientId, 8, 0);

            Log::info('Message sent', ['message' => $msg, 'patientId' => $patientId ]); 
            return $msg;
        }
    }
}
