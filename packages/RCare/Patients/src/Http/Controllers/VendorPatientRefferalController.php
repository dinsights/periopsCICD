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
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorDevices;
use RCare\Patients\Models\PatientVendorRefferal;

use Illuminate\Http\Request;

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
    
    public function fetchPatients(Request $request)
    {    
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_date = sanitizeVariable($request->route('surgery_date'));
        $status = sanitizeVariable($request->route('status'));
        $logged_in_id = session()->get('userid'); 
        $role = session()->get('role');
            $qry = "SELECT DISTINCT 
            p.pid,
            p.id,
            p.fname,
            p.lname,
            p.mname,
            p.suffix,
            p.email,
            p.mob,
            p.dob,
            pp.name AS pracname,
            u.f_name,
            u.l_name,
            s.name AS surgery_name,
            ps1.surgery_id,
            ps1.surgery_date,
            p.enrollment_consent,
            p.text_consent
        FROM patients.patient_new AS p
        LEFT JOIN (
            SELECT DISTINCT ON (patient_id)
                patient_id,
                surgery_id,
                surgery_date
            FROM patients.patient_surgery
            WHERE status = 1
        )ps1 ON ps1.patient_id = p.pid
        LEFT JOIN ren_core.practices AS pp ON pp.id = p.practice_id
        LEFT JOIN ren_core.users AS u ON u.id = p.provider_id
        LEFT JOIN ren_core.surgery AS s ON s.id = ps1.surgery_id
        WHERE p.status = 1  
        AND p.enrollment_consent = 1 AND p.text_consent = 1 AND p.provider_id = '" . $logged_in_id . "' 
        ";
        //enrollment consent date take as enroll date and add his search input
        // Add search filters conditionally
        if ($patient != 'null') {
            $qry .= " AND p.pid = $patient";
        }
        // if ($practice != 'null') {
        //     $qry .= " AND p.practice_id = $practice";
        // }
        // if ($provider != 'null') {
        //     $qry .= " AND p.provider_id = $provider";
        // }
        if ($surgery_date != 'null') {
            $qry .= " AND ps1.surgery_date = '" . $surgery_date . "'";
        }
        if ($status != 'null') {
            $qry .= " AND p.status = $status";
        }
        // Group by clause
        // $qry .= "ORDER BY p.id DESC";
        $qry .= " ORDER BY p.pid, p.id DESC";
        // dd($qry); 
        $data = DB::select($qry);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) { 
                $btn = '<a href="patientdetails/'.$row->pid.'" title="Start">
                     <i class="text-20 i-Next1" style="color: #2cb8ea;"></i></a>';
                     
                // $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="editPatient" title="Edit Patient">
                //             <i class="text-20 i-Pen-4" style="color: #2cb8ea;"></i>
                //         </a>';

                // $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->pid.'" class="deletePatient" title="Delete Patient">
                //             <i class="text-20 i-Close-Window" style="color: red;"></i> <!-- Red trash icon -->
                //     </a>';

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

    public function fetchVendorName(Request $request)
    {
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        
        // if ($vendor_type == 1 && $vendor_type == 2){
            
        // }
        
        $vendorNames = DB::table('ren_core.vendors as v')
            ->join('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
            ->where(function ($query) use ($vendor_type) {
            $query->where('v.type', $vendor_type)
                    ->where('v.status', 1)
                    ->where('pv.status', 1);
            })
            // ->orWhere('v.approved_vendor', 1)
            ->select('v.id', 'v.vendor_name')
            ->distinct()
            ->get();

          $html = '';
        if ($vendorNames->isEmpty()) { 
            $html .= '<option value="">No vendor found</option>';
            $html .= '<option value="0">Other</option>';
        } else {
            foreach ($vendorNames as $vendor) {
                $html .= '<option value="">Select Vendor</option>';
                $html .= '<option value="0">Other</option>';
                $html .= '<option value="' . $vendor->id . '">' . e($vendor->vendor_name) . '</option>';
            }
        } 

        return response($html);
    }

    public function fetchallVendorName(Request $request){
        
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $vendorNames = DB::table('ren_core.vendors as v')
            ->join('ren_core.physician_vendor as pv', 'v.id', '=', 'pv.vendor_id')
                    ->where('v.status', 1)
                    ->where('pv.status', 1)
                    ->select('v.id', 'v.vendor_name')
                    ->distinct()
                    ->get();
          $html = '';
        foreach ($vendorNames as $vendor) {
            $html .= '<option value="">Select Vendor</option>';
            $html .= '<option value="0">Recommended Vendor</option>';
            $html .= '<option value="' . $vendor->id . '">' . e($vendor->vendor_name) . '</option>';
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
        $surgeryData = (PatientSurgery::latest($patientId) ? PatientSurgery::latest($patientId)->population() : "");
        $deviceData = SurgeryVendorDevices::with('DeviceName')->where('vendor_type_id',$vendor_type)->where('suregry_id',$surgery_id)->get();
        // dd($deviceData);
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

        return response()->json($response);
    }
    public function printVendorPatient(Request $request)
    {   $patientId = sanitizeVariable($request->route('id'));
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $vendor_id = sanitizeVariable($request->route('vendor_id'));
        $surgery_id = sanitizeVariable($request->route('surgery_id'));
        $patient = patients::getpatient($patientId)?->population();
        $surgery = PatientSurgery::with('surgeryName')->where('patient_id',$patientId)->orderBy('created_at', 'desc')->first();
        $devices = SurgeryVendorDevices::with('DeviceName')->where('suregry_id',$surgery_id)->where('vendor_type_id',$vendor_type)->get();
        $vendorType = VendorTypes::where('id',$vendor_type)->get();
        $vendorName = Vendors::where('id',$vendor_id)->get();
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id',$patientId)->orderby('id','desc')->first();
        
        $pdf = Pdf::loadView('Patients::vendor-refferal.vendor-patient-details-print', compact('patient', 'surgery', 'devices'));
        // return $pdf->download('patient_vendor_referral_' . $patientId . '.pdf');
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


    public function savePatientVendorRefferal(Request $request)
    { 
        $patient_id                = sanitizeVariable($request->hidden_patient_id);
        $physician_id              = sanitizeVariable($request->provider_id);
        $vendor_type_id            = sanitizeVariable($request->vendor_id);
        $vendor_id                 = sanitizeVariable($request->vendor_type);
        $comment                   = sanitizeVariable($request->comment);
        $relevant_clinical_notes   = sanitizeVariable($request->relevant_clinical_notes);
        $site_specific_instructions= sanitizeVariable($request->site_specific_instructions);
        $schedule_start_date       = sanitizeVariable($request->schedule_start_date);
        $schedule_time             = sanitizeVariable($request->schedule_time);
        $notes                     = sanitizeVariable($request->notes);

        $device_ids = $request->input('device_id', []);
        $device_ids_to_insert = array_map('intval', $device_ids);

        $patient_vendor_reffer_data = [
            'patient_id'                 => $patient_id,
            'vendor_type_id'             => $vendor_type_id,  
            'vendor_id'                  => $vendor_id,
            'comment'                    => $comment,
            'relevant_clinical_notes'    => $relevant_clinical_notes,
            'site_specific_instructions' => $site_specific_instructions,
            'schedule_start_date'        => $schedule_start_date,
            'schedule_time'              => $schedule_time,
            'devices'                    => json_encode($device_ids_to_insert),
            'created_by'                 => session()->get('userid'),
            'updated_by'                 => session()->get('userid'),
        ];

        // ✅ Save referral
        $patient = PatientVendorRefferal::create($patient_vendor_reffer_data);

        // ✅ Generate PDF in memory
        // $pdfContent = Pdf::loadView('pdf.patient_vendor_referral', [
        //     'patient'  => $patient,
        //     'devices'  => $device_ids_to_insert,
        // ])->output();
            $surgery_id = sanitizeVariable($request->route('surgery_id'));
            $vendor_id = sanitizeVariable($request->route('vendor_id'));
            $patient = patients::getpatient($patient_id)?->population();
            $surgery = PatientSurgery::with('surgeryName')->where('patient_id',$patient_id)->orderBy('created_at', 'desc')->first();
            $devices = SurgeryVendorDevices::with('DeviceName')->where('suregry_id',$surgery_id)->where('vendor_type_id',$vendor_id)->get();
            $vendorType = VendorTypes::where('id',$vendor_id)->get();
            $vendorName = Vendors::where('id',$vendor_type_id)->get();
            $patientVendorRefferalData = PatientVendorRefferal::where('patient_id',$patient_id)->orderby('id','desc')->first();
            
        $pdfContent = Pdf::loadView('Patients::vendor-refferal.vendor-patient-details-print', compact('patient', 'surgery', 'devices'))->output();

        // ✅ Convert PDF to Base64
        $fax_file_base64 = base64_encode($pdfContent); //fax_file_base64
        // dd($fax_file_base64);
        $to  = "+12058823458"; //receiptionist number
        $return_id= 1;
        $result = FaxController::sendVendorFax($to,$fax_file_base64,$physician_id,$vendor_type_id,$return_id);
        return response()->json(['success' => true, 'message' => 'Referral saved and fax sent']);
    }


}