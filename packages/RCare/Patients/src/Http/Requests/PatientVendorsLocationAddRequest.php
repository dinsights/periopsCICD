<?php
namespace RCare\Patients\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class PatientVendorsLocationAddRequest extends FormRequest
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
                'f_name'                => 'required|alpha_spaces|max:50', 
                'l_name'                => 'required|alpha_spaces|max:50',
                'vendor_name'           => 'required|min:3', 
                'vendor_type'         => 'nullable|integer',
                'address'             => 'required|address|min:3',
                'tax_id'              => 'nullable|integer|min:3',//string|regex:/^[A-Z0-9-\s]{6,15}$/', 
                'npi_mumber' => 'nullable|string|regex:/^[A-Z0-9-\s]{6,15}$/',  
                'hippa_compliment' =>'nullable',
                'email' => [
                    'required'
                    ,Rule::unique('ren_core.users', 'email'),
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                ],
                'password' => [
                    'required',
                    Password::min(5) 
                        ->mixedCase() 
                        ->numbers()
                        ->symbols(),
                ],
                'country_code'   => 'required',
                'mob'            => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number'),
                
            ]
        );

    }
}
