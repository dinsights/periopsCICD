<?php

namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;

class PatientAddRequest extends FormRequest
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
                Rule::unique('patients.patient_new', 'mob'),
                // ->where(function ($query) {
                    // return $query->where('status', 1);  // Uniqueness applies only if patient status is 1
                // }),
            ],

            // "email" => "nullable|max:255|unique:patients.patient_new,email",
            'email' => [
                'required',
                Rule::unique('patients.patient_new', 'email'),
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
            ],

            "gender" => "required|gender",
            
            // Date of birth validation
            "dob" => "required|date|after:".date('Y-m-d',strtotime('01/01/1902'))."|before:".date('d-m-Y'),

            "address" => "nullable|max:70",
            "city" => "nullable|max:35",
            "state" => "nullable|max:35",
            "zipcode" => "nullable|digits_between:5,10|numeric",
            // "surgery_id" => "required_if:surgery_date", // surgery_id is required if surgery_date is present
            "surgery_id" => "required",
            "surgery_date" => "required|nullable|date|after_or_equal:today", // surgery_date is required if surgery_id is present

        // 'surgery_id' => 'nullable|required_with:surgery_date|not_in:0,""|exists:surgeries,id',
        // 'surgery_date' => 'nullable|required_with:surgery_id|date|after_or_equal:today',
        ]; 
            
    }



    
}	