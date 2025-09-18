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
use RCare\Patients\Http\Requests\NewVendorsAddRequest;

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
     
   public function fetchPatients(Request $request)
   {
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
            $query->whereDate('p.created_at', $enrollment_date);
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
                DB::raw('COALESCE(flh.created_at, vro.created_at) as record_date'),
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
        $logged_in_id = session()->get('userid');  
        $vendorNames = collect(); // default empty collection
        if ($vendor_type== null || $vendor_type == "null") {
            // dd($vendor_type);
        }else{
            if ($vendor_type != 1 && $vendor_type != 3) {   // ✅ fixed condition
                $patient = patients::where('pid', $patient_id)->first();
                $patientzipcode = $patient?->zipcode ?? '';

                $vendorNames = DB::table('ren_core.vendors as v')
                ->select('v.id', 'v.vendor_name', 'v.zipcode')
                ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                ->join('ren_core.surgery_vendor_type as svt', function ($join) use ($surgery_id)  {
                    $join->on('svt.vendor_type_id', '=', 'vt.id')
                        ->where('svt.surgery_id', '=', $surgery_id);
                })
                ->join('ren_core.physician_vendor as pv', function ($join) use ($logged_in_id) {
                    $join->on('pv.vendor_id', '=', 'v.id')
                        ->where('pv.physician_id', '=', $logged_in_id);
                })
                ->where('vt.id', $vendor_type)
                ->get();
                // $vendorNames = DB::table('ren_core.vendors as v')
                //     ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                //     ->leftJoin('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
                //     ->leftJoin('ren_core.surgery_vendor_type as svp', 'svp.vendor_type_id', '=', 'v.id')
                //     ->where('v.status', 1)
                //     ->where('pv.status', 1)
                //     ->where('v.type', $vendor_type)
                //     ->where('v.zipcode', $patientzipcode)   // ✅ correct
                //     ->distinct()
                //     ->select('v.id', 'v.vendor_name', 'v.zipcode')
                //     ->get();
            } else {
                // $vendorNames = DB::table('ren_core.vendors as v')
                //     ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                //     ->leftJoin('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
                //     ->leftJoin('ren_core.surgery_vendor_type as svp', 'svp.vendor_type_id', '=', 'v.id')
                //     ->where('v.status', 1)
                //     ->where('pv.status', 1)
                //     ->where('v.type', $vendor_type)
                //     ->distinct()
                //     ->select('v.id', 'v.vendor_name', 'v.zipcode')
                //     ->get();

                $vendorNames = DB::table('ren_core.vendors as v')
                ->select('v.id', 'v.vendor_name', 'v.zipcode')
                ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                ->join('ren_core.surgery_vendor_type as svt', function ($join) use ($surgery_id) {
                    $join->on('svt.vendor_type_id', '=', 'vt.id')
                        ->where('svt.surgery_id', '=', $surgery_id);
                })
                ->join('ren_core.physician_vendor as pv', function ($join) use ($logged_in_id) {
                    $join->on('pv.vendor_id', '=', 'v.id')
                        ->where('pv.physician_id', '=', $logged_in_id);
                })
                ->where('vt.id', $vendor_type)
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

        $html = '<option value="">Select Vendor</option>';
        $html .= '<option value="0">Recommended Vendor</option>';

        if($vendor_type && $vendor_type != 'null'){
            $vendorNames = DB::table('ren_core.vendors as v')
                ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                ->where('v.status', 1)
                ->where('v.type', $vendor_type)
                ->distinct()
                ->select('v.id', 'v.vendor_name', 'v.zipcode')
                ->get();

            foreach ($vendorNames as $vendor) {
                $html .= '<option value="' . $vendor->id . '">' . e($vendor->vendor_name) . '</option>';
            }
        }

        return response($html);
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
        
        // ✅ Vendor type and name
        $vendorType = VendorTypes::find($vendor_type);
        $vendor = Vendors::find($vendor_id);

        // ✅ Latest referral record
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patientId)
            ->orderBy('id', 'desc')
            ->first();
            $devices = json_decode($patientVendorRefferalData->devices, true);

        // ✅ Load PDF
        $pdf = Pdf::loadView(
            'Patients::vendor-refferal.vendor-patient-details-print',
            compact('patient', 'surgeryRecord', 'devices', 'vendor', 'vendorType', 'patientVendorRefferalData')
        );

        return $pdf->stream('patient_vendor_referral_' . $patientId . '.pdf');
    }

    public function savePatientVendorRefferal(PatientVendorReferralRequest $request){
        DB::beginTransaction();
        try {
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

            // Pre-fetch data for PDF and contact
            $surgery_id  = sanitizeVariable($request->route('surgery_id'));
            $patient     = patients::getpatient($patient_id)?->population();
            $surgery     = PatientSurgery::with('surgeryName')->where('patient_id',$patient_id)->orderBy('created_at', 'desc')->first();
            $devices     = $trueValues;
            //$devices     = SurgeryVendorDevices::with('DeviceName')->where('suregry_id',$surgery_id)->where('vendor_type_id',$vendor_type_id)->get();
            $vendorType  = VendorTypes::where('id',$vendor_type_id)->first();
            $vendor      = Vendors::where('id',$vendor_id)->first();
            $vendorUser  = VendorsLocation::where('vendor_id',$vendor_id)->first();
            $physician   = Users::where('id',$physician_id)->first();
            // Generate PDF
            $pdfContent = Pdf::loadView( 
                'Patients::vendor-refferal.vendor-patient-details-print',
                compact('patient', 'surgery', 'devices','vendorType','vendor','physician')
            )->output();

            // ✅ Insert referral first, so we get referral_id for logs
            $patient_ref_data = PatientVendorRefferal::create([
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
            ]);

            $lastInserted_id = $patient_ref_data->id;

                // ✅ Handle Fax
                if ($ref_via == 'sent_via_fax') {
                    $fax_receiver_number = $vendor->fax_number;

                                // Remove all non-numeric characters
                $fax_receiver_number = preg_replace('/\D/', '', $fax_receiver_number);

                // Add +1 prefix if not already
                if (substr($fax_receiver_number, 0, 1) !== '1') {
                    $fax_receiver_number = '+1' . $fax_receiver_number;
                }
                
                if (!$fax_receiver_number) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Fax number not available.']);
                }

                $fax_file_base64 = base64_encode($pdfContent);
                $result     = FaxController::uploadPdfFaxFile($fax_file_base64);
                $uploadData = $result->getData(true);

                if (!empty($uploadData['file_path']) && !empty($uploadData['uid'])) {
                    // dd($uploadData['uid']);
                    $faxResult = FaxController::sendVendorFax(
                        $fax_receiver_number,
                        $uploadData['file_path'],
                        [
                            "name_to"   => $vendor->vendor_name,
                            "name_from" => $physician->f_name.' '.$physician->l_name, 
                            "subject"   => "Vendor Order",     
                            'message'   => 'Physician Order',
                            'flags'     => ['urgent']
                        ],
                        ['retry' => ['count'=>3, 'delay'=>5]],
                        $comment,
                        $physician_id,
                        $vendor_id,
                        $lastInserted_id,
                        true,
                        $ref_via,
                        'Pending'
                    );

                    // ✅ Commit if everything is good
                    DB::commit();
                    return response()->json($faxResult);
                } else {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Fax upload failed.']);
                }
            }

            // ✅ Handle Email
            else {
                $vendorEmail = $vendorUser->email ?? null;
                if (!$vendorEmail) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Vendor email not found.']);
                }

                try {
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
                    );

                    DB::commit();
                    return response()->json(['success' => true, 'message' => 'Email sent successfully']);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Email sending failed',
                        'error' => $e->getMessage()
                    ]);
                }
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function saveNewVendor(NewVendorsAddRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $vendormaster_form_id =  $request->input('vendormaster_id');   //sanitizeVariable($request->route('id'));
                if ($vendormaster_form_id != '') {
                    // 🔹 UPDATE EXISTING VENDOR
                    $vendor = Vendors::findOrFail($vendormaster_form_id);

                    // Check duplicate Vendor (excluding current vendor)
                    $existingVendor = Vendors::where('vendor_name', $request->addnew_vendor_name)
                        ->where('type', $request->addnew_vendor_type)
                        ->where('id', '!=', $vendormaster_form_id)
                        ->first();

                    if ($existingVendor) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vendor already exists with the selected vendor type.'
                        ], 422);
                    }

                    // Update vendor
                    $vendor->update([
                        'vendor_name'       => $request->addnew_vendor_name,
                        'type'              => $request->addnew_vendor_type,
                        'tax_id'            => $request->addnew_vendor_tax_id,
                        'npi_number'        => $request->addnew_vendor_npi_number,
                        'hippa_compliment'  => $request->addnew_vendor_hippa_compliment ?? false,
                        'address_1'         => $request->addnew_vendor_address_1,
                        'address_2'         => $request->addnew_vendor_address_2,
                        'city'              => $request->addnew_vendor_city,
                        'state'             => $request->addnew_vendor_state,
                        'zipcode'           => $request->addnew_vendor_zipcode,
                        'fax_number'        => $request->addnew_vendor_fax_number,
                        'updated_by'        => session()->get('userid'),
                    ]);

                    // 🔹 Check duplicate email/phone for user
                    $linkedUserId = VendorsLocation::where('vendor_id', $vendor->id)->value('vendor_location_id');

                    $existingUser = Users::where(function ($q) use ($request) {
                            $q->where('email', $request->addnew_vendor_email)
                            ->orWhere(function ($q2) use ($request) {
                                $q2->where('number', $request->addnew_vendor_mob)
                                    ->where('country_code', $request->addnew_vendor_country_code);
                            });
                        })
                        ->when($linkedUserId, function ($q) use ($linkedUserId) {
                            $q->where('id', '!=', $linkedUserId);
                        })
                        ->first();

                    if ($existingUser) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Email or phone already exists for another vendor user.'
                        ], 422);
                    }

                    // Update linked user + vendor location
                    $vendorLocation = VendorsLocation::where('vendor_id', $vendor->id)->first();
                    if ($vendorLocation) {
                        $user = Users::find($vendorLocation->vendor_location_id);
                        if ($user) {
                            $user->update([
                                'f_name'       => $request->addnew_vendor_f_name,
                                'm_name'       => $request->addnew_vendor_m_name,
                                'l_name'       => $request->addnew_vendor_l_name,
                                'country_code' => $request->addnew_vendor_country_code,
                                'number'       => $request->addnew_vendor_mob,
                                'email'        => $request->addnew_vendor_email,
                                'status'       => 1,
                                'updated_by'   => session()->get('userid'),
                            ]);
                        }

                        $vendorLocation->update([
                            'country_code' => $request->addnew_vendor_country_code,
                            'mob'          => $request->addnew_vendor_mob,
                            'email'        => $request->addnew_vendor_email,
                            'status'       => 1,
                            'updated_by'   => session()->get('userid'),
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Vendor updated successfully.'
                    ]);
                } else {
                    // 🔹 CREATE NEW VENDOR
                    $existingVendor = Vendors::where('vendor_name', $request->addnew_vendor_name)
                        ->where('type', $request->addnew_vendor_type)
                        ->first();

                    if ($existingVendor) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vendor already exists with the selected vendor type.'
                        ], 422);
                    }

                    $vendor = Vendors::create([
                        'vendor_name'       => $request->addnew_vendor_name,
                        'type'              => $request->addnew_vendor_type,
                        'tax_id'            => $request->addnew_vendor_tax_id,
                        'npi_number'        => $request->addnew_vendor_npi_number,
                        'hippa_compliment'  => $request->addnew_vendor_hippa_compliment ?? false,
                        'address_1'         => $request->addnew_vendor_address_1,
                        'address_2'         => $request->addnew_vendor_address_2,
                        'city'              => $request->addnew_vendor_city,
                        'state'             => $request->addnew_vendor_state,
                        'zipcode'           => $request->addnew_vendor_zipcode,
                        'fax_number'        => $request->addnew_vendor_fax_number,
                        'created_by'        => session()->get('userid'),
                        'updated_by'        => session()->get('userid'),
                    ]);

                    $existingUser = Users::where('email', $request->addnew_vendor_email)
                        ->orWhere(function ($q) use ($request) {
                            $q->where('number', $request->addnew_vendor_mob)
                            ->where('country_code', $request->addnew_vendor_country_code);
                        })
                        ->first();

                    if ($existingUser) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Email or phone already exists for another vendor user.'
                        ], 422);
                    }

                    $user = Users::create([
                        'f_name'       => $request->addnew_vendor_f_name,
                        'm_name'       => $request->addnew_vendor_m_name,
                        'l_name'       => $request->addnew_vendor_l_name,
                        'role'         => 5, // vendor role
                        'country_code' => $request->addnew_vendor_country_code,
                        'number'       => $request->addnew_vendor_mob,
                        'email'        => $request->addnew_vendor_email,
                        'password'     => Hash::make($request->addnew_vendor_password),
                        'status'       => 1,
                        'created_by'   => session()->get('userid'),
                        'updated_by'   => session()->get('userid'),
                    ]);

                    VendorsLocation::create([
                        'vendor_location_id' => $user->id,
                        'vendor_id'          => $vendor->id,
                        'country_code'       => $request->addnew_vendor_country_code,
                        'mob'                => $request->addnew_vendor_mob,
                        'email'              => $request->addnew_vendor_email,
                        'password'           => Hash::make($request->addnew_vendor_password),
                        'status'             => 1,
                        'created_by'         => session()->get('userid'),
                        'updated_by'         => session()->get('userid'),
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Vendor created successfully.'
                    ]);
                }
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }

    }
 
    public function addnewVendorList(){
        $loggedIn    = session()->get('userid');
        $data = DB::table('ren_core.vendors as v')
            ->join('ren_core.vendor_type as vt', 'v.type', '=', 'vt.id')
            ->join('ren_core.vendors_location as vl', 'v.id', '=', 'vl.vendor_id')
            ->join('ren_core.users as u', 'vl.vendor_location_id', '=', 'u.id') 
            ->where('v.created_by', $loggedIn)
            ->where('vl.created_by', $loggedIn)
            ->where('u.created_by', $loggedIn)
            ->select([
                DB::raw("CONCAT(u.f_name, ' ', u.l_name) AS vendor_username"),
                'v.id as vid',
                'v.vendor_name as vendor_name',
                'vt.name as vendor_type',
                'v.fax_number as fax_number',
                'vl.mob as vendor_mob',
                'vl.email as email',
                'vl.created_at as created_at',
                'u.id as uid',
                'u.status as user_Status',
                DB::raw("CONCAT(v.address_1, ' ', v.address_2) AS vendor_address")])->get();

            return Datatables::of($data) 
               ->addIndexColumn()
               ->addColumn('action', function ($row) { 
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->vid.'" class="editNewVendor" title="Edit Vendor">
                            <i class="text-20 i-Pen-4" style="color: #2cb8ea;"></i>
                        </a>';
                if($row->user_Status == 1){
                    
                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->uid.'" class="deleteNewVendor" title="Deactive Vendor">
                            <i class="i-Yess i-Yes"  style="color: green;" ></i></a> <!--Green actice icon -->
                        </a>';
                }else{
                
                $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->uid.'" class="deleteNewVendor" title="Active Vendor">
                            <i class="text-20 i-Close i-Close"" style="color: red;"></i> <!-- Red trash icon -->
                        </a>';
                }
            return $btn;
            })
            ->rawColumns(['action']) 
            ->make(true); 
    }

    public function changeVendorUserDataStatus($id)
    {
        try {
            // ✅ Get current status from users table
            $currentStatus = DB::table('ren_core.users')
                ->where('id', $id)
                ->value('status');

            if ($currentStatus === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // ✅ Determine new status
            $newStatus = $currentStatus == 1 ? 0 : 1;

            // ✅ Update user table
            DB::table('ren_core.users')
                ->where('id', $id)
                ->update(['status' => $newStatus]);

            // ✅ Update vendors_location table
            DB::table('ren_core.vendors_location')
                ->where('vendor_location_id', $id)
                ->update(['status' => $newStatus]);

            // ✅ Return message based on new status
            $message = $newStatus == 1 ? 'Activated successfully.' : 'Deactivated successfully.';

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getPopulateVendorUserdata(Request $request){

        $id = sanitizeVariable($request->route('id')); 
        $vendorData = DB::table('ren_core.vendors as v')
        ->join('ren_core.vendor_type as vt', 'v.type', '=', 'vt.id')
        ->join('ren_core.vendors_location as vl', 'vl.vendor_id', '=', 'v.id')
        ->join('ren_core.users as u', 'vl.vendor_location_id', '=', 'u.id') // ✅ fixed join
        ->select([
            'v.id as vendor_id', 
            'v.vendor_name',
            'v.type as vendor_type_id',
            'v.fax_number',
            'v.tax_id',
            'v.npi_number',
            'v.hippa_compliment',
            'v.address_1',
            'v.address_2',
            'v.city',
            'v.state',
            'v.zipcode',
            'vt.name as vendor_type',
            'vl.mob as vendor_mob',
            'vl.email as vendor_email',
            'vl.country_code',
            'u.id as user_id',
            'u.f_name', 
            'u.m_name',
            'u.l_name',
        ])
        ->where('v.id', $id)
        ->get();
        return $vendorData;

    }
    
}