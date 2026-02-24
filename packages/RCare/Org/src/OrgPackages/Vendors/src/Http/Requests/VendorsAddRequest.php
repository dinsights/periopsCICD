<?php

namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;

use App\Rules\CaseSensitiveUnique;
use Illuminate\Foundation\Http\FormRequest;

class VendorsAddRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        return [
            'vendor_name' => [
                'required',
                'min:2',
                'max:50',
                'regex:/^[A-Za-z0-9\s&,\.\'\-\)]+$/', // Alphanumeric, spaces, no special chars, & , . ' - )
                new CaseSensitiveUnique('ren_core.vendors', 'vendor_name')
            ],
            'vendor_type' => 'nullable|integer',

            'address_1' => 'required|string|min:3',
            'address_2' => 'nullable|string|min:3',

            'city' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z\s]+$/',
            ],

            'state' => 'required|string',

            // 'fax_number' => [
            //     'nullable',
            //     'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
            // ], 
            'fax_number' =>'nullable|regex:/^\(\d{3}\) \d{3}-\d{4}$/|unique:ren_core.vendors,fax_number',


            'tax_id' => [
                'nullable',
                'regex:/^(?!000|666|9\d\d)(\d{3})-(?!00)(\d{2})-(?!0000)(\d{4})$|^\d{2}-\d{7}$/'
            ],

            'npi_number' => 'nullable|digits:10|regex:/^[1-9][0-9]{9}$/',

            'hippa_compliment' => 'nullable',

           'zipcode' => [
                    'required',
                    'regex:/^\d{5}(-\d{4})?$/'
                ],



        ];
    }
}
