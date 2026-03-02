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
use RCare\Org\OrgPackages\Vendors\src\Models\VendorReferalOrdersStatusHistory;
use RCare\Patients\Http\Requests\NewVendorsAddRequest;
use RCare\Org\OrgPackages\Vendors\src\Models\Services;
use RCare\Org\OrgPackages\Providers\src\Models\PhysicianVendor;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorsLocation;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;
use RCare\Patients\Models\PendingVendor;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorDefault;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Hash;
use Redirect, Response;
use Session;
use File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Validator;
use Inertia\Inertia;
use Illuminate\Support\Str;
use App\Rules\CaseSensitiveUnique;


class VendorsController extends Controller
{

    public function index()
    {
        //  return view('Holiday::holiday');
        return Inertia::render('Org/Provider/Provider');
    }

    public function createvendortype(Request $request){
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z0-9\s]+$/',
                new CaseSensitiveUnique('ren_core.vendor_type','name'),
            ],
        ]);
        $data = [
            'name'     => sanitizeVariable($request->name),
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid'),
        ];
        VendorTypes::create($data);

        return redirect()->back()->with('success', 'vendor type created successfully.');

    }

    
    public function updatevendortype(Request $request){ //dd($request->all());
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z0-9\s]+$/',
                new CaseSensitiveUnique('ren_core.vendor_type', 'name', $request->id),
            ],
        ]);

         $data = [
            'name'     => sanitizeVariable($request->name),
            'updated_by' => session()->get('userid'),
        ];
        
        $id   = sanitizeVariable($request->id);
        VendorTypes::where('id',$id)->update($data);
        return redirect()->back()->with('success', 'vendor type updated successfully.');
    }

    public function createservices(Request $request)
    {
    $validated = $request->validate([
        'vendor_type_id' => 'required|integer',//exists:ren_core.vendors_type,id',
        // 'f_name'         => 'required|string|max:255', // for UI only
        'cpt_code'       => 'nullable|string|max:255',
        'devices'        => 'required|array',
        'devices.*'      => 'required|string|max:255',
    ]);

    $vendorTypeId = sanitizeVariable($request->vendor_type_id);
    $cpdCode = sanitizeVariable($request->cpt_code);
    $userId = session()->get('userid');

    foreach ($request->devices as $device) {
        VendorServices::create([
            'vendor_type_id' => $vendorTypeId,
            'cpd_code'       => $cpdCode,
            'device'         => sanitizeVariable($device),
            'status'         => 1,
            'created_by'     => $userId,
            'updated_by'     => $userId,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }

    return redirect()->back()->with('success', 'Devices created successfully.');
}

    public function updateServices(Request $request)
    {
        $validated = $request->validate([
            'cpt_code'       => 'nullable|string|max:255',
            'devices'      => 'required|string|max:255',
        ]);
        
        $id   = sanitizeVariable($request->id);
        $vendor_type_id   = sanitizeVariable($request->vendor_type_id); 
        $devices = sanitizeVariable($request->devices);
        $cpdCode = sanitizeVariable($request->cpt_code);
        $userId = session()->get('userid');
        
        $data = [
            'vendor_type_id' => $vendor_type_id,
            'cpd_code'       => $cpdCode,
            'device'         => $devices,
            'updated_by'     => $userId        
        ];
        
        $id   = sanitizeVariable($request->id);
        VendorServices::where('id',$id)->update($data);

        return redirect()->back()->with('success', 'Device updated successfully.');
    }

    public function getDevicesByVendor($vendorTypeId)
    {
         $devices = VendorServices::where('vendor_type_id', $vendorTypeId)
        ->select('id','device')->get(); // change column name if different
        return response()->json($devices);
    }


    public function servicesList(Request $request){
        // dd($request->all());
        
        $data = VendorServices::with('users')->orderby('id', 'desc')->get();
        // dd($data);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editServices" title="Edit"><i class=" editform i-Pen-4"></i></a>';
            
                if ($row->status == 1) {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeServicesstatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeServicesstatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function getVendorTypes(Request $request){
        $result = vendorTypes::where('status',1)->get();
        return $result;
    }
    public function populatevendortype($id){
        $id = sanitizeVariable($id);
        $vendor_data = vendorTypes::where('id',$id)->get();
        $result['EditVendorTypeForm'] = $vendor_data; 
        return $result;
    }

    public function changeServicesstatus($id)
    {

        $id = sanitizeVariable($id);
        $data = Services::where('id', $id)->get();
        $status = $data[0]->status;
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            $update_query = Services::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Deactivated";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Services::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activated";
        }
    }

    
    public function vendorMain()
    {
        return view('Vendors::vendor-main');
    }

    public function createvendorlocation(VendorsLocationAddRequest $request){
        // Sanitize all input variables
        $f_name           = sanitizeVariable($request->input('f_name'));
        $l_name           = sanitizeVariable($request->input('l_name'));
        $m_name           = sanitizeVariable($request->input('m_name'));
        $country_code     = sanitizeVariable($request->input('country_code'));
        $mob              = sanitizeVariable($request->input('mob'));
        $email            = sanitizeVariable($request->input('email'));
        $vendor_id        = sanitizeVariable($request->input('vendor_id'));
        $password         = Hash::make(sanitizeVariable($request->input('password')));
        $created_by = session()->get('userid');
        $updated_by = session()->get('userid');

        DB::beginTransaction();
        try {
            // Create the user
            $user = Users::create([
                'f_name'       => $f_name,
                'l_name'       => $l_name,
                'm_name'       => $m_name,
                'role'         => 5,
                'country_code' => $country_code,
                'number'       => $mob,
                'email'        => $email,
                'password'     => $password,
                'status'       => 1,
                'created_by'   => $created_by,
                'updated_by'   => $updated_by,
            ]);

            // Create the vendor location record
            VendorsLocation::create([
                'vendor_location_id' => $user->id,
                'vendor_id'          => $vendor_id,
                'country_code'       => $country_code,
                'mob'                => $mob,
                'email'              => $email,
                'created_by'         => $created_by,
                'updated_by'         => $updated_by,
            ]);

            DB::commit();

                return redirect()->back()->with('success', 'Vendor created successfully.');
        } catch (\Exception $e) {
                DB::rollBack();
                // Log error here if needed
                return redirect()->back()->with('error', 'An error occurred while creating the vendor.');
        }
    }


    public function updatevendorlocation(VendorsLocationUpdateRequest $request){
        
        $id = sanitizeVariable($request->id);
        $vendor_location_id = sanitizeVariable($request->vendor_location_id); 
        $userdata = [
            'f_name'       => sanitizeVariable($request->f_name), 
            'l_name'       => sanitizeVariable($request->l_name),
            'm_name'       => sanitizeVariable($request->m_name),
            'role'         => '5',
            'country_code' => sanitizeVariable($request->country_code),
            'number' => sanitizeVariable($request->mob),
            'email' => sanitizeVariable($request->email),
            'updated_by' => session()->get('userid'),
        ];
        Users::where('id',$vendor_location_id)->update($userdata);

        $vendersData = array(
            // 'vendor_location_id'    => $userId,
            'vendor_id' => sanitizeVariable($request->vendor_id),
            'country_code' => sanitizeVariable($request->country_code),
            'mob' => sanitizeVariable($request->mob),
            'email' => sanitizeVariable($request->email),
            );
        VendorsLocation::where('id',$id)->where('vendor_location_id',$vendor_location_id)->update($vendersData);

        return redirect()->back()->with('success', 'Vendor updated successfully.');
    }

    public function createvendor(VendorsAddRequest $request)
    {
        
        $data = [
            'vendor_name' => sanitizeVariable($request->vendor_name),
            'type' => sanitizeVariable($request->vendor_type),
            'tax_id' => sanitizeVariable($request->tax_id),
            'fax_number' => sanitizeVariable($request->fax_number),
            'npi_number' => sanitizeVariable($request->npi_number),
            'hippa_compliment' => sanitizeVariable($request->hippa_compliment),
            'address_1' => sanitizeVariable($request->address_1),
            'address_2' => sanitizeVariable($request->address_2),
            'city' => sanitizeVariable($request->city),
            'state' => sanitizeVariable($request->state),
            'zipcode' => sanitizeVariable($request->zipcode),
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid'),
        ];
        Vendors::create($data);
        
        return redirect()->back()->with('success', 'Vendor created successfully.');
    }

    public function updatevendor(VendorsUpdateRequest $request){
        
        $id = sanitizeVariable($request->id);
        $data = [
            'vendor_name' => sanitizeVariable($request->vendor_name),
            'type' => sanitizeVariable($request->vendor_type),
            'tax_id' => sanitizeVariable($request->tax_id),
            'fax_number' => sanitizeVariable($request->fax_number),
            'npi_number' => sanitizeVariable($request->npi_number),
            'hippa_compliment' => sanitizeVariable($request->hippa_compliment),
            'address_1' => sanitizeVariable($request->address_1),
            'address_2' => sanitizeVariable($request->address_2),
            'city' => sanitizeVariable($request->city),
            'state' => sanitizeVariable($request->state),
            'zipcode' => sanitizeVariable($request->zipcode),
            'updated_by' => session()->get('userid'),
        ];

        Vendors::where('id', $id)->update($data);

        return redirect()->back()->with('success', 'Vendor updated successfully.');
    }



    ///showing list of vendors
    public function vendorList(Request $request) 
    {
        $data = vendors::with('users','vendorTypeName')->orderBy('id','desc')->get();
        //dd($data);
        return Datatables::of($data) 
            ->addIndexColumn() 
            ->addColumn('action', function ($row) {
                $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editVendor" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                if ($row->status == 1) {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorsStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorsStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        return view('Vendors::vendor-list');
    }
    public function vendortypeList(Request $request)
        {
            $data = vendorTypes::with('users')->orderBy('id','desc')->get();
            //dd($data);
            return Datatables::of($data)
                ->addIndexColumn() 
                ->addColumn('action', function ($row) {
                    $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit Vendor Type" class="editVendorType" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                    if ($row->status == 1) {
                        $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="VendorsTypeStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                    } else {
                        $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="VendorsTypeStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true); 
            return view('Vendors::vendor-type-list');
        }
 public function vendorSearchBar(Request $request)
    {
        $query = $request->input('search'); // from search bar input
        $type = $request->input('type'); // from selected tab
        $results = VendorsLocation::with(['vendor_location_name', 'vendors', 'vendor_services'])
            ->where('status', 1)
            // ->whereHas('vendor_services', function ($q) use ($type) {
            //     $q->where('service_id', $type);
            // })
            ->whereHas('vendors', function ($q) {
                $q->where('status', 1);
            })
            ->where(function ($q) use ($query) {
                $q->whereHas('vendor_location_name', function ($q2) use ($query) {
                    $q2->where('f_name', 'ILIKE', "%{$query}%")
                    ->orWhere('l_name', 'ILIKE', "%{$query}%");
                })
                ->orWhere('fax_number', 'ILIKE', "%{$query}%");
            })
            ->get();
        // return response()->json($results);
        return response()->json($results->map(function ($item) { 
        return [ 
            'id' => $item->id,
            'name' => $item->vendor_location_name->f_name . ' ' . $item->vendor_location_name->l_name,
            'vendor' => $item->vendors->vendor_name,
            'fax_number' => $item->fax_number
        ];
        }));
    }



public function pendingVendorList(Request $request)
{
    if ($request->ajax()) {
        $provider_id = $request->get('provider_id', null);
        $status = $request->get('status', null);

        $pendingVendors = PendingVendor::with(['vendorType', 'physician'])
            ->orderBy('created_at', 'desc');

        // Filter by physician/provider if provided
        if (!is_null($provider_id)) {
            $pendingVendors->where('physician_id', $provider_id);
        }

        // Filter by status if provided (expects string like 'submitted', 'accepted', 'denied')
        if (!is_null($status)) {
            $pendingVendors->where('status', $status);
        }

        return Datatables::of($pendingVendors)
            ->addIndexColumn()
            ->addColumn('vendor_type', function ($row) {
                return $row->vendorType->name ?? 'N/A';
            })
            ->addColumn('physician', function ($row) {
                return trim(($row->physician->f_name ?? '') . ' ' . ($row->physician->l_name ?? ''));
            })
            ->addColumn('action', function ($row) {
                if ($row->status === 'submitted') {
                    return '<button data-id="' . $row->id . '" class="btn btn-success btn-sm approveVendor">Accepted</button>
                            <button data-id="' . $row->id . '" class="btn btn-danger btn-sm rejectVendor">Denied</button>';
                }

                if ($row->status === 'accepted') {
                    return '<span style="color:green">' . ucfirst($row->status) . '</span>';
                }

                if ($row->status === 'denied') {
                    return '<span style="color:red">' . ucfirst($row->status) . '</span>';
                }

                return ucfirst($row->status);
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    return view('Vendors::pending-vendor-list');
}







    public function getPendingVendor($id)
    {
        $vendor = PendingVendor::findOrFail($id);
        return response()->json(['data' => $vendor]);
    }

   

// public function approveVendor(Request $request)
// {
//     // ✅ Validation
//     $request->validate([
//         'addnew_vendor_name'       => 'required|string|max:255',
//         'addnew_vendor_type'       => 'required|integer',
//         'addnew_vendor_address_1'  => 'required|string|max:255',
//         'addnew_vendor_city'       => 'required|string|max:100',
//         'addnew_vendor_state'      => 'required|string|max:50',
//         'addnew_vendor_f_name'     => 'required|string|max:100',
//         'addnew_vendor_l_name'     => 'required|string|max:100',

//         'addnew_vendor_fax_number' => 'nullable|string|unique:ren_core.vendors,fax_number',
//         'addnew_vendor_email'      => 'required|email|unique:ren_core.users,email',
//         'addnew_vendor_mob'        => 'required|string|max:20|unique:ren_core.users,number',
//         'addnew_vendor_npi_number' => 'nullable|string|max:10|unique:ren_core.vendors,npi_number',
//         'addnew_vendor_tax_id'     => 'nullable|string|max:9|unique:ren_core.vendors,tax_id',

//         'addnew_vendor_password'   => 'required|string|min:6|confirmed',
//     ]);

//     // Load pending vendor
//     $pendingVendor = PendingVendor::findOrFail($request->vendormaster_id);

//     // 🔹 Normalize default to boolean
//     $isDefault = (bool) $request->default_clinic;

//     // 🔹 Check if physician already has a default vendor of this type
//     if ($isDefault) {
//         $existingDefault = PhysicianVendor::where('physician_id', $pendingVendor->physician_id)
//             ->where('default', true)
//             ->whereHas('vendor', function ($q) use ($request) {
//                 $q->where('type', $request->addnew_vendor_type);
//             })
//             ->first();

//         if ($existingDefault) {
//             return response()->json([
//                 'status'  => 'error',
//                 'message' => 'A default vendor for this vendor type already exists for this physician.',
//             ], 422);
//         }
//     }

//     DB::beginTransaction();

//     try {
//         // ✅ Create Vendor
//         $vendor = Vendors::create([
//             'vendor_name'      => $request->addnew_vendor_name,
//             'type'             => $request->addnew_vendor_type,
//             'tax_id'           => $request->addnew_vendor_tax_id,
//             'npi_number'       => $request->addnew_vendor_npi_number,
//             'hippa_compliment' => $request->addnew_vendor_hippa_compliment ?? false,
//             'address_1'        => $request->addnew_vendor_address_1,
//             'address_2'        => $request->addnew_vendor_address_2,
//             'city'             => $request->addnew_vendor_city,
//             'state'            => $request->addnew_vendor_state,
//             'zipcode'          => $request->addnew_vendor_zipcode,
//             'fax_number'       => $request->addnew_vendor_fax_number,
//             'created_by'       => session()->get('userid'),
//             'updated_by'       => session()->get('userid'),
//         ]);

//         // ✅ Create User
//         $user = Users::create([
//             'f_name'       => $request->addnew_vendor_f_name,
//             'm_name'       => $request->addnew_vendor_m_name,
//             'l_name'       => $request->addnew_vendor_l_name,
//             'role'         => 5,
//             'country_code' => $request->addnew_vendor_country_code,
//             'number'       => $request->addnew_vendor_mob,
//             'email'        => $request->addnew_vendor_email,
//             'password'     => Hash::make($request->addnew_vendor_password),
//             'status'       => 1,
//             'created_by'   => session()->get('userid'),
//             'updated_by'   => session()->get('userid'),
//         ]);

//         // ✅ Vendor Location
//         VendorsLocation::create([
//             'vendor_location_id' => $user->id,
//             'vendor_id'          => $vendor->id,
//             'country_code'       => $request->addnew_vendor_country_code,
//             'mob'                => $request->addnew_vendor_mob,
//             'email'              => $request->addnew_vendor_email,
//             'password'           => Hash::make($request->addnew_vendor_password),
//             'status'             => 1,
//             'created_by'         => session()->get('userid'),
//             'updated_by'         => session()->get('userid'),
//         ]);

//         // Update pending vendor
//         $pendingVendor->status = 'accepted';
//         $pendingVendor->updated_by = session()->get('userid');
//         $pendingVendor->save();

//         // 🔹 Create PhysicianVendor with proper boolean default
//         PhysicianVendor::create([
//             'physician_id' => $pendingVendor->physician_id,
//             'vendor_id'    => $vendor->id,
//             'status'       => 1,
//             'default'      => $isDefault, // ✅ Stored as boolean
//         ]);

//         DB::commit();

//         // EMAIL
//         $physician = Users::find($pendingVendor->physician_id);
//         if ($physician && $physician->email) {
//             $htmlContent = '
//                 <p>Dear '.trim(($physician->f_name ?? "").' '.($physician->l_name ?? "")).',</p>
//                 <p>The vendor <strong>'.$vendor->vendor_name.'</strong> 
//                 (Type: '.($vendor->vendorType->name ?? '').') you submitted has been 
//                 <span style="color:green;">accepted</span> successfully.</p>
//                 <p>Vendor login has been created with the following details:</p>
//                 <p><strong>Email:</strong> '.$user->email.'<br>
//                 <strong>Mobile:</strong> '.$user->number.'</p>
//                 <p>Regards,<br>Your Admin Team</p>
//             ';

//             Mail::send([], [], function ($message) use ($physician, $htmlContent) {
//                 $message->to($physician->email)
//                         ->subject('Vendor accepted Notification')
//                         ->html($htmlContent);
//             });
//         }

//         return response()->json([
//             'status'    => 'success',
//             'message'   => 'Vendor accepted and saved successfully!',
//             'vendor_id' => $vendor->id,
//         ]);

//     } catch (\Exception $e) {
//         DB::rollBack();
//         return response()->json([
//             'status'  => 'error',
//             'message' => $e->getMessage(),
//         ], 500);
//     }
// }


public function approveVendor(Request $request)
{
    // Validate
    $request->validate([
        'addnew_vendor_name'       => 'required|string|max:255',
        'addnew_vendor_type'       => 'required|integer',
        'addnew_vendor_address_1'  => 'required|string|max:255',
        'addnew_vendor_city'       => 'required|string|max:100',
        'addnew_vendor_state'      => 'required|string|max:50',
        'addnew_vendor_f_name'     => 'required|string|max:100',
        'addnew_vendor_l_name'     => 'required|string|max:100',
        'addnew_vendor_fax_number' => 'nullable|string|unique:ren_core.vendors,fax_number',
        'addnew_vendor_email'      => 'required|email|unique:ren_core.users,email',
        'addnew_vendor_mob'        => 'required|string|max:20|unique:ren_core.users,number',
        'addnew_vendor_npi_number' => 'nullable|string|max:10|unique:ren_core.vendors,npi_number',
        'addnew_vendor_tax_id'     => 'nullable|string|max:9|unique:ren_core.vendors,tax_id',
        'addnew_vendor_password'   => 'required|string|min:6|confirmed',
    ]);

    // Load pending vendor
    $pendingVendor = PendingVendor::findOrFail($request->vendormaster_id);

    $isDefault    = (bool)$request->default_clinic;
    $forceDefault = (bool)$request->force_default;

    // Check existing default
    $existingDefault = PhysicianVendor::where('physician_id', $pendingVendor->physician_id)
        ->where('default', true)
        ->whereHas('vendor', function ($q) use ($request) {
            $q->where('type', $request->addnew_vendor_type);
        })
        ->first();

    // If wants default but conflict exists
    if ($isDefault && $existingDefault && !$forceDefault) {
        return response()->json([
            'status'  => 'error',
            'code'    => 'default_conflict',
            'message' => 'A default vendor for this vendor type already exists for this physician.',
        ], 422);
    }

    DB::beginTransaction();

    try {
        // Create Vendor
        $vendor = Vendors::create([
            'vendor_name'      => $request->addnew_vendor_name,
            'type'             => $request->addnew_vendor_type,
            'tax_id'           => $request->addnew_vendor_tax_id,
            'npi_number'       => $request->addnew_vendor_npi_number,
            'hippa_compliment' => $request->addnew_vendor_hippa_compliment ?? false,
            'address_1'        => $request->addnew_vendor_address_1,
            'address_2'        => $request->addnew_vendor_address_2,
            'city'             => $request->addnew_vendor_city,
            'state'            => $request->addnew_vendor_state,
            'zipcode'          => $request->addnew_vendor_zipcode,
            'fax_number'       => $request->addnew_vendor_fax_number,
            'created_by'       => session()->get('userid'),
            'updated_by'       => session()->get('userid'),
        ]);

        // Create User
        $user = Users::create([
            'f_name'       => $request->addnew_vendor_f_name,
            'm_name'       => $request->addnew_vendor_m_name,
            'l_name'       => $request->addnew_vendor_l_name,
            'role'         => 5,
            'country_code' => $request->addnew_vendor_country_code,
            'number'       => $request->addnew_vendor_mob,
            'email'        => $request->addnew_vendor_email,
            'password'     => Hash::make($request->addnew_vendor_password),
            'status'       => 1,
            'created_by'   => session()->get('userid'),
            'updated_by'   => session()->get('userid'),
        ]);

        // Vendor location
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

        // Accept pending vendor
        $pendingVendor->status = 'accepted';
        $pendingVendor->updated_by = session()->get('userid');
        $pendingVendor->save();

        // Remove old default if override is allowed
        if ($isDefault && $existingDefault && $forceDefault) {
            $existingDefault->default = false;
            $existingDefault->save();
        }

        // Create physician vendor
        PhysicianVendor::create([
            'physician_id' => $pendingVendor->physician_id,
            'vendor_id'    => $vendor->id,
            'status'       => 1,
            'default'      => $isDefault,
        ]);

        DB::commit();

         // =====================================================
        // 📧 SEND VENDOR LOGIN CREDENTIALS EMAIL (BLADE VIEW)
        // =====================================================
        $vendorName = trim(
            ($user->f_name ?? '') . ' ' . ($user->l_name ?? '')
        );

        Mail::send('vendor_login_credentials', [
            'vendor_name' => $vendorName,
            'email'       => $user->email,
            'password'    => $request->addnew_vendor_password,
            'base_url'    => url('/login'),
        ], function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Your Vendor Login Credentials');
        });

        // =====================================================
        // 📧 PHYSICIAN NOTIFICATION (UNCHANGED)
        // =====================================================


         $physician = Users::find($pendingVendor->physician_id);

        if ($physician && $physician->email) {
            $htmlContent = '
                <p>Dear '.trim(($physician->f_name ?? "").' '.($physician->l_name ?? "")).',</p>
                <p>The vendor <strong>'.$vendor->vendor_name.'</strong> 
                (Type: '.($vendor->vendorType->name ?? '').') you submitted has been 
                <span style="color:green;">accepted</span> successfully.</p>
                <p>Vendor login has been created with the following details:</p>
                <p><strong>Email:</strong> '.$user->email.'<br>
                   <strong>Mobile:</strong> '.$user->number.'</p>
                <p>Regards,<br>Your Admin Team</p>
            ';

            Mail::send([], [], function ($message) use ($physician, $htmlContent) {
                $message->to($physician->email)
                        ->subject('Vendor accepted Notification')
                        ->html($htmlContent);
            });
        }


        return response()->json([
            'status'  => 'success',
            'message' => $forceDefault
                ? "Vendor saved and default vendor replaced successfully!"
                : "Vendor saved successfully!",
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
}





    public function rejectVendor(Request $request, $id)
    {
        // ✅ Validation (if you want to capture reason)
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        try {
            $pendingVendor = PendingVendor::findOrFail($id);

            $pendingVendor->status = 'denied';
            $pendingVendor->admin_notes = $request->admin_notes;
            $pendingVendor->updated_by = session()->get('userid');
            $pendingVendor->save();

            $physician = Users::find($pendingVendor->physician_id);

            if ($physician && $physician->email) {
                $htmlContent = '
                    <p>Dear '.trim(($physician->f_name ?? "").' '.($physician->l_name ?? "")).',</p>
                    <p>We regret to inform you that the vendor 
                    <strong>'.$pendingVendor->vendor_name.'</strong> 
                    (Type: '.($pendingVendor->vendorType->name ?? '').') 
                    submitted on '.$pendingVendor->created_at->format("d M, Y h:i A").' has been <span style="color:red;">denied</span>.</p>
                    <p><strong>Reason:</strong> '.$pendingVendor->admin_notes.'</p>
                    <p>Regards,<br>Your Admin Team</p>
                ';

                Mail::send([], [], function ($message) use ($physician, $htmlContent) {
                    $message->to($physician->email)
                            ->subject('Vendor denied Notification')
                            ->html($htmlContent); 
                });
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Vendor has been denied successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }




    public function vendorLocationList(Request $request)
    {
        $data = VendorsLocation::with('vendor_location_name','users', 'vendors')->orderBy('id','desc')->get();
        return Datatables::of($data)
            ->addIndexColumn() 
            ->addColumn('action', function ($row) {
                $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editVendorLocation" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                if ($row->status == 1) {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateVendorLocationStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateVendorLocationStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        return view('Vendors::vendor-location-list');
    }

    public function getVendorServices($vendorId){
        
        // $id = sanitizeVariable($request->id);
        // $data = VendorServices::where('vendor_id', $id)->with('users', 'vendors')->get();

        $data = VendorServices::join('ren_core.services', 'ren_core.vendors_services.service_id', '=', 'ren_core.services.id')
        ->join('ren_core.vendors', 'ren_core.vendors_services.vendor_id', '=', 'ren_core.vendors.id')
        ->join('ren_core.users','ren_core.users.id', '=' , 'ren_core.vendors_services.created_by')
        ->where('ren_core.vendors.id', $vendorId)
        ->select(
            'ren_core.vendors_services.*',
            'ren_core.services.service_name as service_name',
            'ren_core.users.f_name as user_first_name',
            'ren_core.users.l_name as user_last_name'
        )->orderBy('ren_core.vendors_services.id','desc')
        ->get();

            //dd($data);
            return Datatables::of($data)
                ->addIndexColumn() 
                ->addColumn('action', function ($row) {
                    $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editVendorServices" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                    if ($row->status == 1) {
                        $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorServicesstatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                    } else {
                        $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorServicesstatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
            return view('Vendors::vendor-location-list');   
    }

    public function populateVendorservices($id){
        $id = sanitizeVariable($id);
        $data = VendorServices::where('id', $id)->get();
        $result['static'] = $data;
        return $result;
    }

    public function changeVendorServicesstatus($id){
            $id = sanitizeVariable($id);
            $row = VendorServices::find($id);
            $status = $row->status;
            if ($status == 1) {
                $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            
                $update_query = VendorServices::where('id', $id)->orderBy('id', 'desc')->update($status);
                return "Deactivated";
            } else {
                $status = array('status' => 1, 'updated_by' => session()->get('userid'));
                $update_query = VendorServices::where('id', $id)->orderBy('id', 'desc')->update($status);
                return "Activate";
            }
    }

    public function renderServiceBlock($count){
        
        return view('Vendors::service_block', compact('count'))->render();
    }

     public function createvendorservices(VendorServicesRequest $request)
    {
        $data = $request->all();
        $userId = session()->get('userid');

        // Collect primary service
        $services = [
            [
                'id' => $data['id'] ?? null,
                'vendor_id' => $data['vendor_id'],
                'service_id' => $data['service_id'],
                'cpt_code' => $data['cpt_code'],
                'device_id' => $data['device_id'] ?? [],
            ]
        ];

        // Collect additional services if present
        foreach ($data as $key => $value) {
            if (Str::startsWith($key, 'service_id_')) {
                $index = str_replace('service_id_', '', $key);
                $services[] = [
                    'id' => null,
                    'vendor_id' => $data['vendor_id'],
                    'service_id' => $value,
                    'cpt_code' => $data["cpt_code_$index"] ?? '',
                    'device_id' => $data["device_id_$index"] ?? [],
                ];
            }
        }

        foreach ($services as $item) {
            $vendorId = sanitizeVariable($item['vendor_id']);
            $serviceId = sanitizeVariable($item['service_id']);
            $cptCode = sanitizeVariable($item['cpt_code']);
            $deviceIds = $item['device_id'];

            // If device contains "0", fetch from services table
            if (in_array("0", $deviceIds)) {
                $service = Services::where('id', $serviceId)->first();
                try {
                    $deviceIds = json_decode($service->device ?? '[]', true);
                } catch (\Exception $e) {
                    $deviceIds = [];
                }
            }

            $deviceJson = json_encode($deviceIds);

            $existing = VendorServices::where('vendor_id', $vendorId)
                ->where('service_id', $serviceId)
                ->first();

            // If ID is present, update
            if (!empty($item['id'])) {
                VendorServices::where('id', $item['id'])->update([
                    'vendor_id' => $vendorId,
                    'service_id' => $serviceId,
                    'cpd_code' => $cptCode,
                    'device' => $deviceJson,
                    'updated_by' => $userId,
                    'status'   => 1
                ]);
            }
            // Else if not exist, insert
            else if (!$existing) {
                VendorServices::create([
                    'vendor_id' => $vendorId,
                    'service_id' => $serviceId,
                    'cpd_code' => $cptCode,
                    'device' => $deviceJson,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }
            // Else update if already exists and no ID given
            else {
                $existing->update([
                    'cpd_code' => $cptCode,
                    'device' => $deviceJson,
                    'updated_by' => $userId,
                    'status' => 1
                ]);
            }
        }

        // return redirect()->back()->with('success', 'Vendor services updated successfully.');
    }

    public function vendorpopulate($id){
        $id = sanitizeVariable($id);
        $vendor_data = Vendors::where('id',$id)->orderBy('id','desc')->get();
        $result['EditVendorForm'] = $vendor_data;
        return $result;
    }

    public function vendorpopulatelocation($id){
        $id = sanitizeVariable($id);
        $vendor_data = VendorsLocation::with('vendor_location_name')->where('id',$id)->get();
        $result['EditVendorLocationForm'] = $vendor_data;
        return $result;
    }
 

    /*Set an user's password*/
    public function updatePassword(VendorLocationPasswordUpdateRequest $request)
    {
        $static            = Users::find(sanitizeVariable($request->input("vendor_location_id")));
        $static->password  = Hash::make(sanitizeVariable($request->input("password")));
        $static->save();
        return response()->json($static->json());
    }



    public function changeVendorLocationstatus($id){  
        $id = sanitizeVariable($id); 
        $search = VendorsLocation::find($id);
        $vendor_location_id  = $search->vendor_location_id;
        $row = Users::find($vendor_location_id);
        $status = $row->status; 
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            $status1 = array('status' => 0, 'updated_by' => session()->get('userid'));
            $update_query = Users::where('id', $vendor_location_id)->orderBy('id', 'desc')->update($status);
            $update_query = VendorsLocation::where('id', $id)->orderBy('id', 'desc')->update($status1);
            return "Deactivated";
        } else {
            $status1 = array('status' => 1, 'updated_by' => session()->get('userid'));
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = VendorsLocation::where('id', $id)->orderBy('id', 'desc')->update($status1);

            $update_query = Users::where('id', $vendor_location_id)->orderBy('id', 'desc')->update($status);
            return "Activated";
        }
    }

    
    public function changeVendorStatus($id)
    {
        $id = sanitizeVariable($id);
        $row = Vendors::find($id);
        $status = $row->status;
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
           
            $update_query = Vendors::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Deactivated";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Vendors::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activated";
        }
    }

    public function changevendortypestatus($id)
    {
        $id = sanitizeVariable($id);
        $row = VendorTypes::find($id);
        $status = $row->status;
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
           
            $update_query = VendorTypes::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Deactivated";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = VendorTypes::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activated";
        }
    }

    public function defaultVendorList()
    {
        $data = VendorDefault::with('vendorTypes','users', 'vendor','practice')->orderBy('id','desc')->get();
        // dd($data);
        return Datatables::of($data) 
        ->addIndexColumn() 
        ->addColumn('action', function ($row) {
            $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editVendorDefault" title="Edit"><i class=" editform i-Pen-4"></i></a>';
            if ($row->status == 1) {
                $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorDefaultStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
            } else {
                $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorDefaultStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
        return view('Vendors::default-vendor-list');
    }

    // Create or update
    public function saveOrUpdateDefaultVendor(Request $request)
    {
        $request->validate([
            'vendor_type' => 'required|integer',
            'vendor_id' => 'required|integer',
            'practice_id' => 'required|integer',
            'default' => 'nullable|boolean',
            'hidden_edit_vendor_id' => 'nullable|integer',
        ]);

        $id = $request->hidden_edit_vendor_id;

        // 🔹 Check if the same Vendor Type + Practice combination already exists (exclude current record)
        $exists = VendorDefault::where('vendor_type', $request->vendor_type)
            ->where('practice_id', $request->practice_id)
            ->where('default', true)
            ->when($id, fn($query) => $query->where('id', '!=', $id))
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This Vendor Type and Practice combination already exists.',
            ]);
        }

        // Normalize boolean safely
        $isDefault = (bool) $request->default;

        // 🔹 Update or create
        if ($id) {
            $record = VendorDefault::findOrFail($id);
            $record->update([
                'vendor_type' => $request->vendor_type,
                'vendor_id' => $request->vendor_id,
                'practice_id' => $request->practice_id,
                'default' => $isDefault,
                'updated_by' => session()->get('userid'),
            ]);
            $message = 'Default Vendor updated successfully.';
        } else {
            $record = VendorDefault::create([
                'vendor_type' => $request->vendor_type,
                'vendor_id' => $request->vendor_id,
                'practice_id' => $request->practice_id,
                'default' => $isDefault,
                'status' => 1,
                'created_by' => session()->get('userid'),
                'updated_by' => session()->get('userid'),
            ]);
            $message = 'Default Vendor created successfully.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $record,
        ]);
    }

    //edit & populate
    public function getDefaultVendor($id)
    {
        $vendor = VendorDefault::findOrFail($id);
        return response()->json(['data' => $vendor]);
    }
    
    // Delete
    public function destroy($id)
    {
        $record = VendorDefault::findOrFail($id);
        $record->delete();
        return response()->json(['success' => true]);
    }

    public function fetchVendorName(Request $request){
        $vendor_type = sanitizeVariable($request->route('vendorType'));
        $html = '<option value="">Select Vendor</option>';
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
    
    public function changeDefaultVendorstatus($id){
            $id = sanitizeVariable($id);
            $row = VendorDefault::find($id);
            $status = $row->status;
            if ($status == 1) {
                $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            
                $update_query = VendorDefault::where('id', $id)->orderBy('id', 'desc')->update($status);
                return "Deactivated";
            } else {
                $status = array('status' => 1, 'updated_by' => session()->get('userid'));
                $update_query = VendorDefault::where('id', $id)->orderBy('id', 'desc')->update($status);
                return "Activate";
            }
    }


}
