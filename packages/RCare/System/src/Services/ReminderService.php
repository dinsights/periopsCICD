<?php

namespace RCare\System\Services;

use RCare\Org\OrgPackages\DomainFeatures\src\Models\DomainFeatures;
use RCare\Messaging\Models\MessageLog;
use RCare\Patients\Models\PatientQuestionnaire;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReminderService
{
    protected $businessStartTime;
    protected $businessEndTime;
    protected $reminderFrequency;
    protected $templateText;

    public function __construct()
    {
        $domainFeatures = DomainFeatures::first();
        $this->businessStartTime = $domainFeatures->business_start_time;
        $this->businessEndTime = $domainFeatures->business_end_time;
        $this->reminderFrequency = $domainFeatures->reminder_frequency;
        $this->templateText = $domainFeatures->template_text;
    }

    public function processReminders()
    {
        try {
            $pendingQuestionnaires = PatientQuestionnaire::where('submit_status', 0)
                ->where('created_at', '>=', Carbon::now()->subHours(24))
                ->get();

            foreach ($pendingQuestionnaires as $questionnaire) {
                if ($this->shouldSendReminder($questionnaire)) {
                    $this->sendReminder($questionnaire);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error processing reminders: ' . $e->getMessage());
        }
    }

    protected function shouldSendReminder($questionnaire)
    {
        $now = Carbon::now();
        $createdAt = Carbon::parse($questionnaire->created_at);
        
        // Check if within 24 hours
        if ($now->diffInHours($createdAt) >= 24) {
            return false;
        }

        // Check if outside business hours
        $currentTime = $now->format('H:i:s');
        if ($currentTime >= $this->businessStartTime && $currentTime <= $this->businessEndTime) {
            return false;
        }

        // Check reminder frequency
        $lastReminder = MessageLog::where('patient_id', $questionnaire->patient_id)
            ->where('module_id', $questionnaire->template_id)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastReminder) {
            $lastReminderTime = Carbon::parse($lastReminder->created_at);
            return $now->diffInMinutes($lastReminderTime) >= $this->reminderFrequency;
        }

        return true;
    }

    protected function sendReminder($questionnaire)
    {
        try {
            $patient = $questionnaire->patient;
            $message = $this->formatMessage($this->templateText, [
                'user_name' => $patient->fname,
                'due_date' => Carbon::parse($questionnaire->created_at)->addHours(24)->format('Y-m-d H:i')
            ]);

            // Send SMS (implement your SMS service here)
            $messageId = $this->sendSMS($patient->mob, $message);

            // Log the message
            MessageLog::create([
                'message_id' => $messageId,
                'patient_id' => $patient->id,
                'module_id' => $questionnaire->template_id,
                'from_phone' => config('sms.from_number'),
                'to_phone' => $patient->mob,
                'status' => 'sent',
                'message_date' => now(),
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending reminder: ' . $e->getMessage());
            // Notify admin of failure
            $this->notifyAdminOfFailure($questionnaire, $e->getMessage());
        }
    }

    protected function formatMessage($template, $data)
    {
        return str_replace(
            array_map(fn($key) => '{' . $key . '}', array_keys($data)),
            array_values($data),
            $template
        );
    }

    protected function sendSMS($to, $message)
    {
        // Implement your SMS service here
        // This is a placeholder - implement your actual SMS service
        return uniqid();
    }

    protected function notifyAdminOfFailure($questionnaire, $error)
    {
        // Implement admin notification logic here
        Log::error("Failed to send reminder for questionnaire {$questionnaire->id}: {$error}");
    }
} 