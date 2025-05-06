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
            $payload = json_encode([
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'timestamp' => now()->timestamp
            ]);

            $this->webPush->sendNotification(
                Subscription::create([
                    'endpoint' => $subscription->endpoint,
                    'publicKey' => $subscription->public_key,
                    'authToken' => $subscription->auth_token,
                    'contentEncoding' => $subscription->content_encoding,
                ]),
                $payload
            );

            $this->webPush->flush();
            return true;
        } catch (\Exception $e) {
            Log::error('Push notification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendToAllSubscribers($title, $message, $data = [])
    {
        $subscriptions = PushSubscription::all();
        
        foreach ($subscriptions as $subscription) {
            $this->sendNotification($subscription, $title, $message, $data);
        }
    }
} 