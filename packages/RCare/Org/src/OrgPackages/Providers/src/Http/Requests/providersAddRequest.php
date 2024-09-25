<?php
namespace RCare\Org\OrgPackages\Providers\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Http\Request; 

class providersAddRequest extends FormRequest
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
            [   'practice_id'          =>'required|integer', 
                'speciality_id'        =>'nullable|integer',
                'address'              =>'required|address|min:3',
                'f_name'                => 'required|alpha_spaces|max:50', 
                'l_name'                => 'required|alpha_spaces|max:50',
                'email'                 => 'required|email|unique:ren_core.users,email',
                'password'              => 'required|min:6|confirmed', 
                'role'                  => 'required|integer',
                'country_code'          => 'required',
                'dob'                   => 'required',
                'phone'                => 'required',
                'gender'                => 'required',
            ]
        );

    }
}
