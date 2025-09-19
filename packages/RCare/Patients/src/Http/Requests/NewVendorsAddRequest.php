<?php

namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\CaseSensitiveUnique;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
            'vendor_name' => [
                'required',
                'min:2',
                'max:50', 
                'regex:/^[A-Za-z0-9\s&,\.\'\-\)]+$/',
                Rule::unique('ren_core.vendors', 'vendor_name')
                    ->ignore($vendorId, 'id'), // ignore current vendor id while updating
            ],
            'vendor_type_id' => 'required|integer',

            'fax_number' => [
                'nullable',
                'regex:/^(\+1\s?)?(\(?[2-9][0-9]{2}\)?[\s-]?)?[2-9][0-9]{2}[\s-]?[0-9]{4}$/'
            ],

            'npi_number' => [
                'nullable',
                'digits:10',
                'regex:/^[1-9][0-9]{9}$/'
            ],

            'tax_id' => [
                'nullable',
                'regex:/^(?!000|666|9\d\d)(\d{3})-(?!00)(\d{2})-(?!0000)(\d{4})$|^\d{2}-\d{7}$/'
            ],

            'hippa_compliment' => 'required|boolean',

            'address_1' => 'required|string|min:3|max:255',
            'address_2' => 'nullable|string|min:3|max:255',

            'city' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z\s]+$/'
            ],

            'state' => 'required|string|max:50',

            'zipcode' => [
                'nullable',
                'regex:/^\d{5}(-\d{4})?$/'
            ],

            // ✅ Vendor User Details
            'f_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'm_name' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'l_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z]+$/'
            ],

            'country_code' => 'required',

            'mob' => [
                'required',
                'regex:/^\(\d{3}\) \d{3}-\d{4}$/',
                Rule::unique('ren_core.users', 'number')
                    ->ignore($userId, 'id'), // allow same phone on update
            ],

            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                Rule::unique('ren_core.users', 'email')
                    ->ignore($userId, 'id'), // allow same email on update
            ],


        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422)
        );
    }
}
