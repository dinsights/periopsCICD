<?php

namespace RCare\Patients\Http\Controllers;
use App\Http\Controllers\Controller;

use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use RCare\Org\OrgPackages\Vendors\src\Models\Services;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorDefault;
use RCare\Patients\Models\Patients; 
use RCare\Patients\Models\PatientSurgery;

use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorDevices;
use RCare\Patients\Models\PatientVendorRefferal;

use RCare\Org\OrgPackages\Vendors\src\Models\PhysicianResponse;


use RCare\FaxAPI\Models\FaxVendor;
use RCare\FaxAPI\Models\FaxLogHistory;
use RCare\FaxAPI\Models\FaxRetryHistory;

use RCare\Org\OrgPackages\Vendors\src\Models\VendorReferalOrdersStatusHistory;

use RCare\Patients\Models\PatientMedication;
use Illuminate\Http\Request;
use RCare\Patients\Http\Requests\PatientVendorReferralRequest;
use RCare\Patients\Http\Requests\NewVendorsAddRequest;
use RCare\Patients\Models\PendingVendor;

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
use Illuminate\Validation\Rule;


use Illuminate\Support\Facades\Http;
use RCare\FaxAPI\Http\Controllers\FaxController; 
use App\Mail\NewPendingVendorMail;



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
                ->whereNotNull('s.name') 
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
                // 'flh.status',
                'pvr.devices',
                 // Prefer flh values if present, fallback to vro
                DB::raw('COALESCE(flh.order_id, vro.order_id) as order_id'),
                DB::raw('COALESCE(flh.order_status, vro.order_status) as order_status'),
                DB::raw('COALESCE(flh.order_type, vro.order_type) as order_type'),
                DB::raw('COALESCE(flh.created_at, vro.created_at) as record_date'),
                DB::raw('COALESCE(flh.status, vro.status) as status'),
                //  DB::raw("MAX(COALESCE(flh.order_id::text, vro.order_id::text)) AS order_id"),
                //  DB::raw("MAX(COALESCE(flh.order_status, vro.order_status)) AS order_status"),
                //  DB::raw("MAX(COALESCE(flh.order_type, vro.order_type)) AS order_type"),
                'flh.fax_id as download_file', // used for preview link
            ]) 
            ->orderBy('pvr.created_at', 'desc');
                // dd($data);
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('devices', function ($row) {
                $devices = json_decode($row->devices, true);
                return is_array($devices) ? implode(', ', $devices) : 'N/A';
            })
            ->addColumn('action', function ($row) {
                if ($row->order_type == 'sent_via_fax') {
                    // ✅ use selected aliases
                    $previewUrl = url('/FaxAPI/fax/download/' . $row->download_file . '?format=pdf');
                    return '<a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';
                } else {
                    $previewUrl = url("/patients/patient-populate/{$row->patient_id}/{$row->type}/{$row->id}/null/vendorpatientprint");
                    return '<a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';

                }
            })
            ->rawColumns(['action']) 
            ->make(true); 
    }

    public function fetchVendorType($surgeryId)
    {
        try {
            if ($surgeryId && $surgeryId != 'null') {
                $vendorTypes = DB::table('ren_core.surgery_vendor_type as sv')
                    ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'sv.vendor_type_id')
                    ->where('vt.status', 1)
                    ->where('sv.surgery_id', $surgeryId) // ensure integer
                    ->distinct()
                    ->select('vt.id', 'vt.name')
                    ->get();

                return response()->json([
                    'success' => true,
                    'vendor_types' => $vendorTypes
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid surgery ID'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vendor types: ' . $e->getMessage()
            ], 500);
        }
    } 

    public function fetchVendorName(Request $request)
{
    $vendor_type  = sanitizeVariable($request->route('vendor_type'));
    $patient_id   = sanitizeVariable($request->route('patient_id'));
    $surgery_id   = sanitizeVariable($request->route('surgery_id'));
    $logged_in_id = session()->get('userid');

    $patient = patients::where('pid', $patient_id)->first();
    $patientzipcode = $patient?->zipcode ?? '';
    $practice       = $patient?->practice_id ?? '';

    $vendorNames = collect();
    if (!empty($vendor_type) && $vendor_type !== "null") {
        $vendor_type = (int) $vendor_type;

        $vendorNames = DB::table('ren_core.vendors as v')
            ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')

            // Provider default
            ->leftJoin('ren_core.physician_vendor as pv', function ($join) use ($logged_in_id) {
                $join->on('pv.vendor_id', '=', 'v.id')
                    ->where('pv.physician_id', '=', $logged_in_id)
                    ->where('pv.status', 1);
            })

            // Surgery vendor mapping
            ->leftJoin('ren_core.surgery_vendor_type as svt', function ($join) use ($surgery_id) {
                $join->on('svt.vendor_type_id', '=', 'v.type')
                    ->where('svt.surgery_id', '=', $surgery_id)
                    ->where('svt.status', 1);
            })

            // Practice default
            ->leftJoin('ren_core.vendor_defaults as vd', function ($join) use ($practice,$vendor_type) {
                $join->on('vd.vendor_id', '=', 'v.id')
                    ->where('vd.vendor_type', '=', $vendor_type)
                    ->where('vd.practice_id', '=', $practice)
                    ->where('vd.status', 1);
            })

            ->select(
                'v.id',
                'v.vendor_name',
                'v.zipcode',
                // TRUE numeric weights
                DB::raw("CASE WHEN pv.default = true THEN 100 ELSE 0 END AS provider_weight"),
                DB::raw("CASE WHEN svt.status = 1 THEN 80 ELSE 0 END AS surgery_weight"),
                DB::raw("CASE WHEN vd.default = true THEN 60 ELSE 0 END AS practice_weight"),
                DB::raw("
                    CASE 
                        WHEN {$vendor_type} IN (1,3) AND v.zipcode = '{$patientzipcode}'
                        THEN 40 ELSE 0 
                    END AS zip_weight
                ")
            )
            ->where('v.status', 1)
            ->where('vt.id', $vendor_type);

        // FINAL SORTING
        $vendorNames->orderByRaw("
            (CASE WHEN pv.default = true THEN 100 ELSE 0 END) +
            (CASE WHEN svt.status = 1 THEN 80 ELSE 0 END) +
            (CASE WHEN vd.default = true THEN 60 ELSE 0 END) +
            (CASE WHEN ({$vendor_type} IN (1,3) AND v.zipcode = '{$patientzipcode}') THEN 40 ELSE 0 END)
            DESC
        ")
        ->orderBy('v.vendor_name', 'ASC');
        $vendorNames = $vendorNames->get();
    }

    // ---------------------- HTML Build ------------------------
    $html = '<option value="">Select Vendor</option>';

<<<<<<< HEAD
    if ($vendorNames->isNotEmpty()) {
=======
    public function fetchVendorName(Request $request) {
        $vendor_type = sanitizeVariable($request->route('vendor_type'));
        $patient_id  = sanitizeVariable($request->route('patient_id'));
        $surgery_id  = sanitizeVariable($request->route('surgery_id'));
        $logged_in_id = session()->get('userid');  
        $vendorNames = collect(); // default empty collection
        if ($vendor_type== null || $vendor_type == "null") {
        }else{
            if ($vendor_type != 1 && $vendor_type != 3) {   // ✅ fixed condition
                $patient = patients::where('pid', $patient_id)->first();
                $patientzipcode = $patient?->zipcode ?? '';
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
>>>>>>> b4aed596d3d885dbc609e0dfe017ab8985b390fd
        $html .= '<option value="0">Other</option>';
        $first = true;
        foreach ($vendorNames as $vendor) {
            $selected = $first ? ' selected' : '';
            $first = false;

            $html .= '<option value="' . $vendor->id . '"' . $selected . '>'
                    . e($vendor->vendor_name)
                    . '</option>';
        }

    } else {
        $html .= '<option value="0">No vendor found — select from all vendors</option>';
    }

    return response($html);
}


    public function fetchallVendorName(Request $request)
    {
        $vendor_type = sanitizeVariable($request->route('vendor_type'));

        // Base dropdown options
        $html = '<option value="">Select Vendor</option>';
        $html .= '<option value="0">Recommended Vendor</option>';

        if ($vendor_type && $vendor_type != 'null') {
            // ----------------------------------------------------
            // 4️⃣ Fetch ONLY NON-DEFAULT VENDORS of given type
            // ----------------------------------------------------
            $vendorNames = DB::table('ren_core.vendors as v')
                ->join('ren_core.vendor_type as vt', 'vt.id', '=', 'v.type')
                ->where('v.status', 1)
                ->where('v.type', $vendor_type)
                ->select('v.id', 'v.vendor_name')
                ->orderBy('v.vendor_name', 'ASC')
                ->get();

            // Build vendor options
            foreach ($vendorNames as $vendor) {
                $html .= '<option value="' . $vendor->id . '">' .
                            e($vendor->vendor_name) .
                        '</option>';
            }
        }

        return response($html);
    }


    // public function getPopulatevendorpatient(Request $request)
    // {
    //     $patientId = sanitizeVariable($request->route('id')); 
    //     $vendor_type = sanitizeVariable($request->route('vendor_type'));
    //     $vendor_id = sanitizeVariable($request->route('vendor_id'));
    //     $surgery_id = sanitizeVariable($request->route('surgery_id'));
    //     $patientData = (patients::getpatient($patientId) ? patients::getpatient($patientId)->population() : "");
    //     $surgeryData = PatientSurgery::with('surgeryName')->where('patient_id',$patientId)->orderBy('created_at', 'desc')->first();//(PatientSurgery::latest($patientId) ? PatientSurgery::latest($patientId)->population() : "");
    //     $deviceData = SurgeryVendorDevices::with('DeviceName')->where('vendor_type_id',$vendor_type)->where('suregry_id',$surgery_id)->get();
    //         // $vendorData = Vendors::with('vendorTypeName')->where('id',$vendor_id)->get();
    //         // $patientVendorRefferalData = PatientVendorRefferal::where('patient_id',$patientId)->where('vendor_type_id',$vendor_type)->where('vendor_id',$vendor_id)->orderBy('id','desc')->first();
    //     $vendor_id = $request->route('vendor_id');
    //     $vendor_id = $vendor_id === "null" ? null : $vendor_id;

    //     // Only query if vendor_id is valid
    //     if ($vendor_id !== null) {
    //         $vendorData = Vendors::with('vendorTypeName')
    //             ->where('id', $vendor_id)
    //             ->get();

    //         $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patientId)
    //             ->where('vendor_type_id', $vendor_type)
    //             ->where('vendor_id', $vendor_id)
    //             ->orderBy('id', 'desc')
    //             ->first();
    //     } else {
    //         $vendorData = collect();
    //         $patientVendorRefferalData = null;
    //     }


    //     $response = [];

    //     if ($patientData) {
    //         $response['patient'] = $patientData;
    //     }

    //     if ($surgeryData) {
    //         $response['surgery'] = $surgeryData; 
    //     }
        
    //     if ($deviceData) {
    //         $response['devices'] = $deviceData;
    //     }

    //     if ($vendorData) {
    //         $response['vendor'] = $vendorData;
    //     }
    //     // if($patientVendorRefferalData){ 
    //     //     $response['patientVendorRefferal'] = $patientVendorRefferalData;
    //     // }
    //     $response['patientVendorRefferal'] = $patientVendorRefferalData ?? new \stdClass();
    //     return response()->json($response);
    // }

    public function getPopulatevendorpatient(Request $request)
    {
        // --- Sanitize and fix "null" string issue ---
        $patientId   = $this->cleanParam($request->route('id'));
        $vendor_type = $this->cleanParam($request->route('vendor_type'));
        $vendor_id   = $this->cleanParam($request->route('vendor_id'));
        $surgery_id  = $this->cleanParam($request->route('surgery_id'));

        // --- Fetch patient ---
        $patientData = patients::getpatient($patientId)
            ? patients::getpatient($patientId)->population()
            : null;

        // --- Fetch surgery ---
        $surgeryData = PatientSurgery::with('surgeryName')
            ->where('patient_id', $patientId)
            ->latest()
            ->first();

        // --- Fetch devices ---
        $deviceData = SurgeryVendorDevices::with('DeviceName')
            ->where('vendor_type_id', $vendor_type)
            ->where('suregry_id', $surgery_id)
            ->get();

        // --- Fetch vendor + referral only if vendor_id is valid ---
        if ($vendor_id !== null) {

            $vendorData = Vendors::with('vendorTypeName')
                ->where('id', $vendor_id)
                ->first(); // single record

            $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patientId)
                ->where('vendor_type_id', $vendor_type)
                ->where('vendor_id', $vendor_id)
                ->latest()
                ->first();

        } else {  
            $vendorData = null;
            $patientVendorRefferalData = null;
        }

        // --- Build Response ---
        $response = [
            'patient'                => $patientData ?? new \stdClass(),
            'surgery'                => $surgeryData ?? new \stdClass(),
            'devices'                => $deviceData ?? [],
            'vendor'                 => $vendorData ?? new \stdClass(),
            'patientVendorRefferal'  => $patientVendorRefferalData ?? new \stdClass(),
        ];

        return response()->json($response);
    }

    /**
     * Convert "null" string or empty to true null
     */
    private function cleanParam($value)
    {
        return ($value === "null" || $value === null || $value === "") ? null : $value;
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
        $vendorUser = VendorsLocation::where('vendor_id', $vendor_id)->first();

        // ✅ Latest referral record
        $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patientId)
            ->orderBy('id', 'desc')
            ->first();
            $devices = json_decode($patientVendorRefferalData->devices, true);
        // ✅ Load PDF 
        $pdf = Pdf::loadView(
            'Patients::vendor-refferal.vendor-patient-details-print',
            compact('patient', 'surgeryRecord', 'devices', 'vendor', 'vendorType', 'vendorUser','patientVendorRefferalData')
        );

        return $pdf->stream('patient_vendor_referral_' . $patientId . '.pdf');
    }

    public function savePatientVendorRefferalBK(PatientVendorReferralRequest $request){
        DB::beginTransaction(); 
        try {
            $patient_id                = sanitizeVariable($request->hidden_patient_id);
            $ref_via                   = sanitizeVariable($request->ref_via);
            $physician_id              = sanitizeVariable($request->provider_id);
            $vendor_type_id            = sanitizeVariable($request->vendor_type);
            $vendor_id = !empty($request->vendor_id) && $request->vendor_id != 0 ? sanitizeVariable($request->vendor_id)
            : (!empty($request->all_vendor_id) ? sanitizeVariable($request->all_vendor_id) : 0);
            // $all_vendor_id             = sanitizeVariable($request->all_vendor_id);
            $comment                   = sanitizeVariable($request->comment);
            $relevant_clinical_notes   = sanitizeVariable($request->relevant_clinical_notes);
            $site_specific_instructions= sanitizeVariable($request->site_specific_instructions);
            $schedule_start_date       = sanitizeVariable($request->schedule_start_date);
            $schedule_time             = sanitizeVariable($request->schedule_time);
            $notes                     = sanitizeVariable($request->notes);
            $device_ids                = $request->input('device_id', []);
            $trueValues                = array_keys(array_filter($device_ids));

            if ($vendor_id == 'null' || $vendor_id == null || $vendor_id == 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Vendor not available.']);
            }

            // dd($vendor_id);
            // Insert referral first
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

            // Fetch data for PDF
            $patient   = patients::getpatient($patient_id)?->population();
            $surgeryRecord = PatientSurgery::with('surgeryName')
                                ->where('patient_id', $patient_id)
                                ->orderBy('created_at', 'desc')
                                ->first();
            $vendorType = VendorTypes::find($vendor_type_id);
            $vendor     = Vendors::find($vendor_id);
            $vendorUser = VendorsLocation::where('vendor_id', $vendor_id)->first();
            $physician  = Users::find($physician_id);
             // ✅ Latest referral record
            $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patient_id)
            ->orderBy('id', 'desc')
            ->first();
            $devices = json_decode($patientVendorRefferalData->devices, true);       
            // Generate PDF
            $pdfContent = Pdf::loadView(
                'Patients::vendor-refferal.vendor-patient-details-print',
                compact('patient', 'surgeryRecord', 'trueValues', 'vendorType', 'vendor','vendorUser','devices','patientVendorRefferalData', 'patient_ref_data')
            )->output();

            // ✅ Handle Fax
            if ($ref_via === 'sent_via_fax') {
                $phone = $vendor->fax_number ?? '';
                $cleaned = preg_replace('/\D/', '', $phone); // keep digits only

                if (!$cleaned) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Fax number not available.']);
                }

                if (substr($cleaned, 0, 1) !== '1') {
                    $cleaned = '1' . $cleaned;
                }
                $fax_receiver_number = '+' . $cleaned;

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
                            "name_from" => $physician->f_name . ' ' . $physician->l_name,
                            "subject"   => "Vendor Order",
                            "message"   => "Physician Order",
                            "flags"     => ['urgent']
                        ],
                        ['retry' => ['count' => 3, 'delay' => 5]],
                        $comment,
                        $physician_id,
                        $vendor_id,
                        $lastInserted_id,
                        true,
                        $ref_via,
                        'Pending'
                    );

                    DB::commit();
                    return response()->json($faxResult);
                } else {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Fax upload failed.']);
                }
            }

            // ✅ Handle Email
            $vendorEmail = $vendorUser->email ?? null;
            if (!$vendorEmail) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Vendor email not found.']);
            }

            try {
                Mail::raw(
                    'This is an automated message. Please review the attached document.',
                    function ($message) use ($vendorEmail, $pdfContent) {
                        $message->to($vendorEmail)
                            ->subject('Vendor Order')
                            ->attachData($pdfContent, 'vendor_order.pdf', [
                                'mime' => 'application/pdf',
                            ]);
                    }
                );

                FaxController::sendVendorPortal(
                    $vendor_id,
                    $physician_id,
                    $lastInserted_id,
                    $ref_via,
                    'Pending'
                );

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Email sent successfully'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'type'    => get_class($e),
                    'message' => 'Email sending failed',
                    'error'   => $e->getMessage()
                ]);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage().'-'.'Unexpected failure',
                'error'   => $e->getMessage()
            ]);
        }
    }
    public function savePatientVendorRefferal(PatientVendorReferralRequest $request){
        DB::beginTransaction();
        try {
            // Sanitize input
            $patient_id     = sanitizeVariable($request->hidden_patient_id);
            $physician_id   = sanitizeVariable($request->provider_id);
            $vendor_type_id = sanitizeVariable($request->vendor_type);

            $vendor_id = 0;
            if (!empty($request->vendor_id) && $request->vendor_id != 0) {
                $vendor_id = sanitizeVariable($request->vendor_id);
            } elseif (!empty($request->all_vendor_id)) {
                $vendor_id = sanitizeVariable($request->all_vendor_id);
            }

            if (empty($vendor_id) || $vendor_id == 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Vendor not available.']);
            }

            // Save referral record
            $patient_ref_data = PatientVendorRefferal::create([
                'patient_id'                 => $patient_id,
                'vendor_type_id'             => $vendor_type_id,
                'vendor_id'                  => $vendor_id,
                'comment'                    => sanitizeVariable($request->comment),
                'relevant_clinical_notes'    => sanitizeVariable($request->relevant_clinical_notes),
                'site_specific_instructions' => sanitizeVariable($request->site_specific_instructions),
                'schedule_start_date'        => sanitizeVariable($request->schedule_start_date),
                'schedule_time'              => sanitizeVariable($request->schedule_time),
                'devices'                    => json_encode(array_keys(array_filter($request->input('device_id', [])))),
                'created_by'                 => session()->get('userid'),
                'updated_by'                 => session()->get('userid'),
            ]);

            $lastInserted_id = $patient_ref_data->id;

            // Fetch related data
            $patient       = patients::getpatient($patient_id)?->population();
            $surgeryRecord = PatientSurgery::with('surgeryName')->where('patient_id', $patient_id)->latest()->first();
            $vendorType    = VendorTypes::find($vendor_type_id);
            $vendor        = Vendors::find($vendor_id);
            $vendorUser    = VendorsLocation::where('vendor_id', $vendor_id)->first();
            $physician     = Users::find($physician_id); 
            $devices       = json_decode($patient_ref_data->devices, true);

            $patient_email      = patients::find($patient_id);
            
            $patientVendorRefferalData = PatientVendorRefferal::where('patient_id', $patient_id)
            ->orderBy('id', 'desc')
            ->first();

            // Generate PDF  
            $pdfContent = Pdf::loadView(
                'Patients::vendor-refferal.vendor-patient-details-print',
                compact('patient', 'surgeryRecord', 'vendorType', 'vendor', 'vendorUser', 'devices', 'patient_ref_data','patientVendorRefferalData')
            )->output();
 
            $faxNumber   = $vendor->fax_number ?? '';
            $vendorEmail = $vendorUser->email ?? null;
            $patientEmail   = $patient_email->email ?? null;
            $physicianEmail = $physician->email ?? null;
            
            $subject = "Vendor Referral from Dr. {$physician->f_name} {$physician->l_name}";
            $mailBody = "Dear {$vendor->vendor_name},\n\nAttached is a new vendor referral order for patient {$patient_email->fname} {$patient_email->fname}.\n\nThank you.";

            /**
             * Priority 1: FAX 
             */
            if (!empty($faxNumber)) {
                $cleaned = preg_replace('/\D/', '', $faxNumber);
                if (substr($cleaned, 0, 1) !== '1') {
                    $cleaned = '1' . $cleaned;
                }
                $fax_receiver_number = '+' . $cleaned;

                $fax_file_base64 = base64_encode($pdfContent);
                $result          = FaxController::uploadPdfFaxFile($fax_file_base64);
                $uploadData      = $result->getData(true);
                $ref_via         = 'sent_via_fax';

                if (!empty($uploadData['file_path']) && !empty($uploadData['uid'])) {
                    FaxController::sendVendorFax(
                        $fax_receiver_number,
                        $uploadData['file_path'],
                        [
                            "name_to"   => $vendor->vendor_name,
                            "name_from" => $physician->f_name . ' ' . $physician->l_name,
                            "subject"   => $subject,
                            "message"   => "Physician Order",
                            "flags"     => ['urgent']
                        ],
                        ['retry' => ['count' => 3, 'delay' => 5]],
                        $request->comment,
                        $physician_id,
                        $vendor_id,
                        $lastInserted_id,
                        true,
                        $ref_via,
                        'Pending'
                    );

                    // ALSO send email copies to patient and physician
                    if (!empty($patientEmail) || !empty($physicianEmail)) {
                        Mail::raw(

                            "Dear Recipient,\n\nA vendor referral has been sent for patient {$patient_email->fname} {$patient_email->lname}.\n\nThank you.",

                            function ($message) use ($patientEmail, $physicianEmail, $pdfContent, $subject) {
                                $message->subject($subject)
                                    ->attachData($pdfContent, 'vendor_order.pdf', ['mime' => 'application/pdf']);
                                if (!empty($patientEmail)) {
                                    $message->to($patientEmail);
                                }
                                if (!empty($physicianEmail)) {
                                    $message->cc($physicianEmail);
                                }
                            }
                        );
                    }

                    DB::commit();
                    return response()->json(['success' => true, 'message' => 'Referral sent successfully via FAX']);
                } else {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Fax upload failed.']);
                }
            }

<<<<<<< HEAD
            'address1'       => 'nullable|string|max:255',
            'city'           => 'nullable|string|max:100',
            'state'          => 'nullable|string|max:100',
            'zip_code'       => 'nullable|string|max:20',
            'first_name'     => 'nullable|string|max:100',
            'middle_name'    => 'nullable|string|max:100',
            'last_name'      => 'nullable|string|max:100',
            'country_code'   => 'required|string|max:5',

            'phone_number'   => 'required|string|max:20',
            'email'          => 'required|email|max:255',
            
            'default'        => 'nullable',
            'comment'        => 'nullable|string|max:100',
        ]);
=======
            /**
             * Priority 2: EMAIL
             */
            if (!empty($vendorEmail)) {
                try {
                    Mail::raw($mailBody, function ($message) use ($vendorEmail, $pdfContent, $subject, $patientEmail, $physicianEmail) {
                        $message->to($vendorEmail)
                            ->subject($subject)
                            ->attachData($pdfContent, 'vendor_order.pdf', ['mime' => 'application/pdf']);

                        // CC to patient and physician
                        if (!empty($patientEmail)) {
                            $message->cc($patientEmail);
                        }
                        if (!empty($physicianEmail)) {
                            $message->cc($physicianEmail);
                        }
                    });

                    $ref_via = 'sent_via_email';
>>>>>>> b4aed596d3d885dbc609e0dfe017ab8985b390fd

                    FaxController::sendVendorPortal(
                        $vendor_id,
                        $physician_id,
                        $lastInserted_id,
                        $ref_via,
                        'Pending'
                    );

<<<<<<< HEAD
    try {
        // ✅ Create pending vendor
        $pendingVendor = PendingVendor::create([
            'physician_id'    => session()->get('userid'),
            'vendor_name'     => $validated['vendor_name'],
            'vendor_type_id'  => $validated['vendor_type_id'],
            'fax_number'      => $validated['fax_number'] ?? null,
            'npi_number'      => $validated['npi_number'] ?? null,
            'tax_id'          => $validated['tax_id'] ?? null,
            'hipaa_compliant' => $validated['hipaa_compliant'],
            'address1'        => $validated['address1'] ?? null,
            'city'            => $validated['city'] ?? null, 
            'state'           => $validated['state'] ?? null,
            'zip_code'        => $validated['zip_code'] ?? null,
            'first_name'      => $validated['first_name'] ?? null,
            'middle_name'     => $validated['middle_name'] ?? null,
            'last_name'       => $validated['last_name'] ?? null,
            'country_code'    => $validated['country_code'] ?? null,
            'phone_number'    => $validated['phone_number'] ?? null,
            'email'           => $validated['email'] ?? null,
            'status'          => 'submitted',
            'created_by'      => session()->get('userid'),
            'default'         => isset($validated['default']) ? true : false,
            'comment'         => $validated['comment'] ?? null,
        ]);
=======
                    DB::commit();
                    return response()->json(['success' => true, 'message' => 'Referral sent successfully via EMAIL']);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Email sending failed', 'error' => $e->getMessage()]);
                }
            }
>>>>>>> b4aed596d3d885dbc609e0dfe017ab8985b390fd

            // No fax or email found
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Vendor Fax or Email not found.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Unexpected failure: ' . $e->getMessage()]);
        }
    }


    public function saveNewVendor(Request $request){
    
        // ✅ Validate request
            $validated = $request->validate([
                // 'vendor_name'    => 'required|string|max:255',
                'vendor_name' => [
                    'required',
                    'string',
                    'max:255',
                    function ($attribute, $value, $fail) use ($request) {
                        $exists = \DB::table('ren_core.vendors')
                            ->whereRaw('LOWER(vendor_name) = ?', [strtolower($value)])
                            ->where('type', $request->vendor_type_id)
                            ->exists();

                        if ($exists) {
                            $fail('The vendor name already exists for this type.');
                        }
                    },
                ],
                'vendor_type_id' => 'required',
                'fax_number'     => 'nullable|string|max:50',

                'npi_number'     => 'nullable|string|max:10',
                'tax_id'         => 'nullable|string|max:9',
                'hipaa_compliant'=> 'required|boolean',

                'address1'       => 'nullable|string|max:255',
                'city'           => 'nullable|string|max:100',
                'state'          => 'nullable|string|max:100',
                'zip_code'       => 'nullable|string|max:20',
                'first_name'     => 'nullable|string|max:100',
                'middle_name'    => 'nullable|string|max:100',

                'last_name'      => 'nullable|string|max:100',
                'country_code'   => 'required|string|max:5',

                'phone_number'   => 'required|string|max:20',
                'email'          => 'required|email|max:255',
            ]);

        DB::beginTransaction();

        try {
            // ✅ Create pending vendor
            $pendingVendor = PendingVendor::create([
                'physician_id'    => session()->get('userid'),
                'vendor_name'     => $validated['vendor_name'],
                'vendor_type_id'  => $validated['vendor_type_id'],
                'fax_number'      => $validated['fax_number'] ?? null,
                'npi_number'      => $validated['npi_number'] ?? null,
                'tax_id'          => $validated['tax_id'] ?? null,
                'hipaa_compliant' => $validated['hipaa_compliant'],
                'address1'        => $validated['address1'] ?? null,
                'city'            => $validated['city'] ?? null,
                'state'           => $validated['state'] ?? null,
                'zip_code'        => $validated['zip_code'] ?? null,
                'first_name'      => $validated['first_name'] ?? null,
                'middle_name'     => $validated['middle_name'] ?? null,
                'last_name'       => $validated['last_name'] ?? null,
                'country_code'    => $validated['country_code'] ?? null,
                'phone_number'    => $validated['phone_number'] ?? null,
                'email'           => $validated['email'] ?? null,
                'status'          => 'submitted',
                'created_by'      => session()->get('userid'),
            ]);

            // ✅ Fetch admin emails
            $admins = Users::where('role', 1)
                ->where('status', 1)
                ->pluck('email')
                ->toArray();

            // ✅ Send mail
            Mail::send('emails.new_pending_vendor', [
                'vendorName' => $pendingVendor->vendor_name,
                'vendorType' => $pendingVendor->vendorType->name ?? '',
                'physician'  => trim(($pendingVendor->physician->f_name ?? '') . ' ' . ($pendingVendor->physician->l_name ?? '')),
                'createdAt'  => $pendingVendor->created_at,
            ], function ($message) use ($admins) {
                $message->to($admins)
                        ->subject('New Vendor Pending Approval');
            });

            // ✅ Commit transaction
            DB::commit();

            return response()->json([
                'message' => 'Vendor submitted successfully and pending for admin approval.',
                'success' => true,
            ], 200);

        }  catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function addnewVendorList(){
        $loggedIn = session()->get('userid');

        $data = PendingVendor::where('physician_id', $loggedIn)
            ->orderBy('created_at', 'desc');
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('vendor_username', function($row) {
                return $row->first_name . ' ' . $row->last_name;
            })
            ->addColumn('vendor_type', function($row) {
                return $row->vendorType->name ?? '';
            })
        ->addColumn('status', function($row) {
            if($row->status == 'submitted') return '<span class="text-dark">Submitted</span>';
            if($row->status == 'accepted') return '<span class="">Accepted</span>';
            if($row->status == 'denied') return '<span class="">Denied</span>';
                return $row->status;
            })
        ->addColumn('admin_notes', function($row){
            return $row->admin_notes ?? '';
        })
        ->rawColumns(['status']) // Important for HTML badges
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


    //All order details and Physician Response 
   public function getOrderDetails($orderId)
    {
        // Fetch order details by order ID
        $orderDetails = VendorReferalOrdersStatusHistory::select('order_status', 'vendor_notes', 'created_at')
            ->where('order_id', $orderId)
            ->orderBy('created_at', 'asc')
            ->get();
        // dd($orderDetails);
        // ✅ 2. Get Vendor Responses (from PhysicianResponse)
        $vendorResponse = PhysicianResponse::select('note', 'file_path', 'created_at', 'description')
        ->where('order_id', $orderId)
        ->orderBy('created_at', 'desc')
        ->get();
        

        // Return JSON response
        return response()->json([
            'success' => true,
            'data' => $orderDetails,
            'vendor_responses' => $vendorResponse
        ]);
    }

    
}