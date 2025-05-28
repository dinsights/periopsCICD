<?php
namespace RCare\Org\OrgPackages\Providers\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProviderUpdateRequest extends FormRequest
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
    public function rules(Request $request)
    {
        return validationRules(True, 
            [   'practice_id'          =>'required|integer', 
                'speciality_id'        =>'nullable|integer',
                'f_name'                => 'required|alpha_spaces|max:50',
                'l_name'                => 'required|alpha_spaces|max:50',
                'email' => 'required',Rule::unique('ren_core.users', 'email')->ignore($request->id, 'id'), 
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/', // Exclude the current record from the unique check
                // 'email'                 => 'required|email:rfc,dns|unique:ren_core.users,email,'.$request->id,
                'country_code'          => 'required',
                // 'dob'                   => 'required', 
                // 'gender'                => 'required',
                // 'number'                => 'required',
                // 'address'          => 'required',
                 'phone'                => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number')->ignore($request->id, 'id'),
                 'license_number' => 'nullable|string|regex:/^[A-Z0-9-\s]{6,15}$/',

               
            ]
        );

    }
}
