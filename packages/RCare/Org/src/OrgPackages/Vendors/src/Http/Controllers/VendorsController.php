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
<<<<<<< HEAD
use App\Rules\CaseSensitiveUnique;
=======
>>>>>>> c22bdbe5 (physician_vendors_crud)


class VendorsController extends Controller
{

    public function index()
    {
        //  return view('Holiday::holiday');
        return Inertia::render('Org/Provider/Provider');
    }

<<<<<<< HEAD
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
=======
    // public function createservices(Request $request){
    //     // dd($request->all());

    //      $validated = $request->validate([
    //         'f_name' => 'required|string|max:255',
    //         'cpt_code' => 'nullable|string|max:255',
    //         'devices' => 'required|array',
    //         'devices.*' => 'required|string|max:255',
    //     ]);

    //      $data = [
    //         'service_name'     => sanitizeVariable($request->f_name),
    //         'cpd_code'   => sanitizeVariable($request->cpt_code),
    //         'device'       => json_encode($request->devices),
    //         'created_by' => session()->get('userid'),
    //         'updated_by' => session()->get('userid'),
    //     ];

    //     // dd($data);

    //     Services::create($data);

    //     return redirect()->back()->with('success', 'Service created successfully.');

    // }

    public function createservices(Request $request)
{
    $validated = $request->validate([
        'vendor_type_id' => 'required|integer|',//exists:ren_core.vendors_type,id',
>>>>>>> c22bdbe5 (physician_vendors_crud)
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

<<<<<<< HEAD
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


=======
    return redirect()->back()->with('success', 'Services created successfully.');
}

    // public function updateServices(Request $request){ //dd($request->all());
    //     $validated = $request->validate([
    //         'f_name' => 'required|string|max:255',
    //         'cpt_code' => 'nullable|string|max:255',
    //         'devices' => 'required|array',
    //         'devices.*' => 'required|string|max:255',
    //     ]);

    //      $data = [
    //         'service_name'     => sanitizeVariable($request->f_name),
    //         'cpd_code'   => sanitizeVariable($request->cpt_code),
    //         'device'       => json_encode($request->devices),
    //         'created_by' => session()->get('userid'),
    //         'updated_by' => session()->get('userid'),
    //     ];

        
    //     $id   = sanitizeVariable($request->id);
    //     // dd($data);

    //     $service = Services::find($request->id);
    //     if ($service) {
    //         $service->update($data);
    //         return redirect()->back()->with('success', 'Service updated successfully.');
    //     } else {
    //         return redirect()->back()->with('error', 'Service not found.');
    //     }

    // }
    public function updateServices(Request $request)
    {
        $validated = $request->validate([
            'vendor_type_id' => 'required|integer',//|exists:ren_core.vendors_type,id',
            // 'f_name'         => 'required|string|max:255', // optional if you're using for UI only
            'cpt_code'       => 'nullable|string|max:255',
            'devices'        => 'required|array',
            'devices.*'      => 'required|string|max:255',
        ]);

        $vendorTypeId = sanitizeVariable($request->vendor_type_id);
        $cpdCode = sanitizeVariable($request->cpt_code);
        $userId = session()->get('userid');

        // Step 1: Delete old records for this vendor_type_id
        VendorServices::where('vendor_type_id', $vendorTypeId)->delete();

        // Step 2: Insert new rows for each device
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

        return redirect()->back()->with('success', 'Service updated successfully.');
    }

>>>>>>> c22bdbe5 (physician_vendors_crud)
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

<<<<<<< HEAD
    public function getVendorTypes(Request $request){
        $result = vendorTypes::where('status',1)->get();
        return $result;
    }
    public function populatevendortype($id){
        $id = sanitizeVariable($id);
        $vendor_data = vendorTypes::where('id',$id)->get();
        $result['EditVendorTypeForm'] = $vendor_data; 
        return $result;
=======
    public function populateservices($id){
        $id = sanitizeVariable($id);
        $services_data = (Services::self($id) ? Services::self($id)->population() : "");
        // dd($services_data);
        return $services_data;
>>>>>>> c22bdbe5 (physician_vendors_crud)
    }

    public function changeServicesstatus($id)
    {

        $id = sanitizeVariable($id);
        $data = Services::where('id', $id)->get();
        $status = $data[0]->status;
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            $update_query = Services::where('id', $id)->orderBy('id', 'desc')->update($status);
<<<<<<< HEAD
            return "Deactivated";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Services::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activated";
        }
    }

=======
            return "Deactivate";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Services::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activate";
        }
    }


    // public function getsubProviders(Request $request){
    //     $provider_type_id = sanitizeVariable($request->provider_type_id);
    //     $param = providerSubtype::where('provider_type_id',sanitizeVariable($request->provider_type_id))->get();
    //     return $param;
    // }

    // public function vendorMain()
    // {
    //     $Medications = Medication::activeMedication();
    //     return view('Vendors::vender-main', compact('Medications'));
    // }
>>>>>>> c22bdbe5 (physician_vendors_crud)
    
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
                'role'         => 2,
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
            'role'         => '2',
            'country_code' => sanitizeVariable($request->country_code),
            'number' => sanitizeVariable($request->mob),
            'email' => sanitizeVariable($request->email),
<<<<<<< HEAD
=======
            // 'password'     => Hash::make(sanitizeVariable($$request->input('password'))),
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
            'vendor_name' => sanitizeVariable($request->vendor_name),
=======
            'vendor_name' => sanitizeVariable($validated['vendor_name']),
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
    public function vendorList(Request $request) 
    {
        $data = vendors::with('users')->orderBy('id','desc')->get();
=======
    public function vendorList(Request $request)
    {
        $data = vendors::with('users')->get();
>>>>>>> c22bdbe5 (physician_vendors_crud)
        //dd($data);
        return Datatables::of($data)
            ->addIndexColumn() 
            ->addColumn('action', function ($row) {
                $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editVendor" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                if ($row->status == 1) {
<<<<<<< HEAD
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorsStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeVendorsStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
=======
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateVendorsStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateVendorsStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
>>>>>>> c22bdbe5 (physician_vendors_crud)
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        return view('Vendors::vendor-list');
    }
<<<<<<< HEAD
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
=======

>>>>>>> c22bdbe5 (physician_vendors_crud)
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


    public function vendorLocationList(Request $request)
    {
<<<<<<< HEAD
        $data = VendorsLocation::with('vendor_location_name','users', 'vendors')->orderBy('id','desc')->get();
=======
        $data = VendorsLocation::with('vendor_location_name','users', 'vendors')->get();
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
        )->orderBy('ren_core.vendors_services.id','desc')
=======
        )
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
        $data = VendorServices::where('id', $id)->get();
        $result['static'] = $data;
=======
        
        $data = VendorServices::join('ren_core.services', 'ren_core.vendors_services.service_id', '=', 'ren_core.services.id')
        ->join('ren_core.vendors', 'ren_core.vendors_services.vendor_id', '=', 'ren_core.vendors.id')
        ->where('ren_core.vendors_services.id', $id)
        ->select(
            'ren_core.vendors_services.*',
            'ren_core.services.service_name as service_name',
        )
        ->first();
        $result['static'] = $data;

>>>>>>> c22bdbe5 (physician_vendors_crud)
        return $result;
    }

    public function changeVendorServicesstatus($id){
            $id = sanitizeVariable($id);
            $row = VendorServices::find($id);
            $status = $row->status;
            if ($status == 1) {
                $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            
                $update_query = VendorServices::where('id', $id)->orderBy('id', 'desc')->update($status);
<<<<<<< HEAD
                return "Deactivated";
=======
                return "Deactivate";
>>>>>>> c22bdbe5 (physician_vendors_crud)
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

<<<<<<< HEAD
    public function vendorpopulate($id){
        $id = sanitizeVariable($id);
        $vendor_data = Vendors::where('id',$id)->orderBy('id','desc')->get();
=======

    


    public function vendorpopulate($id){
        $id = sanitizeVariable($id);
        $vendor_data = Vendors::where('id',$id)->get();
>>>>>>> c22bdbe5 (physician_vendors_crud)
        $result['EditVendorForm'] = $vendor_data;
        return $result;
    }

    public function vendorpopulatelocation($id){
        $id = sanitizeVariable($id);
<<<<<<< HEAD
        $vendor_data = VendorsLocation::with('vendor_location_name')->where('id',$id)->get();
=======
        $vendor_data =DB::select("SELECT a.id, a.address, a.email, a.mob, a.npi_number, 
                a.hippa_compliment, a.tax_id, a.type, a.vendor_id, a.country_code,
                a.vendor_location_id, u.f_name, u.l_name, u.m_name
         FROM ren_core.vendors_location AS a
         INNER JOIN ren_core.users AS u ON a.vendor_location_id = u.id where a.id = $id "); 
        //  dd($id);
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
            return "Deactivated";
=======
            return "Deactivate";
>>>>>>> c22bdbe5 (physician_vendors_crud)
        } else {
            $status1 = array('status' => 1, 'updated_by' => session()->get('userid'));
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = VendorsLocation::where('id', $id)->orderBy('id', 'desc')->update($status1);

            $update_query = Users::where('id', $vendor_location_id)->orderBy('id', 'desc')->update($status);
<<<<<<< HEAD
            return "Activated";
=======
            return "Activate";
>>>>>>> c22bdbe5 (physician_vendors_crud)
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
<<<<<<< HEAD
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


=======
            return "Deactivate";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Vendors::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activate";
        }
    }

>>>>>>> c22bdbe5 (physician_vendors_crud)
}
