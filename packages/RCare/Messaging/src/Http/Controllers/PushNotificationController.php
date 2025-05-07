<?php

namespace RCare\Messaging\Http\Controllers;

use App\Http\Controllers\Controller;
use RCare\Messaging\Models\PushSubscription;
use RCare\Messaging\Services\PushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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

        // Debug information
        Log::info('Auth check:', [
            'is_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'session_id' => session()->getId(),
            'headers' => $request->headers->all()
        ]);

        if (!Auth::check()) {
            return response()->json([
                'message' => 'Unauthorized',
                'debug' => [
                    'is_authenticated' => Auth::check(),
                    'user_id' => Auth::id(),
                    'session_id' => session()->getId()
                ]
            ], 401);
        }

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

        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        PushSubscription::where('endpoint', $request->endpoint)
            ->where('subscribable_id', Auth::id())
            ->delete();

        return response()->json(['message' => 'Unsubscribed successfully'], 200);
    }

    public function getPublicKey()
    {
        return response()->json([
            'public_key' => config('services.webpush.public_key')
        ]);
    }
} 