<?php
namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CaseSensitiveUnique;

class NewVendorsAddRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // ✅ Vendor Info
            'addnew_vendor_name' => [
                'required',
                'min:2',
                'max:50',
                'regex:/^[A-Za-z0-9\s&,\.\'\-\)]+$/',
                new CaseSensitiveUnique('ren_core.vendors', 'vendor_name')
            ],
            'addnew_vendor_type' => 'required|integer',
            
            'addnew_vendor_fax_number' => [
                'nullable',
                'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
            ],
            
            'addnew_vendor_npi_number' => 'nullable|digits:10|regex:/^[1-9][0-9]{9}$/',
            'addnew_vendor_tax_id' => [
                'nullable',
                'regex:/^(?!000|666|9\d\d)(\d{3})-(?!00)(\d{2})-(?!0000)(\d{4})$|^\d{2}-\d{7}$/'
            ],
            'addnew_vendor_hippa_compliment' => 'required|boolean',

            'addnew_vendor_address_1' => 'required|string|min:3|max:255',
            'addnew_vendor_address_2' => 'nullable|string|min:3|max:255',
            'addnew_vendor_city' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z\s]+$/',
            ],
            'addnew_vendor_state' => 'required|string|max:50',
            'addnew_vendor_zipcode' => [
                'nullable',
                'regex:/^\d{5}(-\d{4})?$/'
            ],

            // ✅ Vendor User Details
            'addnew_vendor_f_name' => 'required|string|max:50|regex:/^[A-Za-z]+$/',
            'addnew_vendor_m_name' => 'nullable|string|max:50|regex:/^[A-Za-z]+$/',
            'addnew_vendor_l_name' => 'required|string|max:50|regex:/^[A-Za-z]+$/',
            
            'addnew_vendor_country_code' => 'required|string|max:5',
            'addnew_vendor_mob' => [
                'required',
                'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
            ],

            'addnew_vendor_email' => 'required|email|max:100|unique:users,email',
            
            'addnew_vendor_password' => 'required|string|min:8|confirmed',
            // 👉 This expects a field: addnew_vendor_password_confirmation
            // So rename your confirm password field OR add a manual match rule

        ];
    }

    public function messages()
    {
        return [
            'addnew_vendor_password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
