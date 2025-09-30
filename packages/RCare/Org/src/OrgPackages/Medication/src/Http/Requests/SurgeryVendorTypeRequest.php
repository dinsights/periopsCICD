<?php

namespace RCare\Org\OrgPackages\Medication\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;


class SurgeryVendorTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
	
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array     
   */
 
    public function rules()
    {
        return [
            "surgery_id" => "required",
            "vendor_type_id" => "required",
            "device_id" => "nullable|required_if:vendor_type_id,1",
        ];
    }


}