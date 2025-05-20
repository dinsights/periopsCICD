<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\SurgeryTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ClinicTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\PhysicianTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\TemplateTypes;
use RCare\Org\OrgPackages\Practices\src\Models\Practices;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use RCare\Org\OrgPackages\Modules\src\Models\Module;
use RCare\Org\OrgPackages\Modules\src\Models\ModuleComponents;
use RCare\Org\OrgPackages\Stages\src\Models\Stage;
use RCare\Org\OrgPackages\StageCodes\src\Models\StageCode;
use RCare\Rpm\Models\Devices;
use RCare\Org\OrgPackages\QCTemplates\src\Http\Requests\SaveQuestionnaireTemplateRequest;
use DataTables;
use PDF;
use DB;
use Session;


class QuestionnaireTemplateController extends Controller
{ 

    
    public function getSurgeryName($que_temp_id){
        $surgery_name = [];
        $surgery_name = QuestionnaireTemplate::with('surgeries')->where('template_type_id',6)->where('status', 1)
        ->orderBy('content_title', 'asc')->get();
        // dd($surgery_name[0]->surgeries['name']);
        return response()->json($surgery_name);
    }

    public function getcopyfromold(Request $request){ //dd($request->all());
        $providerIds = $request->input('provider_ids', []);
        $practiceIds = $request->input('practice_ids', []);
        $surgeryIds = $request->input('surgery_id', []);
    
        $module_name = sanitizeVariable(\Request::segment(1));
        $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
        $module_id = $check_module_name[0]->id;

        $data = DB::table('ren_core.questionnaire_templates as qt')
        ->leftJoin('ren_core.template_clinics as tc', function($join) {
            $join->on('qt.id', '=', 'tc.template_id')
                ->where('tc.template_type', '=', 'DT');
        })
        ->leftJoin('ren_core.template_physicians as tp', function($join) {
            $join->on('qt.id', '=', 'tp.template_id')
                ->where('tp.template_type', '=', 'DT');
        })
        ->leftJoin('ren_core.template_surgeries as ts', function($join) {
            $join->on('qt.id', '=', 'ts.template_id')
                ->where('ts.template_type', '=', 'DT');
        })
        // ->select('qt.*', 'tc.*', 'tp.*', 'ts.*')
        ->where('qt.status', '=', 1)
        ->select('qt.id', 'qt.content_title')
        ->get();

    //   dd($data);
        return response()->json($data);
    }

    public function getcopyfrom(Request $request) {
        // Get inputs from the request
        $providerIds = $request->input('provider_ids', []);
        $practiceIds = $request->input('practice_ids', []);
        $surgeryIds = $request->input('surgery_id', []);
        
        // Sanitize module name and fetch module_id
        $module_name = sanitizeVariable(\Request::segment(1));
        $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) = '".strtolower($module_name)."'");
        $module_id = $check_module_name[0]->id;
        
        // Start building the query
        $data = DB::table('ren_core.questionnaire_templates as qt')
            ->leftJoin('ren_core.template_clinics as tc', function($join) {
                $join->on('qt.id', '=', 'tc.template_id')
                     ->where('tc.template_type', '=', 'DT');
            })
            ->leftJoin('ren_core.template_physicians as tp', function($join) {
                $join->on('qt.id', '=', 'tp.template_id')
                     ->where('tp.template_type', '=', 'DT');
            })
            ->leftJoin('ren_core.template_surgeries as ts', function($join) {
                $join->on('qt.id', '=', 'ts.template_id')
                     ->where('ts.template_type', '=', 'DT');
            })
            ->where('qt.status', '=', 1)
            ->distinct() 
            ->select('qt.id', 'qt.content_title');
        
        // Apply dynamic filtering based on the conditions
    
        // Check if providerIds is not empty or contains 0
        if (!empty($providerIds) && !in_array(0, $providerIds, true)) {
            $data->whereIn('tp.physician_id', $providerIds);
        }
    
        // Check if practiceIds is not empty or contains 0
        if (!empty($practiceIds) && !in_array(0, $practiceIds, true)) {
            $data->whereIn('tc.clinic_id', $practiceIds);
        }
    
        // Check if surgeryIds is not empty or contains 0
        if (!empty($surgeryIds) && !in_array(0, $surgeryIds, true)) {
            $data->whereIn('ts.surgery_id', $surgeryIds);
        }
        
        // Execute the query and get the results
        $results = $data->get();
        // dd($results);
        // Return the results as a JSON response
        return response()->json($results);
    }
    


    public function listQuestionnaireTemplates(Request $request)
    {
        if ($request->ajax()) {
            $module_name = sanitizeVariable(\Request::segment(1));
            $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
            $module_id = $check_module_name[0]->id;
            $data = QuestionnaireTemplate::where('module_id',$module_id)->where('template_type_id',5)
            ->where('status', '!=' , 2)->with('module','components','template','users','stage','step', 'surgery')
            ->orderBy('updated_at','desc')->get();
			// dd($data);
            // $data = QuestionnaireTemplate::with('module','components')->where('status',1)->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){ 
                $btn = '<a href="update-questionnaire-template/'.$row->id.'" data-toggle="tooltip" data-original-title="Edit"  title="Edit"><i class=" editform i-Pen-4" style="color: #2cb8ea;"></i></a>';
                if($row->status == 2){
                    $btn = '<a href="view-questionnaire-template/'.$row->id.'" data-toggle="tooltip" data-original-title="View"  title="View"><i class="text-15 i-Eye" style="color: green;"></i></a>';
                } 
                // $btn = $btn . '<a href="delete-questionnaire-template/'.$row->id.'"><i class=" i-Close" style="color: #2cb8ea;"></i></a>';
                else if($row->status == 1){
                  $btn = $btn. '<a href="delete-questionnaire-template/'.$row->id.'"data-toggle="tooltip" data-original-title="Active"   data-id="'.$row->id.'" class="change_status_decision_template_active" id="active"><i class="i-Yess i-Yes" title="Active"></i></a>';
                }
                else
                {
                    $btn = $btn.'<a href="delete-questionnaire-template/'.$row->id.'" data-toggle="tooltip" data-original-title="Deactive"  data-id="'.$row->id.'" class="change_status_decision_template_deactive" id="deactive"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
                }
                return $btn;  
            }) 
            ->rawColumns(['action'])  
            ->make(true);
        }
        return view('QCTemplates::QuestionnaireTemplates.questionnaire-template');
    }

    public function addTemplate()
    {
        $data = TemplateTypes::all();
        $module = Module::all();
        $components = ModuleComponents::all();
        //$devices = Devices::all();
        return view('QCTemplates::QuestionnaireTemplates.add-questionnaire-template', compact('data','components', 'module')); 
    }

    public function getTemplate($moduleid, $stepid, $type){

        $template = QuestionnaireTemplate::where('module_id', $moduleid)->where('template_type_id',$type)->where('stage_code', $stepid)->where('status', 1)->get();
        return response()->json($template); 
    }

    public function getTemplateList($module, $subModuleId, $templateId){
        $template = [];
        //$stages = Stage::all()->where("submodule_id", $id)->where("status", 1);
        $template = QuestionnaireTemplate::where('module_id',$module)->where('component_id',$subModuleId)->where('template_type_id',$templateId)->where('status', 1)->orderBy('content_title', 'asc')->get();
        return response()->json($template);
    }

    public function saveTemplate(SaveQuestionnaireTemplateRequest $request)
    {
       
        $months = array();
        if($request->months != null || $request->months != ''){
            foreach(sanitizeVariable($request->months) as $key => $val){
                $months[] = $key;       
            }
        }
        //check for the stage
        if(sanitizeVariable($request->has('module')) && sanitizeVariable($request->module) != "Select Module") {
            $module = sanitizeVariable($request->module);
        } else {
            $module = 0;
        }
        //check for the stage
        if(sanitizeVariable($request->has('sub_module')) && sanitizeVariable($request->sub_module) != "Select Sub Module") {
            $sub_module = sanitizeVariable($request->sub_module);
        } else {
            $sub_module = 0;
        }

        //check for the stage
        if(sanitizeVariable($request->has('stages')) && sanitizeVariable($request->stages) != "" && sanitizeVariable($request->stages) != "Select Stage" ) {
            $stages = sanitizeVariable($request->stages);
        } else {
            $stages = '0';
        }

        //check for the stage code
        if(sanitizeVariable($request->has('stage_code')) && sanitizeVariable($request->stage_code) != "" && sanitizeVariable($request->stage_code) != "Select Stage Code") {
            $stage_code = sanitizeVariable($request->stage_code);
        } else {
            $stage_code = '0';
        }
        


        //create content details array
        $questionDetails = array('question' => sanitizeMultiDimensionalArray($request->question));
        $data = array(
                        'content_title'    => sanitizeVariable($request->content_title),
                        // 'template_title'    => sanitizeVariable($request->template_title),
                        // 'template_prefix'    => sanitizeVariable($request->template_prefix),
                        'template_type_id' => sanitizeVariable($request->template_type),
                        'module_id'        => $module,
                        'component_id'     => $sub_module,
                        'stage_id'         => $stages,
                        'stage_code'       => $stage_code,
                        'question'         => json_encode($questionDetails),
                        // 'status'        => $status,
                        'status'           =>1,
                        //'add_to_patient_status' => sanitizeVariable($request->add_to_patient_status),
                        //'one_time_entry'   => sanitizeVariable($request->one_time_entry),
                        //'score'   => sanitizeVariable($request->add_score),
                        'sequence' => sanitizeVariable($request->sequence),
                        //'display_months' => json_encode($months),
                       // 'tags' => sanitizeVariable($request->tags)
                    );

        //check from which form submit requested
        if(!(sanitizeVariable($request->has('add'))) && !(sanitizeVariable($request->has('edit'))))  {
            return('failed');
        } else {
            if(sanitizeVariable($request->has('add'))) {
                $data['created_by']= session()->get('userid');
                $addData = QuestionnaireTemplate::create($data);
                if($addData) {
                    return('success');
                } else {
                    return('failed');
                }
                // return redirect()->route('questionnaire-template')->with('success','Template Modified successfully!');
            }

            if(sanitizeVariable($request->has('edit'))) {

            QuestionnaireTemplate::where('id',sanitizeVariable($request->temp_id))->update(['status' => 2, 'updated_by' =>session()->get('userid')]);
                $data['created_by']= session()->get('userid');
                $data['updated_by']= session()->get('userid'); 
                $editData = QuestionnaireTemplate::create($data);
                // $data['updated_by']= session()->get('userid');
                // //print_r($data);
                // $data['created_by']= session()->get('userid');
                // $editData = QuestionnaireTemplate::create($data);
                if($editData) {
                    return('success');
                }else {
                    return('failed');
                }
                // return redirect()->route('questionnaire-template')->with('success','Template Modified successfully!');
            }
        }
    }

    public function UpdateTemplate($id=0){
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);
        $type = TemplateTypes::all();
        $module = Module::all();
        $components = ModuleComponents::all();
        $stage = Stage::all();
        return view('QCTemplates::QuestionnaireTemplates.update-questionnaire-template', compact('data','type','module','components','stage'));
    }

    public function DeleteTemplate($id=0)
    {
        // QuestionnaireTemplate::where('id',$id)->delete();
        // return back()->with('success','Template Delete successfully!');
        // QuestionnaireTemplate::where('id',$id)->update(['status' => 0, 'updated_by' =>session()->get('userid')]);
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::where('id',$id)->get();
        $status =$data[0]->status;
        if($status==1){
          $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
          $update_query = QuestionnaireTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
        }else{
          $status =array('status'=>1, 'updated_by' =>session()->get('userid'));
          $update_query = QuestionnaireTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
        }
        $module_name = \Request::segment(1);
         //print_r($module_name);
        return redirect()->route($module_name.'-questionnaire-template');
        

    }

    public function viewTemplateDetails($id=0)
    {
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $module = Module::where("id",$data->module_id)->get(['module']);
        $components = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        return view('QCTemplates::QuestionnaireTemplates.view-questionnaire-template', compact('data','type','module','components', 'stage', 'stageCode'));
    }

    public function printQuestionnaireTemplate($id=0)
    {
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $module = Module::where("id",$data->module_id)->get(['module']);
        $components = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        PDF::setOptions(['dpi' => 96, 'defaultFont' => 'serif','fontHeightRatio' => 1.3]);
        $pdf = PDF::loadView('QCTemplates::QuestionnaireTemplates.questionnaire-template-print', compact('data','type','module','components', 'stage', 'stageCode'));
        return $pdf->stream('QuestionnaireTemplate.pdf', array('Attachment'=>0));          
    // return view('QCTemplates::QuestionnaireTemplates.questionnaire-template-print', compact('data','type','module','components', 'stage', 'stageCode'));
    }

    public function printDecisionTreeTemplate($id=0){
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $module = Module::where("id",$data->module_id)->get(['module']);
        $components = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        //return view('QCTemplates::DecisionTreeTemplates.decisiontree-template-print', compact('data','type','module','components', 'stage', 'stageCode'));
        PDF::setOptions(['dpi' => 96, 'defaultFont' => 'serif','fontHeightRatio' => 1.3]);
        $pdf = PDF::loadView('QCTemplates::DecisionTreeTemplates.decisiontree-template-print', compact('data','type','module','components', 'stage', 'stageCode'));
        return $pdf->stream('DecisionTreeTemplate.pdf', array('Attachment'=>0)); 
    }

    public static function getDynamicQuestionnaireTemplate($moduleId, $subModuleId, $stageId, $stepId)
    {
        // $moduleId    = $request->moduleId;
        // $subModuleId = $request->subModuleId;
        // $stageId     = $request->stageId;
        // $stepId      = $request->stepId;
        // $moduleId = sanitizeVariable($moduleId);
        // $subModuleId = sanitizeVariable($subModuleId);
        // $stageId = sanitizeVariable($stageId);
        // $stepId = sanitizeVariable($stepId);

        if($stageId == "" && $stageId == 0 && $stepId == "" && $stepId == 0){
            if (QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->count() > 0) {
                $scripts = QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->get();
            } else {
                $scripts = "";
            }
        } elseif($stepId == "" && $stepId == 0){
            if (QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('stage_id', $stageId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->count() > 0) {
                $scripts = QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('stage_id', $stageId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->get();
            } else {
                $scripts = "";
            }
        } else {//modified by ashvini 14 jan 2021
            if (QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('stage_id', $stageId)->where('stage_code',$stepId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->count() > 0) {
                $scripts = QuestionnaireTemplate::where('module_id', $moduleId)->where('component_id', $subModuleId)->where('stage_id', $stageId)->where('stage_code',$stepId)->where('status', 1)->orderBy('id', 'DESC')->take(1)->get();
                // dd($scripts);
            } else {
                $scripts = ""; 
            }
        }
        return $scripts;
    }

    public function listDecisionold(Request $request){ 
        if ($request->ajax()) {
            $module_name = sanitizeVariable(\Request::segment(1));
            $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
            $module_id = $check_module_name[0]->id;
            $user_id = Session::get('userid');
            $user_role = Session::get('role');
            $configTZ = config('app.timezone');
			$userTZ = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');
            if($user_role == 2){
                $data = DB::select("select a.id as \"DT_RowId\", content_title, a.status, a.sequence, 
                to_char(a.updated_at at time zone '".$configTZ."' at time zone '".$userTZ."', 'MM-DD-YYYY HH24:MI:SS') as updated_at,
                a.idFROM ren_core.questionnaire_templates as a 
                left join ren_core.users u on u.id = a.created_by
                WHERE  a.module_id='".$module_id."' AND  template_type_id = 6  and a.status =1 and (u.id ='".$user_id."' 
                OR (a.created_by IN (SELECT u1.id FROM ren_core.users u1 WHERE u1.role!= 2))) order by a.updated_at DESC"); //and a.status != 2
                // left join ren_core.surgery s on a.surgery = s .id //s.name as surgery 
            
            }else{
                $data = DB::select("select a.id as \"DT_RowId\", content_title, a.status, a.sequence,
                to_char(a.updated_at at time zone '".$configTZ."' at time zone '".$userTZ."', 'MM-DD-YYYY HH24:MI:SS') as updated_at,
                a.id FROM ren_core.questionnaire_templates as a 
                left join ren_core.users u on u.id = a.created_by
                WHERE  a.module_id='".$module_id."' AND  template_type_id = 6 and a.status =1
                and (a.created_by IN (SELECT u1.id FROM ren_core.users u1 WHERE u1.role!= 2))  order by a.updated_at DESC"); //and a.status != 2  
				//left join ren_core.surgery s on a.surgery = s .id //s.name as surgery 
            }
            //$data = QuestionnaireTemplate::where('module_id',$module_id)->where('template_type_id',6)->with('module','components','template','users','stage','step')->where('status',1)->get();
            // $data = QuestionnaireTemplate::with('module','components')->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="update-decisiontree-template/'.$row->id.'" data-toggle="tooltip" data-original-title="Edit"  title="Edit" ><i class=" editform i-Pen-4" style="color: #2cb8ea;"></i></a>';
                if($row->status == 2){
                    $btn = '<a href="view-decisiontree-template/'.$row->id.'" data-toggle="tooltip" data-original-title="View"  title="View"><i class="text-15 i-Eye" style="color: green;"></i></a>';
                } 
                // $btn = $btn . '<a href="delete-questionnaire-template/'.$row->id.'"><i class=" i-Close" style="color: #2cb8ea;"></i></a>';
                else if($row->status == 1){
                  //$btn = $btn. '<a href="javascript:void(0)" data-id="'.$row->id.'" data-toggle="tooltip" data-original-title="Active"  title="Active" class="change_status_decision_template_active" id="active"><i class="i-Yess i-Yes" title="Active"></i></a>';
                }
                else
                {
                    //$btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive" class="change_status_decision_template_deactive" id="deactive"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
                }
                return $btn; 
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        return view('QCTemplates::DecisionTreeTemplates.decisiontree-template');
    }

    public function listDecision(Request $request){ 
        if ($request->ajax()) {
            $module_name = sanitizeVariable(\Request::segment(1));
            $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
            $module_id = $check_module_name[0]->id;
            $user_id = Session::get('userid');
            $user_role = Session::get('role');
            $configTZ = config('app.timezone');
			$userTZ = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');
            if($user_role == 2){
                // $data = DB::select("select a.id as \"DT_RowId\", content_title, a.status, a.sequence, 
                // to_char(a.updated_at at time zone '".$configTZ."' at time zone '".$userTZ."', 'MM-DD-YYYY HH24:MI:SS') as updated_at,
                // a.id, s.name as surgery FROM ren_core.questionnaire_templates as a 
                // left join ren_core.users u on u.id = a.created_by 
				// left join ren_core.surgery s on a.surgery = s .id
                // WHERE  a.module_id='".$module_id."' AND  template_type_id = 6  and a.status =1 and (u.id ='".$user_id."' 
                // OR (a.created_by IN (SELECT u1.id FROM ren_core.users u1 WHERE u1.role!= 2))) order by a.updated_at DESC"); //and a.status != 2
        
                $data = QuestionnaireTemplate::where('module_id', $module_id)
                ->where('template_type_id', 6)
                // ->where('status', 1)
                ->where(function ($query) use ($user_id) {
                    $query->where('created_by', $user_id)
                        ->orWhereIn('created_by', function ($subquery) {
                            $subquery->select('id')
                                ->from('ren_core.users')
                                ->where('role', '!=', 2);
                        });
                })
                ->with([
                    'template',
                    'users',
                    'clinicTemplates.clinic',
                    'physicianTemplates.provider.users_physician',
                    'surgeryTemplates.surgery'
                ])
                ->orderBy('updated_at', 'desc')
                ->get();
        
            }else{
                // $data = DB::select("select a.id as \"DT_RowId\", content_title, a.status, a.sequence,
                // to_char(a.updated_at at time zone '".$configTZ."' at time zone '".$userTZ."', 'MM-DD-YYYY HH24:MI:SS') as updated_at,
                // a.id, s.name as surgery FROM ren_core.questionnaire_templates as a 
                // left join ren_core.users u on u.id = a.created_by
				// left join ren_core.surgery s on a.surgery = s .id
                // WHERE  a.module_id='".$module_id."' AND  template_type_id = 6 and a.status =1
                // and (a.created_by IN (SELECT u1.id FROM ren_core.users u1 WHERE u1.role!= 2))  order by a.updated_at DESC"); //and a.status != 2

                $data = QuestionnaireTemplate::where('module_id',$module_id)
                ->where('template_type_id',6)
                // ->where('status',1)
                ->with('template','users', 'clinicTemplates.clinic', 'physicianTemplates.provider.users_physician', 'surgeryTemplates.surgery')
                ->orderBy('updated_at','desc')
                ->get();
            }
            // dd($data);
            //$data = QuestionnaireTemplate::where('module_id',$module_id)->where('template_type_id',6)->with('module','components','template','users','stage','step')->where('status',1)->get();
            // $data = QuestionnaireTemplate::with('module','components')->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="update-decisiontree-template/'.$row->id.'" data-toggle="tooltip" data-original-title="Edit"  title="Edit" ><i class=" editform i-Pen-4" style="color: #2cb8ea;"></i></a>';
                $btn =  $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" data-toggle="tooltip" data-original-title="Copy" title="Copy" class="copyform"><i class="i-Data-Copy" style="color: #2cb8ea;"></i></a>';
                if($row->status == 2){
                    $btn = $btn.'<a href="view-decisiontree-template/'.$row->id.'" data-toggle="tooltip" data-original-title="View"  title="View"><i class="text-15 i-Eye" style="color: green;"></i></a>';
                } 
                // $btn = $btn . '<a href="delete-questionnaire-template/'.$row->id.'"><i class=" i-Close" style="color: #2cb8ea;"></i></a>';
                else if($row->status == 1){
                  $btn = $btn. '<a href="javascript:void(0)" data-id="'.$row->id.'" data-toggle="tooltip" data-original-title="Active"  title="Active" class="change_status_decision_template_active" id="active"><i class="i-Yess i-Yes" title="Active"></i></a>';
                }
                else
                {
                    $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive" class="change_status_decision_template_deactive" id="deactive"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
                }
                return $btn; 
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        return view('QCTemplates::DecisionTreeTemplates.decisiontree-template');
    }

    
    public function copydecisiontree(Request $request) {
        $originalData = QuestionnaireTemplate::find($request->id);
        if (!$originalData) {
            return response()->json(['error' => 'Record not found'], 404);
        }
        $newData = $originalData->replicate();
        $newData->content_title = $originalData->content_title . ' copy';
        $newData->created_at = now();
        $newData->created_by = Session::get('userid');
        $newData->updated_at = now();
        $newData->updated_by = Session::get('userid');
        $newData->save();

        $tables = ['ren_core.template_physicians', 'ren_core.template_clinics', 'ren_core.template_surgeries'];
        // Copy related data dynamically
        foreach ($tables as $table) {
            $this->copyRelatedData($table, $originalData->id, $newData->id);
        }
        // return response()->json(['message' => 'Decision tree copied successfully', 'data' => $newData], 200);
        return;
    }

    private function copyRelatedData($table, $originalId, $newId) {
        DB::table($table)
            ->where('template_id', $originalId)
            ->get()
            ->each(function ($record) use ($table, $newId) {
                $newRecord = (array) $record;
                unset($newRecord['id']); // Remove auto-increment ID
                $newRecord['template_id'] = $newId;
                DB::table($table)->insert($newRecord);
            });
    }
    

    public function addDecision(){
        $data = TemplateTypes::all();
        $service = Module::all();
        $sub_service = ModuleComponents::all();
        //$devices = Devices::all();
        return view('QCTemplates::DecisionTreeTemplates.add-decision-tree', compact('data','service', 'sub_service'));
    }

    public function copyDecision(){
        return view('QCTemplates::DecisionTreeTemplates.copy-decisiontree');
    }

    public function copyQTemplate(){
        return view('QCTemplates::QuestionnaireTemplates.copy-questionnaire-template');
    }

    public function saveDTemplate(Request $request)
    {

       
        // $months = array();
        // if($request->months != null || $request->months != ''){
        //     foreach(sanitizeVariable($request->months) as $key => $val){
        //         $months[] = $key;       
        //     }
        // }
        //dd($months);
        //check for the stage
        // if(sanitizeVariable($request->has('module')) && sanitizeVariable($request->module) != "Select Module") {
        //     $module = sanitizeVariable($request->module);
        // } else {
        //     $module = 0;
        // }
        //check for the stage
        // if(sanitizeVariable($request->has('sub_module')) && sanitizeVariable($request->sub_module) != "Select Sub Module") {
        //     $sub_module = sanitizeVariable($request->sub_module);
        // } else {
        //     $sub_module = 0;
        // }

        //check for the stage
        // if(sanitizeVariable($request->has('stage_id')) && sanitizeVariable($request->stage_id) != "" && sanitizeVariable($request->stage_id) != "Select Stage" ) {
        //     $stages = sanitizeVariable($request->stage_id);
        // } else {
        //     $stages = '0';
        // }

        //check for the stage code0
        // if(sanitizeVariable($request->has('stage_code')) && sanitizeVariable($request->stage_code) != "" && sanitizeVariable($request->stage_code) != "Select Stage Code") {
        //     $stage_code = sanitizeVariable($request->stage_code);
        // } else {
        //     $stage_code = '0';
        // }

        $editorData = sanitizeVariable($request->input('content', $request->input('editorData', '')));
        $from = sanitizeVariable($request->input('from', ''));
        $sub_module = sanitizeVariable($request->input('sub_module', '0'));
        $module = sanitizeVariable($request->input('module', '0'));
        $stages = sanitizeVariable($request->input('stages', '0'));
        $stage_code = sanitizeVariable($request->input('stage_code', '0'));
        $content = json_encode(sanitizeVariable($request->input('content', '')));
        $practiceIds = sanitizeVariable($request->input('practice_id', []));
        $providerIds = sanitizeVariable($request->input('provider_id', []));
        $surgeryIds = sanitizeVariable($request->input('surgery_id', []));
        // dd($surgeryIds);
        if ($surgeryIds !== null) {
            if (is_string($surgeryIds)) {
                $surgeryIds = explode(',', $surgeryIds);
            }
            // dd($surgeryIds);
            if (in_array('0', $surgeryIds)) { // If "Select All" is chosen, fetch all IDs
                $ids = Practices::where('is_active', 1)->pluck('id')->toArray();
            } else {
                $ids = $surgeryIds;
                //dd($ids);
            }
            // $surgeryIds = is_array($surgeryIds) ? $surgeryIds : [$surgeryIds];
            $surgeryString = implode(',', $ids);
        }else {
            $surgeryString= '0';
        }


        $mandatorymodule = sanitizeVariable($request->mandatory_module);
        // dd($mandatorymodule);
        if($mandatorymodule == 'on'){
            $mandatory_module =  1;
        }else if($mandatorymodule == 1){
            $mandatory_module = 1;
        }else{
            $mandatory_module = 0;
        }


        $questionDetails = array('question' => sanitizeMultiDimensionalArray($request->DT));
        $data = array('content_title' => sanitizeVariable($request->content_title),
        // 'template_title'    => sanitizeVariable($request->template_title),
        // 'template_prefix'    => sanitizeVariable($request->template_prefix),                
        'template_type_id' => sanitizeVariable($request->template_type),
        'module_id' => $module,
        'stage_id' => $stages,
        'stage_code' => $stage_code,
        'component_id' => $sub_module,
        'question' => json_encode($questionDetails),
        'status'   => 1,
        'sequence' => sanitizeVariable($request->sequence),
        'surgery' => $surgeryString,
        'content' => $content,
        //'display_months' => json_encode($months),
       // 'tags' => sanitizeVariable($request->tags)
       'mandatory_module' => $mandatory_module
        );
       // dd($data);
        $filterdata = array (
            'template_type' => "DT",
            // 'template_id' ,
            // 'clinic_id' ,
            'status' => 1,
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid'),
        );
        
        //dd($data);

            $data['created_by'] =session()->get('userid');
            $addData = QuestionnaireTemplate::create($data);

            //$user = Template::create(['template_type'=> $request->template_type]);
            //return back()->with('success','Questionnaire Template Created successfully!');
            //Session::put('success','Decision Tree template created successfully!');

            $templateId = $addData->id;
            function insertTransactionData($selectedIds, $primaryModel, $transactionModel, $foreignKey, $templateId , $dependedIds , $maintable) {
                // dd($selectedIds);
                // Check if $dependedIds is not null or empty
                if ($dependedIds !== null && !empty($dependedIds)) {
                    if (is_string($dependedIds)) {
                        $dependedIds = explode(',', $dependedIds);
                    }
                }
                // dd($dependedIds);
                if (is_string($selectedIds)) {
                    $selectedIds = explode(',', $selectedIds);
                }
                
                // dd($selectedIds);
                if (in_array('0', $selectedIds)) { // If "Select All" is chosen, fetch all IDs
                    if($foreignKey == 'surgery_id'){
                        $ids = $primaryModel::where('status', 1)->pluck('id')->toArray();
                    } elseif($foreignKey=='physician_id'){
                        // dd($dependedIds)
                        if (is_null($dependedIds) || in_array('0', $dependedIds)) {
                            $ids = $primaryModel::where('is_active', 1)->pluck('physician_id')->toArray();
                        }else{
                            $ids = $primaryModel::with('users_physician')
                            ->whereIn('practice_id', $dependedIds)
                            ->where('is_active', 1)
                            ->pluck('physician_id')
                            ->toArray();
                        }
                    } elseif($foreignKey=='clinic_id'){
                        $ids = $primaryModel::where('is_active', 1)->pluck('id')->toArray();
                        if (is_null($dependedIds) || in_array('0', $dependedIds)) {
                            $ids = $primaryModel::where('is_active', 1)->pluck('id')->toArray();
                        }else{
                            $ids =  primaryModel::select("
                                SELECT DISTINCT s.name, s.id 
                                FROM ren_core.surgery s
                                JOIN ren_core.clinic_physician_surgery cps ON s.id = cps.surgery_id
                                WHERE cps.physician_id IN ($dependedIds)
                            ");
                        }
                    }
                } else {
                    $ids = $selectedIds;
                    //dd($ids);
                }

                //when somesome delete from db then create problem 
                $validIds = DB::table($maintable)->whereIn('id', $ids)->pluck('id')->toArray();
                // Only use valid IDs
                $ids = array_intersect($ids, $validIds);
                // dd($ids);
                $insertData = array_map(fn($id) => [
                    'template_id'   => $templateId,
                    'template_type' => 'DT',
                    $foreignKey     => $id,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                    'status' => 1,
                    'created_by' => session()->get('userid'),
                    'updated_by' => session()->get('userid'),
                ], $ids);
                // dd($insertData);
                // dd($transactionModel);
                $transactionModel::insert($insertData); // Bulk insert for better performance
                // dd($transactionModel);
            }
        
            // Insert into transaction tables
            if ($practiceIds !== null) {
                insertTransactionData($practiceIds, Practices::class, ClinicTemplate::class, 'clinic_id', $templateId , null , 'ren_core.practices');
            }

            // Check if providerIds is not null before calling insertTransactionData
            if ($providerIds !== null) {
                // print_r($providerIds);
                insertTransactionData($providerIds, Providers::class, PhysicianTemplate::class, 'physician_id', $templateId ,$practiceIds, 'ren_core.providers');
            }

            // Check if surgeryIds is not null before calling insertTransactionData
            if ($surgeryIds !== null) {
                insertTransactionData($surgeryIds, Medication::class, SurgeryTemplate::class, 'surgery_id', $templateId , $providerIds , 'ren_core.surgery');
            }
            // dd($module);
            // if($module==2){
            //     return redirect()->route('rpm-decisiontree-template');
            // }else if($module==8){
            //     return redirect()->route('patients-decisiontree-template');    
            // } else{
            //     return redirect()->route('ccm-decisiontree-template');  
            // }
            
        return $addData ? 'success' : response()->json(['error' => 'Failed to update template.'], 500); 
            
           
        
    }

    public function viewdecisiontree($id=0){
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);

        $practices = Practices::activePractices();
        $Providers = Providers::activePCPProvider();
        $Medications = Medication::activeMedication();
        $clinc = ClinicTemplate::join('ren_core.practices as p', 'p.id', '=', 'template_clinics.clinic_id')
        ->where('template_clinics.template_id', $id)
        ->where('template_clinics.template_type', 'DT')
        ->where('template_clinics.status',1)
        ->select('p.id', 'p.name')
        ->get()
        ->pluck('id') 
        ->toArray();
        
        // $physician = PhysicianTemplate::join('ren_core.users as p', 'p.id', '=', 'template_physicians.physician_id')
        // ->where('template_physicians.template_id', $id)
        // ->where('template_physicians.template_type', 'DT')
        // ->where('template_physicians.status',1)
        // ->select('p.id', 'p.f_name') 
        // ->get()
        // ->pluck('id') 
        // ->toArray();

        $physician = PhysicianTemplate::where('template_id', $id)
        ->where('template_type', 'DT')
        ->where('ren_core.template_physicians.status', 1)
        ->join('ren_core.providers as p', 'p.id', '=', 'ren_core.template_physicians.physician_id') // Join with providers
        ->join('ren_core.users as u', 'u.id', '=', 'p.physician_id') // Join with users
        ->select('p.id', 'u.f_name', 'u.l_name') // Select required fields
        ->get()
        ->pluck('id')
        ->toArray();

        $surgery = SurgeryTemplate::join('ren_core.surgery as p', 'p.id', '=', 'template_surgeries.surgery_id')
        ->where('template_surgeries.template_id', $id)
        ->where('template_surgeries.template_type', 'DT')
        ->where('template_surgeries.status',1)
        ->select('p.id', 'p.name') 
        ->get()
        ->pluck('id') 
        ->toArray();

        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $service = Module::where("id",$data->module_id)->get(['module']);
        $sub_service = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        return view('QCTemplates::DecisionTreeTemplates.update-decisiontree-template', compact('data', 'clinc', 'practices', 'physician', 'Providers', 'Medications' ,'surgery','type','service','sub_service', 'stage', 'stageCode'));
    }

    public function disableviewdecisiontree($id=0){
        $id = sanitizeVariable($id);
        $data = QuestionnaireTemplate::find($id);
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $service = Module::where("id",$data->module_id)->get(['module']);
        $sub_service = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        return view('QCTemplates::DecisionTreeTemplates.view-decisiontree-template', compact('data','type','service','sub_service', 'stage', 'stageCode'));
    }


    public function DecisionTreeimage(Request $request){
        //dd($request->file('picture'));
        $image = $request->file('picture');
        $fname='DT';
        $lname='tree';
        $temp = sanitizeVariable($request->temp);
             $original_name = preg_replace("/\s+/", "_", $image->getClientOriginalName());
             //$file_extension=$image->getClientOriginalExtension();
             $file_extension = 'jpg';
             $new_name = $temp . '_' . $fname."_".$lname.".".$file_extension;                 
             $image = $image->move(public_path('patientProfileImage'), $new_name);
             $img_path = '/patientProfileImage/'.$new_name;                       
             return $img_path;
    }

    public function EditDecision(Request $request){ //dd($request->input('practice_id'), $request->input('provider_id'), $request->input('surgery_id'));
//dd($request->all());

        // $months = array();
        // if($request->months != null || $request->months != ''){
        //     foreach(sanitizeVariable($request->months) as $key => $val){
        //         $months[] = $key;       
        //     }
        // }

        if(sanitizeVariable($request->has('stages')) && sanitizeVariable($request->stages) != "" && sanitizeVariable($request->stages) != "Select Stage" ) {
            $stages = sanitizeVariable($request->stages);
        } else {
            $stages = '0';
        }
        if(sanitizeVariable($request->has('stage_code')) && sanitizeVariable($request->stage_code) != "" && sanitizeVariable($request->stage_code) != "Select Stage Code") {
            $stage_code = sanitizeVariable($request->stage_code);
        } else {
            $stage_code = '0';
        }

        $practiceIds = sanitizeVariable($request->input('practice_id', []));
        $providerIds = sanitizeVariable($request->input('provider_id', []));
        $surgeryIds = sanitizeVariable($request->input('surgery_id', []));
        // dd($surgeryIds);
        if ($surgeryIds !== null) {
            if (is_string($surgeryIds)) {
                $surgeryIds = explode(',', $surgeryIds);
            }
            // dd($surgeryIds);
            if (in_array('0', $surgeryIds)) { // If "Select All" is chosen, fetch all IDs
                $ids = Practices::where('is_active', 1)->pluck('id')->toArray();
            } else {
                $ids = $surgeryIds;
                //dd($ids);
            }
            // $surgeryIds = is_array($surgeryIds) ? $surgeryIds : [$surgeryIds];
            $surgeryString = implode(',', $ids);
        }else{
            $surgeryString = '';
        }
       
        // dd($surgeryString);

        
        $mandatorymodule = sanitizeVariable($request->mandatory_module);
        // dd($mandatorymodule);
        if($mandatorymodule == 'on'){
            $mandatory_module =  1;
        }else if($mandatorymodule == 1){
            $mandatory_module = 1;
        }else{
            $mandatory_module = 0;
        }

>>>>>>> 5023886b (mandatory module ui)
        $questionDetails = array('question' => sanitizeVariable($request->DT));
        $data = array('content_title' => sanitizeVariable($request->content_title),
        // 'template_title'    => sanitizeVariable($request->template_title),
        // 'template_prefix'    => sanitizeVariable($request->template_prefix),                 
        'template_type_id' => sanitizeVariable($request->template_type),
        'module_id' => 8,
        'stage_id' => 0,
        'stage_code' => 0,
        'component_id' => 0,
        'question' => json_encode($questionDetails),
        'status'   => 1,
        'sequence' => sanitizeVariable($request->sequence1),
        // 'surgery' => $surgeryString,
        //'display_months' => json_encode($months),
        //'tags' => sanitizeVariable($request->tags),
        'mandatory_module' => $mandatory_module
        );
        // dd($data);

        $filterdata = array (
            'template_type' => "DT",
            // 'template_id' ,
            // 'clinic_id' ,
            'status' => 1,
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid'),
        );
        // dd($filterdata);

        $data['updated_by']= session()->get('userid');
        
        $addData= QuestionnaireTemplate::where('id',sanitizeVariable($request->question_id))->update($data);
        // dd($addData);
       // QuestionnaireTemplate::create($data);
        $templateId = sanitizeVariable($request->question_id);
        // dd($templateId);

        function insertTransactionData($selectedIds, $primaryModel, $transactionModel, $foreignKey, $templateId , $dependedIds , $maintable) {
            // dd($selectedIds);

            if ($dependedIds !== null && !empty($dependedIds)) {
                if (is_string($dependedIds)) {
                    $dependedIds = explode(',', $dependedIds);
                }
            }
            
            if (is_string($selectedIds)) {
                $selectedIds = explode(',', $selectedIds);
            }
            // dd($selectedIds);
            if (in_array('0', $selectedIds)) { // If "Select All" is chosen, fetch all IDs
                if($foreignKey == 'surgery_id'){
                    $ids = $primaryModel::where('status', 1)->pluck('id')->toArray();
                } elseif($foreignKey=='physician_id'){
                    if (is_null($dependedIds) || in_array('0', $dependedIds)) {
                        $ids = $primaryModel::where('is_active', 1)->pluck('physician_id')->toArray();
                    }else{
                        $ids = $primaryModel::with('users_physician')
                        ->whereIn('practice_id', $dependedIds)
                        ->where('is_active', 1)
                        ->pluck('physician_id')
                        ->toArray();
                    }
                } elseif($foreignKey=='clinic_id'){
                    $ids = $primaryModel::where('is_active', 1)->pluck('id')->toArray();
                    if (is_null($dependedIds) || in_array('0', $dependedIds)) {
                        $ids = $primaryModel::where('is_active', 1)->pluck('id')->toArray();
                    }else{
                        $ids =  primaryModel::select("
                            SELECT DISTINCT s.name, s.id 
                            FROM ren_core.surgery s
                            JOIN ren_core.clinic_physician_surgery cps ON s.id = cps.surgery_id
                            WHERE cps.physician_id IN ($dependedIds)
                        ");
                    }
                }
            } else {
                $ids = $selectedIds;
                //dd($ids);
            }

            $transactionModel::where('template_id', $templateId)
            ->where('template_type', 'DT')
            ->update(['status' => 0]);
            // dd($transactionModel);\

            //when somesome delete from db then create problem 
            $validIds = DB::table($maintable)->whereIn('id', $ids)->pluck('id')->toArray();
            // Only use valid IDs
            $ids = array_intersect($ids, $validIds);

            $insertData = array_map(fn($id) => [
                'template_id'   => $templateId,
                'template_type' => 'DT',
                $foreignKey     => $id,
                'created_at'    => now(),
                'updated_at'    => now(),
                'status' => 1,
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
            ], $ids);
            // dd($insertData);
            // dd($transactionModel);
            $transactionModel::insert($insertData); // Bulk insert for better performance
            // dd($transactionModel);
        }

        // Insert into transaction tables
        if ($practiceIds !== null) {
            insertTransactionData($practiceIds, Practices::class, ClinicTemplate::class, 'clinic_id', $templateId , null , 'ren_core.practices');
        }else{
            ClinicTemplate::where('template_id', $templateId)
            ->where('template_type', 'DT')
            ->update(['status' => 0]);
        }

        // Check if providerIds is not null before calling insertTransactionData
        if ($providerIds !== null) {
            insertTransactionData($providerIds, Providers::class, PhysicianTemplate::class, 'physician_id', $templateId ,$practiceIds, 'ren_core.providers');
        }else{
            PhysicianTemplate::where('template_id', $templateId)
            ->where('template_type', 'DT')
            ->update(['status' => 0]);
        }

        // Check if surgeryIds is not null before calling insertTransactionData
        if ($surgeryIds !== null) {
            insertTransactionData($surgeryIds, Medication::class, SurgeryTemplate::class, 'surgery_id', $templateId , $providerIds , 'ren_core.surgery');
        }else{
            SurgeryTemplate::where('template_id', $templateId)
            ->where('template_type', 'DT')
            ->update(['status' => 0]);
        }

        
        return $addData ? 'success' : response()->json(['error' => 'Failed to update template.'], 500);
       
        // if($request->module==2){
        //     return redirect()->route('rpm-decisiontree-template')->with('success','Template Modified successfully!');
        // }else{
        //     return redirect()->route('patients-decisiontree-template')->with('success','Template Modified successfully!');
        // }
        

    }
    public function UpdateDecisionTreeInline(Request $request)
    {
        
        $module_id = 3;
        $all_row = sanitizeVariable($request->all());
        $table_id = array_keys($all_row['data']);
        $row_id = $table_id[0];
        $data = array();
        $sequence = $all_row['data'][$row_id]['sequence'];
        $data['sequence'] = $sequence;
        $data['updated_by']= session()->get('userid');
        $data['id']= $row_id;
        $update_data = QuestionnaireTemplate::where("id", $row_id)->update($data);
        $decidiondata = DB::select(DB::raw("select a.id as \"DT_RowId\", content_title, template_type, a.sequence, a.updated_at, a.id, module, components,d.description as stage, e.description as step, f_name, l_name FROM ren_core.questionnaire_templates as a join ren_core.modules as b on a.module_id=b.id join ren_core.module_components as c on a.component_id=c.id join ren_core.stage as d on a.stage_id=d.id join ren_core.stage_codes as e on a.stage_code=e.id join rcare_admin.template as f on a.template_type_id=f.id left join ren_core.users as u on a.created_by=u.id  WHERE a.id ='".$row_id."' AND a.module_id='".$module_id."' AND  template_type_id = 6"));
        //dd($decidiondata[0]->DT_RowId);
        $data1['id'] = $decidiondata[0]->DT_RowId;
        $data1['sequence'] = $decidiondata[0]->sequence;
        $data1['content_title'] = $decidiondata[0]->content_title;
        // $data1['template_title'] = $decidiondata[0]->template_title;
        // $data1['template_prefix'] = $decidiondata[0]->template_prefix;
        $data1['template_type'] = $decidiondata[0]->template_type;
        $data1['module'] = $decidiondata[0]->module;
        $data1['components'] = $decidiondata[0]->components;
        $data1['stage'] = $decidiondata[0]->stage;
        $data1['updated_at'] = $decidiondata[0]->updated_at;
        $data1['DT_RowId'] = $decidiondata[0]->DT_RowId;
        $d['data'][0] = $data1;
        return $d;
        
    }   
    
    public function copyDTemplate(Request $request)
    {
        $module_id = sanitizeVariable($request->module_id);
        $fromstep = sanitizeVariable($request->from);
        $tostep = sanitizeVariable($request->to);
        $questionsToCopy = sanitizeMultiDimensionalArray($request->template);
        $step_name = sanitizeMultiDimensionalArray($request->step_name);
        //print_r($questionsToCopy['copy']);
        foreach($questionsToCopy['copy'] as $key=>$value)
        {
            $template = QuestionnaireTemplate::where('id',$key)->get();
            $data = array(
            'content_title' => $request->content_title,    
            // 'template_title' => $request->template_title,
            // 'template_prefix' => $request->template_prefix,
            'template_type_id' => $template[0]->template_type_id,
            'module_id' => $module_id,
            'stage_id' => $template[0]->stage_id,
            'stage_code' => $tostep,
            'component_id' => $template[0]->component_id,
            'question' => $template[0]->question,
            'status'   => 1,
            'add_to_patient_status' => $template[0]->add_to_patient_status,
            'one_time_entry'   => $template[0]->one_time_entry,
            'score'   => $template[0]->score,
            'sequence' => $template[0]->sequence,
            'display_months' => $template[0]->display_months
            );
            $data['created_by'] =session()->get('userid');
            $user = QuestionnaireTemplate::create($data);
            //print_r($data);
        }
       
    }

    public function renderTemplate(Request $request){
        $id = sanitizeVariable($request->id);
        //$template = QuestionnaireTemplate::where('id',$id)->get();
        //dd($id);
        $data = QuestionnaireTemplate::find($id);
        if(sanitizeVariable($request->type) == '6'){
            $html = view('QCTemplates::DecisionTreeTemplates.view-return', compact('data'))->render();
        }else{
            $html = view('QCTemplates::QuestionnaireTemplates.view-return', compact('data'))->render();
        }
        
        return response()->json([
            'status' => true,
            'html' => $html,
            'message' => 'successfully.',
        ]);
       // return $html;
    }


}