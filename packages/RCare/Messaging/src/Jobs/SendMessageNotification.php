<?php

namespace App\Jobs;

use RCare\Messaging\Services\PushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class SendMessageNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $messageId;

    public function __construct($messageId)
    {
        $this->messageId = $messageId;
    }

    public function handle(PushNotificationService $pushService)
    {
        // Get message details
        $message = DB::table('ccm.message_log')
            ->where('message_id', $this->messageId)
            ->first();

        if (!$message) {
            return;
        }

        // Get patient details
        $patient = DB::table('patients.patient_new')
            ->where('id', $message->patient_id)
            ->first();

        if (!$patient) {
            return;
        }

        // Prepare notification data
        $title = 'New Message Received';
        $messageText = "New message from " . $patient->fname . " " . $patient->lname;
        
        $data = [
            'message_id' => $message->message_id,
            'patient_id' => $message->patient_id,
            'timestamp' => $message->created_at
        ];

        // Send notification to all subscribed users
        $pushService->sendToAllSubscribers($title, $messageText, $data);
    }
} 