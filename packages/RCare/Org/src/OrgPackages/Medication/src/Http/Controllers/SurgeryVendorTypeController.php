<?php

namespace RCare\Org\OrgPackages\Medication\src\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\Medication\src\Http\Requests\SurgeryVendorTypeRequest;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorType;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorDevices;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorServices;
use DataTables;
use Hash;
use Redirect,Response;
use Session;
use File,DB;
use Illuminate\Validation\Rule;
use Validator;

class SurgeryVendorTypeController extends Controller
{
    public function VendorTypeList($id)
    {
        $data = DB::table('ren_core.surgery_vendor_type')
            ->leftJoin('ren_core.vendor_type', 'ren_core.surgery_vendor_type.vendor_type_id', '=', 'ren_core.vendor_type.id')
            ->leftJoin('ren_core.users', 'ren_core.surgery_vendor_type.created_by', '=', 'ren_core.users.id')
            ->leftJoin('ren_core.surgery_vendor_devices', function ($join) {
                $join->on('ren_core.surgery_vendor_type.surgery_id', '=', 'ren_core.surgery_vendor_devices.suregry_id')
                    ->on('ren_core.surgery_vendor_type.vendor_type_id', '=', 'ren_core.surgery_vendor_devices.vendor_type_id');
            })
            ->leftJoin('ren_core.vendors_services', 'ren_core.surgery_vendor_devices.device_id', '=', 'ren_core.vendors_services.id')
            ->select(
                'ren_core.surgery_vendor_type.id',
                'ren_core.surgery_vendor_type.status', // ✅ add this line
                'ren_core.vendor_type.name as vendor_type_name',
                'ren_core.vendor_type.updated_at',
                'ren_core.users.f_name as user_fname',
                'ren_core.users.l_name as user_lname',
                DB::raw("COALESCE(STRING_AGG(ren_core.vendors_services.device, ', '), '') as device_names")
            )
            ->where('ren_core.surgery_vendor_type.surgery_id', $id)
            ->groupBy(
                'ren_core.surgery_vendor_type.id',
                'ren_core.surgery_vendor_type.status', // ✅ add this line
                'ren_core.vendor_type.name',
                'ren_core.vendor_type.updated_at',
                'ren_core.users.f_name',
                'ren_core.users.l_name'
            )
            ->get();

            //dd($data);
        if ($data->isEmpty()) {
            return DataTables::of(collect())->make(true);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Edit" class="editVendorSurgery" title="Edit"><i class="editform i-Pen-4"></i></a>';
                if ($row->status == 1) {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_vendorSurgerystatus" data-toggle="tooltip" data-original-title="Deactive" title="Deactive"><i class="i-Yess i-Yes" style="color: green;"></i></a>';
                } else {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_vendorSurgerystatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close" style="color: red;"></i></a>';
                }

                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(SurgeryVendorTypeRequest $request)
    {
        $created_by = session()->get('userid');
        $deviceIds = $request->input("device_id");
        $row_id = $request->input('hidden_edit_surgery_row_id');

        if ($row_id) {
            // ========== UPDATE LOGIC ==========
            $vendorType = SurgeryVendorType::find($row_id);

            if (!$vendorType) {
                return response()->json([
                    'status' => 404,
                    'error' => 'Surgery Vendor Type not found.'
                ], 404);
            }

            // Check for duplicate vendor type for the same surgery (excluding current record)
            $duplicate = SurgeryVendorType::where('surgery_id', $request->surgery_id)
                ->where('vendor_type_id', $request->vendor_type_id)
                ->where('id', '!=', $row_id)
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'status' => 422,
                    'error' => 'Surgery with this vendor type already exists.'
                ], 422);
            }

            // Update vendor type
            $vendorType->update([
                'surgery_id'     => sanitizeVariable($request->surgery_id),
                'vendor_type_id' => sanitizeVariable($request->vendor_type_id),
                'updated_by'     => $created_by
            ]);

            // Remove old devices and add new
            SurgeryVendorDevices::where('suregry_id', $request->surgery_id)
                ->where('vendor_type_id', $request->vendor_type_id)
                ->delete();

            if (is_array($deviceIds)) {
                foreach ($deviceIds as $deviceId) {
                    $deviceData = [
                        'suregry_id'     => sanitizeVariable($request->surgery_id),
                        'vendor_type_id' => sanitizeVariable($request->vendor_type_id),
                        'device_id'      => sanitizeVariable($deviceId),
                        'created_by'     => $created_by,
                        'updated_by'     => $created_by,
                    ];

                    SurgeryVendorDevices::create($deviceData);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Surgery Vendor Type and devices updated successfully.'
            ]);

        } else {
            // ========== CREATE LOGIC ==========
            if (is_array($deviceIds)) {
                foreach ($deviceIds as $deviceId) {
                    $deviceExists = SurgeryVendorDevices::where('suregry_id', $request->surgery_id)
                        ->where('vendor_type_id', $request->vendor_type_id)
                        ->where('device_id', $deviceId)
                        ->exists();

                    if ($deviceExists) {
                        $deviceName = VendorServices::where('id', $deviceId)->value('device');

                        return response()->json([
                            'status' => 422,
                            'error' => "Surgery with this vendor type and device already exists: {$deviceName}"
                        ], 422);
                    }
                }
            } else {
                $exists = SurgeryVendorType::where('surgery_id', $request->surgery_id)
                    ->where('vendor_type_id', $request->vendor_type_id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 422,
                        'error' => 'Surgery with this vendor type already exists.'
                    ], 422);
                }
            }

            // Insert SurgeryVendorType
            $vendorType = SurgeryVendorType::create([
                'surgery_id'     => sanitizeVariable($request->surgery_id),
                'vendor_type_id' => sanitizeVariable($request->vendor_type_id),
                'created_by'     => $created_by,
                'updated_by'     => $created_by
            ]);

            // Save devices
            if (is_array($deviceIds)) {
                foreach ($deviceIds as $deviceId) {
                    $deviceData = [
                        'suregry_id'     => sanitizeVariable($request->surgery_id),
                        'vendor_type_id' => sanitizeVariable($request->vendor_type_id),
                        'device_id'      => sanitizeVariable($deviceId),
                        'created_by'     => $created_by,
                        'updated_by'     => $created_by,
                    ];

                    SurgeryVendorDevices::create($deviceData);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Surgery Vendor Type and devices added successfully.'
            ]);
        }
    }


    public function show($id)
    {
        $item = DB::table('ren_core.surgery_vendor_type')
            ->leftJoin('ren_core.surgery_vendor_devices', function ($join) {
                $join->on('ren_core.surgery_vendor_type.surgery_id', '=', 'ren_core.surgery_vendor_devices.suregry_id')
                    ->on('ren_core.surgery_vendor_type.vendor_type_id', '=', 'ren_core.surgery_vendor_devices.vendor_type_id');
            })
            ->leftJoin('ren_core.vendors_services', 'ren_core.surgery_vendor_devices.device_id', '=', 'ren_core.vendors_services.id')
            ->where('ren_core.surgery_vendor_type.id', $id)
            ->select(
                'ren_core.surgery_vendor_type.*',
                'ren_core.surgery_vendor_devices.device_id',
                'ren_core.vendors_services.device as device_name'
            )
            ->get();

        return response()->json($item);
    }


    public function update(Request $request, $id)
    {
        $item = SurgeryVendorType::findOrFail($id);

        $validated = $request->validate([
            'surgery_id' => 'required|integer',
            'hidden_edit_surgery_row_id' => 'required|integer|max:255',
            'status' => 'sometimes|required|in:active,inactive',
            'updated_by' => 'required|integer',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = SurgeryVendorType::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
