<?php

namespace RCare\Patients\Http\Controllers;
use App\Http\Controllers\Controller;

use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use RCare\Org\OrgPackages\Vendors\src\Models\Services;
use RCare\Patients\Models\Patients; 
use RCare\Patients\Models\PatientSurgery;

use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorDevices;
use RCare\Patients\Models\PatientVendorRefferal;


use RCare\FaxAPI\Models\FaxVendor;
use RCare\FaxAPI\Models\FaxLogHistory;
use RCare\FaxAPI\Models\FaxRetryHistory;

use RCare\Patients\Models\PatientMedication;
use Illuminate\Http\Request;
use RCare\Patients\Http\Requests\PatientVendorReferralRequest;

use Illuminate\Support\Facades\Mail;
use App\Mail\VendorMailPdf;   

use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Session;
use DB;
use File;
use DataTables;
use Validator,Redirect,Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Twilio\Rest\Client;

use Illuminate\Support\Facades\Http;
use RCare\FaxAPI\Http\Controllers\FaxController; 



class VendorPatientRefferalController extends Controller {   

    public function index() {
        // $modules = \DB::table('ren_core.modules')->where('patients_service',1)->get();  
        $loggedIn    = session()->get('userid');
        return view('Patients::vendor-refferal.vendor-patient-list',compact('loggedIn'));  
    }

    public function vendorListing(Request $request) {
        // $modules = \DB::table('ren_core.modules')->where('patients_service',1)->get();  
        $loggedIn    = session()->get('userid');
        
        $patient_id   = sanitizeVariable($request->route('id'));
        $patient = Patients::with('practices','providers1')->where('pid',$patient_id)->get(); 
        $patient_surgery =  DB::table('patients.patient_surgery as ps')
                ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps.surgery_id')
                ->where('ps.patient_id', $patient_id)
                ->whereDate('ps.surgery_date', '>', DB::raw('CURRENT_DATE'))
                ->where('ps.status', 1)
                ->select('ps.id','s.name','ps.surgery_date')
                ->orderBy('ps.surgery_date', 'asc')
                ->limit(1)
                ->first();
                // $update_query = Users::where('id',$phy_id)->orderBy('id', 'desc')->update($status);
        $providers_name = $patient[0]->providers1['f_name']. ' '.$patient[0]->providers1['l_name'];
        $medication = PatientMedication::where('patient_id',$patient[0]->pid)->get();
        return view('Patients::vendor-refferal.physician-vendor-list',compact('loggedIn','patient','medication','patient_surgery','providers_name'));  
    }
     
   public function fetchPatients(Request $request){
        $patient        = sanitizeVariable($request->route('patient_id'));
        $surgery_date   = sanitizeVariable($request->route('surgery_date'));
        $status         = sanitizeVariable($request->route('status'));
        $enrollment_date = sanitizeVariable($request->route('enrollment_date')); // start date
        $logged_in_id   = session()->get('userid'); 
        $role           = session()->get('role');
        $query = DB::table('patients.patient_new as p')
            ->select([
                'p.pid',
                'p.id',
                'p.fname',
                'p.lname',
                'p.mname',
                'p.suffix',
                'p.email',
                'p.mob',
                'p.dob',
                'pp.name as pracname',
                'u.f_name',
                'u.l_name',
                's.name as surgery_name',
                'ps1.surgery_id',
                'ps1.surgery_date',
                'p.enrollment_consent',
                'p.text_consent',
                'vr.order_status'
            ])
            ->leftJoin(DB::raw("
                (
                    SELECT DISTINCT ON (patient_id)
                        patient_id,
                        surgery_id,
                        surgery_date
                    FROM patients.patient_surgery
                    WHERE status = 1
                    AND NOT (surgery_id IS NULL AND surgery_date IS NULL)
                    ORDER BY patient_id, surgery_date DESC
                ) ps1
            "), 'ps1.patient_id', '=', 'p.pid')
            ->leftJoin('ren_core.practices as pp', 'pp.id', '=', 'p.practice_id')
            ->leftJoin('ren_core.users as u', 'u.id', '=', 'p.provider_id')
            ->leftJoin('ren_core.surgery as s', 's.id', '=', 'ps1.surgery_id')
            ->leftJoin(DB::raw("
                (
                    SELECT DISTINCT ON (patient_id)
                        id,
                        patient_id,
                        vendor_id,
                        vendor_type_id,
                        created_by
                    FROM patients.patient_vendor_refferal
                    ORDER BY patient_id, id DESC
                ) pr
            "), 'pr.patient_id', '=', 'p.pid')
            ->leftJoin(DB::raw("
                (
                    SELECT DISTINCT ON (patient_referral_id)
                        id,
                        patient_referral_id,
                        order_status
                    FROM ren_core.vendor_referal_orders
                    ORDER BY patient_referral_id, id DESC
                ) vr
            "), 'vr.patient_referral_id', '=', 'pr.id')
            ->where('p.status', 1)
            ->where('p.enrollment_consent', 1)
            ->where('p.text_consent', 1)
            ->where('p.provider_id', $logged_in_id);
            

        // 🔎 Filters
        if ($patient && $patient !== 'null') {
            $query->where('p.pid', $patient);
        }

        if ($surgery_date && $surgery_date !== 'null') {
            $query->whereDate('ps1.surgery_date', $surgery_date);
        }

        if ($status && $status !== 'null') {
            $query->where('vr.order_status', $status);
        }

        // ✅ Enrollment date range filter
        if ($enrollment_date && $enrollment_date !== 'null') {
            $query->whereDate('p.created_at', '>=', $enrollment_date);
        }

        // Final ordering
        $query->orderBy('p.id', 'DESC');

        $data = $query->get();
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) { 
                $btn = '<a href="physician-vendor-listing/'.$row->pid.'" title="Start">
                     <i class="text-20 i-Next1" style="color: #2cb8ea;"></i></a>';
                     
            return $btn;

            })
            ->addColumn('vendor', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->pid.'/'.$row->fname.'/'.$row->lname.'/'.$row->surgery_id.'"
                data-original-title="Select Vendor" class="selectVendor" id = "selectVendor" title="Vendor"><i class="btn btn-success btn-sm">Referral</i></a>';  
                return $btn;
            })
            ->rawColumns(['action', 'vendor']) 
            ->make(true); 
    }
    public function fetchPhysicianPatients(Request $request){
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_date = sanitizeVariable($request->route('surgery_date'));
        $status = sanitizeVariable($request->route('status'));
        $logged_in_id = session()->get('userid');  
        $role = session()->get('role');
        //$data = PatientVendorRefferal::with('vendors','vendorsTypes','users', '')->where('patient_id',$patient)->get();
        $data = DB::table('patients.patient_vendor_refferal as pvr')
            ->join('patients.patient_new as pn', 'pvr.patient_id', '=', 'pn.pid')
            ->join('ren_core.vendor_type as vt', 'pvr.vendor_type_id', '=', 'vt.id')
            ->join('ren_core.vendors as v', 'pvr.vendor_id', '=', 'v.id')
            ->join('ren_core.users as u', 'pvr.created_by', '=', 'u.id')
            ->leftjoin('ren_core.fax_log_history as flh', 'pvr.id', '=', 'flh.patient_referral_id')
            ->leftjoin('ren_core.vendor_referal_orders as vro', 'pvr.id', '=', 'vro.patient_referral_id')
            ->where('pvr.patient_id', $patient)
            ->select([
                'pvr.patient_id','v.type','v.id',
                DB::raw("CONCAT(pn.fname, ' ', pn.lname) AS patient"),
                DB::raw("CONCAT(u.f_name, ' ', u.l_name) AS physician"),
                'v.vendor_name as vendor_name',
                'pvr.schedule_start_date as schedule_start_date',
                'pvr.schedule_time as schedule_time',
                'vt.name as vendor_services',
                'flh.fax_from',
                'flh.fax_to',
                'flh.fax_id',
                'flh.status',
                'pvr.devices',
                 // Prefer flh values if present, fallback to vro
                DB::raw('COALESCE(flh.order_id, vro.order_id) as order_id'),
                DB::raw('COALESCE(flh.order_status, vro.order_status) as order_status'),
                DB::raw('COALESCE(flh.order_type, vro.order_type) as order_type'),
                //  DB::raw("MAX(COALESCE(flh.order_id::text, vro.order_id::text)) AS order_id"),
                //  DB::raw("MAX(COALESCE(flh.order_status, vro.order_status)) AS order_status"),
                //  DB::raw("MAX(COALESCE(flh.order_type, vro.order_type)) AS order_type"),
                'flh.fax_id as download_file', // used for preview link
            ]);
                // dd($data);
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('devices', function ($row) {
                $devices = json_decode($row->devices, true);
                return is_array($devices) ? implode(', ', $devices) : 'N/A';
            })
            ->addColumn('action', function ($row) {
                if ($row->order_type == 'sent_via_portal') {
                    // ✅ use selected aliases
                    $previewUrl = url("/patients/patient-populate/{$row->patient_id}/{$row->type}/{$row->id}/null/vendorpatientprint");
                    return '<a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';
                } else {
                    $previewUrl = url('/FaxAPI/fax/download/' . $row->download_file . '?format=pdf');
                    return '<a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';
                }
            })
            ->rawColumns(['action']) 
            ->make(true); 
    }

    public function fetchVendorName(Request $request) {
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $patient_id  = sanitizeVariable($request->route('patient_id'));
        $surgery_id  = sanitizeVariable($request->route('surgery_id'));
        $vendorNames = collect(); // default empty collection
        if ($vendor_type== null || $vendor_type == "null") {
            // dd($vendor_type);
        }else{
            if ($vendor_type != 1 && $vendor_type != 3) {   // ✅ fixed condition
                $patient = patients::where('pid', $patient_id)->first();
                $patientzipcode = $patient?->zipcode ?? '';
                $vendorNames = DB::table('ren_core.vendors as v')
                    ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                    ->leftJoin('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
                    ->leftJoin('ren_core.surgery_vendor_type as svp', 'svp.vendor_type_id', '=', 'v.id')
                    ->where('v.status', 1)
                    ->where('pv.status', 1)
                    ->where('v.type', $vendor_type)
                    ->where('v.zipcode', $patientzipcode)   // ✅ correct
                    ->distinct()
                    ->select('v.id', 'v.vendor_name', 'v.zipcode')
                    ->get();
            } else {
                $vendorNames = DB::table('ren_core.vendors as v')
                    ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                    ->leftJoin('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
                    ->leftJoin('ren_core.surgery_vendor_type as svp', 'svp.vendor_type_id', '=', 'v.id')
                    ->where('v.status', 1)
                    ->where('pv.status', 1)
                    ->where('v.type', $vendor_type)
                    ->distinct()
                    ->select('v.id', 'v.vendor_name', 'v.zipcode')
                    ->get();
            }
        }

        // Build HTML
        $html  = '<option value="">Select Vendor</option>';
        $html .= '<option value="0">Other</option>';

        if (!$vendorNames->isEmpty()) {
            $first = true;
            foreach ($vendorNames as $vendor) {
                $selected = '';
                if ($first) { 
                    $selected = ' selected'; 
                    $first = false;
                }
                $html .= '<option value="' . $vendor->id . '"' . $selected . '>' . e($vendor->vendor_name) . '</option>';
            }
        } else {
            $html .= '<option value="">No vendor found</option>';
        }

        return response($html);
    }



    public function fetchallVendorName(Request $request){
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        if($vendor_type == null || $vendor_type =='null'){
        
        }else{
             $vendorNames = DB::table('ren_core.vendors as v')
                    ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                    ->where('v.status', 1)
                    ->where('v.type', $vendor_type)
                    ->distinct()
                    ->select('v.id', 'v.vendor_name', 'v.zipcode')
                    ->get();

            $html = '';
            foreach ($vendorNames as $vendor) {
                $html .= '<option value="">Select Vendor</option>';
                $html .= '<option value="0">Recommended Vendor</option>';
                $html .= '<option value="' . $vendor->id . '">' . e($vendor->vendor_name) . '</option>';
            }
            return response($html);
        }
    }

    public function getPopulatevendorpatient(Request $request)
    {
        $patientId = sanitizeVariable($request->route('id')); 
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $vendor_id = sanitizeVariable($request->route('vendor_id'));
        $surgery_id = sanitizeVariable($request->route('surgery_id'));
        $patientData = (patients::getpatient($patientId) ? patients::getpatient($patientId)->population() : "");
        $surgeryData = PatientSurgery::with('surgeryName')->where('patient_id',$patientId)->orderBy('created_at', 'desc')->first();//(PatientSurgery::latest($patientId) ? PatientSurgery::latest($patientId)->population() : "");
        $deviceData = SurgeryVendorDevices::with('DeviceName')->where('vendor_type_id',$vendor_type)->where('suregry_id',$surgery_id)->get();
        $vendorData = Vendors::with('vendorTypeName')->where('id',$vendor_id)->get();
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id',$patientId)
        ->where('vendor_type_id',$vendor_type)->where('vendor_id',$vendor_id)->orderBy('id','desc')->first();
        // dd($patientVendorRefferalData);
        // SurgeryVendorDevices::with('DeviceName')->where('suregry_id',$surgery_id)->where('vendor_type_id',$vendor_type)->get();

        $response = [];

        if ($patientData) {
            $response['patient'] = $patientData;
        }

        if ($surgeryData) {
            $response['surgery'] = $surgeryData; 
        }
        
        if ($deviceData) {
            $response['devices'] = $deviceData;
        }

        if ($vendorData) {
            $response['vendor'] = $vendorData;
        }
        // if($patientVendorRefferalData){ 
        //     $response['patientVendorRefferal'] = $patientVendorRefferalData;
        // }
        $response['patientVendorRefferal'] = $patientVendorRefferalData ?? new \stdClass();
        return response()->json($response);
    }
    
    public function printVendorPatient(Request $request)
    {
        $patientId   = sanitizeVariable($request->route('id'));
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $vendor_id   = sanitizeVariable($request->route('vendor_id'));
        $surgery_id  = sanitizeVariable($request->route('surgery_id'));

        // ✅ Fetch patient
        $patient = patients::getpatient($patientId)?->population();

        // ✅ Get latest surgery for patient
        $surgeryRecord = PatientSurgery::with('surgeryName')
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->first();

        $take_Surgery_id = $surgeryRecord?->surgery_id;

        // ✅ Use provided surgery_id if available, else fallback
        if (empty($surgery_id) || $surgery_id == null || $surgery_id == "null") {
            $surgery_id = $take_Surgery_id;
        }
        
        // ✅ Devices linked to surgery & vendor_type
        $devices = SurgeryVendorDevices::with('DeviceName')
            ->where('suregry_id', $surgery_id)
            ->where('vendor_type_id', $vendor_type)
            ->get();
        
        // ✅ Vendor type and name
        $vendorType = VendorTypes::find($vendor_type);
        $vendorName = Vendors::find($vendor_id);

        // ✅ Latest referral record
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patientId)
            ->orderBy('id', 'desc')
            ->first();

        // ✅ Load PDF
        $pdf = Pdf::loadView(
            'Patients::vendor-refferal.vendor-patient-details-print',
            compact('patient', 'surgeryRecord', 'devices', 'vendorName', 'vendorType', 'patientVendorRefferalData')
        );

        return $pdf->stream('patient_vendor_referral_' . $patientId . '.pdf');
    }


    // public function savePatientVendorRefferal(Request $request)
    // { 
    //     //  dd($request);
    //     $patient_id                = sanitizeVariable($request->hidden_patient_id);
    //     $vendor_type_id            = sanitizeVariable($request->vendor_id);
    //     $vendor_id                 = sanitizeVariable($request->vendor_type);
    //     $comment                   = sanitizeVariable($request->comment);
    //     $relevant_clinical_notes   = sanitizeVariable($request->relevant_clinical_notes);
    //     $site_specific_instructions= sanitizeVariable($request->site_specific_instructions);
    //     $schedule_start_date       = sanitizeVariable($request->schedule_start_date);
    //     $schedule_time             = sanitizeVariable($request->schedule_time);
    //     $notes                     = sanitizeVariable($request->notes);

    //     // ✅ Now device_id[] contains actual IDs like [2, 4]
    //     $device_ids = $request->input('device_id', []);

    //     // ✅ Optional: Sanitize to ensure only integers are saved
    //     $device_ids_to_insert = array_map('intval', $device_ids);

    //     // ✅ Save the referral data
    //     $patient_vendor_reffer_data = [
    //         'patient_id'                 => $patient_id,
    //         'vendor_type_id'             => $vendor_type_id, 
    //         'vendor_id'                  => $vendor_id,
    //         'comment'                    => $comment,
    //         'relevant_clinical_notes'    => $relevant_clinical_notes,
    //         'site_specific_instructions' => $site_specific_instructions,
    //         'schedule_start_date'        => $schedule_start_date,
    //         'schedule_time'              => $schedule_time,
    //         'devices'                    => json_encode($device_ids_to_insert),
    //         'created_by'                 => session()->get('userid'),
    //         'updated_by'                 => session()->get('userid'),
    //     ];

    //     // Save to DB
    //     $patient = PatientVendorRefferal::create($patient_vendor_reffer_data);
        
    // }

    public function savePatientVendorRefferal(PatientVendorReferralRequest $request) //PatientVendorReferralRequest
    {  
        $patient_id                = sanitizeVariable($request->hidden_patient_id);
        $ref_via                   = sanitizeVariable($request->ref_via);
        $physician_id              = sanitizeVariable($request->provider_id);
        $vendor_type_id            = sanitizeVariable($request->vendor_type);
        $vendor_id                 = sanitizeVariable($request->vendor_id);
        $all_vendor_id             = sanitizeVariable($request->all_vendor_id);
        $comment                   = sanitizeVariable($request->comment);
        $relevant_clinical_notes   = sanitizeVariable($request->relevant_clinical_notes);
        $site_specific_instructions= sanitizeVariable($request->site_specific_instructions);
        $schedule_start_date       = sanitizeVariable($request->schedule_start_date);
        $schedule_time             = sanitizeVariable($request->schedule_time); 
        $notes                     = sanitizeVariable($request->notes);
        $device_ids                = $request->input('device_id', []);
        $trueValues                = array_keys(array_filter($device_ids));

        if ($vendor_id == 'null' || $vendor_id == null) {
            $vendor_id = $all_vendor_id;
        }

        $patient_vendor_reffer_data = [
            'patient_id'                 => $patient_id,
            'vendor_type_id'             => $vendor_type_id,  
            'vendor_id'                  => $vendor_id,
            'comment'                    => $comment,
            'relevant_clinical_notes'    => $relevant_clinical_notes,
            'site_specific_instructions' => $site_specific_instructions,
            'schedule_start_date'        => $schedule_start_date,
            'schedule_time'              => $schedule_time,
            'devices'                    => json_encode($trueValues),
            'created_by'                 => session()->get('userid'),
            'updated_by'                 => session()->get('userid'),
        ];

        // ✅ Save referral
        $patient_ref_data = PatientVendorRefferal::create($patient_vendor_reffer_data);
        $lastInserted_id  = $patient_ref_data->id;

        // ✅ Generate PDF in memory
        $surgery_id  = sanitizeVariable($request->route('surgery_id'));
        $patient     = patients::getpatient($patient_id)?->population();
        $surgery     = PatientSurgery::with('surgeryName')->where('patient_id',$patient_id)->orderBy('created_at', 'desc')->first();
        $devices     = SurgeryVendorDevices::with('DeviceName')->where('suregry_id',$surgery_id)->where('vendor_type_id',$vendor_type_id)->get();
        $vendorType  = VendorTypes::where('id',$vendor_type_id)->first();
        $vendor      = Vendors::where('id',$vendor_id)->first();
        $vendorUser   = VendorsLocation::where('vendor_id',$vendor_id)->first();
        $physician   = Users::where('id',$physician_id)->first();
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id',$patient_id)->orderby('id','desc')->first();

        $fax_receiver_number =  $vendor->fax_number; //+12058823458
        $pdfContent = Pdf::loadView( 
            'Patients::vendor-refferal.vendor-patient-details-print',
            compact('patient', 'surgery', 'devices','vendorType','vendor','physician','patientVendorRefferalData')
        )->output();
        
        // ✅ Case 1: Send Fax
        if ($ref_via == 'sent_via_fax') {
            if($fax_receiver_number == '' || $fax_receiver_number == null || $fax_receiver_number == "null"){
            //   return response()->json(['error' => 'Unable to send fax as the fax number is not available.'], 500);
            return response()->json(['success' => false, 'message' => 'Unable to send fax as the fax number is not available']);
            }else{
                $fax_file_base64 = base64_encode($pdfContent);
                $result     = FaxController::uploadPdfFaxFile($fax_file_base64);
                $uploadData = $result->getData(true);
                if (!empty($uploadData['file_path']) && !empty($uploadData['uid'])) {
                    $faxResult = FaxController::sendVendorFax( $fax_receiver_number, // recipient fax number (todo: make dynamic)
                        $uploadData['file_path'],
                        [
                            "name_to"   => $vendor->vendor_name,
                            "name_from" => $physician->f_name.' '.$physician->l_name, 
                            "subject"   => "Vendor Order",     
                            'message'   => 'Physician Order',
                            'flags'     => ['urgent']
                        ],
                        ['retry' => ['count'=>3, 'delay'=>5]],
                        $patientVendorRefferalData->comment,
                        $physician_id,
                        $vendor_id,
                        $lastInserted_id,
                        true,
                        $ref_via,
                        'Pending'
                    );
                    

                    return response()->json($faxResult);
                }
                return response()->json(['error' => 'Upload failed, cannot send fax.'], 500);
            }
        } 
        
        // ✅ Case 2: Send Email
        else {
            $vendorEmail = $vendorUser->email ?? null; //'priyasingh95161@gmail.com';
            if (!$vendorEmail) {
                return response()->json(['error' => 'Vendor email not found.'], 400);
            } 
            try {
            // $mailData = [
            //     'title'   => 'Vendor Order',
            //     'body'    => 'Hello Vendor, please find attached the vendor order PDF.',
            //     'message' => 'This is an automated message. Please review the attached document.'
            // ];
            
            // Mail::to($vendorEmail)->send(new VendorMailPdf($mailData, $pdfContent));
            Mail::raw('This is an automated message. Please review the attached document.', function ($message) use ($vendorEmail, $pdfContent) {
                $message->to($vendorEmail)
                    ->subject('Vendor Order')
                    ->attachData($pdfContent, 'vendor_order.pdf', [
                        'mime' => 'application/pdf',
                    ]);
            });
          
            FaxController::sendVendorPortal( 
                $vendor_id,
                $physician_id,
                $lastInserted_id,
                $ref_via,
                'Pending'
                // true
            );
                return response()->json(['success' => true, 'message' => 'Email sent successfully']);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Email sending failed', 'error' => $e->getMessage()]);
            }
            
        }
    }

    public function saveNewVendor(Request $request)
    {
        return DB::transaction(function () use ($request) {

            // 🔹 Check duplicate Vendor
            $existingVendor = Vendors::where('vendor_name', $request->vendor_name)->first();
            if ($existingVendor) {
                return back()->withErrors(['vendor_name' => 'Vendor already exists.']);
            }

            // 🔹 Insert into vendors
            $vendor = Vendors::create([
                'vendor_name'       => $request->addnew_vendor_name,
                'type'              => $request->addnew_vendor_type,
                'tax_id'            => $request->tax_id,
                'npi_number'        => $request->npi_number,
                'hippa_compliment'  => $request->hippa_compliment ?? 0,
                'address_1'         => $request->address_1,
                'address_2'         => $request->address_2,
                'city'              => $request->city,
                'state'             => $request->state,
                'zipcode'           => $request->zipcode,
                'fax_number'        => $request->fax_number,
                'created_by'        => auth()->id(),
            ]);

            // 🔹 Check duplicate Email / Phone in users
            $existingUser = Users::where('email', $request->email)
                ->orWhere(function($q) use ($request) {
                    $q->where('number', $request->mob)
                    ->where('country_code', $request->country_code);
                })->first();

            if ($existingUser) {
                throw new \Exception("Email or phone already exists for another vendor user.");
            }

            // 🔹 Create the user
            $user = Users::create([
                'f_name'       => $request->f_name,
                'm_name'       => $request->m_name,
                'l_name'       => $request->l_name,
                'role'         => 5, // vendor user role
                'country_code' => $request->country_code,
                'number'       => $request->mob,
                'email'        => $request->email,
                'password'     => Hash::make($request->password),
                'status'       => 1,
                'created_by'   => session()->get('userid'),
                'updated_by'   => session()->get('userid'),
            ]);

            // 🔹 Link vendor to user (vendors_location)
            VendorsLocation::create([
                'vendor_location_id' => $user->id,
                'vendor_id'          => $vendor->id,
                'country_code'       => $request->country_code,
                'mob'                => $request->mob,
                'email'              => $request->email,
                'password'           => Hash::make($request->password),
                'status'             => 1,
                'created_by'         => session()->get('userid'),
                'updated_by'         => session()->get('userid'),
            ]);

            // return redirect()->back()->with('success', 'Vendor and user details saved successfully.');
        });
    }

}