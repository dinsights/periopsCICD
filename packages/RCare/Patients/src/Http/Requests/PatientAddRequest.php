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
    public function rules(){
        $role = session()->get('role'); // get current user role
        return [
            "provider_id" => "nullable|required_if:role,1",
            "practice_id" => "nullable|required_if:role,1",
            "suffix" => "nullable|min:2|regex:/^[\pL\s\- ._]+$/u",
            "fname" => "required|max:35|regex:/^[\pL\s\- ._]+$/u", 
            "mname" => "nullable|max:35|regex:/^[\pL\s\- ._]+$/u",
            "lname" => "required|max:35|regex:/^[\pL\s\- ._]+$/u", 
            "country_code" => "required",

            // Conditional uniqueness on 'mob'
            "mob" => [
                'required',
                'phone',
                Rule::unique('patients.patient_new', 'mob'),
            ],

            'email' => [
                'required',
                Rule::unique('patients.patient_new', 'email'),
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
            ],

            "gender" => "required|gender",

            // Date of birth validation
            "dob" => "required|date|after:1902-01-01|before:today",

            "address" => "nullable|max:70",
            "city" => "nullable|max:35",
            "state" => "nullable|max:35",
            "zipcode" => "nullable|digits_between:5,10|numeric",

            // Surgery fields - conditional based on role
            "surgery_id" => $role == '2' ? 'required|exists:surgeries,id' : 'nullable|exists:surgeries,id',
            "surgery_date" => $role == '2' 
                ? 'required_with:surgery_id|date|after_or_equal:today' 
                : 'nullable|date',
        ]; 
    }




    
}	