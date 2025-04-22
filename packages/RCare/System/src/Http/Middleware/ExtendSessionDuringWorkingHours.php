<?php

namespace RCare\System\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class ExtendSessionDuringWorkingHours
{
    public function handle($request, Closure $next)
    {
        $now = Carbon::now('America/Chicago'); // Get current CST time
        Log::info("Middleware Executed: Current Time -> " . $now);

        $domain = DB::table('ren_core.domain_features')
            ->where('url','like', "%{$request->getHost()}%")
            ->first();

        if (!$domain) {
            Log::error("Domain not found: " . $request->getHost());
            // Set default business hours
            $workStart = Carbon::createFromTime(8, 0, 0, 'America/Chicago'); // 08:00:00
            $workEnd = Carbon::createFromTime(17, 0, 0, 'America/Chicago');  // 17:00:00
        } else {
            // Check if business hours are set
            if (empty($domain->business_start_time) || empty($domain->business_end_time)) {
                Log::warning("Business hours not set for domain: " . $request->getHost());
                // Set default business hours
                $workStart = Carbon::createFromTime(8, 0, 0, 'America/Chicago'); // 08:00:00
                $workEnd = Carbon::createFromTime(17, 0, 0, 'America/Chicago');  // 17:00:00
            } else {
                // Parse business hours from the domain
                $workStart = Carbon::parse($domain->business_start_time, 'America/Chicago');
                $workEnd = Carbon::parse($domain->business_end_time, 'America/Chicago');
            }
        }

        Log::info("Work Start: " . $workStart);
        Log::info("Work End: " . $workEnd);

        if ($now->between($workStart, $workEnd)) {
            Config::set('session.lifetime', 1440); // Extend to 24 hours
            Log::info("Office Hours: Session extended to 24 hours.");
        } else {
            $session_timeout = !empty($domain->session_timeout) ? $domain->session_timeout : 30;// if DB returns null or 0 or empty then Default to 30 mins
            Config::set('session.lifetime', $session_timeout); 
            Log::info("Outside Office Hours: Session timeout set to $session_timeout minutes.");
        }

        return $next($request);
    }
}
