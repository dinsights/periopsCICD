<?php

namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\CaseSensitiveUnique;

class NewVendorsAddRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Get IDs from request/route (needed for ignore during update)
        $vendorId = $this->input('vendormaster_id');      // vendor id from route param
        $userId   = $this->input('user_id'); // user id from hidden field in form
        return [

            // ✅ Vendor Info
            'addnew_vendor_name' => [
                'required',
                'min:2',
                'max:50', 
                'regex:/^[A-Za-z0-9\s&,\.\'\-\)]+$/',
                Rule::unique('ren_core.vendors', 'vendor_name')
                    ->ignore($vendorId, 'id'), // ignore current vendor id while updating
            ],
            'addnew_vendor_type' => 'required|integer',

            'addnew_vendor_fax_number' => [
                'nullable',
                'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
            ],

            'addnew_vendor_npi_number' => [
                'nullable',
                'digits:10',
                'regex:/^[1-9][0-9]{9}$/'
            ],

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
                'regex:/^[A-Za-z\s]+$/'
            ],

            'addnew_vendor_state' => 'required|string|max:50',

            'addnew_vendor_zipcode' => [
                'nullable',
                'regex:/^\d{5}(-\d{4})?$/'
            ],

            // ✅ Vendor User Details
            'addnew_vendor_f_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'addnew_vendor_m_name' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'addnew_vendor_l_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'addnew_vendor_country_code' => 'required',

            'addnew_vendor_mob' => [
                'required',
                'regex:/^\(\d{3}\) \d{3}-\d{4}$/',
                Rule::unique('ren_core.users', 'number')
                    ->ignore($userId, 'id'), // allow same phone on update
            ],

            'addnew_vendor_email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                Rule::unique('ren_core.users', 'email')
                    ->ignore($userId, 'id'), // allow same email on update
            ],

            'addnew_vendor_password' => [
                Rule::requiredIf(!$userId), // required only on create
                'nullable',                 // allow empty on update
                'string',
                'min:8',
                'confirmed',
            ],

        ];
    }

    public function messages()
    {
        return [
            'addnew_vendor_password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
