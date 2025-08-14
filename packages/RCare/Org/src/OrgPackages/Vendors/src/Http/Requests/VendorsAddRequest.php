<?php
namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
// use Illuminate\Http\Request; 

class VendorsAddRequest extends FormRequest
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
        return validationRules(True, 
            [           
                'vendor_name' => 'required|min:2|max:50|alpha_spaces|unique:ren_core.vendors,vendor_name',
                'vendor_type'         => 'nullable|integer',
                'address_1'             => 'required|address|min:3',
                'address_2'             => 'required|address|min:3',
                'city'             => 'required|min:3',
                'state'             => 'required',
                // 'tax_id'              => 'nullable|integer|min:3',//string|regex:/^[A-Z0-9-\s]{6,15}$/', 
                // 'fax_number'              => 'nullable|integer|min:3',
                'fax_number' => [
                    'nullable',
                    'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
                ],
                'tax_id' => [
                    'nullable',
                    'regex:/^(?!000|666|9\d\d)(\d{3})-(?!00)(\d{2})-(?!0000)(\d{4})$|^\d{2}-\d{7}$/'
                ],
                'npi_number' => 'nullable|digits:10|regex:/^[1-9][0-9]{9}$/',
                'hippa_compliment' =>'nullable',
                'zipcode' => [
                    'nullable',
                    'regex:/^\d{5}(-\d{4})?$/',
                ],

                
        
            ]
        );

    }
}
