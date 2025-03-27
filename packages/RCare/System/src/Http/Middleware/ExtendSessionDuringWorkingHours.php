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
            return $next($request);
        }

        if(empty($domain->business_start_time) && empty($domain->business_end_time)){
            Log::error("Business hours not set: " . $request->getHost());
            return $next($request);
        }

        // $featureConfig = DB::table('ren_core.domain_feature_config')
        //     ->where('domain_id', $domain->id)
        //     ->where('feature_id', function ($query) {
        //         $query->select('id')
        //             ->from('ren_core.features')
        //             ->where('feature_name', 'Active Sessions')
        //             ->limit(1);
        //     })
        //     ->first();

        // if (!$featureConfig || empty($featureConfig->value)) {
        //     Log::info("Active Sessions feature not found or no value set for domain: " . $domain->id);
        //     return $next($request);
        // }

        // $workTimes = explode('-', $featureConfig->value);
        // if (count($workTimes) !== 2) {
        //     Log::error("Invalid work hours format in feature config: " . $featureConfig->value);
        //     return $next($request);
        // }

        $workStart = Carbon::parse($domain->business_start_time, 'America/Chicago');
        $workEnd = Carbon::parse($domain->business_end_time, 'America/Chicago');

        Log::info("Work Start: " . $workStart);
        Log::info("Work End: " . $workEnd);

        if ($now->between($workStart, $workEnd)) {
            Config::set('session.lifetime', 1440); // Extend to 24 hours
            Log::info("Office Hours: Session extended to 24 hours.");
        } else {
            Config::set('session.lifetime', 30); // Default to 30 mins
            Log::info("Outside Office Hours: Session timeout set to 30 minutes.");
        }

        return $next($request);
    }
}
