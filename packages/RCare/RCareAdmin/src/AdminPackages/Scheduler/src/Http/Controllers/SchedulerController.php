<?php
 
namespace RCare\RCareAdmin\AdminPackages\Scheduler\src\Http\Controllers;

// use RCare\RCareAdmin\AdminPackages\Users\src\Http\Requests\UserAddRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
// use RCare\RCareAdmin\AdminPackages\Users\src\Models\User; 
// use RCare\RCareAdmin\AdminPackages\Users\src\Models\UserRole;
use RCare\RCareAdmin\AdminPackages\Scheduler\src\Models\Scheduler; 

use RCare\RCareAdmin\AdminPackages\Scheduler\src\Http\Requests\SchedulerAddRequest;

use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate; 
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate; 
use Illuminate\Support\Str;
use Carbon\Carbon;
use Session;
use DB;
use File;
use DataTables;
use Validator,Redirect,Response;

class SchedulerController extends Controller {   

    public function index() {
        // $modules = \DB::table('ren_core.modules')->where('patients_service',1)->get();  
        // return view('Scheduler::scheduler',compact('modules')); 
        return view('Scheduler::scheduler');  
    }

    public function changeStatus(Request $request){
        $id = sanitizeVariable($request->id);
        if(Scheduler::where('id',$id)->where('status',1)->exists()){
            Scheduler::where('id',$id)->update(['status' => 0]);
        }else{
            Scheduler::where('id',$id)->update(['status' => 1]);
        }
    }
    

    public function saveScheduler(SchedulerAddRequest $request)
    {
      $id = sanitizeVariable($request->hidden_id);
      $content_temp_id = sanitizeVariable($request->content_temp_id);
      $que_temp_id = sanitizeVariable($request->que_temp_id);
      $services      = sanitizeVariable($request->services);
      $day_before_surgery = sanitizeVariable($request->day_before_surgery);
      $scheduler_type = sanitizeVariable($request->scheduler_type);
      $template_type = sanitizeVariable($request->template_type);
      $executiontime = sanitizeVariable($request->time_of_execution);
      $comments      = sanitizeVariable($request->comments);  
      $created_by    = session()->get('userid');

      $data = array(
        'content_temp_id'      => $content_temp_id,
        'que_temp_id'          => $que_temp_id,
        'day_before_surgery'   => $day_before_surgery,
        'scheduler_type'       => (int)$scheduler_type,
        'template_type'        => $template_type,
        'time_of_execution'    => $executiontime,
        'comments'             => $comments,
     );
    //  dd($data);
     
     if(!empty($id)){
        $data['updated_by'] = $created_by; 
        Scheduler::where('id',$id)->update($data);
       
     }else{
        $data['created_by'] =  $created_by;
        $data['updated_by'] = $created_by; 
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
            // $data = Scheduler::with(['content', 'questionnaire','users'])
            // ->leftJoin('ren_core.questionnaire_templates as questionnaire', 'scheduler.que_temp_id', '=', 'questionnaire.id')
            // ->leftJoin('ren_core.surgery as surgeries', 'questionnaire.surgery', '=', 'surgeries.id')
            // ->leftJoin('ren_core.users as users', 'users.id', '=', 'scheduler.updated_by') // Added join for users table
            // ->select(
            //     DB::raw("CONCAT(questionnaire.content_title, ' - ', surgeries.name) as questionnaire_with_surgery"),
            //     'users.*',
            //     'scheduler.*'
            // ) 
            // ->orderBy('scheduler.id', 'DESC')
            // ->get(); 
            $data = Scheduler::with(['content', 'questionnaire','users'])
            ->leftJoin('ren_core.questionnaire_templates as questionnaire', 'scheduler.que_temp_id', '=', 'questionnaire.id')
            // ->leftJoin('ren_core.surgery as surgeries', function ($join) {
            //     $join->whereRaw("surgeries.id = ANY(string_to_array(questionnaire.surgery, ',')::int[])");
            // })
            ->leftJoin('ren_core.users as users', 'users.id', '=', 'scheduler.updated_by')
            ->select(
                DB::raw("questionnaire.content_title as questionnaire_with_surgery"),
                'users.*',
                'scheduler.*'
            ) 
            ->groupBy([
                'questionnaire.content_title', 
                'scheduler.id', 
                'users.id', 
                'users.f_name', 
                'users.l_name', 
                'scheduler.status', 
                'scheduler.created_at', 
                'scheduler.updated_at'
            ])
            ->orderBy('scheduler.id', 'DESC')
            ->get(); 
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
        $data = Scheduler::with(['content', 'questionnaire'])
            ->where('id', $schedulerId)
            ->first();
      
        $result['edit_scheduler_form'] = $data;
        // dd($result);   
        return $result; 
    }


   
}
