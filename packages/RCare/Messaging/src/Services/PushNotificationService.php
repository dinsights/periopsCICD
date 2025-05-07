<?php

namespace RCare\Messaging\Services;

use RCare\Messaging\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class PushNotificationService
{
    protected $webPush;

    public function __construct()
    {
        $this->webPush = new WebPush([
            'VAPID' => [
                'subject' => config('app.url'),
                'publicKey' => config('services.webpush.public_key'),
                'privateKey' => config('services.webpush.private_key'),
            ],
        ]);
    }

    public function sendNotification($subscription, $title, $message, $data = [])
    {
        try {
            Log::info('Attempting to send push notification', [
                'subscription' => $subscription->toArray(),
                'title' => $title,
                'message' => $message
            ]);

            // Ensure the URL and patient data are set in the data
            $notificationData = array_merge([
                'url' => '/messaging/message-log',
                'patient_id' => $data['patient_id'] ?? null,
                'patient_name' => $data['patient_name'] ?? null
            ], $data);

            $payload = json_encode([
                'title' => $title,
                'message' => $message,
                'data' => $notificationData,
                'timestamp' => now()->timestamp
            ]);

            Log::info('Created payload', ['payload' => $payload]);

            $this->webPush->queueNotification(
                Subscription::create([
                    'endpoint' => $subscription->endpoint,
                    'publicKey' => $subscription->public_key,
                    'authToken' => $subscription->auth_token,
                    'contentEncoding' => $subscription->content_encoding,
                ]),
                $payload
            );

            Log::info('Notification queued successfully');

            $results = $this->webPush->flush();
            
            Log::info('Push notification results', ['results' => $results]);

            foreach ($results as $result) {
                if (!$result->isSuccess()) {
                    Log::error('Push notification failed', [
                        'reason' => $result->getReason(),
                        'endpoint' => $result->getRequest()->getUri()->__toString()
                    ]);
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Push notification failed: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    public function sendToAllSubscribers($title, $message, $data = [])
    {
        $subscriptions = PushSubscription::all();
        
        Log::info('Sending to all subscribers', [
            'subscription_count' => $subscriptions->count(),
            'title' => $title,
            'message' => $message
        ]);
        
        foreach ($subscriptions as $subscription) {
            $this->sendNotification($subscription, $title, $message, $data);
        }
    }
} 