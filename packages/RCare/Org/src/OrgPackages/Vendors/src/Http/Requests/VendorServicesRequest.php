<?php

namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorServicesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'vendor_id' => 'required|integer|exists:ren_core.vendors,id',
            'service_id' => 'required|integer|exists:ren_core.services,id',
            'cpt_code' => [
                'required',
                'string',
                'max:5',
                'regex:/^[A-Z]?\d{4}$/i', // stricter: exactly 1 letter + 4 digits or 5 digits
            ],

            // 'cpt_code' => 'required|string|max:50',
            // 'device_id' => 'required|array|min:1',

            // 'device_id.*' => 'distinct',
        ];

        // Dynamically validate additional services
        foreach ($this->all() as $key => $value) {
            if (preg_match('/^service_id_(\d+)$/', $key, $matches)) {
                $index = $matches[1];

                $rules["service_id_$index"] = 'required|integer|exists:ren_core.services,id';
                $rules["cpt_code_$index"] = 'required|string|max:50';
                // $rules["device_id_$index"] = 'required|array|min:1';
                // $rules["device_id_{$index}.*"] = 'distinct';
            }
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'vendor_id.required' => 'Vendor is required.',
            'service_id.required' => 'Service name is required.',
            'cpt_code.required' => 'CPT code is required.',
            // 'device_id.required' => 'Please select at least one device.',
        ];
    }
}
