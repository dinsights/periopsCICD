<?php

namespace RCare\Messaging\Http\Controllers;

use App\Http\Controllers\Controller;
use RCare\Messaging\Models\PushSubscription;
use RCare\Messaging\Services\PushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PushNotificationController extends Controller
{
    protected $pushService;

    public function __construct(PushNotificationService $pushService)
    {
        $this->pushService = $pushService;
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|url',
            'public_key' => 'required|string',
            'auth_token' => 'required|string',
            'content_encoding' => 'required|string',
        ]);

        $subscription = PushSubscription::updateOrCreate(
            ['endpoint' => $request->endpoint],
            [
                'subscribable_type' => 'App\Models\User',
                'subscribable_id' => Auth::id(),
                'public_key' => $request->public_key,
                'auth_token' => $request->auth_token,
                'content_encoding' => $request->content_encoding,
            ]
        );

        return response()->json(['message' => 'Subscription successful'], 200);
    }

    public function unsubscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|url',
        ]);

        PushSubscription::where('endpoint', $request->endpoint)->delete();

        return response()->json(['message' => 'Unsubscribed successfully'], 200);
    }

    public function getPublicKey()
    {
        return response()->json([
            'public_key' => config('services.webpush.public_key')
        ]);
    }
} 