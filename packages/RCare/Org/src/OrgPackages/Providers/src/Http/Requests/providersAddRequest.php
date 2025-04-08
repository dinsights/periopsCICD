<?php
namespace RCare\Org\OrgPackages\Providers\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Http\Request; 
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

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
            [   'practice_id'           => 'required|integer', 
                'speciality_id'         => 'nullable|integer',
                // 'address'               => 'required|address|min:3',
                'f_name'                => 'required|alpha_spaces|max:50', 
                'l_name'                => 'required|alpha_spaces|max:50',
                // 'email'                 => 'required|email|unique:ren_core.users,email',
                'email' => [
                    'required',
                    // 'email:rfc,dns',
                    Rule::unique('ren_core.users', 'email'),
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                    // ->where(function ($query) {
                    //     return $query->where('status', 1);
                    // }),
                ],
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8) 
                        ->mixedCase() 
                        ->numbers()
                        ->symbols(),
                ],
                // 'role'                  => 'required|integer',
                'country_code'          => 'required',
                // 'dob'                   => 'nullable',
                'phone'                 => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number'),
                // 'gender'                => 'nullable',
                'license_number' => 'nullable|string|regex:/^[A-Z0-9-\s]{6,15}$/',
            ]
        );

    }
}
