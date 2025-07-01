<?php

namespace RCare\System\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\DomainFeature;
use Illuminate\Support\Facades\Log;

class SessionTimeoutMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('SessionTimeoutMiddleware triggered');
        
        if (Auth::check()) {
            $config = DomainFeature::where('status', 1)->first();
            $settings = $config ? $config->toArray() : [];

            $sessionTimeout = $settings['session_timeout'] ?? 30; // in minutes
            $warningTime = $settings['warning_time'] ?? 5; // minutes before timeout to warn the user

            $lastActivity = Session::get('last_activity', now());
            $inactiveDuration = Carbon::parse($lastActivity)->diffInMinutes(now());

            if ($inactiveDuration >= $sessionTimeout) {
                Log::info('Session timed out. Logging out user.');
                Auth::logout();
                Session::flush();
                return redirect('/login')->with('warning', 'Session timed out due to inactivity.');
            } elseif ($inactiveDuration >= ($sessionTimeout - $warningTime)) {
                // Set a flash message to warn the user about imminent logout
                Session::flash('session_warning', 'Your session will expire soon due to inactivity.');
                Log::info('Session warning flashed.');
            }

            Session::put('last_activity', now());
        }

        return $next($request);
    }
}
