<?php

namespace RCare\Org\OrgPackages\Medication\src\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\Medication\src\Http\Requests\MSurgeryVendorTypeRequest;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorType;

class SurgeryVendorTypeController extends Controller
{
    public function VendorTypeList()
    {
        $items = SurgeryVendorType::all();
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'surgery_id' => 'required|integer',
            'vendor_type' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
            'created_by' => 'required|integer',
            'updated_by' => 'nullable|integer',
        ]);

        $item = SurgeryVendorType::create($validated);

        return response()->json($item, 201);
    }

    public function show($id)
    {
        $item = SurgeryVendorType::findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = SurgeryVendorType::findOrFail($id);

        $validated = $request->validate([
            'surgery_id' => 'sometimes|required|integer',
            'vendor_type' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|in:active,inactive',
            'created_by' => 'sometimes|required|integer',
            'updated_by' => 'nullable|integer',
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
