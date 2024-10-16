<?php
 
namespace RCare\RCareAdmin\AdminPackages\Scheduler\src\Http\Controllers;

// use RCare\RCareAdmin\AdminPackages\Users\src\Http\Requests\UserAddRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
// use RCare\RCareAdmin\AdminPackages\Users\src\Models\User;
// use RCare\RCareAdmin\AdminPackages\Users\src\Models\UserRole;
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler; 

use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate; 
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate; 
use Illuminate\Support\Str;
use Carbon\Carbon;
use Session;
use DB;
use File;
use DataTables;
use Validator,Redirect,Response;


class SchedulerController _convert extends Controller {   

    public function index() {
        $modules = \DB::table('ren_core.modules')->where('patients_service',1)->get();  
        return view('Scheduler::scheduler',compact('modules'));  
    }

    public function changeStatus(Request $request){
        $id = sanitizeVariable($request->id);
        if(Scheduler::where('id',$id)->where('status',1)->exists()){
            Scheduler::where('id',$id)->update(['status' => 0]);
        }else{
            Scheduler::where('id',$id)->update(['status' => 1]);
        }
    }
    

    

    public function saveScheduler(Request $request)
    {
    //  dd(carbon::now());
      $id = sanitizeVariable($request->hidden_id);
      $content_temp_id = sanitizeVariable($request->content_temp_id);
      $que_temp_id = sanitizeVariable($request->que_temp_id);
      $services      = sanitizeVariable($request->services);
      $day_before_surgery = sanitizeVariable($request->day_before_surgery);
      $executiontime = sanitizeVariable($request->time_of_execution);
      $comments      = sanitizeVariable($request->comments);  
      $created_by    = session()->get('userid');

        // Dynamically get user timezone or fallback to default app timezone
        $configTZ = config('app.timezone');
        $userTZ = Session::get('timezone') ? Session::get('timezone') : $configTZ;

        // Convert the time from the user's timezone to UTC, but keep only the time part
        $executionTimeUTC = Carbon::parse($executiontime, $userTZ)->setTimezone($configTZ)->format('H:i:s');

    // Prepare the data array to be inserted/updated
    $data = array(
        'content_temp_id'      => $content_temp_id,
        'que_temp_id'          => $que_temp_id,
        'day_before_surgery'   => $day_before_surgery,
        'time_of_execution'    => $executionTimeUTC, // Save only the time part in UTC
        'comments'             => $comments,
     );
     if(!empty($id)){
        $data['updated_by'] = $created_by; 
        Scheduler::where('id',$id)->update($data);
       
     }else{
        $data['created_by'] =  $created_by;
        $data['status'] =  1;
        Scheduler::create($data);
     }
    }

    public function SchedulerList(Request $request)  
    {
            if ($request->ajax()) {
                $configTZ = config('app.timezone'); // Application's timezone
                $userTZ   = Session::get('timezone') ? Session::get('timezone') : $configTZ; // User's timezone or fallback to config timezone

            // Fetch scheduler data with relationships
            $data = Scheduler::with(['content', 'questionnaire'])
                ->orderBy('id', 'DESC')
                ->get();

            // Loop through each scheduler record and convert the time_of_execution
            foreach ($data as $scheduler) {
                if (!empty($scheduler->time_of_execution)) {
                    try {
                        // Parse time_of_execution, assuming it is in UTC and format is 'HH:MM:SS'
                        $timestampUTC = Carbon::createFromFormat('H:i:s', $scheduler->time_of_execution, $configTZ);

                        // Convert to user's timezone
                        $scheduler->time_of_execution_converted = $timestampUTC->setTimezone($userTZ)->format('H:i:s');
                    } catch (\Exception $e) {
                        Log::error("Time conversion error for Scheduler ID {$scheduler->id}: " . $e->getMessage());
                        $scheduler->time_of_execution_converted = 'Invalid Time';
                    }
                } else {
                    $scheduler->time_of_execution_converted = 'N/A'; // Handle case where time_of_execution is empty
                }
            }

            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){  
                $btn ='<a href="javascript:void(0)"data-id="'.$row->id.'" id="edit_scheduler" data-original-title="Edit" class="edit_scheduler" title="Edit"><i class=" editform i-Pen-4"></i></a>';

               if($row->status == 1){
                  $btn = $btn. '<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_scheduler_status_active" id="active"><i class="i-Yess i-Yes" title="Active"></i></a>';
               } else {
                  $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_scheduler_status_deactive" id="deactive"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
               }
               return $btn; 
            })
            ->rawColumns(['action']) 
            ->make(true); 
        }
        return view('Scheduler::scheduler');

    }

    public function populateSchedulerData($schedulerId)
    {
        $schedulerId   = sanitizeVariable($schedulerId);
        $configTZ     = config('app.timezone');
        $userTZ       = Session::get('timezone') ? Session::get('timezone') : $configTZ;

        // Correct query with timezone conversion for time_of_execution 
        $data = Scheduler::with(['content', 'questionnaire'])
            ->where('id', $schedulerId)
            ->first();
            if (!empty($data->time_of_execution)) {
                try {
                    // Combine a dummy date with time_of_execution to create a full timestamp
                    // Assuming time_of_execution is in UTC
                    $timestampUTC = Carbon::createFromFormat('H:i:s', $data->time_of_execution, $configTZ);

                    // Convert to user's timezone
                    $timestampUserTZ = $timestampUTC->copy()->setTimezone($userTZ)->format('H:i:s');

                    // Add the converted time to the scheduler data
                    $data->time_of_execution_converted = $timestampUserTZ;
                } catch (\Exception $e) {
                    Log::error("Time conversion error for Scheduler ID {$schedulerId}: " . $e->getMessage());
                    $data->time_of_execution_converted = 'Invalid Time';
                }
            } else {
                $data->time_of_execution_converted = 'N/A';
            }
        // Return the data
        $result['edit_scheduler_form'] = $data;
        return $result;


    }

}