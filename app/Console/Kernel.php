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
            \App\Console\Commands\SchedulerTest::class,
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
        
        $schedule->command('test:message')->everyFiveMinutes();
        $currentdate = now()->format('Y-m-d');
        $currenttime = now()->format('H:i:s');
        
        // $schedulerDataList = DB::table('ren_core.scheduler')
        //     ->join('patients.patient_surgery', function ($join) {
        //         $join->on('ren_core.scheduler.day_before_surgery', '=', DB::raw('(date(patients.patient_surgery.surgery_date) - CURRENT_DATE)'));
        //     })
		// 	 ->leftjoin('ren_core.questionnaire_templates', function ($join) {
        //         $join->on('patients.patient_surgery.surgery_id', '=', 'ren_core.questionnaire_templates.surgery');
        //     })
        //     ->select([
        //         'ren_core.scheduler.id',
        //         'ren_core.scheduler.content_temp_id',
        //         'ren_core.scheduler.que_temp_id',
        //         'patients.patient_surgery.patient_id',
        //         'patients.patient_surgery.surgery_date',
        //         'ren_core.scheduler.time_of_execution',
        //         'ren_core.scheduler.day_before_surgery',
        //     ])
        //     ->distinct() 
        //     ->where('ren_core.scheduler.status',1)
        //     ->whereNotNull('ren_core.scheduler.content_temp_id')
        //     ->whereNotNull('ren_core.scheduler.day_before_surgery')
        //     ->whereNotNull('patients.patient_surgery.surgery_date')
        //     ->whereNotNull('patients.patient_surgery.surgery_id')
        //     ->get();

        $schedulerDataList = DB::table('ren_core.scheduler')
        ->join('patients.patient_surgery', function ($join) {
            $join->on('ren_core.scheduler.scheduler_type', '=', DB::raw('0'))
                ->on(DB::raw("date(patients.patient_surgery.surgery_date) - ren_core.scheduler.day_before_surgery"), '=', DB::raw('CURRENT_DATE'))
                ->orOn('ren_core.scheduler.scheduler_type', '=', DB::raw('1'))
                ->on(DB::raw("date(patients.patient_surgery.surgery_date) + ren_core.scheduler.day_before_surgery"), '=', DB::raw('CURRENT_DATE'));
        })
        ->leftJoin('ren_core.template_surgeries', function ($join) {
            $join->on('patients.patient_surgery.surgery_id', '=', 'ren_core.template_surgeries.surgery_id');
        })
        ->select([
            'ren_core.scheduler.id',
            'ren_core.scheduler.content_temp_id',
            'ren_core.scheduler.que_temp_id',
            'patients.patient_surgery.patient_id',
            'patients.patient_surgery.surgery_date',
            'ren_core.scheduler.time_of_execution',
            'ren_core.scheduler.day_before_surgery',
            'ren_core.scheduler.scheduler_type'
        ])
        ->distinct()
        ->where('ren_core.scheduler.status', 1)
        ->whereNotNull('ren_core.scheduler.content_temp_id')
        ->whereNotNull('ren_core.scheduler.day_before_surgery')
        ->whereNotNull('patients.patient_surgery.surgery_date')
        ->whereNotNull('patients.patient_surgery.surgery_id')
        ->get();

// dd($schedulerDataList);
        foreach ($schedulerDataList as $schedulerData) {
            $id = $schedulerData->id;
            $patient_id = $schedulerData->patient_id;
            $content_temp_id = $schedulerData->content_temp_id;
            $que_temp_id = $schedulerData->que_temp_id;
            $exectime = $schedulerData->time_of_execution;
            $time1 = explode(":", $exectime);

            // Schedule the command
            try {
                $cronExpression = "$time1[1] $time1[0] * * *";
                // $cronExpression = "* * * * *";
                $schedule->command('test:scheduler', [$id, $patient_id, $content_temp_id, $que_temp_id])->cron($cronExpression);
                Log::info("Scheduled command: test:scheduler with cron expression: $cronExpression for patient_id: $patient_id");
            } catch (\Exception $e) {
                Log::error("Exception caught while scheduling command: " . $e->getMessage());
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


