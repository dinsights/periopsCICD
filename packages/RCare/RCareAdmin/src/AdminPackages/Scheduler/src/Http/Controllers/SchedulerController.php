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
use Illuminate\Support\Str;
use Session;
use DB;
use File;
use DataTables;
use Validator,Redirect,Response;


class SchedulerController extends Controller {   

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
      $id = sanitizeVariable($request->hidden_id);
      $content_temp_id = sanitizeVariable($request->content_temp_id);
      $services      = sanitizeVariable($request->services);
      $day_before_surgery = sanitizeVariable($request->day_before_surgery);
      $executiontime = sanitizeVariable($request->time_of_execution);
      $comments      = sanitizeVariable($request->comments);  
      $created_by    = session()->get('userid');

      $data = array(
        'content_temp_id'      =>  $content_temp_id,
        'day_before_surgery'   =>  $day_before_surgery,
        'time_of_execution'    =>  $executiontime,
        'comments'             =>  $comments,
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
        if($request->ajax()){
            $configTZ = config('app.timezone');
            $userTZ   = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');
			//DB::enableQueryLog();
            $data     = Scheduler::with('content')->get();   
        //    dd($data);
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
        $data = Scheduler::self($schedulerId)->population(); 
        // $data = Scheduler::with('schedulerActivity')->where('id',$schedulerId)->population(); 
        // dd($data); 

        // $data = (Scheduler::self($schedulerId) ? Scheduler::self($schedulerId)->population() : "");
        // dd($data);
        // $paramdata    = Activity::where('activity_id',$data->activity_id)->where('status',1)->get()->toArray(); 

  
        // if($paramdata){ 
        //    $activityparamdata      = array('paramdata'=>$paramdata);
        //    $activitydata['static'] = array_merge($activitydata['static'], $activityparamdata);
        // }
        $result['edit_scheduler_form'] = $data;
        return $result; 
    }

}