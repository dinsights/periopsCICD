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
			\App\Console\Commands\GenerateVapidKeys::class,
            \App\Console\Commands\DeleteExpiredFiles::class,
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

       //$schedule->command('app:delete-expired')->everyMinute(); // ✅ CORRECT
       $schedule->command('app:delete-expired')->twiceDaily(1, 13);


        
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

        $schedulerDataList = DB::select("select distinct tc.template_id, tp.template_id , ts.template_id ,s.id, s.content_temp_id, 
s.status , ts.status , ps.status , 
s.que_temp_id, ps.patient_id,  ps.surgery_date, s.time_of_execution,
s.day_before_surgery, s.scheduler_type, s.template_type 
from ren_core.scheduler s inner join
patients.patient_surgery ps on s.status = 1
and ((s.scheduler_type = 1
and date(ps.surgery_date) <= current_date 
and (date(ps.surgery_date) = current_date - (s.day_before_surgery * INTERVAL '1 day'))
) or (s.scheduler_type = 0
and date(ps.surgery_date) >= current_date 
and (date(ps.surgery_date) = current_date + (s.day_before_surgery * INTERVAL  '1 day'))))
inner join patients.patient_new p on ps.patient_id = p.pid 
LEFT JOIN ren_core.template_clinics tc ON  tc.status = 1 AND tc.template_id = COALESCE(s.content_temp_id, s.que_temp_id)
LEFT JOIN ren_core.template_physicians tp ON  tp.status = 1 AND tp.template_id = COALESCE(s.content_temp_id, s.que_temp_id)
left join ren_core.providers p2 on tp.physician_id =p2.id 
LEFT JOIN ren_core.template_surgeries ts ON  ts.status = 1 AND ts.template_id = COALESCE(s.content_temp_id, s.que_temp_id)
WHERE 1=1
and (
-- all 3 are null
(tc.template_id is null and tp.template_id is null and ts.template_id is null)
or 
(
-- all 3 are not null
case 
	when ts.template_id is not null and tp.template_id is not null and tc.template_id is not null
	then 
		case when (ts.surgery_id =ps.surgery_id and ps.status=1) and  tc.clinic_id=p.practice_id and (tp.physician_id= p2.id and p2.physician_id=p.provider_id)
		then true else false end
	 else false
end )
-- 2 of the templates not null
or (
case when  tc.template_id is not null and tp.physician_id is not null and  ts.template_id is null
then 
	case when tc.clinic_id=p.practice_id and (tp.physician_id= p2.id and p2.physician_id=p.provider_id)
	then true else false end 
	else false end
)
or (
case when  tp.physician_id is not null  and ts.template_id is not null and tc.template_id is null
then 
	case when ts.surgery_id =ps.surgery_id and (tp.physician_id= p2.id and p2.physician_id=p.provider_id)
	then true else false end 
	else false end
)
or (
case when  tc.template_id is not null  and  ts.template_id is not null and tp.template_id is null
then 
	case when tc.clinic_id=p.practice_id and ts.surgery_id =ps.surgery_id
	then true else false end 
	else false end
)
-- individual templates not null
or (
case when (tc.template_id is not null and tp.template_id is null and ts.template_id is null)
then 
	case when tc.clinic_id =p.practice_id then true else false  end 
	else false end
)
or (
case when (tc.template_id is  null and tp.template_id is not null and ts.template_id is null)
then 
	case when (tp.physician_id= p2.id and p2.physician_id=p.provider_id) then true else false  end 
	else false end
)
or (
case when (tc.template_id is not null and tp.template_id is not null and ts.template_id is not null)
then 
	case when ts.surgery_id =ps.surgery_id  then true else false  end 
	else false end
)
)");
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
               // Log::info("Scheduled command: test:scheduler with cron expression: $cronExpression for patient_id: $patient_id");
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

