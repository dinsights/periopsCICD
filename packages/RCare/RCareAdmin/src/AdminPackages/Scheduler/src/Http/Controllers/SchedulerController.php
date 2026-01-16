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

            $data = DB::table('ren_core.scheduler as s')
                ->where('s.status', 1)

                // Content Template
                ->leftJoin('ren_core.content_templates as ct', function ($join) {
                    $join->on('ct.id', '=', 's.content_temp_id')
                        ->where('ct.status', 1);
                })

                // Questionnaire Template
                ->leftJoin('ren_core.questionnaire_templates as qt', function ($join) {
                    $join->on('qt.id', '=', 's.que_temp_id')
                        ->where('qt.status', 1);
                })

                // Template Surgeries
                ->leftJoin('ren_core.template_surgeries as ts', function ($join) {
                    $join->where('ts.status', 1)
                        ->where(function ($q) {
                            $q->where(function ($q1) {
                                    $q1->on('ts.template_id', '=', 's.content_temp_id')
                                    ->where('ts.template_type', 'CT');
                                })
                            ->orWhere(function ($q2) {
                                    $q2->on('ts.template_id', '=', 's.que_temp_id')
                                    ->where('ts.template_type', 'DT');
                                });
                        });
                })

                // Surgery Master
                ->leftJoin('ren_core.surgery as su', function ($join) {
                    $join->on('su.id', '=', 'ts.surgery_id')
                        ->where('su.status', 1);
                })

                // Template Physicians
                ->leftJoin('ren_core.template_physicians as tp', function ($join) {
                    $join->where('tp.status', 1)
                    ->where(function ($q) {
                            $q->where(function ($q1) {
                                    $q1->on('tp.template_id', '=', 's.content_temp_id')
                                    ->where('tp.template_type', 'CT');
                                })
                            ->orWhere(function ($q2) {
                                    $q2->on('tp.template_id', '=', 's.que_temp_id')
                                    ->where('tp.template_type', 'DT');
                                });
                        });
 
                })

                // Providers
                ->leftJoin('ren_core.providers as pro', function ($join) {
                    $join->on('pro.id', '=', 'tp.physician_id')
                        ->where('pro.is_active', 1);
                })

                // Physician Users
                ->leftJoin('ren_core.users as phy', function ($join) {
                    $join->on('phy.id', '=', 'pro.physician_id')
                        ->where('phy.status', 1);
                })

                // Created By User
                ->leftJoin('ren_core.users as cb', function ($join) {
                    $join->on('cb.id', '=', 's.created_by')
                        ->where('cb.status', 1);
                })

                ->select(
                    's.id',
                    'ct.content_title as content_template',
                    'qt.content_title as questionnaire_template',
                    DB::raw("STRING_AGG(DISTINCT su.name, ', ') AS surgery"),
                    DB::raw("STRING_AGG(DISTINCT phy.f_name || ' ' || phy.l_name, ', ') AS physician"),
                    's.day_before_surgery',
                    's.time_of_execution',
                    's.scheduler_type',
                    's.created_at',
                    DB::raw("cb.f_name || ' ' || cb.l_name AS created_by"),
                    's.comments',
                    's.status'
                )

                ->groupBy(
                    's.id',
                    'ct.content_title',
                    'qt.content_title',
                    's.day_before_surgery',
                    's.time_of_execution',
                    's.scheduler_type',
                    's.created_at',
                    'cb.f_name',
                    'cb.l_name',
                    's.comments',
                    's.status'
                )

                ->orderBy('s.id', 'DESC')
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
