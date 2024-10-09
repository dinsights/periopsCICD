<?php
 
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler;
use RCare\Patients\Models\Patients;

use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
    
		
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
	
	
	
	protected $routeMiddleware = [
        'jwt.verify' => RCare\System\src\Http\Middleware\JwtMiddleware::class,
        'jwt.auth' => 'Tymon\JWTAuth\Middleware\GetUserFromToken',
        'jwt.refresh' => 'Tymon\JWTAuth\Middleware\RefreshToken',
    ];

     
    protected function schedule(Schedule $schedule)  
    {
        //created and modified by ashvini 06th april2021
        
        $currentdate = date("Y-m-d");
		$currenttime = date("h:i:s");
        $schedulerDataList = DB::table('ren_core.scheduler')
        ->join('patients.patient_surgery', function ($join) {
            $join->on('ren_core.scheduler.day_before_surgery', '=', DB::raw('(date(patients.patient_surgery.surgery_date) - CURRENT_DATE)'));
        })
        ->select([           
            'ren_core.scheduler.id',  
            'ren_core.scheduler.content_temp_id', 
            'ren_core.scheduler.que_temp_id',  
            'patients.patient_surgery.patient_id',
            'patients.patient_surgery.surgery_date',
            'ren_core.scheduler.time_of_execution',
            'ren_core.scheduler.day_before_surgery',
            DB::raw('(date(patients.patient_surgery.surgery_date) - CURRENT_DATE) as days_difference'),
        ])
        ->distinct()
        ->whereNotNull('ren_core.scheduler.content_temp_id')
        ->whereNotNull('ren_core.scheduler.day_before_surgery')
        // ->limit(10)  // Fetch up to 10 results
        ->get();
         dd($schedulerDataList);
        // Loop through the fetched data
        foreach ($schedulerDataList as $schedulerData) {
            $id = $schedulerData->id;
            $execdate = $schedulerData->surgery_date;
            // dd($execdate);
            
            if ($execdate == null) {
                // Skip if surgery_date is null
                continue;
            } else {
                $newexecdate = explode("-", $execdate);
                $executionstartdate = $newexecdate[2];
                $patient_id = $schedulerData->patient_id;
                $que_temp_id = $schedulerData->que_temp_id;
                $content_temp_id = $schedulerData->content_temp_id;
                $exectime = $schedulerData->time_of_execution;
                $time1 = explode(":", $exectime);
                $executionday = $schedulerData->day_before_surgery;

                // Parse surgery date
                $parsedDate = Carbon::parse($schedulerData->surgery_date);
                $surgery_day = $parsedDate->day;
                $surgery_month = $parsedDate->month;
                $surgery_year = $parsedDate->year;
                
                // Schedule the command
                try {
                    // dd('test:scheduler '.$executionday.' '.$time1[0].':'.$time1[1].' for ID: '.$id);
                    // print_r($schedule->command('test:scheduler', [$id, $patient_id, $content_temp_id, $que_temp_id])->cron("$time1[1] $time1[0] * * *"));
                    // Schedule the command using Laravel's scheduler
                    $schedule->command('test:scheduler', [$id, $patient_id, $content_temp_id, $que_temp_id])->cron("$time1[1] $time1[0] * * *");  
                } catch (\Exception $e) {
                    // Log any exceptions that occur
                    \Log::error("Exception caught: " . $e->getMessage());
                }
            }
        }
		
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}


