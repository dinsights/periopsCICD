<?php

namespace RCare\Org\OrgPackages\Vendors\src\Http\Controllers;
use App\Http\Controllers\Controller;
use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorsLocationAddRequest;
use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorsLocationUpdateRequest;
use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorsAddRequest;
use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorsUpdateRequest;
use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorLocationPasswordUpdateRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\providersAddRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\ProviderUpdateRequest;

use RCare\Org\OrgPackages\Vendors\src\Http\Requests\VendorServicesRequest;

use RCare\Patients\Models\PatientVendorRefferal;
use RCare\Patients\Models\Patients; 
use RCare\Org\OrgPackages\Vendors\src\Models\Services;

use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use RCare\Org\OrgPackages\Vendors\src\Models\PhysicianResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Hash;
use Redirect, Response; 

use RCare\FaxAPI\Models\VendorReferalOrder;
use RCare\FaxAPI\Models\FaxLogHistory;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorReferalOrdersStatusHistory;
use Session;
use File;

use Illuminate\Validation\Rule;
use Validator;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Rules\CaseSensitiveUnique;
use Illuminate\Support\Facades\Mail;


class VendorsDetailsController extends Controller
{


public function patientsReferralList(Request $request)
{
    if ($request->ajax()) {

        $vendorId = DB::table('ren_core.vendors_location')
            ->where('vendor_location_id', session()->get('userid'))
            ->value('vendor_id'); //34

        // dd($vendorId);
        $query = DB::table('patients.patient_vendor_refferal as pvr')
            ->join('patients.patient_new as pn', 'pvr.patient_id', '=', 'pn.pid')
            ->join('ren_core.vendor_type as vt', 'pvr.vendor_type_id', '=', 'vt.id')
            ->join('ren_core.users as u', 'pvr.created_by', '=', 'u.id')
            ->leftjoin('ren_core.fax_log_history as flh', 'pvr.id', '=', 'flh.patient_referral_id')
            ->leftjoin('ren_core.vendor_referal_orders as vro', 'pvr.id', '=', 'vro.patient_referral_id')
            ->where('pvr.vendor_id', $vendorId)
            ->select([
                'pvr.patient_id',
                'pvr.vendor_type_id',
                'pvr.vendor_id',  // needed for action link
                DB::raw("CONCAT(pn.fname, ' ', pn.lname) AS patient"),
                DB::raw("CONCAT(u.f_name, ' ', u.l_name) AS physician"),
                'vt.name as vendor_services',
                'flh.fax_from', 
                'flh.fax_id',
                'flh.fax_to',
                DB::raw('COALESCE(flh.order_id, vro.order_id) as order_id'),
                DB::raw('COALESCE(flh.order_status, vro.order_status) as order_status'),
                DB::raw('COALESCE(flh.order_type, vro.order_type) as order_type'),
                DB::raw('COALESCE(flh.status, vro.status) as status'),
                DB::raw('COALESCE(flh.vendor_note,vro.vendor_note) as vendor_notes'),
                DB::raw('COALESCE(flh.note_to_physician,vro.note_to_physician) as note_to_physicians'),
                'vro.id as vendor_portalorder_id',
                'flh.id as vendor_faxorder_id',
                'pvr.devices',
                'flh.fax_id as download_file',
                DB::raw('COALESCE(flh.created_at, vro.created_at) as record_date'), // used for preview link
            ])
            ->orderBy('pvr.created_at','desc');
            return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('devices', function ($row) {
                $devices = json_decode($row->devices, true);
                return is_array($devices) ? implode(', ', $devices) : 'N/A';
            })
            ->addColumn('action', function ($row) {
                if ($row->order_type == 'sent_via_portal') { 
                    $btn = '<a href="javascript:void(0)" 
                            data-toggle="tooltip" 
                            data-id="' .$row->vendor_portalorder_id .'/'.$row->order_type.  '"  
                            class="detalisVendorModal" 
                            title="Vendor Details">
                            <i class="text-20 i-Next1" style="color: #2196F3;"></i>
                    </a>';
                    $previewUrl = url("/patients/patient-populate/{$row->patient_id}/{$row->vendor_type_id}/{$row->vendor_id}/null/vendorpatientprint");
                    $btn .= ' &nbsp; | &nbsp; <a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';
                } else {
                    $btn = '<a href="javascript:void(0)" 
                            data-toggle="tooltip" 
                            data-id="' . $row->vendor_faxorder_id .'/'.$row->order_type.  '"  
                            class="detalisVendorModal" 
                            title="Vendor Details">
                            <i class="text-20 i-Next1" style="color: #2196F3;"></i>
                    </a>';
                    $previewUrl = url('/FaxAPI/fax/download/' .$row->download_file . '?format=pdf');
                    $btn .= ' &nbsp; | &nbsp; <a href="' . $previewUrl . '" target="_blank" title="Preview File">
                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                            </a>';
                }

                return $btn;
            })

        ->rawColumns(['action'])
        ->make(true);
    }

    return view('Vendors::patients-referral-list');
}

public function fetchOrderDetails(Request $request)
{
    $id = sanitizeVariable($request->route('id'));
    $type = sanitizeVariable($request->route('type'));

    if($type=='sent_via_portal'){
        $ref_detail = VendorReferalOrder::with(['Physician', 'vendors'])->find($id);                 
    }else{
        $ref_detail = FaxLogHistory::with(['Physician', 'vendors'])->find($id);
    }

    if (!$ref_detail) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    $patient_ref_details = PatientVendorRefferal::find($ref_detail->patient_referral_id);

    if (!$patient_ref_details) {
        return response()->json(['error' => 'Patient referral not found'], 404);
    }

    $patient = Patients::where('pid', $patient_ref_details->patient_id)->first();

    if (!$patient) {
        return response()->json(['error' => 'Patient not found'], 404);
    }
    if($type=='sent_via_portal'){
        $previewUrl = '/patients/patient-populate/'.$patient->pid.'/'.$patient_ref_details->vendor_type_id.'/'.$ref_detail->vendor_id.'/null/vendorpatientprint';
    }else{
        $previewUrl ='/FaxAPI/fax/download/' .$ref_detail->fax_id . '?format=pdf';
    }

    $response = [
        'patient_name'    => $patient->fname . ' ' . $patient->lname,
        'patient_id'      => $patient->pid,
        'physician_name'  => $ref_detail->Physician->f_name . ' ' . $ref_detail->Physician->l_name,
        'vendor_name'     => $ref_detail->vendors->vendor_name,
        'order_date'      => $ref_detail->created_at->format('m-d-Y H:i:s'),
        'order_type'      => $ref_detail->order_type,
        'status'          => $ref_detail->order_status, 
        'vendor_note'     => $ref_detail->vendor_note?? [],
        'pdf_url'         => $previewUrl ?? '', // assuming you have a pdf_url column
        'notes'           => $ref_detail->vendor_notes ?? [], // if you have a relation for notes history
    ];

    return response()->json($response);
}


public function saveReferralDetails(Request $request){
    $id = sanitizeVariable($request->id);
    $order_status = sanitizeVariable($request->status);
    $vendor_notes = sanitizeVariable($request->vendor_note);
    $order_ref_via = sanitizeVariable($request->type);
    if($order_ref_via=='sent_via_portal'){
        $order = VendorReferalOrder::with(['Physician', 'vendors'])->find($id);
    }else{
        $order = FaxLogHistory::with(['Physician', 'vendors'])->find($id);
    }
    // dd($order);
    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }
    
    // Create new history record first
    VendorReferalOrdersStatusHistory::create([
        'order_id'     =>sanitizeVariable($order->order_id),
        'patient_id'   =>sanitizeVariable($request->patient_id),
        'physician_id' =>sanitizeVariable($order->physician_id),
        'vendor_id'    =>sanitizeVariable($order->vendor_id),
        'order_status' =>$order_status,
        'vendor_notes' =>$vendor_notes,
        'created_by'   =>session()->get('userid'),
        'updated_by'   =>session()->get('userid'),
    ]);

    // Then update the main order
    $order->update([
        'order_status' =>$order_status,
        'vendor_note'  =>$vendor_notes,
        'updated_by'   => session()->get('userid'),
    ]);

    return response()->json([
        'message' => 'Order updated successfully',
        'order'   => $order,
        // 'history' => $history,
    ]);
    
}


public function sendResponse(Request $request)
{
    $request->validate([
        'id'             => 'required|exists:ren_core.vendor_referal_orders,id',
        'patient_id'     => 'required|exists:patients.patient_new,pid',
        'physician_note' => 'nullable|string',
        'upload_file.*'  => 'nullable|file|mimes:pdf,doc,docx|max:5120',
    ]);

    $fileUrl = null; // default
    if ($request->hasFile('upload_file')) {
        $file     = $request->upload_file;
        $uuid     = time() . '_' . uniqid();
        $fileName = $uuid . '.' . $file->getClientOriginalExtension();
        $originalFileName = $file->getClientOriginalName();

        $uploaded = Storage::disk('spaces')->put($fileName, file_get_contents($file), 'public');
        if (!$uploaded) {
            Log::error('File upload failed for ' . $originalFileName);
            return response()->json(['message' => 'File upload failed'], 500);
        }

        $fileUrl = Storage::disk('spaces')->url($fileName);
    }

    $order_ref_via = sanitizeVariable($request->type);
    $id = sanitizeVariable($request->id);
    if ($order_ref_via == 'sent_via_portal') {
        $order = VendorReferalOrder::with(['Physician', 'vendors'])->find($id);
    } else {
        $order = FaxLogHistory::with(['Physician', 'vendors'])->find($id);
    }

    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    $physician_email = $order->physician['email'];

    $response = PhysicianResponse::create([
        'order_id'     => $order->order_id,
        'patient_id'   => $request->patient_id,
        'physician_id' => $order->physician_id,
        'vendor_id'    => $order->vendor_id,
        'note'         => $request->physician_note,
        'description'  => $request->description,
        'file_path'    => $fileUrl,
        'created_by'   => session()->get('userid'),
    ]);

    $order->update([
        'upload_file'       => $fileUrl,
        'note_to_physician' => $request->physician_note,
        'updated_by'        => session()->get('userid'),
    ]);

    // ✅ Send Email to Physician
    try {
        Mail::raw("Dear Dr. {$order->physician->f_name} {$order->physician->l_name},\n\nYou have a new note from Vendor:\n\n{$request->physician_note}",
        function ($message) use ($physician_email, $fileUrl) {
        $message->to($physician_email)
        ->subject('Response from Vendor to Physician');
            // Attach file if exists
            if ($fileUrl) {
                $fileContent = file_get_contents($fileUrl);
                $fileName    = basename($fileUrl);
                $message->attachData($fileContent, $fileName);
            }
        });
    } catch (\Exception $e) {
        Log::error('Email sending failed: ' . $e->getMessage());
    }

    return response()->json([
        'message'  => 'Response saved successfully & email sent',
        'response' => $response,
        'files'    => $fileUrl,
    ]);
}

    
}