<?php

namespace RCare\Messaging\Services;

use RCare\Messaging\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\Notification;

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
                'subscription_id' => $subscription->id,
                'title' => $title,
                'message' => $message,
                'data' => $data
            ]);

            $payload = [
                'title' => $title,
                'message' => $message,
                'data' => array_merge($data, [
                    'url' => '/messaging/message-log',
                    'isSingleUser' => isset($data['patient_id']) && !empty($data['patient_id'])
                ])
            ];

            Log::info('Created notification payload', ['payload' => $payload]);

            // Create subscription object
            $subscriptionObj = Subscription::create([
                'endpoint' => $subscription->endpoint,
                'publicKey' => $subscription->public_key,
                'authToken' => $subscription->auth_token,
                'contentEncoding' => $subscription->content_encoding
            ]);

            // Queue the notification
            $result = $this->webPush->queueNotification(
                $subscriptionObj,
                json_encode($payload)
            );

            Log::info('Queued notification', ['result' => $result]);

            // Flush the queue to send the notification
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
            Log::error('Error sending push notification', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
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