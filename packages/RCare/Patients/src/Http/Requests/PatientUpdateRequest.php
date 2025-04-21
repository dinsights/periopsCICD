<?php

namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;


class PatientUpdateRequest extends FormRequest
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
            // Access the patient ID from the input field (hidden_patient_id)
            $patientId = $this->input('hidden_patient_id');  

        return [
            "provider_id" => "nullable|required_if:role,1",
            "practice_id" => "nullable|required_if:role,1",
            "suffix" => "nullable|min:2|regex:/^[\pL\s\- ._]+$/u",
            "fname" => "required|max:35|regex:/^[\pL\s\- ._]+$/u",
            "mname" => "nullable|max:35|regex:/^[\pL\s\- ._]+$/u",
            "lname" => "required|max:35|regex:/^[\pL\s\- ._]+$/u",
            "country_code" => "required",

            // Conditional uniqueness on 'mob' based on patient status
            "mob" => [
                'required',
                'phone',
                 Rule::unique('patients.patient_new', 'mob')
                ->ignore($patientId, 'pid')  // Ignore the current patient ID when checking for uniqueness
                // ->where(function ($query) {
                    // return $query->where('status', 1);  // Apply uniqueness only for status 1
                // }),
            ],

            // "email" => "nullable",
            'email' => [
                    'required',
                    // 'email:rfc,dns',
                    Rule::unique('patients.patient_new', 'email')->ignore($patientId, 'pid'), // Exclude the current record from the unique check
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                ],
            "gender" => "required|gender",
            
            // Date of birth validation
            "dob" => "required|date|after:".date('Y-m-d',strtotime('01/01/1902'))."|before:".date('d-m-Y'),

            "address" => "nullable|max:70",
            "city" => "nullable|max:35",
            "state" => "nullable|max:35",
            "zipcode" => "nullable|digits_between:5,10|numeric",
        ];
    }


}