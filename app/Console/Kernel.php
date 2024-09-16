<?php
 
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler;
use Illuminate\Support\Facades\Log;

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
       // $schedulerdataid = Scheduler::where('scheduler_status',1)->select('id','date_of_execution','time_of_execution','day_of_execution')->get()->toArray(); 
	   
	   $schedulerdataid = Scheduler::Join('patients.patient_surgery', function($join) {
                                        $join->on('day_before_surgery','=','EXTRACT(day from (patients.patient_surgery.surgery_date - current_timestamp))');
                                        })
                                        ->join('patients.patient_new', 'patients.patient_new.pid', '=', 'patients.patient_surgery.patient_id')
                                       
                                        ->whereNotNull('content_temp_id')
                                        ->whereNotNull('day_before_surgery')
                                        ->first([
                                            'patients.patient_new.fname', 'patients.patient_new.lname' , 'patients.patient_surgery.surgery_date' , 'time_of_execution' , 'day_before_surgery' , 'EXTRACT(day from (patients.patient_surgery.surgery_date - current_timestamp))'
                                        ])->get()->toArray();
                                        dd($schedulerdataid);
		
        foreach($schedulerdataid as $s) 
         { 
         
             $id = $s['id']; 
             $execdate = $s['date_of_execution'];
        
             if($execdate==null){   
             }else{
                $newexecdate = explode("-",$execdate);
                $executionstartdate = $newexecdate[2];    
                $exectime = $s['time_of_execution'];
                $time1 = explode(":",$exectime);
                $exectiontime = $time1[0].":".$time1[1];   
                $executionday = $s['day_of_execution']; 
                $scheduler_date = $s['scheduler_date']; 
				
                $scheduler_type = $s['scheduler_type']; 
                $frequency = $s['frequency']; 
                $report_file_path = $s['report_file_path'];
                $executionweek =$s['week_of_execution']; 
                $executionmonth =$s['month_of_execution'];
                //$executionyear =$s['year_of_execution'];
                 
                if($currentdate >= $execdate) 
                {
                   
                    try{
                        // print_r('test:scheduler '.$executionday.' '.$exectiontime);	
                        print_r('scheduler procedure called in kernel '.$executionday.' '.$exectiontime); 
                        $schedule->command('test:scheduler',[$id])->monthlyOn($executionday,$exectiontime);
                    }
                    catch(\Exception $e){    
                    // \Log::info("exception catched");
                    // \Log::info($e->getMessage());
                    
                    }
                    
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


