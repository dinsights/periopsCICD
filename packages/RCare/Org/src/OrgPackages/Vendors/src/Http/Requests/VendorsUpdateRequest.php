<?php

namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// use Illuminate\Http\Request; 

class VendorsUpdateRequest extends FormRequest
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
    public function rules(Request $request)

    { 
        return validationRules(True,
        [   'vendor_name' => [
            'required',
            'min:2',
            'max:50',
            'alpha_spaces',
            Rule::unique('ren_core.vendors', 'vendor_name')->ignore($request->id, 'id'),
        ]
        ]);

    }
}
