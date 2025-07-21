<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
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
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\QCTemplates\src\Http\Requests\SaveContentTemplateRequest;
use Illuminate\Support\Facades\Storage;
use DataTables;
use PDF;
use DB;

class ContentTemplateController extends Controller
{

   

    public function printContentTemplate($id=0){
        $id = sanitizeVariable($id);
        $data = ContentTemplate::find($id);
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $module = Module::where("id",$data->module_id)->get(['module']);
        $components = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        $devices = Devices::where("id",$data->device_id)->get(['device_name']);
        PDF::setOptions(['dpi' => 96, 'defaultFont' => 'serif','fontHeightRatio' => 1.3]);
        $pdf = PDF::loadView('QCTemplates::ContentTemplates.content-template-print', compact('data','type','module','components', 'stage', 'stageCode','devices'));
        return $pdf->stream('ContentTemplate.pdf', array('Attachment'=>0));           
    }

    public function listContentTemplatesold(Request $request)
    {
        $module_id = 0;
        if ($request->ajax()) {
            $module_name = sanitizeVariable(\Request::segment(1));
            $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
            $module_id = $check_module_name[0]->id;
            $data = ContentTemplate::where('module_id',$module_id)->with('service','subservice', 'template','users','stage','step', 'clinicTemplates.clinic', 'physicianTemplates.provider.users_physician', 'surgeryTemplates.surgery')->orderBy('updated_at','desc')->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="update-content-template/'.$row->id.'"  data-toggle="tooltip" data-original-title="Edit"  title="Edit"><i class=" editform i-Pen-4" style="color: #2cb8ea;"></i></a>';
                //$btn = $btn . '<a href="view-content-template/'.$row->id.'"  data-toggle="tooltip" data-original-title="View"  title="View"><i class="text-15 i-Eye" style="color: green;"></i></a>';
                if($row->status == 1){
                    $btn = $btn . '<a href="javascript:void(0)" class="deleteTemplate" data-toggle="tooltip" data-original-title="Active"  data-id="'.$row->id.'/'.$row->status.'"><i class="i-Yess i-Yes" title="Active"></i></a>';
                }else{
                    $btn = $btn . '<a href="javascript:void(0)" class="deleteTemplate" data-toggle="tooltip" data-original-title="Deactive"  data-id="'.$row->id.'/'.$row->status.'"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
                }
                return $btn;
            }) 
            ->rawColumns(['action'])
            ->make(true); 
        }
        return view('QCTemplates::ContentTemplates.content-template');
    }

    public function listContentTemplates(Request $request)
    {
        $module_id = 0;
        if ($request->ajax()) {
            $module_name = sanitizeVariable(\Request::segment(1));
            $check_module_name = DB::select("SELECT * FROM ren_core.modules WHERE LOWER(module) ='".strtolower($module_name)."'");
            $module_id = $check_module_name[0]->id;
            $data = ContentTemplate::where('module_id',$module_id)->with('service','subservice', 'template','users','stage','step', 'clinicTemplates.clinic', 'physicianTemplates.provider.users_physician', 'surgeryTemplates.surgery')->orderBy('updated_at','desc')->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="update-content-template/'.$row->id.'"  data-toggle="tooltip" data-original-title="Edit"  title="Edit"><i class=" editform i-Pen-4" style="color: #2cb8ea;"></i></a>';
                //$btn = $btn . '<a href="view-content-template/'.$row->id.'"  data-toggle="tooltip" data-original-title="View"  title="View"><i class="text-15 i-Eye" style="color: green;"></i></a>';
                if($row->status == 1){
                    $btn = $btn . '<a href="javascript:void(0)" class="deleteTemplate" data-toggle="tooltip" data-original-title="Active"  data-id="'.$row->id.'/'.$row->status.'"><i class="i-Yess i-Yes" title="Active"></i></a>';
                }else{
                    $btn = $btn . '<a href="javascript:void(0)" class="deleteTemplate" data-toggle="tooltip" data-original-title="Deactive"  data-id="'.$row->id.'/'.$row->status.'"><i class="i-Closee i-Close"  title="Deactive"></i></a>';
                }
                return $btn;
            }) 
            ->rawColumns(['action'])
            ->make(true); 
        }
        return view('QCTemplates::ContentTemplates.content-template');
    }

    public function addTemplate()
    {
        $data = TemplateTypes::where('id','!=',5)->where('id','!=',6)->get();
        $module = Module::all();
        $components = ModuleComponents::all();
       
        return view('QCTemplates::ContentTemplates.add-content-template', compact('data','components', 'module'));
        
    }

    public function saveTemplate(SaveContentTemplateRequest $request) 
    { 
        $editorData = sanitizeVariable($request->input('content', $request->input('editorData', '')));
        $from = sanitizeVariable($request->input('from', ''));
        $subject = sanitizeVariable($request->input('subject', ''));
        $stages = sanitizeVariable($request->input('stages', '0'));
        $stage_code = sanitizeVariable($request->input('stage_code', '0'));
        if ($stages === 'Select Stage') {
            $stages = 0;
        }
        
        if ($stage_code === 'Select Step') {
            $stage_code = 0;
        }

        $practiceIds = sanitizeVariable($request->input('practice_id', []));
        $providerIds = sanitizeVariable($request->input('provider_id', []));
        $surgeryIds = sanitizeVariable($request->input('surgery_id', []));
        // dd($providerIds);
        // dd(sanitizeVariable($request->devices));

        //check for the form field
        if(sanitizeVariable($request->has('from'))) {
            $from = sanitizeVariable($request->from);
        } else {
            $from = '';
        }

        //check for the subject
        if(sanitizeVariable($request->has('subject'))) {
            $subject = sanitizeVariable($request->subject);
        } else {
            $subject = '';
        }

        //check for the stage
        if(sanitizeVariable($request->has('stages')) && sanitizeVariable($request->stages) != "" && sanitizeVariable($request->stages) != "Select Stage" ) {
            $stages = sanitizeVariable($request->stages);
        } else {
            $stages = '0';
        }

        //check for the stage code
        if(sanitizeVariable($request->has('stage_code')) && sanitizeVariable($request->stage_code) != "" && sanitizeVariable($request->stage_code) != "Select Stage Code") {
            $stage_code = '0';//sanitizeVariable($request->stage_code);
        } else {
            $stage_code = '0';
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


        //create content details array
        $contentDetails = array(
                                    'message' => $editorData, 
                                    'from'    => $from, 
                                    'subject' => $subject,                               
                                );
        $submodule = sanitizeVariable($request->sub_module);
        if($submodule == 'undefined'){
            $component_id = 0;
        }
        // dd($component_id);

        $mandatorymodule = sanitizeVariable($request->mandatory_module);
        // dd($mandatorymodule);
        if($mandatorymodule == 'on'){
            $mandatory_module =  1;
        }else if($mandatorymodule == 1){
            $mandatory_module = 1;
        }else{
            $mandatory_module = 0;
        }
        // dd($mandatory_module);
        $data = array(
                        'content_title'    => sanitizeVariable($request->content_title),
                        'template_type_id' => sanitizeVariable($request->template_type),
                        'module_id'        => sanitizeVariable($request->module),
                        // 'component_id'     => sanitizeVariable($request->sub_module), bez give error undefined
                        'component_id'     => $component_id,
                        'stage_id'         => $stages,
                        'stage_code'       => $stage_code,
                        'status'           => 1,
                        'device_id'        => sanitizeVariable($request->devices),
                        'content'          => json_encode($contentDetails),
                        'mandatory_module' => $mandatory_module
                    );

        $filterdata = array (
            'template_type' => "CT",
            // 'template_id' ,
            // 'clinic_id' ,
            'status' => 1,
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid'),
        );

        //check from which form submit requested
        if(!(sanitizeVariable($request->has('add'))) && !(sanitizeVariable($request->has('edit'))))  {
            return('failed');
        } else { 
            if (sanitizeVariable($request->has('add'))) {
                // Handle file upload
                if ($request->hasFile('pdf_file')) {
                    $uploadedFile = sanitizeVariable($request->file('pdf_file'));

                    // Extract base filename and extension
                    $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $uploadedFile->getClientOriginalExtension();

                    // Sanitize and timestamp
                    $cleanName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $originalName));
                    $timestampedBaseName = $cleanName . '_' . now()->format('YmdHis'); // e.g. report_20250717162000

                    // Final file name with extension
                    $storageFileName = $timestampedBaseName . '.' . $extension;

                    // Path in Contentfolder/YYYY/MM/DD
                    $folderPath = 'Contentfolder/';
                    $fullStoragePath = $folderPath . '/' . $storageFileName;

                    // Upload to DigitalOcean Spaces
                    Storage::disk('spaces')->put($fullStoragePath, file_get_contents($uploadedFile), 'public');

                    // Save both names
                    $docs_new_name = $storageFileName;           // With extension
                    $docs_new_name_no_ext = $timestampedBaseName; // Without extension
                    } else {
                        // No new file uploaded; fallback to existing value
                        $docs_new_name = sanitizeVariable($request->input('pdf_file', ''));
                        // $docs_new_name_no_ext = pathinfo($docs_new_name, PATHINFO_FILENAME); // Extract name without extension
                    }

                    // Save to database or use the variables
                    $data['file_upload_path'] = $docs_new_name;
                    // Save to DB
                    // $data['file_name_no_ext'] = $docs_new_name_no_ext;        // Save without extension (if needed in DB)
                    $data['created_by'] = session()->get('userid');
                    $data['updated_by'] = session()->get('userid');

                $addData = ContentTemplate::create($data);
                $templateId = $addData->id;
                
            
                // Function to handle inserting related data into transaction table
                function insertTransactionData($selectedIds, $primaryModel, $transactionModel, $foreignKey, $templateId , $dependedIds , $maintable) {
                    if ($dependedIds !== null && !empty($dependedIds)) {
                        if (is_string($dependedIds)) {
                            $dependedIds = explode(',', $dependedIds);
                        }
                    }
                    
                    if (is_string($selectedIds)) {
                        $selectedIds = explode(',', $selectedIds);
                    }
            
                    // if (in_array('0', $selectedIds)) { // If "Select All" is chosen, fetch all IDs
                    //     if($foreignKey == 'surgery_id'){
                    //         $ids = $primaryModel::where('status', 1)->pluck('id')->toArray();
                    //     } elseif($foreignKey=='physician_id'){
                    //         $ids = $primaryModel::where('is_active', 1)->pluck('physician_id')->toArray();
                    //     } elseif($foreignKey=='clinic_id'){
                    //         $ids = $primaryModel::where('is_active', 1)->pluck('id')->toArray();
                    //     }
                    // } else {
                    //     $ids = $selectedIds;
                    // }

                    if (in_array('0', $selectedIds)) { // If "Select All" is chosen, fetch all IDs
                        if($foreignKey == 'surgery_id'){
                            $ids = $primaryModel::where('status', 1)->pluck('id')->toArray();
                        } elseif($foreignKey=='physician_id'){
                            if(in_array('0' , $dependedIds )){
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
                            if(in_array('0' , $dependedIds )){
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
            
                    $insertData = array_map(fn($id) => [
                        'template_id'   => $templateId,
                        'template_type' => 'CT',
                        $foreignKey     => $id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                        'status' => 1,
                        'created_by' => session()->get('userid'),
                        'updated_by' => session()->get('userid'),
                    ], $ids);
             
                    $transactionModel::insert($insertData); // Bulk insert for better performance
                }
            
               // Insert into transaction tables
                if ($practiceIds !== null) {
                    insertTransactionData($practiceIds, Practices::class, ClinicTemplate::class, 'clinic_id', $templateId , null , 'ren_core.practices');
                }

                // Check if providerIds is not null before calling insertTransactionData
                if ($providerIds !== null) {
                    insertTransactionData($providerIds, Providers::class, PhysicianTemplate::class, 'physician_id', $templateId ,$practiceIds, 'ren_core.providers');
                }

                // Check if surgeryIds is not null before calling insertTransactionData
                if ($surgeryIds !== null) {
                    insertTransactionData($surgeryIds, Medication::class, SurgeryTemplate::class, 'surgery_id', $templateId , $providerIds , 'ren_core.surgery');
                }


                return $addData ? 'success' : response()->json(['error' => 'Failed to update template.'], 500);
            }                 
            if (sanitizeVariable($request->has('edit'))) { 
                if ($request->hasFile('pdf_file')) { 
                    $uploadedFile = sanitizeVariable($request->file('pdf_file'));

                    // Extract filename and extension
                    $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $uploadedFile->getClientOriginalExtension(); // e.g., pdf

                    // Sanitize and build final name
                    $cleanName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $originalName));
                    $timestampedName = $cleanName . '_' . now()->format('YmdHis'); // e.g. docname_20250717122000

                    // Final filename with extension
                    $finalFileName = $timestampedName . '.' . $extension;

                    // Path: Contentfolder/YYYY/MM/DD
                    $folderPath = 'Contentfolder/';
                    $fullStoragePath = $folderPath . '/' . $finalFileName;

                    // Upload to DigitalOcean Spaces
                    Storage::disk('spaces')->put($fullStoragePath, file_get_contents($uploadedFile), 'public');

                    // Save full filename (with extension)
                    $docs_new_name = $finalFileName;
                } else {
                    // Use existing file name from hidden field
                    $docs_new_name = sanitizeVariable($request->input('hidden_file_upload_path', ''));
                }

                // Update database
                $data['updated_by'] = session()->get('userid');
                $data['file_upload_path'] = $docs_new_name; // this will include the extension

                // dd($data);
                
                $templateId =  sanitizeVariable($request->temp_id); //dd($templateId);
                $editData = ContentTemplate::where('id', $templateId)->update($data);
                // dd($editData);


                function insertTransactionData($selectedIds, $primaryModel, $transactionModel, $foreignKey, $templateId , $dependedIds , $maintable) {
                    $dependedIds = is_array($dependedIds) ? $dependedIds : ($dependedIds ? explode(',', $dependedIds) : []);
                    $selectedIds = is_array($selectedIds) ? $selectedIds : ($selectedIds ? explode(',', $selectedIds) : []);

                    if (in_array('0', $selectedIds)) {
                        if ($foreignKey == 'surgery_id') {
                            // Special case: fetch surgeries based on provider or clinic relationship
                            if (!empty($dependedIds)) {
                                // If providers are given
                                if (in_array('0', $dependedIds)) {
                                    $ids = Medication::where('status', 1)->pluck('id')->toArray(); // all surgeries
                                } else {
                                    // Get surgeries related to selected physicians
                                    $ids = DB::table('ren_core.clinic_physician_surgery')
                                        ->whereIn('physician_id', $dependedIds)
                                        ->pluck('surgery_id')
                                        ->unique()
                                        ->toArray();
                                }
                            } elseif (!empty($practiceIds)) {
                                // Get physicians related to selected clinics
                                $physicians = Providers::whereIn('practice_id', $practiceIds)
                                    ->where('is_active', 1)
                                    ->pluck('physician_id')
                                    ->toArray();
                    
                                // Get surgeries related to those physicians
                                $ids = DB::table('ren_core.clinic_physician_surgery')
                                    ->whereIn('physician_id', $physicians)
                                    ->pluck('surgery_id')
                                    ->unique()
                                    ->toArray();
                            } else {
                                // All surgeries
                                $ids = Medication::where('status', 1)->pluck('id')->toArray();
                            }
                    
                        } elseif ($foreignKey == 'physician_id') {
                            if (in_array('0', $dependedIds)) {
                                $ids = Providers::where('is_active', 1)->pluck('physician_id')->toArray();
                            } else {
                                $ids = Providers::whereIn('practice_id', $dependedIds)
                                    ->where('is_active', 1)
                                    ->pluck('physician_id')
                                    ->toArray();
                            }
                    
                        } elseif ($foreignKey == 'clinic_id') {
                            if (in_array('0', $dependedIds)) {
                                $ids = Practices::where('is_active', 1)->pluck('id')->toArray();
                            } else {
                                $ids = $selectedIds;
                            }
                        }
                    
                    } else {
                        $ids = $selectedIds;
                    }
                    
                     // First, set the status to 0 for the current template_id and template_type 'CT'
                    $update_query=$transactionModel::where('template_id', $templateId)
                    ->where('template_type', 'CT')
                    ->update(['status' => 0]);
                    //when somesome delete from db then create problem 
                    $validIds = DB::table($maintable)->whereIn('id', $ids)->pluck('id')->toArray();
                    // Only use valid IDs
                    $ids = array_intersect($ids, $validIds);
                    
                    $insertData = array_map(fn($id) => [
                        'template_id'   => $templateId,
                        'template_type' => 'CT',
                        $foreignKey     => $id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                        'status' => 1,
                        'created_by' => session()->get('userid'),
                        'updated_by' => session()->get('userid'),
                    ], $ids);
            
                    $transactionModel::insert($insertData); // Bulk insert for better performance

                    foreach ($insertData as $data) {
                        // Check if the combination of template_type, template_id, and foreign key already exists
                        $existingRecord = $transactionModel::where('template_type', 'CT')
                            ->where('template_id', $templateId)
                            ->where($foreignKey, $data[$foreignKey])
                            ->first();
                            
                        if ($existingRecord) { 
                            // Update the existing record
                            $existingRecord->update([
                                'status'     => 1,
                                'updated_at' => now(),
                                'updated_by' => session()->get('userid'),
                            ]);
                        } else { 
                            // Insert a new record if not found
                           $transactionModel::insert($data);
                        }
                    }
                }
               // Insert into transaction tables
                // if ($practiceIds !== null) {
                    insertTransactionData($practiceIds ?? [], Practices::class, ClinicTemplate::class, 'clinic_id', $templateId , null , 'ren_core.practices');
                // }

                // Check if providerIds is not null before calling insertTransactionData
                // if ($providerIds !== null) {
                    insertTransactionData($providerIds ?? [], Providers::class, PhysicianTemplate::class, 'physician_id', $templateId ,$practiceIds, 'ren_core.providers');
                // }

                // Check if surgeryIds is not null before calling insertTransactionData
                // if ($surgeryIds !== null) {
                    insertTransactionData($surgeryIds ?? [], Medication::class, SurgeryTemplate::class, 'surgery_id', $templateId , $providerIds , 'ren_core.surgery');
                // }



                return $editData ? 'success' : response()->json(['error' => 'Failed to update template.'], 500);

            }
        }
    }

     public function UpdateTemplate($id=0){
        $id = sanitizeVariable($id);
        $data = ContentTemplate::find($id);

        $practices = Practices::activePractices();
        $Providers = Providers::activePCPProvider();
        $Medications = Medication::activeMedication();
        $clinc = ClinicTemplate::join('ren_core.practices as p', 'p.id', '=', 'template_clinics.clinic_id')
        ->where('template_clinics.template_id', $id)
        ->where('template_clinics.template_type', 'CT')
        ->where('template_clinics.status',1)
        ->select('p.id', 'p.name')
        ->get()
        ->pluck('id') 
        ->toArray();
        
        // $physician = PhysicianTemplate::join('ren_core.users as p', 'p.id', '=', 'template_physicians.physician_id')
        // ->where('template_physicians.template_id', $id)
        // ->where('template_physicians.template_type', 'CT')
        // ->where('template_physicians.status',1)
        // ->select('p.id', 'p.f_name') 
        // ->get()
        // ->pluck('id') 
        // ->toArray();

        $physician = PhysicianTemplate::where('template_id', $id)
        ->where('template_type', 'CT')
        ->where('ren_core.template_physicians.status', 1)
        ->join('ren_core.providers as p', 'p.id', '=', 'ren_core.template_physicians.physician_id') // Join with providers
        ->join('ren_core.users as u', 'u.id', '=', 'p.physician_id') // Join with users
        ->select('p.id', 'u.f_name', 'u.l_name') // Select required fields
        ->get()
        ->pluck('id')
        ->toArray();
        // dd($physician);

        $surgery = SurgeryTemplate::join('ren_core.surgery as p', 'p.id', '=', 'template_surgeries.surgery_id')
        ->where('template_surgeries.template_id', $id)
        ->where('template_surgeries.template_type', 'CT')
        ->where('template_surgeries.status',1)
        ->select('p.id', 'p.name') 
        ->get()
        ->pluck('id') 
        ->toArray();

        // dd($surgery);
        $type = TemplateTypes::all();
        $module = Module::all();
        $components = ModuleComponents::all();
        $stage = Stage::all();
        //$devices = Devices::all();
        return view('QCTemplates::ContentTemplates.update-content-template', compact(
            'data', 'clinc', 'practices', 'physician', 'Providers', 'Medications' ,'surgery', 'type', 'module', 'components', 'stage'
        ));
        
        //return view('QCTemplates::ContentTemplates.update-content-template', compact('data', 'clinc', 'physician' , 'surgery' , 'type','module','components','stage'));
    }

    // public function DeleteTemplate($id=0)
    // {
    //     $id = sanitizeVariable($id);
    //     $data = ContentTemplate::where('id',$id)->get();
    //     $status =$data[0]->status;
    //     if($status==1){
    //       $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
    //       $update_query = ContentTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
    //     }else{
    //       $status =array('status'=>1, 'updated_by' =>session()->get('userid')); 
    //       $update_query = ContentTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
    //     }
    //     //ContentTemplate::where('id',$id)->delete();
    //     return back()->with('success','Template Delete successfully!');
    // }

    public function DeleteTemplate(Request $request){
        $id = sanitizeVariable($request->id);  
        // $row = ContentTemplate::find($id);
        // $row->status=!$row->status;
        // $row->save(); 

        // $id = sanitizeVariable($id);
        $data = ContentTemplate::where('id',$id)->get();
        $status =$data[0]->status;
        if($status==1){
          $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
          $update_query = ContentTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
        }else{
          $status =array('status'=>1, 'updated_by' =>session()->get('userid'));
          $update_query = ContentTemplate::where('id',$id)->orderBy('id', 'desc')->update($status);
        }
        // $module_name = \Request::segment(1);
         //print_r($module_name);
        // return redirect()->route($module_name.'-questionnaire-template');
        
    }


    public function viewTemplateDetails($id=0)
    {
        $id = sanitizeVariable($id);  
        $data = ContentTemplate::find($id); 
        $type = TemplateTypes::where("id",$data->template_type_id)->get(['template_type']);
        $module = Module::where("id",$data->module_id)->get(['module']);
        $components = ModuleComponents::where("id",$data->component_id)->get(['components']);
        $stage = Stage::where("id",$data->stage_id)->get(['description']);
        $stageCode = StageCode::where("id",$data->stage_code)->get(['description']);
        //$devices = Devices::where("id",$data->device_id)->get(['device_name']);
        return view('QCTemplates::ContentTemplates.view-content-template', compact('data','type','module','components', 'stage', 'stageCode'));
    }
}