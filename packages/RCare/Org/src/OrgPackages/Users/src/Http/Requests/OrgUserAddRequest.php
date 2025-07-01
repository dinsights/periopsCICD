<?php
namespace RCare\Org\OrgPackages\Users\src\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;



class OrgUserAddRequest extends FormRequest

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
                // 'email'                 => 'required|email:rfc,dns|unique:ren_core.users,email',
                // 'role'                  => 'required|integer',
                'country_code'          => 'required',
                'number'                => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number'),
                'dob'                   => 'nullable',
                'gender'                => 'nullable',
                // 'email' => [
                //     'required',
                //     // 'email:rfc,dns',
                //     Rule::unique('ren_core.users', 'email'),
                //     // ->where(function ($query) {
                //     //     return $query->where('status', 1);
                //     // }),
                // ],
                'email' => [
                    'required',
                    Rule::unique('ren_core.users', 'email'),
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                ],
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->mixedCase()
                        ->numbers()
                        ->symbols(),
                ],
                // 'report_to'             => 'required|integer',
                // 'practice__id'          => 'required|integer', 
              /*  'profile_img'         => 'required',*/
                // 'category_id'        => 'required',
                // 'extension'             =>'nullable|min:2|regex:/^[0-9]*$/',
                // 'office_id'             => 'nullable|integer',
                // 'emp_id'                => 'required|alpha_num|max:10|unique:ren_core.users,emp_id',
            ]
        );

    }
}
