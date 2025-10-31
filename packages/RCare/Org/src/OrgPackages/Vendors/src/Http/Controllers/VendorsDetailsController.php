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


use RCare\Org\OrgPackages\Vendors\src\Models\Services;

use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Hash;
use Redirect, Response;
use Session;
use File;

use Illuminate\Validation\Rule;
use Validator;
use Inertia\Inertia;
use Illuminate\Support\Str;
use App\Rules\CaseSensitiveUnique;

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
                    // ✅ use selected aliases
                    $previewUrl = url("/patients/patient-populate/{$row->patient_id}/{$row->vendor_type_id}/{$row->vendor_id}/null/vendorpatientprint");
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

    return view('Vendors::patients-referral-list');
}





    
}